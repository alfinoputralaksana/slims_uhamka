<?php
/**
 * Setup Auto Notification System
 * 
 * File ini untuk membuat tabel tracking email notification
 * Jalankan file ini sekali saja untuk setup sistem
 */

// key to authenticate
define('INDEX_AUTH', '1');

// main system configuration
require '../../../sysconfig.inc.php';
// IP based access limitation
require LIB.'ip_based_access.inc.php';
do_checkIP('smc');
do_checkIP('smc-membership');
require SB.'admin/default/session.inc.php';
require SB.'admin/default/session_check.inc.php';

// privileges checking
$can_read = utility::havePrivilege('membership', 'r');
$can_write = utility::havePrivilege('membership', 'w');
if (!$can_read || !$can_write) { 
    die('<div class="alert alert-danger">'.__('You don\'t have enough privileges to access this area!').'</div>'); 
}

use SLiMS\DB;

$success = false;
$error = '';

if (isset($_POST['setup'])) {
    try {
        $createTableQuery = <<<SQL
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
        ) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci
SQL;
        DB::getInstance()->exec($createTableQuery);
        $success = true;
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

// Check if table exists
$tableExists = false;
try {
    $checkTable = DB::getInstance()->query("SHOW TABLES LIKE 'duedate_notification_log'");
    $tableExists = $checkTable->rowCount() > 0;
} catch (Exception $e) {
    // Ignore
}

?>
<div class="menuBox">
    <div class="menuBoxInner memberIcon">
        <div class="per_title">
            <h2><?php echo __('Setup Auto Email Notification'); ?></h2>
        </div>
        <div class="infoBox">
            <?php echo __('Setup tabel untuk tracking email notification otomatis'); ?>
        </div>
    </div>
</div>

<?php if ($success): ?>
    <div class="alert alert-success">
        <strong><?php echo __('Success!'); ?></strong> <?php echo __('Notification log table has been created successfully.'); ?>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-danger">
        <strong><?php echo __('Error!'); ?></strong> <?php echo htmlspecialchars($error); ?>
    </div>
<?php endif; ?>

<?php if ($tableExists): ?>
    <div class="alert alert-info">
        <strong><?php echo __('Table already exists.'); ?></strong> <?php echo __('Notification log table is ready.'); ?>
    </div>
<?php else: ?>
    <div class="alert alert-warning">
        <strong><?php echo __('Table not found.'); ?></strong> <?php echo __('Please create the notification log table.'); ?>
    </div>
<?php endif; ?>

<div class="infoBox">
    <h3><?php echo __('Apa yang dilakukan sistem ini?'); ?></h3>
    <ul>
        <li><?php echo __('Mengirim email otomatis setiap hari ke anggota yang akan jatuh tempo atau sudah lewat jatuh tempo'); ?></li>
        <li><?php echo __('Email akan terus dikirim setiap hari sampai buku dikembalikan'); ?></li>
        <li><?php echo __('Maksimal 1 email per hari per anggota (untuk menghindari spam)'); ?></li>
        <li><?php echo __('Mencatat semua aktivitas pengiriman email di tabel log'); ?></li>
    </ul>
    
    <h3><?php echo __('Cara Mengaktifkan:'); ?></h3>
    <ol>
        <li><?php echo __('Klik tombol "Create Table" di bawah untuk membuat tabel tracking'); ?></li>
        <li><?php echo __('Setup cron job atau scheduled task (lihat file ACTIVATE_CRON.md)'); ?></li>
        <li><?php echo __('Sistem akan otomatis mengirim email setiap hari'); ?></li>
    </ol>
</div>

<?php if (!$tableExists): ?>
<form method="post" action="<?php echo $_SERVER['PHP_SELF']; ?>">
    <div class="infoBox">
        <button type="submit" name="setup" value="1" class="btn btn-primary">
            <i class="fa fa-database"></i> <?php echo __('Create Notification Log Table'); ?>
        </button>
    </div>
</form>
<?php endif; ?>

<div class="infoBox mt-3">
    <h3><?php echo __('Cara Setup Cron Job (Windows):'); ?></h3>
    <ol>
        <li><?php echo __('Buka Task Scheduler (Win+R, ketik: taskschd.msc)'); ?></li>
        <li><?php echo __('Create Basic Task'); ?></li>
        <li><?php echo __('Set Trigger: Daily, jam 9:00'); ?></li>
        <li><?php echo __('Set Action: Start a program'); ?></li>
        <li><?php echo __('Program: C:\\laragon\\bin\\php\\php-8.x.x\\php.exe'); ?></li>
        <li><?php echo __('Arguments: C:\\laragon\\www\\slims_uhamka\\admin\\modules\\membership\\cron_duedate_notification.php'); ?></li>
        <li><?php echo __('Start in: C:\\laragon\\www\\slims_uhamka'); ?></li>
    </ol>
    
    <p><strong><?php echo __('Setelah setup, email akan dikirim otomatis setiap hari jam 9 pagi!'); ?></strong></p>
</div>

