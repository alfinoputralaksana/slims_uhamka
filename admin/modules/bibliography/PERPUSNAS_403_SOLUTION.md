# Solusi Error 403 Forbidden Perpusnas

## Situasi Saat Ini

✅ **Test manual di browser berhasil** - URL dapat diakses dan mengembalikan XML yang valid
❌ **Request dari SLiMS masih error 403** - Server menolak akses dari server-side

## Analisis Masalah

Server Perpusnas kemungkinan menggunakan **bot detection** atau **IP-based filtering** yang membedakan:
- ✅ Request dari browser (client-side) - **DIIZINKAN**
- ❌ Request dari server PHP (server-side) - **DIBLOKIR**

## Solusi yang Sudah Diterapkan

1. ✅ Format query sudah benar sesuai dokumentasi
2. ✅ Header HTTP sudah lengkap seperti browser
3. ✅ User-Agent sudah diset seperti browser Chrome
4. ✅ Cookie support sudah ditambahkan
5. ✅ Delay kecil untuk simulasi behavior browser

## Solusi Alternatif

### Opsi 1: Hubungi Administrator Perpusnas (Direkomendasikan)

Karena test manual berhasil, format query sudah benar. Masalahnya adalah server membatasi akses server-side.

**Langkah:**
1. Hubungi administrator Perpusnas
2. Minta akses API untuk sistem SLiMS
3. Berikan informasi:
   - IP server Anda: `<?php echo $_SERVER['SERVER_ADDR']; ?>`
   - Nama institusi
   - Tujuan penggunaan (copy cataloging)
4. Minta whitelist IP jika diperlukan

**Kontak Perpusnas:**
- Website: https://perpusnas.go.id
- OPAC: https://opac.perpusnas.go.id

### Opsi 2: Gunakan Proxy Server

Jika memungkinkan, gunakan proxy server yang diizinkan oleh Perpusnas:

```php
curl_setopt($ch, CURLOPT_PROXY, 'proxy.example.com:8080');
curl_setopt($ch, CURLOPT_PROXYUSERPWD, 'user:pass');
```

### Opsi 3: Client-Side Fetch (JavaScript)

Gunakan JavaScript di browser untuk fetch data, lalu kirim ke server:

```javascript
// Di halaman MARC SRU
fetch('https://opac.perpusnas.go.id/sru.aspx?operation=searchretrieve&title=accounting&xmlformat=marc21')
  .then(response => response.text())
  .then(xml => {
    // Kirim XML ke server untuk diproses
    // ...
  });
```

**Catatan:** Solusi ini memerlukan modifikasi lebih lanjut pada kode.

### Opsi 4: Import Manual via File

1. Akses URL Perpusnas di browser
2. Save XML response sebagai file
3. Import file tersebut melalui menu **MARC Import**

### Opsi 5: Gunakan Server MARC SRU Lain

Gunakan server MARC SRU lain yang tidak membatasi akses:
- Library of Congress
- Server MARC SRU lainnya yang tersedia

## Verifikasi Masalah

Untuk memastikan masalahnya adalah IP/server-side blocking:

1. **Test dari server yang sama:**
   ```bash
   curl -H "User-Agent: Mozilla/5.0" "https://opac.perpusnas.go.id/sru.aspx?operation=searchretrieve&title=test&xmlformat=marc21"
   ```

2. **Jika curl juga error 403:**
   - Konfirmasi bahwa server memang membatasi akses server-side
   - Perlu whitelist IP dari administrator Perpusnas

3. **Jika curl berhasil:**
   - Masalahnya di kode PHP
   - Perlu perbaikan lebih lanjut

## Rekomendasi

**Solusi terbaik:** Hubungi administrator Perpusnas untuk meminta akses API resmi. Ini adalah solusi jangka panjang yang paling stabil.

**Solusi sementara:** Gunakan import manual via file atau gunakan server MARC SRU alternatif.

## Update Terakhir

- Format query sudah diperbaiki sesuai dokumentasi
- Header HTTP sudah lengkap
- Cookie support sudah ditambahkan
- Masalah utama: Server membatasi akses server-side

