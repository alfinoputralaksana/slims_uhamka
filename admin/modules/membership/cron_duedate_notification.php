<?php
/**
 * Cron Job untuk Mengirim Notifikasi Jatuh Tempo Otomatis
 * 
 * File ini dapat dijalankan via cron job atau scheduled task
 * untuk mengirim notifikasi email secara otomatis
 * 
 * Cara menjalankan:
 * - Via cron: 0 9 * * * /usr/bin/php /path/to/slims/admin/modules/membership/cron_duedate_notification.php
 * - Via Windows Task Scheduler: php.exe C:\path\to\slims\admin\modules\membership\cron_duedate_notification.php
 */

// Set time limit untuk proses yang lama
set_time_limit(0);

// Set memory limit
ini_set('memory_limit', '256M');

// Set untuk CLI mode
if (php_sapi_name() !== 'cli' && !isset($_GET['cron'])) {
    die('This script can only be run from command line or with ?cron parameter');
}

// key to authenticate
define('INDEX_AUTH', '1');

// main system configuration
require '../../../sysconfig.inc.php';

use SLiMS\{DB, Mail};

// Log file path
$logDir = SB . 'files' . DS . 'logs';
if (!is_dir($logDir)) {
    @mkdir($logDir, 0755, true);
}
$logFile = $logDir . DS . 'duedate_notification_' . date('Y-m-d') . '.log';

// Function to write log
function writeCronLog($message, $logFile) {
    $timestamp = date('Y-m-d H:i:s');
    $logMessage = "[{$timestamp}] {$message}\n";
    file_put_contents($logFile, $logMessage, FILE_APPEND);
    echo $logMessage;
}

// Start logging
writeCronLog("=== Due Date Notification Cron Job Started ===", $logFile);

// Check email configuration
if (is_null(config('mail'))) {
    writeCronLog("ERROR: E-Mail configuration is not ready!", $logFile);
    exit(1);
}

// Create notification log table if not exists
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
} catch (Exception $e) {
    // Table might already exist, ignore error
}

// Get all members with due date loans (akan jatuh tempo atau sudah lewat jatuh tempo)
// Mengirim email setiap hari jika belum dikembalikan
$query = <<<SQL
    SELECT DISTINCT m.member_id, m.member_name, m.member_email
    FROM member AS m
    INNER JOIN loan AS l ON m.member_id = l.member_id
    WHERE l.is_lent = 1 
        AND l.is_return = 0 
        AND TO_DAYS(l.due_date) <= TO_DAYS(DATE(NOW())) + 3
        AND m.member_email IS NOT NULL 
        AND m.member_email != ''
        AND NOT EXISTS (
            SELECT 1 FROM duedate_notification_log dnl 
            WHERE dnl.member_id = m.member_id 
            AND dnl.notification_date = CURDATE()
            AND dnl.status = 'sent'
        )
    ORDER BY m.member_id
SQL;

try {
    $membersQuery = DB::getInstance()->query($query);
    $members = $membersQuery->fetchAll(PDO::FETCH_OBJ);
} catch (Exception $e) {
    writeCronLog("ERROR: Failed to query database - " . $e->getMessage(), $logFile);
    exit(1);
}

if (empty($members)) {
    writeCronLog("INFO: No members with due date loans found", $logFile);
    exit(0);
}

$totalMembers = count($members);
$emailSuccess = 0;
$emailFailed = 0;
$skipped = 0;

writeCronLog("INFO: Found {$totalMembers} members with due date loans", $logFile);

