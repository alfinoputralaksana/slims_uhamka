<?php
/**
 * Send Due Date Notifications to All Members
 * 
 * @author Auto Generated
 * @desc Mengirim notifikasi jatuh tempo otomatis ke semua anggota via email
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
$can_write = utility::havePrivilege('membership', 'w');
if (!$can_read || !$can_write) { 
    die('<div class="alert alert-danger">'.__('You don\'t have enough privileges to access this area!').'</div>'); 
}

// Get all members with due date loans (0-3 days)
$query = <<<SQL
    SELECT DISTINCT m.member_id, m.member_name, m.member_email
    FROM member AS m
    INNER JOIN loan AS l ON m.member_id = l.member_id
    WHERE l.is_lent = 1 
        AND l.is_return = 0 
        AND (TO_DAYS(l.due_date) - TO_DAYS(DATE(NOW()))) BETWEEN 0 AND 3
    ORDER BY m.member_id
SQL;

$membersQuery = DB::getInstance()->query($query);
$members = $membersQuery->fetchAll(PDO::FETCH_OBJ);

if (empty($members)) {
    echo '<div class="alert alert-info">'.__('No members with due date loans found').'</div>';
    exit;
}

$totalMembers = count($members);
$emailSuccess = 0;
$emailFailed = 0;
$skipped = 0;

echo '<div class="alert alert-info"><strong>'.__('Sending notifications to ').$totalMembers.' '.__('members').'...</strong></div>';
echo '<div style="max-height: 500px; overflow-y: auto;">';

foreach ($members as $member) {
    // Get loan data for this member
    $loanStatement = DB::getInstance()->prepare(<<<SQL
        SELECT l.item_code, b.title, b.image, l.loan_date,
            l.due_date, (TO_DAYS(due_date)-TO_DAYS(DATE(NOW()))) AS 'overdue_days'
            FROM loan AS l
                LEFT JOIN item AS i ON l.item_code=i.item_code
                LEFT JOIN biblio AS b ON i.biblio_id=b.biblio_id
            WHERE (l.is_lent=1 AND l.is_return=0 AND ( (TO_DAYS(due_date)-TO_DAYS(?)) BETWEEN 0 AND 3) AND l.member_id= ?)
    SQL);
    $loanStatement->execute([date('Y-m-d'), $member->member_id]);
    
    $loanData = [];
    while ($loanResult = $loanStatement->fetchObject()) {
        $loanData[] = $loanResult;
    }
    
    if (empty($loanData)) {
        continue;
    }
    
    echo '<div class="alert alert-secondary"><strong>'.$member->member_name.'</strong> ('.$member->member_id.')</div>';
    
    // Send Email
    if (!empty($member->member_email) && config('mail')) {
        try {
            include SB . 'admin/admin_template/duedateMail.php';
            $duedateTemplate = new duedateMail($member);
            $duedateTemplate->setMinify(true);
            $duedateTemplate->setCirculationData($loanData);
            
            Mail::to($member->member_email, $member->member_name)
                    ->subject(str_replace(['{member_name}', '{member_email}'], [$member->member_name, $member->member_email], __('Due Date Warning for Member {member_name} ({member_email})')))
                    ->loadTemplate($duedateTemplate)
                    ->send();
            
            $emailSuccess++;
            echo '<div class="alert alert-success" style="margin-left: 20px;"><i class="fa fa-envelope"></i> '.__('Email sent to ').$member->member_email.'</div>';
            
            writeLog('staff', $_SESSION['uid'], 'membership', 
                $_SESSION['realname'] . ' sent automatic due date notification email to ' . $member->member_email . ' (Member: ' . $member->member_name . ')', 
                'Due Date Notification', 'Auto Email Sent');
        } catch (Exception $exception) {
            $emailFailed++;
            echo '<div class="alert alert-danger" style="margin-left: 20px;"><i class="fa fa-envelope"></i> '.__('Email failed: ').Mail::getInstance()->ErrorInfo.'</div>';
        }
    } else {
        $skipped++;
        echo '<div class="alert alert-warning" style="margin-left: 20px;"><i class="fa fa-envelope"></i> '.__('Email skipped (no email or not configured)').'</div>';
    }
}

echo '</div>';

// Summary
echo '<div class="alert alert-info mt-3"><strong>'.__('Summary').':</strong><br>';
echo __('Total Members').': '.$totalMembers.'<br>';
echo '<span class="text-success">'.__('Email Success').': '.$emailSuccess.'</span><br>';
echo '<span class="text-danger">'.__('Email Failed').': '.$emailFailed.'</span><br>';
echo '<span class="text-warning">'.__('Skipped').': '.$skipped.'</span>';
echo '</div>';

