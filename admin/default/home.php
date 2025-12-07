<?php
/**
 *
 * Copyright (C) 2007,2008  Arie Nugraha (dicarve@yahoo.com)
 *
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 2 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program; if not, write to the Free Software
 * Foundation, Inc., 51 Franklin Street, Fifth Floor, Boston, MA  02110-1301  USA
 *
 * some patches by hendro
 */

use SLiMS\DB;

// key to authenticate
if (!defined('INDEX_AUTH')) {
    define('INDEX_AUTH', '1');
}

if (basename($_SERVER['PHP_SELF']) == basename(__FILE__)) {
    include_once '../../sysconfig.inc.php';
}
?>
<div class="menuBox adminHome">
    <div class="menuBoxInner">
        <div class="per_title">
            <h2><?php echo __('Library Administration'); ?></h2>
        </div>
    </div>
</div>
<div id="backupProccess" style="display: none">
    <div class="alert alert-info">
        <strong><?= __('Database backup process is running, please wait') ?></strong>
    </div>
</div>
<div class="contentDesc">
    <div class="container-fluid">

        <div id="alert-new-version" class="alert alert-info border-0 mt-3 hidden">
            <strong>News!</strong> New version of SLiMS (<code id="new_version"></code>) available to <a class="notAJAX"
                                                                                                         target="_blank"
                                                                                                         href="https://github.com/slims/slims9_bulian/releases/latest">download</a>.
        </div>

        <?php
        // generate warning messages
        $warnings = array();
        // check GD extension
        if (!extension_loaded('gd')) {
            $warnings[] = __('<strong>PHP GD</strong> extension is not installed. Please install it or application won\'t be able to create image thumbnail and barcode.');
        } else {
            // check GD Freetype
            if (!function_exists('imagettftext')) {
                $warnings[] = __('<strong>Freetype</strong> support is not enabled in PHP GD extension. Rebuild PHP GD extension with Freetype support or application won\'t be able to create barcode.');
            }
        }
        // check for overdue
        $overdue_q = $dbs->query('SELECT COUNT(loan_id) FROM loan AS l WHERE (l.is_lent=1 AND l.is_return=0 AND TO_DAYS(due_date) < TO_DAYS(\'' . date('Y-m-d') . '\')) GROUP BY member_id');
        $num_overdue = $overdue_q->num_rows;
        if ($num_overdue > 0) {
            $warnings[] = str_replace('{num_overdue}', $num_overdue, __('There are currently <strong>{num_overdue}</strong> library members having overdue. Please check at <b>Circulation</b> module at <b>Overdues</b> section for more detail')); //mfc
            $overdue_q->free_result();
        }
        // check if images dir is writable or not
        if (!is_writable(IMGBS) OR !is_writable(IMGBS . 'barcodes') OR !is_writable(IMGBS . 'persons') OR !is_writable(IMGBS . 'docs')) {
            $warnings[] = __('<strong>Images</strong> directory and directories under it is not writable. Make sure it is writable by changing its permission or you won\'t be able to upload any images and create barcodes');
        }
        // check if file repository dir is writable or not
        if (!is_writable(REPOBS)) {
            $warnings[] = __('<strong>Repository</strong> directory is not writable. Make sure it is writable (and all directories under it) by changing its permission or you won\'t be able to upload any bibliographic attachments.');
        }
        // check if file upload dir is writable or not
        if (!is_writable(UPLOAD)) {
            $warnings[] = __('<strong>File upload</strong> directory is not writable. Make sure it is writable (and all directories under it) by changing its permission or you won\'t be able to upload any file, create report files and create database backups.');
        }
        // check mysqldump
        //if (!file_exists($sysconf['mysqldump'])) {
        //    $warnings[] = __('The PATH for <strong>mysqldump</strong> program is not right! Please check configuration file or you won\'t be able to do any database backups.');
        //}
        // check installer directory
        if (is_dir('../install/')) {
            $warnings[] = __('Installer folder is still exist inside your server. Please remove it or rename to another name for security reason.');
        }


        // check need to be repaired mysql database
        $query_of_tables = $dbs->query('SHOW TABLES');
        $num_of_tables = $query_of_tables->num_rows;
        $prevtable = '';
        $repair = '';
        $is_repaired = false;

        if ($_SESSION['uid'] === '1') {
            $warnings[] = __('<strong><i>You are logged in as Super User. With great power comes great responsibility.</i></strong>');
            if (isset ($_POST['do_repair'])) {
                if ($_POST['do_repair'] == 1) {
                    while ($row = $query_of_tables->fetch_row()) {
                        $sql_of_repair = 'REPAIR TABLE ' . $row[0];
                        $query_of_repair = $dbs->query($sql_of_repair);
                    }
                }
            }

            while ($row = $query_of_tables->fetch_row()) {
                $query_of_check = $dbs->query('CHECK TABLE `' . $row[0] . '`');
                if ($query_of_check) {
                    while ($rowcheck = $query_of_check->fetch_assoc()) {
                        if (!(($rowcheck['Msg_type'] == "status") && ($rowcheck['Msg_text'] == "OK"))) {
                            if ($row[0] != $prevtable) {
                                $repair .= '<li>' . __('Table') . ' ' . $row[0] . ' ' . __('might need to be repaired.') . '</li>';
                            }
                            $prevtable = $row[0];
                            $is_repaired = true;
                        }
                    }
                }
            }
            if (($is_repaired) && !isset($_POST['do_repair'])) {
                echo '<div class="message">';
                echo '<ul>';
                echo $repair;
                echo '</ul>';
                echo '</div>';
                echo ' <form method="POST" style="margin:0 10px;">
        <input type="hidden" name="do_repair" value="1">
        <input type="submit" value="' . __('Click Here To Repair The Tables') . '" class="button btn btn-block btn-default">
        </form>';
            }
        }

        if (utility::havePrivilege('system', 'r') && utility::havePrivilege('system', 'w'))
        {
            // info
            $backupConfigStatus = config('database_backup.reminder') || config('database_backup.auto');
            $backupIsNoAuto = config('database_backup.reminder') && !config('database_backup.auto');
            $alreadyBackup = DB::hasBackup(by: DB::BACKUP_BASED_ON_DAY);


            if ($alreadyBackup === false && $backupConfigStatus) 
                $_SESSION['token'] = utility::createRandomString(32);
            
            if ($alreadyBackup === false && $is_repaired === false && $backupIsNoAuto === true) {
                echo '<div class="alert alert-info border-0 mt-3">';
                echo '<span>' . __('It looks like today you haven\'t backup your database.') . 
                '.&nbsp;&nbsp;<a href="'.MWB.'system/backup_proc.php" id="backupproc" class="notAJAX btn btn-primary">' . __('Backup Now') . '</a>' .
                '</span>';
                echo '</div>';
            }
        }

        // if there any warnings
        if ($warnings) {
            echo '<div class="alert alert-warning border-0 mt-3">';
            foreach ($warnings as $warning_msg) {
                echo '<div>' . $warning_msg . '</div>';
            }
            echo '</div>';
        }

        // admin page content
        if ($sysconf['admin_home']['mode'] == 'default') {
            require LIB . 'content.inc.php';
            $content = new content();
            $content_data = $content->get($dbs, 'adminhome');
            if ($content_data) {
                echo '<div class="contentDesc">' . $content_data['Content'] . '</div>';
                unset($content_data);
            }
        } else {
        $start_date = date('Y-m-d');
        $current_year = date('Y');
        ?>
        <!-- Dashboard Perpustakaan -->
        <div class="row">
            <div class="col-xs-6 col-md-3 col-lg-3">
                <div class="card border-0">
                    <div class="card-body">
                        <div class="s-widget-icon"><i class="fa fa-book"></i></div>
                        <div class="s-widget-value biblio_total_all">0</div>
                        <div class="s-widget-title"><?php echo __('Total Koleksi') ?></div>
                    </div>
                </div>
            </div>
            <div class="col-xs-6 col-md-3 col-lg-3">
                <div class="card border-0">
                    <div class="card-body">
                        <div class="s-widget-icon"><i class="fa fa-bookmark"></i></div>
                        <div class="s-widget-value biblio_total_with_exemplar">0</div>
                        <div class="s-widget-title"><?php echo __('Total Koleksi Bereksemplar') ?></div>
                    </div>
                </div>
            </div>
            <div class="col-xs-6 col-md-3 col-lg-3">
                <div class="card border-0">
                    <div class="card-body">
                        <div class="s-widget-icon"><i class="fa fa-barcode"></i></div>
                        <div class="s-widget-value item_total_all">0</div>
                        <div class="s-widget-title"><?php echo __('Total Eksemplar') ?></div>
                    </div>
                </div>
            </div>
            <div class="col-xs-6 col-md-3 col-lg-3">
                <div class="card border-0">
                    <div class="card-body">
                        <div class="s-widget-icon"><i class="fa fa-exclamation-triangle"></i></div>
                        <div class="s-widget-value item_total_without_title">0</div>
                        <div class="s-widget-title"><?php echo __('Total Eksemplar Tanpa Judul') ?></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-6">
                <div class="card border-0">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo __('Distribusi Koleksi Berdasarkan GMD') ?></h5>
                        <div class="row">
                            <div class="col-md-6">
                                <canvas id="gmd-chart" height="250"></canvas>
                            </div>
                            <div class="col-md-6">
                                <div id="gmd-legend" class="chart-legend"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card border-0">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo __('Distribusi Koleksi Berdasarkan Subyek') ?></h5>
                        <div class="row">
                            <div class="col-md-6">
                                <canvas id="subject-chart" height="250"></canvas>
                            </div>
                            <div class="col-md-6">
                                <div id="subject-legend" class="chart-legend"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-xs-6 col-md-3 col-lg-3">
                <div class="card border-0">
                    <div class="card-body">
                        <div class="s-widget-icon"><i class="fa fa-users"></i></div>
                        <div class="s-widget-value member_total_all">0</div>
                        <div class="s-widget-title"><?php echo __('Total Anggota') ?></div>
                    </div>
                </div>
            </div>
            <div class="col-xs-6 col-md-3 col-lg-3">
                <div class="card border-0">
                    <div class="card-body">
                        <div class="s-widget-icon"><i class="fa fa-user-check"></i></div>
                        <div class="s-widget-value member_total_active">0</div>
                        <div class="s-widget-title"><?php echo __('Total Anggota Aktif') ?></div>
                    </div>
                </div>
            </div>
            <div class="col-xs-6 col-md-3 col-lg-3">
                <div class="card border-0">
                    <div class="card-body">
                        <div class="s-widget-icon"><i class="fa fa-exchange-alt"></i></div>
                        <div class="s-widget-value loan_total_transactions">0</div>
                        <div class="s-widget-title"><?php echo __('Total Transaksi') ?></div>
                    </div>
                </div>
            </div>
            <div class="col-xs-6 col-md-3 col-lg-3">
                <div class="card border-0">
                    <div class="card-body">
                        <div class="s-widget-icon"><i class="fa fa-sync-alt"></i></div>
                        <div class="s-widget-value loan_total_active_transactions">0</div>
                        <div class="s-widget-title"><?php echo __('Total Transaksi Aktif') ?></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-12">
                <div class="card border-0">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo __('Progres Peminjaman') ?> <span id="loan-progress-year"><?php echo $current_year; ?></span></h5>
                        <div class="table-responsive">
                            <table class="table table-bordered" id="loan-progress-table">
                                <thead>
                                    <tr>
                                        <th>Jenis Anggota</th>
                                        <th>Jan</th>
                                        <th>Feb</th>
                                        <th>Mar</th>
                                        <th>Apr</th>
                                        <th>Mei</th>
                                        <th>Jun</th>
                                        <th>Jul</th>
                                        <th>Agu</th>
                                        <th>Sep</th>
                                        <th>Okt</th>
                                        <th>Nov</th>
                                        <th>Des</th>
                                    </tr>
                                </thead>
                                <tbody id="loan-progress-body">
                                    <tr>
                                        <td colspan="13" class="text-center">Memuat data...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistik Pengunjung -->
        <div class="row mt-3">
            <div class="col-12">
                <h4 class="mb-3"><?php echo __('Statistik Pengunjung') ?></h4>
            </div>
        </div>

        <div class="row">
            <div class="col-xs-6 col-md-3 col-lg-3">
                <div class="card border-0">
                    <div class="card-body">
                        <div class="s-widget-icon"><i class="fa fa-users"></i></div>
                        <div class="s-widget-value visitor_total_all">0</div>
                        <div class="s-widget-title"><?php echo __('Total Pengunjung') ?></div>
                    </div>
                </div>
            </div>
            <div class="col-xs-6 col-md-3 col-lg-3">
                <div class="card border-0">
                    <div class="card-body">
                        <div class="s-widget-icon"><i class="fa fa-calendar-day"></i></div>
                        <div class="s-widget-value visitor_total_today">0</div>
                        <div class="s-widget-title"><?php echo __('Pengunjung Hari Ini') ?></div>
                    </div>
                </div>
            </div>
            <div class="col-xs-6 col-md-3 col-lg-3">
                <div class="card border-0">
                    <div class="card-body">
                        <div class="s-widget-icon"><i class="fa fa-calendar-alt"></i></div>
                        <div class="s-widget-value visitor_total_month">0</div>
                        <div class="s-widget-title"><?php echo __('Pengunjung Bulan Ini') ?></div>
                    </div>
                </div>
            </div>
            <div class="col-xs-6 col-md-3 col-lg-3">
                <div class="card border-0">
                    <div class="card-body">
                        <div class="s-widget-icon"><i class="fa fa-calendar"></i></div>
                        <div class="s-widget-value visitor_total_year">0</div>
                        <div class="s-widget-title"><?php echo __('Pengunjung Tahun Ini') ?></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-8">
                <div class="card border-0">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo __('Grafik Pengunjung 30 Hari Terakhir') ?></h5>
                        <canvas id="visitor-day-chart" height="80"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo __('Distribusi Pengunjung') ?></h5>
                        <div class="s-chart">
                            <canvas id="visitor-type-chart" width="175" height="175"></canvas>
                        </div>
                        <div id="visitor-type-legend" class="mt-3"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-12">
                <div class="card border-0">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo __('Grafik Pengunjung per Bulan') ?> <span id="visitor-month-year"><?php echo $current_year; ?></span></h5>
                        <canvas id="visitor-month-chart" height="60"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
    <script src="<?php echo JWB ?>chartjs/Chart.min.js"></script>
    <style>
        .chart-legend {
            font-size: 12px;
            padding: 10px;
        }
        .chart-legend-item {
            margin-bottom: 5px;
            display: flex;
            align-items: center;
        }
        .chart-legend-color {
            width: 12px;
            height: 12px;
            display: inline-block;
            margin-right: 5px;
        }
    </style>
    <script>
            
        $(function () {
            const colors = ['#4A90E2', '#50E3C2', '#F5A623', '#BD10E0', '#B8E986', '#9013FE', '#D0021B', '#7ED321', '#F8E71C', '#417505', '#BDC3C7', '#9B59B6', '#E74C3C', '#3498DB', '#1ABC9C', '#F39C12', '#E67E22', '#95A5A6', '#34495E', '#16A085'];
            
            async function getTotal(url, selector = null) {
                if(selector !== null) $(selector).text('...');
                let res = await (await fetch(url,{headers: {'SLiMS-Http-Cache': 'cache'}})).json();
                if(selector !== null) $(selector).text(new Intl.NumberFormat('id-ID').format(res.data));
                return res.data;
            }

            // Load basic statistics
            getTotal('<?= SWB ?>index.php?p=api/biblio/total/all', '.biblio_total_all');
            getTotal('<?= SWB ?>index.php?p=api/biblio/total/with-exemplar', '.biblio_total_with_exemplar');
            getTotal('<?= SWB ?>index.php?p=api/item/total/all', '.item_total_all');
            getTotal('<?= SWB ?>index.php?p=api/item/total/without-title', '.item_total_without_title');
            getTotal('<?= SWB ?>index.php?p=api/member/total/all', '.member_total_all');
            getTotal('<?= SWB ?>index.php?p=api/member/total/active', '.member_total_active');
            getTotal('<?= SWB ?>index.php?p=api/loan/total/transactions', '.loan_total_transactions');
            getTotal('<?= SWB ?>index.php?p=api/loan/total/active-transactions', '.loan_total_active_transactions');

            // Load GMD Distribution Chart
            fetch('<?= SWB ?>index.php?p=api/biblio/distribution/gmd', {headers: {'SLiMS-Http-Cache': 'cache'}})
                .then(res => res.json())
                .then(res => {
                    if (res.data && res.data.length > 0) {
                        let chartData = [];
                        let legendHtml = '';
                        res.data.forEach((item, index) => {
                            chartData.push({
                                value: parseInt(item.total),
                                color: colors[index % colors.length],
                                label: item.gmd_name.length > 20 ? item.gmd_name.substring(0, 20) + '...' : item.gmd_name
                            });
                            legendHtml += `<div class="chart-legend-item">
                                <span class="chart-legend-color" style="background-color: ${colors[index % colors.length]}"></span>
                                <span>${item.gmd_name}: ${item.percentage}%</span>
                            </div>`;
                        });
                        $('#gmd-legend').html(legendHtml);
                        
                        let gmdCanvas = document.getElementById('gmd-chart');
                        if (gmdCanvas) {
                            let gmdCtx = gmdCanvas.getContext('2d');
                            new Chart(gmdCtx).Doughnut(chartData, {
                                animation: false,
                                segmentStrokeWidth: 1
                            });
                        }
                    }
                });

            // Load Subject Distribution Chart
            fetch('<?= SWB ?>index.php?p=api/biblio/distribution/subject', {headers: {'SLiMS-Http-Cache': 'cache'}})
                .then(res => res.json())
                .then(res => {
                    if (res.data && res.data.length > 0) {
                        let chartData = [];
                        let legendHtml = '';
                        let showCount = Math.min(13, res.data.length);
                        res.data.slice(0, showCount).forEach((item, index) => {
                            chartData.push({
                                value: parseInt(item.total),
                                color: colors[index % colors.length],
                                label: item.topic.length > 20 ? item.topic.substring(0, 20) + '...' : item.topic
                            });
                            legendHtml += `<div class="chart-legend-item">
                                <span class="chart-legend-color" style="background-color: ${colors[index % colors.length]}"></span>
                                <span>${item.topic}: ${item.percentage}%</span>
                            </div>`;
                        });
                        if (res.data.length > showCount) {
                            let remaining = res.data.slice(showCount);
                            let remainingTotal = remaining.reduce((sum, item) => sum + parseInt(item.total), 0);
                            let remainingPercentage = res.total > 0 ? Math.round((remainingTotal / res.total) * 100 * 100) / 100 : 0;
                            chartData.push({
                                value: remainingTotal,
                                color: colors[showCount % colors.length],
                                label: 'Lainnya'
                            });
                            legendHtml += `<div class="chart-legend-item">
                                <span class="chart-legend-color" style="background-color: ${colors[showCount % colors.length]}"></span>
                                <span>${res.data.length - showCount} lainnya: ${remainingPercentage}%</span>
                            </div>`;
                        }
                        $('#subject-legend').html(legendHtml);
                        
                        let subjectCanvas = document.getElementById('subject-chart');
                        if (subjectCanvas) {
                            let subjectCtx = subjectCanvas.getContext('2d');
                            new Chart(subjectCtx).Doughnut(chartData, {
                                animation: false,
                                segmentStrokeWidth: 1
                            });
                        }
                    }
                });

            // Load Loan Progress by Month
            fetch('<?= SWB ?>index.php?p=api/loan/progress/<?= $current_year ?>', {headers: {'SLiMS-Http-Cache': 'cache'}})
                .then(res => res.json())
                .then(res => {
                    if (res.data && res.data.length > 0) {
                        let tbody = $('#loan-progress-body');
                        tbody.empty();
                        res.data.forEach(item => {
                            let row = '<tr><td>' + item.member_type + '</td>';
                            item.months.forEach(month => {
                                row += '<td class="text-right">' + new Intl.NumberFormat('id-ID').format(month) + '</td>';
                            });
                            row += '</tr>';
                            tbody.append(row);
                        });
                    } else {
                        $('#loan-progress-body').html('<tr><td colspan="13" class="text-center">Tidak ada data</td></tr>');
                    }
                })
                .catch(err => {
                    $('#loan-progress-body').html('<tr><td colspan="13" class="text-center">Error memuat data</td></tr>');
                });

            // Load Visitor Statistics
            getTotal('<?= SWB ?>index.php?p=api/visitor/total/all', '.visitor_total_all');
            getTotal('<?= SWB ?>index.php?p=api/visitor/total/today', '.visitor_total_today');
            getTotal('<?= SWB ?>index.php?p=api/visitor/total/month', '.visitor_total_month');
            getTotal('<?= SWB ?>index.php?p=api/visitor/total/year', '.visitor_total_year');

            // Load Visitor Chart by Day (30 days)
            fetch('<?= SWB ?>index.php?p=api/visitor/by-day/30', {headers: {'SLiMS-Http-Cache': 'cache'}})
                .then(res => res.json())
                .then(res => {
                    if (res.data && res.data.labels && res.data.labels.length > 0) {
                        let visitorDayCanvas = $('#visitor-day-chart');
                        let container = visitorDayCanvas.parent();
                        let visitorDayCtx = visitorDayCanvas.get(0).getContext('2d');
                        $(window).resize(function() {
                            visitorDayCanvas.attr('width', container.width());
                            visitorDayCanvas.attr('height', 300);
                            new Chart(visitorDayCtx).Line({
                                labels: res.data.labels,
                                datasets: [{
                                    fillColor: 'rgba(74, 144, 226, 0.2)',
                                    strokeColor: '#4A90E2',
                                    pointColor: '#4A90E2',
                                    pointStrokeColor: '#fff',
                                    pointHighlightFill: '#fff',
                                    pointHighlightStroke: '#4A90E2',
                                    data: res.data.data
                                }]
                            });
                        });
                        visitorDayCanvas.attr('width', container.width());
                        visitorDayCanvas.attr('height', 300);
                        new Chart(visitorDayCtx).Line({
                            labels: res.data.labels,
                            datasets: [{
                                fillColor: 'rgba(74, 144, 226, 0.2)',
                                strokeColor: '#4A90E2',
                                pointColor: '#4A90E2',
                                pointStrokeColor: '#fff',
                                pointHighlightFill: '#fff',
                                pointHighlightStroke: '#4A90E2',
                                data: res.data.data
                            }]
                        });
                    }
                });

            // Load Visitor Chart by Month
            fetch('<?= SWB ?>index.php?p=api/visitor/by-month/<?= $current_year ?>', {headers: {'SLiMS-Http-Cache': 'cache'}})
                .then(res => res.json())
                .then(res => {
                    if (res.data && res.data.length > 0) {
                        let visitorMonthCanvas = $('#visitor-month-chart');
                        let container = visitorMonthCanvas.parent();
                        let visitorMonthCtx = visitorMonthCanvas.get(0).getContext('2d');
                        let monthLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
                        $(window).resize(function() {
                            visitorMonthCanvas.attr('width', container.width());
                            visitorMonthCanvas.attr('height', 300);
                            new Chart(visitorMonthCtx).Bar({
                                labels: monthLabels,
                                datasets: [{
                                    fillColor: 'rgba(80, 227, 194, 0.8)',
                                    strokeColor: '#50E3C2',
                                    highlightFill: '#50E3C2',
                                    highlightStroke: '#50E3C2',
                                    data: res.data
                                }]
                            }, {
                                barShowStroke: false,
                                barDatasetSpacing: 4
                            });
                        });
                        visitorMonthCanvas.attr('width', container.width());
                        visitorMonthCanvas.attr('height', 300);
                        new Chart(visitorMonthCtx).Bar({
                            labels: monthLabels,
                            datasets: [{
                                fillColor: 'rgba(80, 227, 194, 0.8)',
                                strokeColor: '#50E3C2',
                                highlightFill: '#50E3C2',
                                highlightStroke: '#50E3C2',
                                data: res.data
                            }]
                        }, {
                            barShowStroke: false,
                            barDatasetSpacing: 4
                        });
                    }
                });

            // Load Visitor by Member Type
            fetch('<?= SWB ?>index.php?p=api/visitor/by-member-type', {headers: {'SLiMS-Http-Cache': 'cache'}})
                .then(res => res.json())
                .then(res => {
                    if (res.data && res.data.length > 0) {
                        let chartData = [];
                        let legendHtml = '';
                        res.data.forEach((item, index) => {
                            let color = index === 0 ? '#4A90E2' : '#F5A623';
                            chartData.push({
                                value: parseInt(item.total),
                                color: color,
                                label: item.type
                            });
                            legendHtml += `<div class="chart-legend-item">
                                <span class="chart-legend-color" style="background-color: ${color}"></span>
                                <span>${item.type}: ${new Intl.NumberFormat('id-ID').format(item.total)}</span>
                            </div>`;
                        });
                        $('#visitor-type-legend').html(legendHtml);
                        
                        let visitorTypeCanvas = $('#visitor-type-chart');
                        let container = visitorTypeCanvas.parent();
                        let visitorTypeCtx = visitorTypeCanvas.get(0).getContext('2d');
                        $(window).resize(function() {
                            visitorTypeCanvas.attr('width', container.width());
                            visitorTypeCanvas.attr('height', container.height());
                            new Chart(visitorTypeCtx).Doughnut(chartData, {
                                animation: false,
                                segmentStrokeWidth: 1
                            });
                        });
                        visitorTypeCanvas.attr('width', container.width());
                        visitorTypeCanvas.attr('height', container.height());
                        new Chart(visitorTypeCtx).Doughnut(chartData, {
                            animation: false,
                            segmentStrokeWidth: 1
                        });
                    }
                });
        });

        <?php if (utility::havePrivilege('system', 'r') && utility::havePrivilege('system', 'w')): ?>
            <?php if (config('database_backup.reminder') && !config('database_backup.auto')): ?>
                // Backup process
                $('#backupproc').click(function(e) {
                    e.preventDefault()
                    
                    let currentLabel = $(this).html()

                    $(this).removeClass('btn-primary').addClass('btn-secondary disabled')
                    $(this).html('<?= __('Please wait') ?>')

                    backupDatabase($(this).attr('href'), function(result) {
                        if (result.status)  {
                            window.location.href = '<?= $_SERVER['PHP_SELF'] ?>'
                        } else {
                            $(this).html(currentLabel)
                            console.error(result.message)
                            window.toastr.error(result.message, '<?= __('Error') ?>')
                        }
                    })                    
                })
            <?php endif; ?>

            function backupDatabase(href, callback) {
                $.post(href, {start:true,tkn:'<?= $_SESSION['token']??'' ?>',verbose:'no',response:'json'}, function(result, status, post){
                        var result = JSON.parse(result)
                        callback(result)
                });
            }

            <?php if (!$is_repaired && !$alreadyBackup && config('database_backup.auto')): ?>
                $('.contentDesc').slideUp();
                $('#backupProccess').slideDown();

                backupDatabase('<?= MWB.'system/backup_proc.php' ?>', function(result) {
                    if (result.status)  {
                        window.location.href = '<?= $_SERVER['PHP_SELF'] ?>'
                    } else {
                        $(this).html(currentLabel)
                        console.error(result.message)
                        window.toastr.error(result.message, '<?= __('Error') ?>')
                    }
                })
            <?php endif; ?>
        <?php endif; ?>

        <?php if ($_SESSION['uid'] === '1') : ?>
        // get lastest release
        fetch('https://api.github.com/repos/slims/slims9_bulian/releases/latest')
            .then(res => res.json())
            .then(res => {
                if (res.tag_name > '<?= SENAYAN_VERSION_TAG; ?>') {
                    $('#new_version').text(res.tag_name);
                    $('#alert-new-version').removeClass('hidden');
                    $('#alert-new-version a').attr('href', res.html_url)
                }
            })
        <?php endif; ?>

    </script>
<?php } ?>
