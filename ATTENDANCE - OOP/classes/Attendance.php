<?php
require_once '../config/database.php';

class Attendance {
    private $id;
    private $student_id;
    private $date;
    private $time_in;
    private $time_out;
    private $status;
    private $notes;
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    // Getters
    public function getId() { return $this->id; }
    public function getStudentId() { return $this->student_id; }
    public function getDate() { return $this->date; }
    public function getTimeIn() { return $this->time_in; }
    public function getTimeOut() { return $this->time_out; }
    public function getStatus() { return $this->status; }
    public function getNotes() { return $this->notes; }

    // Setters
    public function setId($id) { $this->id = $id; }
    public function setStudentId($student_id) { $this->student_id = $student_id; }
    public function setDate($date) { $this->date = $date; }
    public function setTimeIn($time_in) { $this->time_in = $time_in; }
    public function setTimeOut($time_out) { $this->time_out = $time_out; }
    public function setStatus($status) { $this->status = $status; }
    public function setNotes($notes) { $this->notes = $notes; }

    public function markAttendance($student_id, $status = 'present', $notes = '') {
        $today = date('Y-m-d');
        $current_time = date('H:i:s');

        // Check if attendance already marked for today
        if($this->isAttendanceMarked($student_id, $today)) {
            return ['success' => false, 'message' => 'Attendance already marked for today'];
        }

        try {
            $query = "INSERT INTO attendance (student_id, date, time_in, status, notes) 
                      VALUES (:student_id, :date, :time_in, :status, :notes)";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':student_id', $student_id);
            $stmt->bindParam(':date', $today);
            $stmt->bindParam(':time_in', $current_time);
            $stmt->bindParam(':status', $status);
            $stmt->bindParam(':notes', $notes);
            $stmt->execute();

            return ['success' => true, 'message' => 'Attendance marked successfully'];

        } catch(Exception $e) {
            return ['success' => false, 'message' => 'Failed to mark attendance: ' . $e->getMessage()];
        }
    }

    public function markTimeOut($student_id) {
        $today = date('Y-m-d');
        $current_time = date('H:i:s');

        try {
            $query = "UPDATE attendance SET time_out = :time_out 
                      WHERE student_id = :student_id AND date = :date";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':time_out', $current_time);
            $stmt->bindParam(':student_id', $student_id);
            $stmt->bindParam(':date', $today);
            $stmt->execute();

            if($stmt->rowCount() > 0) {
                return ['success' => true, 'message' => 'Time out marked successfully'];
            } else {
                return ['success' => false, 'message' => 'No attendance record found for today'];
            }

        } catch(Exception $e) {
            return ['success' => false, 'message' => 'Failed to mark time out: ' . $e->getMessage()];
        }
    }

    public function isAttendanceMarked($student_id, $date = null) {
        if($date === null) {
            $date = date('Y-m-d');
        }

        $query = "SELECT id FROM attendance WHERE student_id = :student_id AND date = :date";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':student_id', $student_id);
        $stmt->bindParam(':date', $date);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    public function getStudentAttendance($student_id, $limit = null) {
        $query = "SELECT a.*, s.full_name, s.student_id as student_number 
                  FROM attendance a 
                  JOIN students s ON a.student_id = s.id 
                  WHERE a.student_id = :student_id 
                  ORDER BY a.date DESC";
        
        if($limit) {
            $query .= " LIMIT :limit";
        }

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':student_id', $student_id);
        if($limit) {
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        }
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getStudentAttendanceStats($student_id) {
        $query = "SELECT 
                    COUNT(*) as total_days,
                    SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present_days,
                    SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent_days,
                    SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as late_days
                  FROM attendance 
                  WHERE student_id = :student_id";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':student_id', $student_id);
        $stmt->execute();

        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $result;
    }

    public function getTodayAttendanceCount() {
        $today = date('Y-m-d');
        $query = "SELECT COUNT(*) as count FROM attendance WHERE date = :date";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':date', $today);
        $stmt->execute();

        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'];
    }

    public function getRecentAttendance($limit = 10) {
        $query = "SELECT a.*, s.full_name, s.student_id as student_number 
                  FROM attendance a 
                  JOIN students s ON a.student_id = s.id 
                  ORDER BY a.date DESC, a.time_in DESC 
                  LIMIT :limit";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getOverallAttendanceStats() {
        $query = "SELECT 
                    COUNT(*) as total_records,
                    SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as total_present,
                    SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as total_absent,
                    SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as total_late
                  FROM attendance";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute();

        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $result;
    }

    public function getAllAttendance($date_from = null, $date_to = null) {
        $query = "SELECT a.*, s.full_name, s.student_id as student_number 
                  FROM attendance a 
                  JOIN students s ON a.student_id = s.id";
        
        $params = [];
        
        if($date_from && $date_to) {
            $query .= " WHERE a.date BETWEEN :date_from AND :date_to";
            $params[':date_from'] = $date_from;
            $params[':date_to'] = $date_to;
        } elseif($date_from) {
            $query .= " WHERE a.date >= :date_from";
            $params[':date_from'] = $date_from;
        } elseif($date_to) {
            $query .= " WHERE a.date <= :date_to";
            $params[':date_to'] = $date_to;
        }
        
        $query .= " ORDER BY a.date DESC, a.time_in DESC";
        
        $stmt = $this->db->prepare($query);
        foreach($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllAttendanceByCourse($course_id = null) {
        $query = "SELECT a.*, s.full_name, s.student_id as student_number, c.course_code, c.course_name
                  FROM attendance a 
                  JOIN students s ON a.student_id = s.id
                  JOIN courses c ON s.course_id = c.id";
        
        $params = [];
        
        if($course_id) {
            $query .= " WHERE s.course_id = :course_id";
            $params[':course_id'] = $course_id;
        }
        
        $query .= " ORDER BY a.date DESC, a.time_in DESC";
        
        $stmt = $this->db->prepare($query);
        foreach($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateAttendance($attendance_id, $status, $notes = '') {
        try {
            $query = "UPDATE attendance SET status = :status, notes = :notes WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':status', $status);
            $stmt->bindParam(':notes', $notes);
            $stmt->bindParam(':id', $attendance_id);
            $stmt->execute();

            if($stmt->rowCount() > 0) {
                return ['success' => true, 'message' => 'Attendance updated successfully'];
            } else {
                return ['success' => false, 'message' => 'No attendance record found'];
            }

        } catch(Exception $e) {
            return ['success' => false, 'message' => 'Failed to update attendance: ' . $e->getMessage()];
        }
    }

    public function deleteAttendance($attendance_id) {
        try {
            $query = "DELETE FROM attendance WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id', $attendance_id);
            $stmt->execute();

            if($stmt->rowCount() > 0) {
                return ['success' => true, 'message' => 'Attendance record deleted successfully'];
            } else {
                return ['success' => false, 'message' => 'No attendance record found'];
            }

        } catch(Exception $e) {
            return ['success' => false, 'message' => 'Failed to delete attendance: ' . $e->getMessage()];
        }
    }
}
?>
