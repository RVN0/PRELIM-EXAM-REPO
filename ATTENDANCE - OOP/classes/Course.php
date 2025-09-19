<?php
require_once '../config/database.php';

class Course {
    private $id;
    private $course_code;
    private $course_name;
    private $description;
    private $created_at;
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    // Getters
    public function getId() { return $this->id; }
    public function getCourseCode() { return $this->course_code; }
    public function getCourseName() { return $this->course_name; }
    public function getDescription() { return $this->description; }
    public function getCreatedAt() { return $this->created_at; }

    // Setters
    public function setId($id) { $this->id = $id; }
    public function setCourseCode($course_code) { $this->course_code = $course_code; }
    public function setCourseName($course_name) { $this->course_name = $course_name; }
    public function setDescription($description) { $this->description = $description; }

    public function create($course_code, $course_name) {
        // Check if course code already exists
        if($this->findByCourseCode($course_code)) {
            return ['success' => false, 'message' => 'Course code already exists'];
        }

        try {
            $query = "INSERT INTO courses (course_code, course_name) VALUES (:course_code, :course_name)";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':course_code', $course_code);
            $stmt->bindParam(':course_name', $course_name);
            $stmt->execute();

            return ['success' => true, 'message' => 'Course created successfully'];

        } catch(Exception $e) {
            return ['success' => false, 'message' => 'Failed to create course: ' . $e->getMessage()];
        }
    }

    public function update($id, $course_code, $course_name) {
        // Check if course code already exists (excluding current course)
        $existing = $this->findByCourseCode($course_code);
        if($existing && $existing['id'] != $id) {
            return ['success' => false, 'message' => 'Course code already exists'];
        }

        try {
            $query = "UPDATE courses SET course_code = :course_code, course_name = :course_name WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':course_code', $course_code);
            $stmt->bindParam(':course_name', $course_name);
            $stmt->bindParam(':id', $id);
            $stmt->execute();

            if($stmt->rowCount() > 0) {
                return ['success' => true, 'message' => 'Course updated successfully'];
            } else {
                return ['success' => false, 'message' => 'No course found with that ID'];
            }

        } catch(Exception $e) {
            return ['success' => false, 'message' => 'Failed to update course: ' . $e->getMessage()];
        }
    }

    public function delete($id) {
        // Check if course is being used by students
        $query = "SELECT COUNT(*) as count FROM students WHERE course_id = :course_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':course_id', $id);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if($result['count'] > 0) {
            return ['success' => false, 'message' => 'Cannot delete course. It is being used by ' . $result['count'] . ' student(s)'];
        }

        try {
            $query = "DELETE FROM courses WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->execute();

            if($stmt->rowCount() > 0) {
                return ['success' => true, 'message' => 'Course deleted successfully'];
            } else {
                return ['success' => false, 'message' => 'No course found with that ID'];
            }

        } catch(Exception $e) {
            return ['success' => false, 'message' => 'Failed to delete course: ' . $e->getMessage()];
        }
    }

    public function getAll() {
        $query = "SELECT * FROM courses ORDER BY course_name";
        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById($id) {
        $query = "SELECT * FROM courses WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $this->id = $row['id'];
            $this->course_code = $row['course_code'];
            $this->course_name = $row['course_name'];
            $this->description = $row['description'];
            $this->created_at = $row['created_at'];
            return $row;
        }
        return false;
    }

    public function findByCourseCode($course_code) {
        $query = "SELECT * FROM courses WHERE course_code = :course_code";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':course_code', $course_code);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            return $stmt->fetch(PDO::FETCH_ASSOC);
        }
        return false;
    }

    public function getCourseOptions() {
        $courses = $this->getAll();
        $options = [];
        foreach($courses as $course) {
            $options[] = [
                'value' => $course['id'],
                'text' => $course['course_code'] . ' - ' . $course['course_name']
            ];
        }
        return $options;
    }
}
?>
