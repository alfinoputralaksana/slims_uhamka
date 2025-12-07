# Panduan Konfigurasi Email untuk Notifikasi Jatuh Tempo

## Error yang Terjadi
**"SMTP Error: Could not authenticate"** - Error ini terjadi karena:
1. Username/password SMTP salah
2. Menggunakan password biasa untuk Gmail (harus App Password)
3. SMTP server atau port salah

## Cara Memperbaiki

### Opsi 1: Menggunakan Gmail

Jika menggunakan Gmail (`@gmail.com`), Anda **HARUS** menggunakan **App Password**, bukan password biasa.

#### Langkah-langkah:

1. **Aktifkan 2-Step Verification** di akun Google Anda
   - Buka: https://myaccount.google.com/security
   - Aktifkan "2-Step Verification"

2. **Buat App Password**
   - Buka: https://myaccount.google.com/apppasswords
   - Pilih "Mail" dan "Other (Custom name)"
   - Masukkan nama: "SLiMS Library"
   - Klik "Generate"
   - **Copy password yang dihasilkan** (16 karakter tanpa spasi)

3. **Update Konfigurasi Email di SLiMS**
   - Buka menu: **System > E-Mail Configuration**
   - Isi dengan:
     - **SMTP Server**: `smtp.gmail.com`
     - **SMTP Port**: `465`
     - **SMTP Encryption**: `ssl`
     - **Authentication Username**: `email-anda@gmail.com` (email lengkap)
     - **Authentication Password**: `xxxx xxxx xxxx xxxx` (App Password yang sudah dibuat, tanpa spasi)
     - **Email Sender Address**: `email-anda@gmail.com`
     - **Email Sender Label**: `Perpustakaan FTII`
   - Klik **Save Settings**

### Opsi 2: Menggunakan Email UHAMKA (lib.ft@uhamka.ac.id)

Jika menggunakan email institusi UHAMKA, konfigurasinya berbeda:

1. **Hubungi IT UHAMKA** untuk mendapatkan:
   - SMTP Server address (biasanya: `smtp.uhamka.ac.id` atau `mail.uhamka.ac.id`)
   - SMTP Port (biasanya: `587` untuk TLS atau `465` untuk SSL)
   - Username (biasanya email lengkap)
   - Password (password email Anda)

2. **Update Konfigurasi Email di SLiMS**
   - Buka menu: **System > E-Mail Configuration**
   - Isi dengan informasi dari IT UHAMKA
   - Klik **Save Settings**

### Opsi 3: Menggunakan SMTP Lain (Outlook, Yahoo, dll)

#### Outlook/Hotmail:
- **SMTP Server**: `smtp-mail.outlook.com`
- **SMTP Port**: `587`
- **SMTP Encryption**: `tls`
- **Username**: Email lengkap Anda
- **Password**: Password email Anda

#### Yahoo:
- **SMTP Server**: `smtp.mail.yahoo.com`
- **SMTP Port**: `587` atau `465`
- **SMTP Encryption**: `tls` atau `ssl`
- **Username**: Email lengkap Anda
- **Password**: App Password (sama seperti Gmail)

## Test Konfigurasi

Setelah mengkonfigurasi email:

1. Di halaman **E-Mail Configuration**, klik tombol **"Do Test"**
2. Isi:
   - **Receiver Name**: Nama Anda
   - **Receiver Address**: Email Anda
3. Klik **"Send Mail"**
4. Jika berhasil, Anda akan menerima email test

## Troubleshooting

### Masih Error "Could not authenticate"?

1. **Pastikan username adalah email lengkap** (bukan nama)
   - ✅ Benar: `lib.ft@uhamka.ac.id`
   - ❌ Salah: `Lutfan Zulwaqar`

2. **Untuk Gmail, pastikan menggunakan App Password**
   - Bukan password biasa
   - Harus 16 karakter tanpa spasi

3. **Cek SMTP Server dan Port**
   - Gmail: `smtp.gmail.com:465` (SSL) atau `smtp.gmail.com:587` (TLS)
   - Pastikan port sesuai dengan encryption (SSL=465, TLS=587)

4. **Cek Firewall/Antivirus**
   - Beberapa firewall memblokir koneksi SMTP
   - Coba nonaktifkan sementara untuk test

5. **Aktifkan "Less Secure Apps" (jika masih menggunakan password biasa)**
   - **CATATAN**: Gmail sudah tidak mendukung ini, harus pakai App Password

## File Konfigurasi

File konfigurasi email ada di:
```
config/mail.php
```

Anda juga bisa edit langsung file ini, tapi lebih aman melalui admin panel.

## Catatan Penting

- **Jangan** share password email Anda
- **Jangan** commit file `config/mail.php` ke repository public
- **Gunakan** App Password untuk Gmail (lebih aman)
- **Test** konfigurasi sebelum digunakan untuk notifikasi