foreach ($members as $member) {
    writeCronLog("Processing member: {$member->member_name} ({$member->member_id})", $logFile);
    
    // Get loan data for this member (akan jatuh tempo atau sudah lewat jatuh tempo)
    $loanStatement = DB::getInstance()->prepare(<<<SQL
        SELECT l.loan_id, l.item_code, b.title, b.image, l.loan_date,
            l.due_date, (TO_DAYS(due_date)-TO_DAYS(DATE(NOW()))) AS 'overdue_days'
            FROM loan AS l
                LEFT JOIN item AS i ON l.item_code=i.item_code
                LEFT JOIN biblio AS b ON i.biblio_id=b.biblio_id
            WHERE l.is_lent=1 
                AND l.is_return=0 
                AND TO_DAYS(l.due_date) <= TO_DAYS(DATE(NOW())) + 3
                AND l.member_id = ?
    SQL);
    $loanStatement->execute([$member->member_id]);
    
    $loanData = [];
    while ($loanResult = $loanStatement->fetchObject()) {
        $loanData[] = $loanResult;
    }
    
    if (empty($loanData)) {
        writeCronLog("WARNING: No loan data found for member {$member->member_id}", $logFile);
        continue;
    }
    
    // Send Email
    if (!empty($member->member_email)) {
        try {
            // Check if already sent today (double check)
            $checkSent = DB::getInstance()->prepare("SELECT id FROM duedate_notification_log WHERE member_id = ? AND notification_date = CURDATE() AND status = 'sent'");
            $checkSent->execute([$member->member_id]);
            if ($checkSent->rowCount() > 0) {
                $skipped++;
                writeCronLog("SKIPPED: Email already sent today for member {$member->member_id}", $logFile);
                continue;
            }
            
            include SB . 'admin/admin_template/duedateMail.php';
            $duedateTemplate = new duedateMail($member);
            $duedateTemplate->setMinify(true);
            $duedateTemplate->setCirculationData($loanData);
            
            Mail::to($member->member_email, $member->member_name)
                    ->subject(str_replace(['{member_name}', '{member_email}'], [$member->member_name, $member->member_email], __('Due Date Warning for Member {member_name} ({member_email})')))
                    ->loadTemplate($duedateTemplate)
                    ->send();
            
            $emailSuccess++;
            writeCronLog("SUCCESS: Email sent to {$member->member_email} ({$member->member_name})", $logFile);
            
            // Log to notification table
            foreach ($loanData as $loan) {
                $logStmt = DB::getInstance()->prepare("INSERT INTO duedate_notification_log (member_id, loan_id, item_code, notification_date, notification_time, status) VALUES (?, ?, ?, CURDATE(), NOW(), 'sent')");
                $logStmt->execute([$member->member_id, $loan->loan_id ?? null, $loan->item_code]);
            }
            
            // Write to system log
            if (function_exists('writeLog')) {
                writeLog('system', 0, 'membership', 
                    'Automatic due date notification email sent to ' . $member->member_email . ' (Member: ' . $member->member_name . ')', 
                    'Due Date Notification', 'Auto Email Sent');
            }
        } catch (Exception $exception) {
            $emailFailed++;
            $errorMsg = Mail::getInstance()->ErrorInfo ?? $exception->getMessage();
            writeCronLog("ERROR: Email failed for {$member->member_email} - " . $errorMsg, $logFile);
            
            // Log failed attempt
            foreach ($loanData as $loan) {
                $logStmt = DB::getInstance()->prepare("INSERT INTO duedate_notification_log (member_id, loan_id, item_code, notification_date, notification_time, status, error_message) VALUES (?, ?, ?, CURDATE(), NOW(), 'failed', ?)");
                $logStmt->execute([$member->member_id, $loan->loan_id ?? null, $loan->item_code, $errorMsg]);
            }
        }
    } else {
        $skipped++;
        writeCronLog("SKIPPED: No email address for member {$member->member_id}", $logFile);
    }
}

// Summary
writeCronLog("=== Summary ===", $logFile);
writeCronLog("Total Members: {$totalMembers}", $logFile);
writeCronLog("Email Success: {$emailSuccess}", $logFile);
writeCronLog("Email Failed: {$emailFailed}", $logFile);
writeCronLog("Skipped: {$skipped}", $logFile);
writeCronLog("=== Due Date Notification Cron Job Completed ===", $logFile);

exit(0);

