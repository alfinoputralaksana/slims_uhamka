<?php
# @Author: Waris Agung Widodo <user>
# @Date:   2017-09-19T11:40:55+07:00
# @Email:  ido.alit@gmail.com
# @Filename: Parser.inc.php
# @Last modified by:   user
# @Last modified time: 2017-09-20T12:19:25+07:00



namespace Marc;

use SLiMS\Http\Client;

/**
 * Parser record Marc XML
 */
class XMLParser
{

  // store parsed xml file
  protected $source;
  // Counter for index record
  protected $counter;
  // set error
  protected $error = false;
  // set messages
  protected $message = '';

  function __construct($source, $type = 'file', $namespace = '', $isPrefix = false)
  {
    try {
      $this->counter = 0;
      if (preg_match('/(http|s)\:\/\//i', $source)) {
        // Add headers for HTTP requests to avoid 403 Forbidden
        // Jangan tambahkan xmlformat jika sudah ada di URL (untuk Perpusnas)
        $url = $source;
        if (strpos($source, 'xmlformat=') === false) {
          $url = $source . (strpos($source, '?') !== false ? '&' : '?') . 'xmlformat=marc21';
        }
        
        // Try using curl first (more reliable for headers)
        // Gunakan header minimal untuk menghindari bot detection
        if (function_exists('curl_init')) {
          $ch = curl_init();
          curl_setopt($ch, CURLOPT_URL, $url);
          curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
          curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
          curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
          curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
          curl_setopt($ch, CURLOPT_TIMEOUT, 30);
          curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
          // User-Agent sederhana
          curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36');
          // Header minimal - hindari header yang terlalu "browser-like" yang mungkin trigger bot detection
          curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Accept: application/xml, text/xml, */*',
            'Accept-Language: id-ID,id;q=0.9',
            'Referer: https://opac.perpusnas.go.id/'
          ]);
          // Enable automatic decompression
          curl_setopt($ch, CURLOPT_ENCODING, '');
          
          // Jangan gunakan cookie untuk menghindari detection
          // curl_setopt($ch, CURLOPT_COOKIEJAR, ...);
          // curl_setopt($ch, CURLOPT_COOKIEFILE, ...);
          
          // Tidak perlu delay
          // usleep(100000);
          
          $content = curl_exec($ch);
          $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
          $curlError = curl_error($ch);
          $curlInfo = curl_getinfo($ch);
          curl_close($ch);
          
          if ($content === false || !empty($curlError)) {
            throw new \Exception(__('Error koneksi: ') . $curlError);
          }
          
          if ($httpCode == 403) {
            // Coba fallback dengan file_get_contents yang mungkin lebih sederhana
            $opts = [
              'http' => [
                'method' => 'GET',
                'header' => [
                  'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                  'Accept: application/xml, text/xml, */*',
                  'Referer: https://opac.perpusnas.go.id/'
                ],
                'timeout' => 30,
                'ignore_errors' => true
              ],
              'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false
              ]
            ];
            
            $context = stream_context_create($opts);
            $content2 = @file_get_contents($url, false, $context);
            
