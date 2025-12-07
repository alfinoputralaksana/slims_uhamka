# Setup Layanan Perpusnas untuk Copy Cataloging

File ini menjelaskan cara menambahkan layanan Perpustakaan Nasional RI (Perpusnas) ke sistem SLiMS agar dapat menyalin data bibliografi dari Perpusnas.

## Cara Menambahkan Server Perpusnas

Ada 2 cara untuk menambahkan server Perpusnas:

### Cara 1: Menggunakan Script PHP (Direkomendasikan)

1. Buka browser dan akses:
   ```
   http://your-domain/admin/modules/bibliography/add_perpusnas.php
   ```
   Ganti `your-domain` dengan domain atau localhost Anda.

2. Script akan otomatis menambahkan server Perpusnas ke database jika belum ada.

3. Setelah berhasil, klik tombol "Buka MARC SRU" untuk langsung menggunakan layanan.

### Cara 2: Menggunakan SQL Script

1. Buka phpMyAdmin atau tool database lainnya.

2. Pilih database SLiMS Anda.

3. Jalankan query berikut:
   ```sql
   INSERT IGNORE INTO `mst_servers` (`name`, `uri`, `server_type`, `input_date`, `last_update`) 
   VALUES (
       'Perpustakaan Nasional RI (Perpusnas)',
       'https://opac.perpusnas.go.id/sru.aspx',
       4,
       NOW(),
       NOW()
   );
   ```

   Atau import file `add_perpusnas_server.sql` yang tersedia di folder yang sama.

### Cara 3: Melalui Admin Interface

1. Login ke admin panel SLiMS.

2. Buka menu: **Master File** → **Copy Cataloging Server Configuration**

3. Klik **Add New Server**

4. Isi form:
   - **Server Name**: Perpustakaan Nasional RI (Perpusnas)
   - **URI**: https://opac.perpusnas.go.id/sru.aspx
   - **Server Type**: Pilih "MARC SRU server" (server_type = 4)

5. Klik **Save**

## Cara Menggunakan Layanan Perpusnas

Setelah server Perpusnas ditambahkan:

1. Buka menu: **Bibliography** → **MARC SRU**

2. Di dropdown **SRU Server**, pilih **Perpustakaan Nasional RI (Perpusnas)**

3. Masukkan kata kunci pencarian (judul, ISBN, atau pengarang)

4. Pilih field pencarian:
   - **All fields**: Semua field
   - **ISBN/ISSN**: Pencarian berdasarkan ISBN/ISSN
   - **Title/Series Title**: Pencarian berdasarkan judul
   - **Authors**: Pencarian berdasarkan pengarang

5. Klik **Search**

6. Pilih buku yang ingin disalin dengan mencentang checkbox

7. Klik **Save Marc Records to Database** untuk menyimpan ke database SLiMS

## Informasi Teknis

- **Server Type**: 4 (MARC SRU server)
- **URL Endpoint**: https://opac.perpusnas.go.id/sru.aspx
- **Format Data**: MARC XML (xmlformat=marc21)
- **Tabel Database**: `mst_servers`
- **Format Query**: INLISLITE SRU versi 1.0
  - `operation=searchretrieve` (lowercase)
  - Parameter langsung: `title=`, `author=`, `publisher=`, `publishlocation=`, `publishyear=`, `subject=`
  - Format output: `xmlformat=marc21`

## Troubleshooting

### Error 403 Forbidden

Jika Anda mendapatkan error "403 Forbidden" saat mencari di Perpusnas:

1. **Server Perpusnas mungkin membatasi akses:**
   - Server Perpusnas mungkin membatasi akses dari IP tertentu
   - Coba akses langsung di browser: `https://opac.perpusnas.go.id/sru.aspx?operation=searchRetrieve&title=test&startRecord=1&maximumRecords=20&maxitem=20&xmlformat=marc21`
   - Jika juga error 403 di browser, berarti server memang membatasi akses

2. **Solusi yang sudah diterapkan:**
   - Sistem sudah menambahkan header User-Agent yang valid
   - Header Accept dan Referer sudah ditambahkan
   - Format query sudah disesuaikan untuk Perpusnas

3. **Alternatif solusi:**
   - Hubungi administrator Perpusnas untuk meminta akses API
   - Gunakan VPN atau proxy jika server membatasi berdasarkan IP
   - Coba akses dari jaringan yang berbeda

### Server tidak muncul di dropdown

1. Pastikan server sudah ditambahkan dengan `server_type = 4`
2. Refresh halaman MARC SRU
3. Cek di menu **Master File** → **Copy Cataloging Server Configuration** apakah server sudah terdaftar

### Tidak ada hasil pencarian

1. Pastikan koneksi internet aktif
2. Coba dengan kata kunci yang berbeda
3. Pastikan URL endpoint Perpusnas masih aktif
4. Cek apakah server merespons dengan mengakses URL langsung di browser

### Error saat menyimpan data

1. Pastikan Anda memiliki hak akses write untuk modul bibliography
2. Cek log error di sistem
3. Pastikan semua field yang diperlukan sudah terisi

## Catatan

- Layanan ini menggunakan protokol SRU (Search/Retrieve via URL) untuk mengakses katalog Perpusnas
- Data yang disalin akan otomatis di-index ke sistem SLiMS
- Pastikan koneksi internet stabil saat melakukan pencarian dan penyalinan data

