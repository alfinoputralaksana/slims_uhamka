<?php
/**
 * Due Date Notification (Email)
 * 
 * @author Auto Generated
 * @desc Mengirim notifikasi jatuh tempo via email
 */

use SLiMS\{DB, Mail, Plugins};

// key to authenticate
define('INDEX_AUTH', '1');

require '../../../sysconfig.inc.php';
// IP based access limitation
require LIB.'ip_based_access.inc.php';
do_checkIP('smc');
do_checkIP('smc-membership');
require SB.'admin/default/session.inc.php';
require SB.'admin/default/session_check.inc.php';

// privileges checking
$can_read = utility::havePrivilege('membership', 'r');
if (!$can_read) { 
    die('<div class="alert alert-danger">'.__('You don\'t have enough privileges to access this area!').'</div>'); 
}

// Check if member ID is provided
if (!isset($_POST['memberID']) || empty($_POST['memberID'])) {
    die('<div class="alert alert-danger">'.__('Member ID is required').'</div>');
}

$memberID = $dbs->escape_string(trim($_POST['memberID']));

// Get member data
$memberStatement = DB::getInstance()->prepare('SELECT member_name, member_email, member_mail_address, member_id FROM member WHERE member_id=?');
$memberStatement->execute([$memberID]);
$memberData = $memberStatement->fetchObject();

if (!$memberData) {
    die('<div class="alert alert-danger">'.__('Member not found').'</div>');
}

// Get loan data that will be due soon (0-3 days)
$loanStatement = DB::getInstance()->prepare(<<<SQL
    SELECT l.item_code, b.title, b.image, l.loan_date,
        l.due_date, (TO_DAYS(due_date)-TO_DAYS(DATE(NOW()))) AS 'overdue_days'
        FROM loan AS l
            LEFT JOIN item AS i ON l.item_code=i.item_code
            LEFT JOIN biblio AS b ON i.biblio_id=b.biblio_id
        WHERE (l.is_lent=1 AND l.is_return=0 AND ( (TO_DAYS(due_date)-TO_DAYS(?)) BETWEEN 0 AND 3) AND l.member_id= ?)
SQL);
$loanStatement->execute([date('Y-m-d'), $memberID]);

$loanData = [];
while ($loanResult = $loanStatement->fetchObject()) {
    $loanData[] = $loanResult;
}

if (empty($loanData)) {
    die('<div class="alert alert-warning">'.__('No due date loans found for this member').'</div>');
}

// Execute registered hook
try {
    Plugins::getInstance()->execute(Plugins::DUEDATE_NOTICE_INIT, ['member' => $memberData]);
} catch (Exception $e) {
    // Ignore plugin errors
}

$results = [];

// Check email configuration
if (is_null(config('mail'))) {
    die('<div class="alert alert-warning">'.__('E-Mail configuration is not ready!').'</div>');
}

// Send Email Notification
if (!empty($memberData->member_email)) {
    try {
        // Check if template file exists
        $templateFile = SB . 'admin/admin_template/duedateMail.php';
        if (!file_exists($templateFile)) {
            throw new Exception(__('Email template file not found'));
        }
        
        // Template
        include $templateFile;
        
        if (!class_exists('duedateMail')) {
            throw new Exception(__('Email template class not found'));
        }
        
        $duedateTemplate = new duedateMail($memberData);
        $duedateTemplate->setMinify(true);
        $duedateTemplate->setCirculationData($loanData);
        
        // Send email to member
        Mail::to($memberData->member_email, $memberData->member_name)
                ->subject(str_replace(['{member_name}', '{member_email}'], [$memberData->member_name, $memberData->member_email], __('Due Date Warning for Member {member_name} ({member_email})')))
                ->loadTemplate($duedateTemplate)
                ->send();
        
        $results['email'] = [
            'status' => 'success',
            'message' => __('Due date notification E-Mail have been sent to ') . $memberData->member_email
        ];
        
        // Write log
        if (function_exists('writeLog')) {
            writeLog('staff', $_SESSION['uid'], 'membership', 
                $_SESSION['realname'] . ' sent due date notification email to ' . $memberData->member_email . ' (Member: ' . $memberData->member_name . ')', 
                'Due Date Notification', 'Email Sent');
        }
    } catch (Exception $exception) {
        $errorMsg = Mail::getInstance()->ErrorInfo ?? $exception->getMessage();
        $results['email'] = [
            'status' => 'error',
            'message' => __('Message could not be sent. Mailer Error: ') . $errorMsg
        ];
    }
} else {
    $results['email'] = [
        'status' => 'skipped',
        'message' => __('Email not configured or member email is empty')
    ];
}

// Display results
echo '<div class="alert alert-info"><strong>'.__('Notification Results').'</strong></div>';

// Email result
if ($results['email']['status'] == 'success') {
    echo '<div class="alert alert-success"><i class="fa fa-envelope"></i> <strong>Email:</strong> ' . $results['email']['message'] . '</div>';
} elseif ($results['email']['status'] == 'error') {
    echo '<div class="alert alert-danger"><i class="fa fa-envelope"></i> <strong>Email:</strong> ' . $results['email']['message'] . '</div>';
} else {
    echo '<div class="alert alert-warning"><i class="fa fa-envelope"></i> <strong>Email:</strong> ' . $results['email']['message'] . '</div>';
}

