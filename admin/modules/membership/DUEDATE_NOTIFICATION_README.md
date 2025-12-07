# Fitur Peringatan Jatuh Tempo Pengembalian Buku

## Deskripsi
Fitur ini memungkinkan sistem untuk mengirim peringatan jatuh tempo pengembalian buku secara otomatis melalui **Email** kepada anggota perpustakaan.

## Fitur yang Tersedia

### 1. Notifikasi Per Anggota
- Mengirim notifikasi email ke anggota tertentu
- Dapat diakses dari menu "Due Date Warning" di Reporting
- Klik tombol "Send Notification e-mail" pada anggota yang akan jatuh tempo

### 2. Notifikasi Massal
- Mengirim notifikasi ke semua anggota yang memiliki pinjaman akan jatuh tempo (0-3 hari)
- Dapat diakses dari menu "Due Date Warning"
- Klik tombol "Send Email Notifications to All Members"

## File yang Dibuat

1. **admin/modules/membership/duedate_notification.php** - Mengirim notifikasi per anggota
2. **admin/modules/membership/send_duedate_notifications.php** - Mengirim notifikasi massal
3. **admin/modules/membership/cron_duedate_notification.php** - Cron job untuk notifikasi otomatis
4. **admin/modules/reporting/customs/due_date_warning.php** - Diupdate dengan tombol notifikasi email

## Konfigurasi

### Email
Email sudah dikonfigurasi melalui menu **System > E-Mail Configuration**

## Cara Menggunakan

### Mengirim Notifikasi Per Anggota:
1. Buka menu **Reporting > Due Date Warning**
2. Cari anggota yang akan jatuh tempo
3. Klik tombol **"Send Notification e-mail"** pada anggota tersebut
4. Sistem akan mengirim notifikasi email

### Mengirim Notifikasi Massal:
1. Buka menu **Reporting > Due Date Warning**
2. Klik tombol **"Send Email Notifications to All Members"**
3. Sistem akan mengirim notifikasi ke semua anggota yang memiliki pinjaman akan jatuh tempo dalam 0-3 hari

## Format Notifikasi

### Email
- Menggunakan template HTML yang sudah ada
- Menampilkan daftar buku yang akan jatuh tempo
- Menampilkan tanggal pinjam, tanggal jatuh tempo, dan hari tersisa

## Catatan Penting

1. **Email**: Pastikan email anggota sudah terisi dengan benar di database (field `member_email`)
2. **Jatuh Tempo**: Notifikasi hanya dikirim untuk pinjaman yang akan jatuh tempo dalam **0-3 hari**
3. **Konfigurasi Email**: Harus dikonfigurasi terlebih dahulu sebelum menggunakan fitur notifikasi

## Logging

Semua aktivitas pengiriman notifikasi akan dicatat di log sistem:
- Email sent: Logged dengan kategori "Due Date Notification"
- Auto notifications: Logged dengan kategori "Auto Email Sent"

## Troubleshooting

### Email tidak terkirim:
- Periksa konfigurasi email di **System > E-Mail Configuration**
- Pastikan SMTP server, username, dan password sudah benar
- Periksa log sistem untuk detail error
- Pastikan email anggota sudah terisi di database

### Notifikasi tidak muncul:
- Pastikan ada pinjaman yang akan jatuh tempo dalam 0-3 hari
- Periksa status pinjaman (harus `is_lent=1` dan `is_return=0`)
- Periksa tanggal jatuh tempo di database

