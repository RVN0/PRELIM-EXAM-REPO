<?php
require_once 'User.php';
require_once 'Student.php';
require_once 'Attendance.php';

class Admin extends User {
    private $admin_id;
    private $full_name;

    public function __construct() {
        parent::__construct();
        $this->role = 'admin';
    }

    // Getters
    public function getAdminId() { return $this->admin_id; }
    public function getFullName() { return $this->full_name; }

    // Setters
    public function setAdminId($admin_id) { $this->admin_id = $admin_id; }
    public function setFullName($full_name) { $this->full_name = $full_name; }

    public function login($username, $password) {
        if($this->findByUsername($username)) {
            if($this->verifyPassword($password, $this->password) && $this->role === 'admin') {
                return true;
            }
        }
        return false;
    }

    public function register($data) {
        // Check if username already exists
        if($this->findByUsername($data['username'])) {
            return ['success' => false, 'message' => 'Username already exists'];
        }

        // Check if email already exists
        $query = "SELECT id FROM users WHERE email = :email";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':email', $data['email']);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            return ['success' => false, 'message' => 'Email already exists'];
        }

        try {
            $this->db->beginTransaction();

            // Insert into users table
            $query = "INSERT INTO users (username, email, password, role) VALUES (:username, :email, :password, 'admin')";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':username', $data['username']);
            $stmt->bindParam(':email', $data['email']);
            $hashedPassword = $this->hashPassword($data['password']);
            $stmt->bindParam(':password', $hashedPassword);
            $stmt->execute();

            $user_id = $this->db->lastInsertId();

            // Insert into admins table
            $query = "INSERT INTO admins (user_id, admin_id, full_name) VALUES (:user_id, :admin_id, :full_name)";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':user_id', $user_id);
            $stmt->bindParam(':admin_id', $data['admin_id']);
            $stmt->bindParam(':full_name', $data['full_name']);
            $stmt->execute();

            $this->db->commit();
            return ['success' => true, 'message' => 'Admin registered successfully'];

        } catch(Exception $e) {
            $this->db->rollBack();
            return ['success' => false, 'message' => 'Registration failed: ' . $e->getMessage()];
        }
    }

    public function getDashboardData() {
        $attendance = new Attendance();
        $student = new Student();
        
        return [
            'admin_info' => $this->getAdminInfo(),
            'total_students' => $this->getTotalStudents(),
            'total_attendance_today' => $attendance->getTodayAttendanceCount(),
            'recent_attendance' => $attendance->getRecentAttendance(10),
            'attendance_stats' => $attendance->getOverallAttendanceStats()
        ];
    }

    public function getAdminInfo() {
        $query = "SELECT a.*, u.username, u.email FROM admins a 
                  JOIN users u ON a.user_id = u.id 
                  WHERE u.id = :user_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $this->id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getTotalStudents() {
        $query = "SELECT COUNT(*) as total FROM students";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }

    public function getAllStudents() {
        $query = "SELECT s.*, u.username, u.email, c.course_code, c.course_name FROM students s 
                  JOIN users u ON s.user_id = u.id 
                  JOIN courses c ON s.course_id = c.id
                  ORDER BY s.full_name";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function deleteStudent($student_id) {
        try {
            $this->db->beginTransaction();

            // Get user_id from student_id
            $query = "SELECT user_id FROM students WHERE id = :student_id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':student_id', $student_id);
            $stmt->execute();
            $student = $stmt->fetch(PDO::FETCH_ASSOC);

            if(!$student) {
                return ['success' => false, 'message' => 'Student not found'];
            }

            // Delete attendance records
            $query = "DELETE FROM attendance WHERE student_id = :student_id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':student_id', $student_id);
            $stmt->execute();

            // Delete student record
            $query = "DELETE FROM students WHERE id = :student_id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':student_id', $student_id);
            $stmt->execute();

            // Delete user record
            $query = "DELETE FROM users WHERE id = :user_id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':user_id', $student['user_id']);
            $stmt->execute();

            $this->db->commit();
            return ['success' => true, 'message' => 'Student deleted successfully'];

        } catch(Exception $e) {
            $this->db->rollBack();
            return ['success' => false, 'message' => 'Delete failed: ' . $e->getMessage()];
        }
    }
}
?>
