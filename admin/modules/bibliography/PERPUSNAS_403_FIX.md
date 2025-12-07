# Solusi Error 403 Forbidden Perpusnas

## Masalah

Saat mencoba mencari buku di Perpusnas melalui MARC SRU, muncul error:
```
Client error: 'GET https://opac.perpusnas.go.id/sru.aspx?...' resulted in a '403 Forbidden' response
```

## Penyebab

Error 403 Forbidden berarti server Perpusnas menolak request. Beberapa kemungkinan penyebab:

1. **Server membatasi akses berdasarkan User-Agent**
   - Server mungkin memblokir request yang tidak memiliki User-Agent browser yang valid
   - ✅ **SOLUSI**: Sudah ditambahkan User-Agent browser di kode

2. **Server membatasi akses berdasarkan IP**
   - Server mungkin hanya mengizinkan akses dari IP tertentu
   - Server mungkin memblokir akses dari hosting/VPS tertentu

3. **Server memerlukan header khusus**
   - Server mungkin memerlukan header Referer atau Accept
   - ✅ **SOLUSI**: Sudah ditambahkan header yang diperlukan

4. **Format query tidak sesuai**
   - Format query mungkin tidak sesuai dengan yang diharapkan server
   - ✅ **SOLUSI**: Format query sudah disesuaikan untuk Perpusnas

## Solusi yang Sudah Diterapkan

Kode sudah diperbaiki dengan:

1. **Menambahkan header HTTP yang diperlukan:**
   ```php
   'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) ...'
   'Accept' => 'application/xml, text/xml, */*'
   'Accept-Language' => 'id-ID,id;q=0.9,en-US;q=0.8,en;q=0.7'
   'Referer' => 'https://opac.perpusnas.go.id/'
   ```

2. **Memperbaiki format query untuk Perpusnas:**
   - Menggunakan format yang lebih sederhana
   - Menyesuaikan parameter index (title, author, isbn)

3. **Error handling yang lebih baik:**
   - Menampilkan pesan error yang lebih informatif
   - Mendeteksi error 403 secara khusus

## Cara Test Manual

1. **Test akses langsung di browser:**
   ```
   https://opac.perpusnas.go.id/sru.aspx?operation=searchRetrieve&title=accounting&startRecord=1&maximumRecords=20&maxitem=20&xmlformat=marc21
   ```
   
   - Jika juga error 403, berarti server memang membatasi akses
   - Jika berhasil, berarti masalahnya di kode atau konfigurasi

2. **Test dengan curl:**
   ```bash
   curl -H "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36" \
        -H "Accept: application/xml" \
        -H "Referer: https://opac.perpusnas.go.id/" \
        "https://opac.perpusnas.go.id/sru.aspx?operation=searchRetrieve&title=accounting&startRecord=1&maximumRecords=20&maxitem=20&xmlformat=marc21"
   ```

## Alternatif Solusi

Jika error 403 masih terjadi:

### 1. Hubungi Administrator Perpusnas
- Minta akses API untuk sistem Anda
- Berikan informasi IP server Anda
- Minta whitelist IP jika diperlukan

### 2. Gunakan VPN atau Proxy
- Jika server membatasi berdasarkan IP
- Gunakan VPN dengan IP yang diizinkan
- Atau gunakan proxy server

### 3. Coba dari Jaringan Berbeda
- Coba akses dari jaringan yang berbeda
- Misalnya dari rumah, kantor, atau mobile hotspot
- Untuk mengidentifikasi apakah masalahnya di IP

### 4. Gunakan Layanan Alternatif
- Jika Perpusnas tidak dapat diakses
- Gunakan server MARC SRU lain yang tersedia
- Atau gunakan layanan Z39.50 SRU

## Verifikasi Perbaikan

Setelah perbaikan diterapkan:

1. **Refresh halaman MARC SRU**
2. **Coba pencarian lagi dengan kata kunci yang sama**
3. **Jika masih error 403:**
   - Cek apakah server Perpusnas memang membatasi akses
   - Coba akses URL langsung di browser
   - Hubungi administrator Perpusnas

## Catatan Penting

- Error 403 Forbidden adalah respons dari server Perpusnas
- Ini berarti request sampai ke server, tapi ditolak
- Bukan masalah koneksi atau konfigurasi lokal
- Perlu koordinasi dengan administrator server Perpusnas untuk akses penuh

## Update Terakhir

Perbaikan telah diterapkan pada:
- `lib/marc/XMLParser.inc.php` - Menambahkan header HTTP
- `admin/modules/bibliography/marcsru.php` - Memperbaiki format query