            if ($content2 !== false && !empty($content2) && (strpos($content2, '<?xml') !== false || strpos($content2, '<collection') !== false)) {
              // Fallback berhasil
              $resource = $content2;
            } else {
              // Keduanya gagal - server memang membatasi akses
              $serverIP = $_SERVER['SERVER_ADDR'] ?? $_SERVER['LOCAL_ADDR'] ?? @gethostbyname(@gethostname()) ?? 'unknown';
              $debugInfo = isDev() ? '<br><small>URL: ' . htmlspecialchars($url) . '<br>Server IP: ' . htmlspecialchars($serverIP) . '</small>' : '';
              throw new \Exception(__('Server Perpusnas menolak akses (403 Forbidden). Server membatasi akses dari IP server. Silakan hubungi administrator Perpusnas untuk meminta whitelist IP.') . $debugInfo);
            }
          } else if ($httpCode != 200) {
            throw new \Exception(sprintf(__('Error HTTP %s dari server Perpusnas. Response: %s'), $httpCode, substr($content, 0, 200)));
          }
          
          // Validasi bahwa response adalah XML
          if (empty($content) || (strpos($content, '<?xml') === false && strpos($content, '<collection') === false)) {
            throw new \Exception(__('Response dari server bukan XML yang valid. Mungkin server mengembalikan error page.'));
          }
          
          $resource = $content;
        } else {
          // Fallback to file_get_contents with stream context
          $opts = [
            'http' => [
              'method' => 'GET',
              'header' => [
                'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
                'Accept: application/xml, text/xml, */*',
                'Accept-Language: id-ID,id;q=0.9,en-US;q=0.8,en;q=0.7',
                'Referer: https://opac.perpusnas.go.id/',
                'Connection: keep-alive'
              ],
              'timeout' => 30,
              'ignore_errors' => true
            ],
            'ssl' => [
              'verify_peer' => false,
              'verify_peer_name' => false
            ]
          ];
          
          $context = stream_context_create($opts);
          $resource = @file_get_contents($url, false, $context);
          
          if ($resource === false) {
            // Try with Client::get as last resort
            $resource = Client::get($url, [
              'headers' => [
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
                'Accept' => 'application/xml, text/xml, */*',
                'Accept-Language' => 'id-ID,id;q=0.9,en-US;q=0.8,en;q=0.7',
                'Referer' => 'https://opac.perpusnas.go.id/'
              ]
            ]);
            
            if ($error = $resource?->getError() || empty($resource)) {
              if (is_object($resource) && method_exists($resource, 'getStatusCode') && $resource->getStatusCode() == 403) {
                throw new \Exception(__('Server Perpusnas menolak akses (403 Forbidden). Server mungkin membatasi akses dari IP tertentu. Silakan hubungi administrator Perpusnas untuk meminta akses API.'));
              }
              throw new \Exception($error ?: __('Tidak dapat memuat sumber MARC.'));
            }
            
            $resource = is_object($resource) ? $resource->getContent() : $resource;
          }
        }
      } else {
        $resource = file_get_contents($source);
      }
      
      if (empty($resource)) {
        throw new \Exception(__('Response kosong dari server.'));
      }
      
      // Validasi bahwa content adalah XML yang valid
      $resource = trim($resource);
      if (empty($resource)) {
        throw new \Exception(__('Response dari server kosong setelah trim.'));
      }
      
      // Cek apakah ini JSON error dari proxy
      if (substr($resource, 0, 1) === '{' || substr($resource, 0, 1) === '[') {
        $jsonData = json_decode($resource, true);
        if ($jsonData && isset($jsonData['error'])) {
          throw new \Exception(__('Error dari proxy: ') . $jsonData['error']);
        }
      }
      
      // Validasi bahwa ini XML (harus dimulai dengan < atau <?xml)
      if (strpos($resource, '<?xml') !== 0 && strpos($resource, '<') !== 0) {
        // Coba cari tag XML di dalam string
        if (strpos($resource, '<collection') === false && strpos($resource, '<record') === false && strpos($resource, '<srw:') === false) {
          $preview = substr($resource, 0, 200);
          throw new \Exception(__('Response bukan XML yang valid. Preview: ') . htmlspecialchars($preview));
        }
      }
      
      // Clear libxml errors sebelumnya
      libxml_use_internal_errors(true);
      libxml_clear_errors();
      
      $this->source = \simplexml_load_string($resource, 'SimpleXMLElement', 0, $namespace, $isPrefix);
      
      if ($this->source === false) {
        $errors = libxml_get_errors();
        $errorMessages = array();
        foreach ($errors as $error) {
          $errorMessages[] = trim($error->message);
        }
        libxml_clear_errors();
        $errorMsg = !empty($errorMessages) ? implode('; ', array_unique($errorMessages)) : __('Unknown XML parsing error');
        $preview = substr($resource, 0, 300);
        throw new \Exception(__('Gagal memparse XML. Error: ') . $errorMsg . '. Preview: ' . htmlspecialchars($preview));
      }

    } catch (\GuzzleHttp\Exception\BadResponseException $e) {
      $this->error = true;
      $statusCode = $e->getResponse() ? $e->getResponse()->getStatusCode() : 0;
      if ($statusCode == 403) {
        $this->message = __('Server Perpusnas menolak akses (403 Forbidden). Server mungkin membatasi akses dari IP tertentu. Silakan hubungi administrator Perpusnas untuk meminta akses API.');
      } else {
        $this->message = isDev() ? $e->getMessage() : sprintf(__('Error HTTP %s: Tidak dapat memuat sumber MARC.'), $statusCode);
      }
    } catch (\Exception $e) {
      $this->error = true;
      $this->message = isDev() ? $e->getMessage() : __('Can\'t load MARC Source.');
    }
  }

  public static function isSupport()
  {
    return function_exists('simplexml_load_string');
  }

  public function isError()
  {
    return $this->error;
  }

  public function getMessage()
  {
    return $this->message;
  }

  public function count()
  {
    return count($this->source?->record??[]);
  }

  public function next()
  {
    if (isset($this->source->record[$this->counter])) {
      $record = $this->source->record[$this->counter++];
    } elseif ($this->source->getName() == 'record' && $this->counter == 0) {
      $record = $this->source;
      $this->counter++;
    } else {
      return false;
    }

    if ($record) {
      return $this->parsing($record);
    } else {
      return false;
    }
  }

  public function get($index = null)
  {
    if (!is_null($index)) {
      $this->counter = --$index;
    }
    return $this->next();
  }

  public function parsing($data)
  {

    $record = new \Marc\Record;

    // save leader
    $record->setLeader((string)$data->leader);

    // Parsing control Field
    foreach ($data->controlfield as $controlfield) {
      // get Controlfield Attributes
      $cfAttr = $controlfield->attributes();
      // store control field data
      $record->addField(new \Marc\ControlField((string)$cfAttr['tag'], (string)$controlfield));
    }

    // Parsing datafield
    foreach ($data->datafield as $datafield) {
      // get data field attributes
      $dfAttr = $datafield->attributes();
      // store subfield data
      $subfieldData = array();
      foreach ($datafield->subfield as $subfield) {
        // get subfield attributes
        $sfAttr = $subfield->attributes();
        $subfieldData[] = new \Marc\SubField((string)$sfAttr['code'], (string)$subfield);
      }

      // save to datafield
      $record->addField(new \Marc\DataField((string)$dfAttr['tag'], $subfieldData, (string)$dfAttr['ind1'], (string)$dfAttr['ind2']));
    }

    return $record;
  }

  public function debug()
  {
    echo '<pre>'; print_r($this->source); echo '</pre>';
  }
}
