# Troubleshooting Error SMTP Authentication

## Error: "SMTP Error: Could not authenticate"

Error ini terjadi karena masalah autentikasi SMTP. Berikut langkah-langkah untuk memperbaikinya:

## Solusi Cepat

### 1. Pastikan Password Benar
Password `12345` kemungkinan salah. Pastikan:
- ✅ Password adalah password email yang benar
- ✅ Jika Gmail, gunakan **App Password** (bukan password biasa)
- ✅ Jika email institusi, hubungi IT untuk password yang benar

### 2. Cek Konfigurasi SMTP

Karena email Anda adalah `lib.ft@uhamka.ac.id`, kemungkinan bukan menggunakan Gmail SMTP. Coba konfigurasi berikut:

#### Opsi A: Jika UHAMKA menggunakan Gmail/Google Workspace
```php
'server' => 'smtp.gmail.com',
'server_port' => '587',
'SMTPSecure' => 'tls',
'auth_username' => 'lib.ft@uhamka.ac.id',
'auth_password' => 'APP_PASSWORD_DARI_GOOGLE', // App Password, bukan password biasa
```

#### Opsi B: Jika UHAMKA menggunakan SMTP sendiri
```php
'server' => 'smtp.uhamka.ac.id', // atau mail.uhamka.ac.id
'server_port' => '587', // atau 465
'SMTPSecure' => 'tls', // atau 'ssl'
'auth_username' => 'lib.ft@uhamka.ac.id',
'auth_password' => 'PASSWORD_EMAIL_ANDA',
```

### 3. Test dengan Konfigurasi Berbeda

Coba beberapa kombinasi:

#### Kombinasi 1: TLS Port 587
- Server: `smtp.gmail.com`
- Port: `587`
- Encryption: `tls`
- Username: `lib.ft@uhamka.ac.id`
- Password: Password yang benar

#### Kombinasi 2: SSL Port 465
- Server: `smtp.gmail.com`
- Port: `465`
- Encryption: `ssl`
- Username: `lib.ft@uhamka.ac.id`
- Password: Password yang benar

#### Kombinasi 3: SMTP UHAMKA
- Server: `smtp.uhamka.ac.id` (tanyakan ke IT)
- Port: `587` atau `465`
- Encryption: `tls` atau `ssl`
- Username: `lib.ft@uhamka.ac.id`
- Password: Password email Anda

## Cara Mengubah Konfigurasi

### Via Admin Panel (Disarankan):
1. Buka menu: **System > E-Mail Configuration**
2. Ubah konfigurasi sesuai salah satu kombinasi di atas
3. Klik **Save Settings**
4. Klik **Do Test** untuk test kirim email

### Via File Langsung:
Edit file: `config/mail.php`

## Cara Membuat App Password untuk Gmail

Jika email UHAMKA menggunakan Google Workspace:

1. Buka: https://myaccount.google.com/apppasswords
2. Login dengan akun `lib.ft@uhamka.ac.id`
3. Pilih "Mail" dan "Other (Custom name)"
4. Masukkan nama: "SLiMS"
5. Klik "Generate"
6. Copy password 16 karakter (tanpa spasi)
7. Gunakan password ini di konfigurasi

## Debug Mode

Untuk melihat error detail, aktifkan debug mode:

1. Buka: **System > E-Mail Configuration**
2. Set **Environment** ke **Development**
3. Save Settings
4. Coba kirim email lagi
5. Error detail akan muncul

## Checklist

Sebelum mencoba lagi, pastikan:
- [ ] Username adalah email lengkap (bukan nama)
- [ ] Password sudah benar
- [ ] Jika Gmail, menggunakan App Password
- [ ] SMTP server benar
- [ ] Port sesuai dengan encryption (SSL=465, TLS=587)
- [ ] Encryption sesuai (ssl atau tls)
- [ ] Firewall tidak memblokir koneksi SMTP

## Hubungi IT UHAMKA

Jika masih error, hubungi IT UHAMKA untuk mendapatkan:
- SMTP server address yang benar
- Port yang digunakan
- Encryption type (SSL/TLS)
- Username dan password yang benar
- Apakah perlu whitelist IP server

## Alternatif: Gunakan SMTP Lain

Jika email UHAMKA bermasalah, Anda bisa menggunakan:
- Gmail pribadi dengan App Password
- SMTP service lain (SendGrid, Mailgun, dll)

