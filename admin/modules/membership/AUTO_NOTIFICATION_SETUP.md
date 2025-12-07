# Setup Sistem Notifikasi Email Otomatis Berulang

## Fitur
Sistem ini akan:
- ✅ **Mengirim email otomatis** setiap hari tanpa perlu klik tombol
- ✅ **Email berulang** setiap hari jika anggota belum mengembalikan buku
- ✅ **Maksimal 1 email per hari** per anggota (untuk menghindari spam)
- ✅ **Tracking lengkap** di database untuk monitoring

## Langkah Setup

### 1. Buat Tabel Tracking (WAJIB - Hanya Sekali)

#### Opsi A: Via Browser (Paling Mudah)
1. Buka browser, akses:
   ```
   http://localhost/slims_uhamka/admin/modules/membership/setup_auto_notification.php
   ```
2. Klik tombol **"Create Notification Log Table"**
3. Selesai!

#### Opsi B: Via SQL Langsung
1. Buka phpMyAdmin atau database tool
2. Pilih database SLiMS
3. Jalankan query dari file: `create_notification_table.sql`
   Atau copy-paste query ini:
   ```sql
   CREATE TABLE IF NOT EXISTS `duedate_notification_log` (
     `id` int(11) NOT NULL AUTO_INCREMENT,
     `member_id` varchar(20) NOT NULL,
     `loan_id` int(11) DEFAULT NULL,
     `item_code` varchar(20) DEFAULT NULL,
     `notification_date` date NOT NULL,
     `notification_time` datetime NOT NULL,
     `status` enum('sent','failed','skipped') DEFAULT 'sent',
     `error_message` text DEFAULT NULL,
     PRIMARY KEY (`id`),
     KEY `member_id` (`member_id`),
     KEY `notification_date` (`notification_date`),
     KEY `loan_id` (`loan_id`)
   ) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
   ```

### 2. Setup Cron Job / Scheduled Task

#### Untuk Windows (Laragon):

1. **Buka Task Scheduler**
   - Tekan `Win + R`
   - Ketik `taskschd.msc`, tekan Enter

2. **Create Basic Task**
   - Klik "Create Basic Task"
   - Name: `Due Date Auto Notification`
   - Description: `Kirim email peringatan jatuh tempo otomatis setiap hari`

3. **Set Trigger**
   - Pilih "Daily"
   - Set waktu: **09:00:00** (9 pagi setiap hari)
   - Atau bisa set beberapa kali sehari (misalnya 9 pagi dan 6 sore)

4. **Set Action**
   - Pilih "Start a program"
   - **Program/script**: 
     ```
     C:\laragon\bin\php\php-8.2.0\php.exe
     ```
     *(Sesuaikan versi PHP, cek di `C:\laragon\bin\php\`)*
   
   - **Add arguments**:
     ```
     C:\laragon\www\slims_uhamka\admin\modules\membership\cron_duedate_notification.php
     ```
   
   - **Start in**:
     ```
     C:\laragon\www\slims_uhamka
     ```

5. **Klik Finish**

#### Untuk Linux/Mac:

1. Buka terminal, edit crontab:
   ```bash
   crontab -e
   ```

2. Tambahkan baris ini (setiap hari jam 9 pagi):
   ```bash
   0 9 * * * /usr/bin/php /path/to/slims_uhamka/admin/modules/membership/cron_duedate_notification.php
   ```

3. Simpan dan keluar

## Cara Kerja Sistem

### Siapa yang Akan Menerima Email?
- Anggota yang memiliki pinjaman yang **akan jatuh tempo dalam 0-3 hari**
- Anggota yang **sudah lewat jatuh tempo** (belum mengembalikan)
- **Hanya 1 email per hari** per anggota (jika sudah dikirim hari ini, tidak akan dikirim lagi)

### Kapan Email Dikirim?
- **Otomatis setiap hari** sesuai jadwal cron job (default: jam 9 pagi)
- **Berulang setiap hari** sampai buku dikembalikan
- Tidak perlu klik tombol apapun

### Contoh Skenario:
1. **Hari 1**: Buku akan jatuh tempo besok → Email dikirim
2. **Hari 2**: Buku sudah lewat jatuh tempo, belum dikembalikan → Email dikirim lagi
3. **Hari 3**: Masih belum dikembalikan → Email dikirim lagi
4. **Hari 4**: Buku sudah dikembalikan → Email TIDAK dikirim (karena sudah dikembalikan)

## Test Sistem

### Test Manual via Browser:
```
http://localhost/slims_uhamka/admin/modules/membership/cron_duedate_notification.php?cron=1
```

### Test Manual via Command Line (Windows):
```cmd
cd C:\laragon\www\slims_uhamka
C:\laragon\bin\php\php-8.2.0\php.exe admin\modules\membership\cron_duedate_notification.php
```

## Monitoring

### Cek Log File:
```
files/logs/duedate_notification_YYYY-MM-DD.log
```

### Cek Database Log:
```sql
SELECT * FROM duedate_notification_log 
WHERE notification_date = CURDATE() 
ORDER BY notification_time DESC;
```

### Cek Anggota yang Menerima Email Hari Ini:
```sql
SELECT DISTINCT member_id, notification_date, COUNT(*) as total_sent
FROM duedate_notification_log 
WHERE notification_date = CURDATE() 
AND status = 'sent'
GROUP BY member_id;
```

## Catatan Penting

1. ✅ **Pastikan konfigurasi email sudah benar** sebelum mengaktifkan cron
2. ✅ **Server harus menyala** saat jadwal cron berjalan
3. ✅ **Email dikirim maksimal 1x per hari** per anggota (untuk menghindari spam)
4. ✅ **Email akan terus dikirim** sampai buku dikembalikan
5. ✅ **Semua aktivitas dicatat** di tabel `duedate_notification_log`

## Troubleshooting

### Email tidak terkirim otomatis?
- Pastikan cron job sudah diaktifkan
- Cek log file di `files/logs/`
- Pastikan konfigurasi email benar
- Pastikan server menyala saat jadwal cron

### Email dikirim terlalu sering?
- Sistem sudah membatasi maksimal 1x per hari
- Cek tabel `duedate_notification_log` untuk melihat history

### Ingin mengubah jadwal pengiriman?
- Edit cron job di Task Scheduler (Windows) atau crontab (Linux)
- Bisa set beberapa kali sehari jika diperlukan

## Selesai!

Setelah setup selesai, sistem akan **otomatis mengirim email setiap hari** ke anggota yang akan jatuh tempo atau sudah lewat jatuh tempo, **tanpa perlu klik tombol apapun**!

