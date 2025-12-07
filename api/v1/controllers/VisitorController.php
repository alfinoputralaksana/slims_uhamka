<?php
/**
 * @Created by          : Waris Agung Widodo (ido.alit@gmail.com)
 * @Date                : Visitor Statistics API
 * @File name           : VisitorController.php
 */

class VisitorController extends Controller
{
    protected $sysconf;

    /**
     * @var mysqli
     */
    protected $db;

    function __construct($sysconf, $obj_db)
    {
        $this->sysconf = $sysconf;
        $this->db = $obj_db;
    }

    public function getTotalAll()
    {
        $query = $this->db->query("SELECT COUNT(visitor_id) FROM visitor_count");
        parent::withJson([
            'data' => ($query->fetch_row())[0]
        ]);
    }

    public function getTotalToday()
    {
        $query = $this->db->query("SELECT COUNT(visitor_id) FROM visitor_count WHERE DATE(checkin_date) = CURDATE()");
        parent::withJson([
            'data' => ($query->fetch_row())[0]
        ]);
    }

    public function getTotalThisMonth()
    {
        $query = $this->db->query("SELECT COUNT(visitor_id) FROM visitor_count WHERE MONTH(checkin_date) = MONTH(CURDATE()) AND YEAR(checkin_date) = YEAR(CURDATE())");
        parent::withJson([
            'data' => ($query->fetch_row())[0]
        ]);
    }

    public function getTotalThisYear()
    {
        $query = $this->db->query("SELECT COUNT(visitor_id) FROM visitor_count WHERE YEAR(checkin_date) = YEAR(CURDATE())");
        parent::withJson([
            'data' => ($query->fetch_row())[0]
        ]);
    }

    public function getByMonth($year = null)
    {
        if ($year === null) {
            $year = date('Y');
        }
        
        $sql = "SELECT 
                    MONTH(checkin_date) AS month,
                    COUNT(visitor_id) AS total
                FROM visitor_count
                WHERE YEAR(checkin_date) = '".$this->db->real_escape_string($year)."'
                GROUP BY MONTH(checkin_date)
                ORDER BY MONTH(checkin_date)";
        
        $query = $this->db->query($sql);
        $return = array_fill(1, 12, 0);
        
        if ($query) {
            while ($data = $query->fetch_assoc()) {
                $month = (int)$data['month'];
                $return[$month] = (int)$data['total'];
            }
        }
        
        // Convert to 0-indexed array
        $monthsArray = array();
        for ($i = 1; $i <= 12; $i++) {
            $monthsArray[] = $return[$i];
        }
        
        parent::withJson([
            'data' => $monthsArray,
            'year' => $year
        ]);
    }

    public function getByDay($days = 30)
    {
        $days = (int)$days;
        if ($days > 365) $days = 365;
        if ($days < 1) $days = 30;
        
        $sql = "SELECT 
                    DATE(checkin_date) AS visit_date,
                    COUNT(visitor_id) AS total
                FROM visitor_count
                WHERE checkin_date >= DATE_SUB(CURDATE(), INTERVAL ".$days." DAY)
                GROUP BY DATE(checkin_date)
                ORDER BY DATE(checkin_date)";
        
        $query = $this->db->query($sql);
        $return = array(
            'labels' => array(),
            'data' => array()
        );
        
        if ($query) {
            while ($data = $query->fetch_assoc()) {
                $return['labels'][] = date('d/m', strtotime($data['visit_date']));
                $return['data'][] = (int)$data['total'];
            }
        }
        
        parent::withJson([
            'data' => $return
        ]);
    }

    public function getByMemberType()
    {
        $sql = "SELECT 
                    CASE 
                        WHEN v.member_id IS NULL OR v.member_id = '' THEN 'Non Member'
                        ELSE 'Member'
                    END AS visitor_type,
                    COUNT(v.visitor_id) AS total
                FROM visitor_count AS v
                GROUP BY visitor_type";
        
        $query = $this->db->query($sql);
        $return = array();
        
        if ($query) {
            while ($data = $query->fetch_assoc()) {
                $return[] = array(
                    'type' => $data['visitor_type'],
                    'total' => (int)$data['total']
                );
            }
        }
        
        parent::withJson([
            'data' => $return
        ]);
    }
}

