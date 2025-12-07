# Cara Mengaktifkan Pengiriman Email Peringatan Jatuh Tempo Otomatis

## Langkah Cepat

### Untuk Windows (Laragon/XAMPP):

1. **Buka Task Scheduler**
   - Tekan `Win + R`, ketik `taskschd.msc`, tekan Enter

2. **Create Basic Task**
   - Klik "Create Basic Task" di panel kanan
   - Nama: "Due Date Notification"
   - Description: "Kirim email peringatan jatuh tempo otomatis"

3. **Set Trigger (Kapan dijalankan)**
   - Pilih "Daily"
   - Set waktu: **09:00:00** (9 pagi setiap hari)

4. **Set Action (Apa yang dijalankan)**
   - Pilih "Start a program"
   - **Program/script**: 
     ```
     C:\laragon\bin\php\php-8.2.0\php.exe
     ```
     *(Sesuaikan dengan versi PHP Anda, cek di `C:\laragon\bin\php\`)*
   
   - **Add arguments**:
     ```
     C:\laragon\www\slims_uhamka\admin\modules\membership\cron_duedate_notification.php
     ```
     *(Sesuaikan dengan path instalasi SLiMS Anda)*
   
   - **Start in**:
     ```
     C:\laragon\www\slims_uhamka
     ```

5. **Klik Finish**

### Untuk Linux/Mac:

1. **Buka terminal dan edit crontab**:
   ```bash
   crontab -e
   ```

2. **Tambahkan baris ini** (untuk menjalankan setiap hari jam 9 pagi):
   ```bash
   0 9 * * * /usr/bin/php /path/to/slims_uhamka/admin/modules/membership/cron_duedate_notification.php
   ```
   
   **Ganti `/path/to/slims_uhamka` dengan path instalasi SLiMS Anda**

3. **Simpan dan keluar** (di nano: `Ctrl+X`, lalu `Y`, lalu `Enter`)

## Testing

### Test Manual (Windows):
Buka Command Prompt atau PowerShell, lalu jalankan:
```cmd
cd C:\laragon\www\slims_uhamka
C:\laragon\bin\php\php-8.2.0\php.exe admin\modules\membership\cron_duedate_notification.php
```

### Test Manual (Linux/Mac):
```bash
cd /path/to/slims_uhamka
php admin/modules/membership/cron_duedate_notification.php
```

### Test via Browser (untuk testing):
Buka browser dan akses:
```
http://localhost/slims_uhamka/admin/modules/membership/cron_duedate_notification.php?cron=1
```

## Cek Hasil

1. **Cek Log File**:
   - Buka folder: `files/logs/`
   - Cari file: `duedate_notification_YYYY-MM-DD.log`
   - Contoh: `duedate_notification_2025-01-15.log`

2. **Cek Email Anggota**:
   - Pastikan anggota yang akan jatuh tempo menerima email

3. **Cek System Log** (di SLiMS):
   - Buka menu **System > System Log**
   - Cari log dengan kategori "Due Date Notification"

## Troubleshooting

### Email tidak terkirim:
1. Pastikan konfigurasi email sudah benar di **System > E-Mail Configuration**
2. Test kirim email manual dari menu **Due Date Warning**
3. Cek log file untuk detail error

### Cron job tidak berjalan:
1. **Windows**: 
   - Buka Task Scheduler
   - Cek "Last Run Result" pada task yang dibuat
   - Pastikan path PHP dan file benar

2. **Linux/Mac**:
   - Cek log cron: `grep CRON /var/log/syslog`
   - Pastikan path PHP benar: `which php`
   - Pastikan file memiliki permission yang tepat

### Path tidak ditemukan:
- Gunakan **absolute path** (full path) bukan relative path
- Contoh Windows: `C:\laragon\www\slims_uhamka\...`
- Contoh Linux: `/var/www/slims_uhamka/...`

## Catatan Penting

- ✅ Cron job akan mengirim email ke **semua anggota** yang memiliki pinjaman akan jatuh tempo dalam **0-3 hari**
- ✅ Pastikan konfigurasi email sudah benar sebelum mengaktifkan cron job
- ✅ Log file akan dibuat setiap hari di folder `files/logs/`
- ✅ Untuk keamanan, hapus parameter `?cron=1` setelah testing atau tambahkan autentikasi

## Dokumentasi Lengkap

Untuk dokumentasi lebih detail, lihat file:
- `CRON_SETUP.md` - Panduan lengkap setup cron job

