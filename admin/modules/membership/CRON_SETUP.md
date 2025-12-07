# Setup Cron Job untuk Notifikasi Jatuh Tempo Otomatis

## Deskripsi
File ini menjelaskan cara mengaktifkan pengiriman email peringatan jatuh tempo secara otomatis menggunakan cron job atau scheduled task.

## File yang Dibutuhkan
- `cron_duedate_notification.php` - File PHP utama untuk cron job
- `cron_duedate_notification.sh` - Shell script untuk Linux/Mac (opsional)

## Setup untuk Linux/Mac

### 1. Berikan Permission Executable (untuk shell script)
```bash
chmod +x admin/modules/membership/cron_duedate_notification.sh
```

### 2. Edit Crontab
```bash
crontab -e
```

### 3. Tambahkan Baris Cron Job

#### Contoh 1: Mengirim setiap hari jam 9 pagi
```
0 9 * * * /usr/bin/php /path/to/slims/admin/modules/membership/cron_duedate_notification.php
```

#### Contoh 2: Menggunakan shell script
```
0 9 * * * /path/to/slims/admin/modules/membership/cron_duedate_notification.sh
```

#### Contoh 3: Mengirim setiap hari jam 9 pagi dan 6 sore
```
0 9,18 * * * /usr/bin/php /path/to/slims/admin/modules/membership/cron_duedate_notification.php
```

#### Contoh 4: Mengirim setiap hari kerja (Senin-Jumat) jam 9 pagi
```
0 9 * * 1-5 /usr/bin/php /path/to/slims/admin/modules/membership/cron_duedate_notification.php
```

### Format Cron:
```
* * * * *
│ │ │ │ │
│ │ │ │ └─── Day of week (0-7, 0 atau 7 = Minggu)
│ │ │ └───── Month (1-12)
│ │ └─────── Day of month (1-31)
│ └───────── Hour (0-23)
└─────────── Minute (0-59)
```

## Setup untuk Windows

### Menggunakan Task Scheduler

1. Buka **Task Scheduler** (taskschd.msc)

2. Klik **Create Basic Task** di panel kanan

3. Isi informasi:
   - **Name**: Due Date Notification
   - **Description**: Send automatic due date notifications

4. **Trigger**: Pilih kapan task akan dijalankan
   - Daily, Weekly, atau Monthly
   - Set waktu (contoh: 9:00 AM)

5. **Action**: Pilih "Start a program"
   - **Program/script**: `C:\laragon\bin\php\php-8.x.x\php.exe` (sesuaikan path PHP Anda)
   - **Add arguments**: `C:\laragon\www\slims_uhamka\admin\modules\membership\cron_duedate_notification.php`
   - **Start in**: `C:\laragon\www\slims_uhamka`

6. Klik **Finish**

### Alternatif: Menggunakan Windows Batch File

Buat file `cron_duedate_notification.bat`:

```batch
@echo off
cd /d C:\laragon\www\slims_uhamka
C:\laragon\bin\php\php-8.x.x\php.exe admin\modules\membership\cron_duedate_notification.php
```

Kemudian schedule batch file ini di Task Scheduler.

## Testing

### Test Manual via Command Line

#### Linux/Mac:
```bash
php admin/modules/membership/cron_duedate_notification.php
```

#### Windows (Command Prompt):
```cmd
cd C:\laragon\www\slims_uhamka
C:\laragon\bin\php\php-8.x.x\php.exe admin\modules\membership\cron_duedate_notification.php
```

#### Windows (PowerShell):
```powershell
cd C:\laragon\www\slims_uhamka
& "C:\laragon\bin\php\php-8.x.x\php.exe" admin\modules\membership\cron_duedate_notification.php
```

### Test via Browser (untuk testing saja)
```
http://localhost/slims_uhamka/admin/modules/membership/cron_duedate_notification.php?cron=1
```

**Catatan**: Untuk keamanan, hapus parameter `?cron=1` setelah testing atau tambahkan autentikasi.

## Log File

Log akan disimpan di:
```
files/logs/duedate_notification_YYYY-MM-DD.log
```

Contoh: `files/logs/duedate_notification_2025-01-15.log`

## Troubleshooting

### 1. Cron Job Tidak Berjalan
- Periksa log cron: `grep CRON /var/log/syslog` (Linux)
- Periksa permission file PHP
- Pastikan path PHP benar
- Pastikan path file benar (gunakan absolute path)

### 2. Email Tidak Terkirim
- Periksa konfigurasi email di **System > E-Mail Configuration**
- Periksa log file di `files/logs/`
- Pastikan SMTP server dapat diakses

### 3. Permission Denied
```bash
chmod +x cron_duedate_notification.sh
chmod 644 cron_duedate_notification.php
```

### 4. Path PHP Tidak Ditemukan
Cari path PHP dengan:
```bash
which php
# atau
whereis php
```

### 5. Windows Task Scheduler Tidak Berjalan
- Pastikan Task Scheduler service running
- Periksa "Last Run Result" di Task Scheduler
- Pastikan user account memiliki permission untuk menjalankan task

## Rekomendasi Waktu

- **Pagi (9:00 AM)**: Memberikan peringatan awal hari
- **Sore (6:00 PM)**: Reminder untuk hari berikutnya
- **Hanya sekali sehari**: Cukup jam 9 pagi

## Keamanan

1. Jangan expose file cron ke public (jika menggunakan `?cron=1`, tambahkan autentikasi)
2. Pastikan log file tidak dapat diakses dari web
3. Gunakan absolute path untuk menghindari masalah path
4. Pastikan file PHP memiliki permission yang tepat

## Monitoring

Periksa log file secara berkala untuk memastikan cron job berjalan dengan baik:
```bash
tail -f files/logs/duedate_notification_$(date +%Y-%m-%d).log
```

