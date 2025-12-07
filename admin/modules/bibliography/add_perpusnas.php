<?php
/**
 * Script untuk menambahkan server Perpusnas ke database SLiMS
 * Jalankan script ini sekali untuk menambahkan Perpusnas ke daftar server MARC SRU
 * 
 * Akses melalui: http://your-domain/admin/modules/bibliography/add_perpusnas.php
 */

// key to authenticate
define('INDEX_AUTH', '1');
// key to get full database access
define('DB_ACCESS', 'fa');

// start the session
require '../../../sysconfig.inc.php';
// IP based access limitation
require LIB.'ip_based_access.inc.php';
do_checkIP('smc');
do_checkIP('smc-bibliography');
require SB.'admin/default/session.inc.php';
require SB.'admin/default/session_check.inc.php';
require SIMBIO.'simbio_DB/simbio_dbop.inc.php';

// privileges checking
$can_read = utility::havePrivilege('bibliography', 'r');
$can_write = utility::havePrivilege('bibliography', 'w');

if (!$can_read || !$can_write) {
    die('<div class="errorBox">'.__('You are not authorized to view this section').'</div>');
}

// Check if Perpusnas already exists
$check_query = $dbs->query("SELECT server_id, name FROM mst_servers WHERE uri = 'https://opac.perpusnas.go.id/sru.aspx' AND server_type = 4");
if ($check_query->num_rows > 0) {
    $existing = $check_query->fetch_assoc();
    echo '<div class="infoBox">';
    echo __('Server Perpusnas sudah terdaftar di database!');
    echo '<br>ID: ' . $existing['server_id'];
    echo '<br>Nama: ' . $existing['name'];
    echo '<br><br><a href="' . MWB . 'bibliography/marcsru.php" class="btn btn-primary">' . __('Buka MARC SRU') . '</a>';
    echo '</div>';
    exit();
}

// Add Perpusnas server
$data = array();
$data['name'] = 'Perpustakaan Nasional RI (Perpusnas)';
$data['uri'] = 'https://opac.perpusnas.go.id/sru.aspx';
$data['server_type'] = 4; // MARC SRU server
$data['input_date'] = date('Y-m-d H:i:s');
$data['last_update'] = date('Y-m-d H:i:s');

// create sql op object
$sql_op = new simbio_dbop($dbs);

// insert the data
if ($sql_op->insert('mst_servers', $data)) {
    $server_id = $sql_op->insert_id;
    echo '<div class="infoBox">';
    echo __('Server Perpusnas berhasil ditambahkan ke database!');
    echo '<br>ID Server: ' . $server_id;
    echo '<br>Nama: ' . $data['name'];
    echo '<br>URI: ' . $data['uri'];
    echo '<br>Server Type: MARC SRU server';
    echo '<br><br><a href="' . MWB . 'bibliography/marcsru.php" class="btn btn-primary">' . __('Buka MARC SRU untuk menyalin buku dari Perpusnas') . '</a>';
    echo '</div>';
    
    // write log
    writeLog('staff', $_SESSION['uid'], 'system', $_SESSION['realname'] . ' menambahkan server Perpusnas ke database', 'Add Server');
} else {
    echo '<div class="errorBox">';
    echo __('Gagal menambahkan server Perpusnas ke database.');
    echo '<br>Error: ' . $sql_op->error;
    echo '</div>';
}
?>

