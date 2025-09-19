<?php
require_once '../config/database.php';

class Excuse {
    private $id;
    private $student_id;
    private $subject;
    private $file_path;
    private $date_from;
    private $date_to;
    private $status;
    private $admin_comment;
    private $created_at;
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    // Create new excuse
    public function create($student_id, $subject, $file_path, $date_from = null, $date_to = null) {
        try {
            $query = "INSERT INTO excuses (student_id, subject, file_path, date_from, date_to) 
                      VALUES (:student_id, :subject, :file_path, :date_from, :date_to)";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':student_id', $student_id, PDO::PARAM_INT);
            $stmt->bindParam(':subject', $subject);
            $stmt->bindParam(':file_path', $file_path);
            $stmt->bindParam(':date_from', $date_from);
            $stmt->bindParam(':date_to', $date_to);
            $stmt->execute();

            return ['success' => true, 'message' => 'Excuse letter submitted'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Failed to submit excuse: ' . $e->getMessage()];
        }
    }

    // Get excuses for a particular student
    public function getByStudent($student_id) {
        $query = "SELECT e.* FROM excuses e WHERE e.student_id = :student_id ORDER BY e.created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':student_id', $student_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Admin: list all excuses, optionally filtered by course
    public function getAll($course_id = null, $status = null) {
        $query = "SELECT e.*, s.full_name, s.student_id as student_number, c.course_code, c.course_name
                  FROM excuses e
                  JOIN students s ON e.student_id = s.id
                  JOIN courses c ON s.course_id = c.id";

        $conditions = [];
        $params = [];
        if ($course_id) {
            $conditions[] = 's.course_id = :course_id';
            $params[':course_id'] = $course_id;
        }
        if ($status) {
            $conditions[] = 'e.status = :status';
            $params[':status'] = $status;
        }
        if (!empty($conditions)) {
            $query .= ' WHERE ' . implode(' AND ', $conditions);
        }
        $query .= ' ORDER BY e.created_at DESC';

        $stmt = $this->db->prepare($query);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateStatus($id, $status, $admin_comment = null) {
        try {
            $query = "UPDATE excuses SET status = :status, admin_comment = :admin_comment WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':status', $status);
            $stmt->bindParam(':admin_comment', $admin_comment);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                return ['success' => true, 'message' => 'Excuse updated'];
            }
            return ['success' => true, 'message' => 'No changes applied'];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Failed to update excuse: ' . $e->getMessage()];
        }
    }
}
?>


