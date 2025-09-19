<?php
require_once 'User.php';

class Student extends User {
    private $student_id;
    private $full_name;
    private $course;
    private $year_level;

    public function __construct() {
        parent::__construct();
        $this->role = 'student';
    }

    // Getters
    public function getStudentId() { return $this->student_id; }
    public function getFullName() { return $this->full_name; }
    public function getCourse() { return $this->course; }
    public function getYearLevel() { return $this->year_level; }

    // Setters
    public function setStudentId($student_id) { $this->student_id = $student_id; }
    public function setFullName($full_name) { $this->full_name = $full_name; }
    public function setCourse($course) { $this->course = $course; }
    public function setYearLevel($year_level) { $this->year_level = $year_level; }

    public function login($username, $password) {
        if($this->findByUsername($username)) {
            if($this->verifyPassword($password, $this->password) && $this->role === 'student') {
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
            $query = "INSERT INTO users (username, email, password, role) VALUES (:username, :email, :password, 'student')";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':username', $data['username']);
            $stmt->bindParam(':email', $data['email']);
            $hashedPassword = $this->hashPassword($data['password']);
            $stmt->bindParam(':password', $hashedPassword);
            $stmt->execute();

            $user_id = $this->db->lastInsertId();

            // Insert into students table
            $query = "INSERT INTO students (user_id, student_id, full_name, course_id, year_level) VALUES (:user_id, :student_id, :full_name, :course_id, :year_level)";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':user_id', $user_id);
            $stmt->bindParam(':student_id', $data['student_id']);
            $stmt->bindParam(':full_name', $data['full_name']);
            $stmt->bindParam(':course_id', $data['course_id']);
            $stmt->bindParam(':year_level', $data['year_level']);
            $stmt->execute();

            $this->db->commit();
            return ['success' => true, 'message' => 'Student registered successfully'];

        } catch(Exception $e) {
            $this->db->rollBack();
            return ['success' => false, 'message' => 'Registration failed: ' . $e->getMessage()];
        }
    }

    public function getDashboardData() {
        $attendance = new Attendance();
        $student_db_id = $this->getStudentDatabaseId();
        return [
            'student_info' => $this->getStudentInfo(),
            'attendance_records' => $attendance->getStudentAttendance($student_db_id),
            'attendance_stats' => $attendance->getStudentAttendanceStats($student_db_id)
        ];
    }

    public function getStudentInfo() {
        $query = "SELECT s.*, u.username, u.email, c.course_code, c.course_name FROM students s 
                  JOIN users u ON s.user_id = u.id 
                  JOIN courses c ON s.course_id = c.id
                  WHERE u.id = :user_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $this->id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getStudentDatabaseId() {
        $query = "SELECT s.id FROM students s WHERE s.user_id = :user_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':user_id', $this->id);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result['id'];
        }
        return null;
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
}
?>
