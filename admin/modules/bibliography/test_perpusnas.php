<?php
/**
 * Script untuk test koneksi ke server Perpusnas
 * Akses: http://your-domain/admin/modules/bibliography/test_perpusnas.php
 */

// key to authenticate
define('INDEX_AUTH', '1');
define('DB_ACCESS', 'fa');

require '../../../sysconfig.inc.php';
require LIB.'ip_based_access.inc.php';
do_checkIP('smc');
do_checkIP('smc-bibliography');
require SB.'admin/default/session.inc.php';
require SB.'admin/default/session_check.inc.php';

$can_read = utility::havePrivilege('bibliography', 'r');
if (!$can_read) {
    die('<div class="errorBox">'.__('You are not authorized to view this section').'</div>');
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Test Koneksi Perpusnas</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .success { background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin: 10px 0; }
        .error { background: #f8d7da; color: #721c24; padding: 15px; border-radius: 5px; margin: 10px 0; }
        .info { background: #d1ecf1; color: #0c5460; padding: 15px; border-radius: 5px; margin: 10px 0; }
        pre { background: #f4f4f4; padding: 10px; border-radius: 5px; overflow-x: auto; }
    </style>
</head>
<body>
    <h1>Test Koneksi ke Server Perpusnas</h1>
    
    <?php
    $testUrl = 'https://opac.perpusnas.go.id/sru.aspx?operation=searchRetrieve&title=test&startRecord=1&maximumRecords=5&maxitem=5&xmlformat=marc21';
    
    echo '<div class="info"><strong>URL yang diuji:</strong><br><code>' . htmlspecialchars($testUrl) . '</code></div>';
    
    // Test 1: curl
    echo '<h2>Test 1: Menggunakan cURL</h2>';
    if (function_exists('curl_init')) {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $testUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36');
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Accept: application/xml, text/xml, */*',
            'Accept-Language: id-ID,id;q=0.9',
            'Referer: https://opac.perpusnas.go.id/'
        ]);
        
        $content = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        $curlInfo = curl_getinfo($ch);
        curl_close($ch);
        
        if ($httpCode == 200) {
            echo '<div class="success">✓ Berhasil! HTTP Code: ' . $httpCode . '</div>';
            echo '<div class="info"><strong>Response (100 karakter pertama):</strong><br><pre>' . htmlspecialchars(substr($content, 0, 100)) . '...</pre></div>';
        } else {
            echo '<div class="error">✗ Gagal! HTTP Code: ' . $httpCode . '</div>';
            if ($httpCode == 403) {
                echo '<div class="error"><strong>403 Forbidden:</strong> Server Perpusnas menolak akses. Kemungkinan:<ul>
                    <li>Server membatasi akses berdasarkan IP</li>
                    <li>Server memerlukan autentikasi khusus</li>
                    <li>Server memblokir request dari server/VPS</li>
                </ul></div>';
            }
            if (!empty($curlError)) {
                echo '<div class="error">Error: ' . htmlspecialchars($curlError) . '</div>';
            }
        }
        
        echo '<div class="info"><strong>Info cURL:</strong><br><pre>' . print_r($curlInfo, true) . '</pre></div>';
    } else {
        echo '<div class="error">cURL tidak tersedia di server ini.</div>';
    }
    
    // Test 2: file_get_contents
    echo '<h2>Test 2: Menggunakan file_get_contents</h2>';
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
    $content2 = @file_get_contents($testUrl, false, $context);
    
    if ($content2 !== false && !empty($content2)) {
        echo '<div class="success">✓ Berhasil menggunakan file_get_contents!</div>';
        echo '<div class="info"><strong>Response (100 karakter pertama):</strong><br><pre>' . htmlspecialchars(substr($content2, 0, 100)) . '...</pre></div>';
    } else {
        echo '<div class="error">✗ Gagal menggunakan file_get_contents.</div>';
        $error = error_get_last();
        if ($error) {
            echo '<div class="error">Error: ' . htmlspecialchars($error['message']) . '</div>';
        }
    }
    
    // Test 3: IP Address
    echo '<h2>Test 3: Informasi IP Server</h2>';
    $serverIP = $_SERVER['SERVER_ADDR'] ?? 'Tidak terdeteksi';
    $remoteIP = $_SERVER['REMOTE_ADDR'] ?? 'Tidak terdeteksi';
    echo '<div class="info">';
    echo '<strong>Server IP:</strong> ' . htmlspecialchars($serverIP) . '<br>';
    echo '<strong>Remote IP:</strong> ' . htmlspecialchars($remoteIP) . '<br>';
    echo '<strong>HTTP Host:</strong> ' . htmlspecialchars($_SERVER['HTTP_HOST'] ?? 'Tidak terdeteksi') . '<br>';
    echo '</div>';
    
    // Test 4: DNS Resolution
    echo '<h2>Test 4: DNS Resolution</h2>';
    $host = 'opac.perpusnas.go.id';
    $ip = gethostbyname($host);
    if ($ip != $host) {
        echo '<div class="success">✓ DNS resolved: ' . htmlspecialchars($host) . ' → ' . htmlspecialchars($ip) . '</div>';
    } else {
        echo '<div class="error">✗ DNS resolution gagal untuk ' . htmlspecialchars($host) . '</div>';
    }
    ?>
    
    <h2>Kesimpulan</h2>
    <div class="info">
        <p><strong>Jika semua test gagal dengan error 403:</strong></p>
        <ul>
            <li>Server Perpusnas memang membatasi akses dari IP/server Anda</li>
            <li>Hubungi administrator Perpusnas untuk meminta akses API</li>
            <li>Berikan informasi IP server Anda: <strong><?php echo htmlspecialchars($serverIP); ?></strong></li>
            <li>Minta whitelist IP jika diperlukan</li>
        </ul>
        <p><strong>Kontak Perpusnas:</strong></p>
        <ul>
            <li>Website: <a href="https://perpusnas.go.id" target="_blank">https://perpusnas.go.id</a></li>
            <li>OPAC: <a href="https://opac.perpusnas.go.id" target="_blank">https://opac.perpusnas.go.id</a></li>
        </ul>
    </div>
</body>
</html>

