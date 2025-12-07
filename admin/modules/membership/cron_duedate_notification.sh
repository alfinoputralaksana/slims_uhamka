#!/bin/bash
#
# Shell script untuk menjalankan cron job notifikasi jatuh tempo
# 
# Pastikan file ini memiliki permission executable:
# chmod +x cron_duedate_notification.sh
#
# Untuk cron job, tambahkan ke crontab:
# 0 9 * * * /path/to/slims/admin/modules/membership/cron_duedate_notification.sh

# Dapatkan direktori script
SCRIPT_DIR="$( cd "$( dirname "${BASH_SOURCE[0]}" )" && pwd )"

# Path ke PHP (sesuaikan dengan instalasi Anda)
PHP_BIN="/usr/bin/php"
# Jika menggunakan XAMPP/Laragon, gunakan:
# PHP_BIN="/Applications/XAMPP/xamppfiles/bin/php"  # Mac
# PHP_BIN="C:/laragon/bin/php/php-8.x.x/php.exe"   # Windows (dalam Git Bash)

# Path ke file PHP cron job
CRON_FILE="$SCRIPT_DIR/cron_duedate_notification.php"

# Jalankan PHP script
$PHP_BIN "$CRON_FILE"

# Exit dengan status code dari PHP
exit $?

