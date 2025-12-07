# Cara Memperbaiki Error "Feature MARC needs some PHP extension"

Error ini terjadi karena ekstensi PHP XML/SimpleXML belum diaktifkan. Berikut cara memperbaikinya:

## Untuk Laragon (Windows)

### Cara 1: Melalui Laragon Menu

1. Buka **Laragon**
2. Klik kanan pada ikon Laragon di system tray
3. Pilih **PHP** → **php.ini**
4. Cari baris yang berisi `;extension=xml` atau `;extension=simplexml`
5. Hapus tanda `;` di depan baris tersebut (uncomment)
6. Simpan file
7. Restart Laragon (Stop lalu Start lagi)

### Cara 2: Edit php.ini Langsung

1. Buka file `C:\laragon\bin\php\php-8.x\php.ini` (sesuaikan versi PHP Anda)
2. Cari baris:
   ```ini
   ;extension=xml
   ;extension=simplexml
   ```
3. Ubah menjadi (hapus tanda `;`):
   ```ini
   extension=xml
   extension=simplexml
   ```
4. Simpan file
5. Restart Apache/Nginx di Laragon

### Cara 3: Cek via Command Line

1. Buka Command Prompt atau PowerShell
2. Jalankan:
   ```bash
   php -m | findstr xml
   ```
3. Jika tidak muncul `xml` atau `simplexml`, ekstensi belum aktif

### Verifikasi

Setelah mengaktifkan ekstensi, verifikasi dengan:

1. Buat file `test_xml.php` di folder root SLiMS:
   ```php
   <?php
   echo "XML Extension: " . (extension_loaded('xml') ? 'OK' : 'NOT LOADED') . "\n";
   echo "SimpleXML Function: " . (function_exists('simplexml_load_string') ? 'OK' : 'NOT AVAILABLE') . "\n";
   phpinfo();
   ?>
   ```

2. Akses melalui browser: `http://localhost/slims_uhamka/test_xml.php`

3. Cari bagian "xml" dan "SimpleXML" di halaman phpinfo

## Untuk XAMPP

1. Buka file `C:\xampp\php\php.ini`
2. Cari dan uncomment:
   ```ini
   extension=xml
   extension=simplexml
   ```
3. Restart Apache

## Untuk Linux/Ubuntu

```bash
sudo apt-get install php-xml
sudo systemctl restart apache2
# atau
sudo systemctl restart php-fpm
```

## Setelah Ekstensi Aktif

1. Refresh halaman MARC SRU di SLiMS
2. Error seharusnya sudah hilang
3. Anda bisa langsung menggunakan layanan Perpusnas

## Catatan

- Ekstensi XML biasanya sudah terinstall dengan PHP, hanya perlu diaktifkan
- Jika masih error setelah mengaktifkan, pastikan versi PHP yang digunakan Laragon sudah benar
- Beberapa hosting memerlukan aktivasi ekstensi melalui control panel

