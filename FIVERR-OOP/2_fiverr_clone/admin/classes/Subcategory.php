<?php  
require_once 'Database.php';
class Subcategory extends Database {
    public function createSubcategory($category_id, $subcategory_name, $subcategory_description = '') {
        $sql = "INSERT INTO subcategories (category_id, subcategory_name, subcategory_description) VALUES (?, ?, ?)";
        return $this->executeNonQuery($sql, [$category_id, $subcategory_name, $subcategory_description]);
    }
    public function getSubcategories($id = null, $category_id = null) {
        if ($id) {
            $sql = "SELECT s.*, c.category_name FROM subcategories s 
                    JOIN categories c ON s.category_id = c.category_id 
                    WHERE s.subcategory_id = ?";
            return $this->executeQuerySingle($sql, [$id]);
        }
        if ($category_id) {
            $sql = "SELECT s.*, c.category_name FROM subcategories s 
                    JOIN categories c ON s.category_id = c.category_id 
                    WHERE s.category_id = ? 
                    ORDER BY s.subcategory_name ASC";
            return $this->executeQuery($sql, [$category_id]);
        }
        $sql = "SELECT s.*, c.category_name FROM subcategories s 
                JOIN categories c ON s.category_id = c.category_id 
                ORDER BY c.category_name ASC, s.subcategory_name ASC";
        return $this->executeQuery($sql);
    }
    public function updateSubcategory($id, $category_id, $subcategory_name, $subcategory_description = '') {
        $sql = "UPDATE subcategories SET category_id = ?, subcategory_name = ?, subcategory_description = ? WHERE subcategory_id = ?";
        return $this->executeNonQuery($sql, [$category_id, $subcategory_name, $subcategory_description, $id]);
    }
    public function deleteSubcategory($id) {
        $sql = "DELETE FROM subcategories WHERE subcategory_id = ?";
        return $this->executeNonQuery($sql, [$id]);
    }
    public function subcategoryNameExists($subcategory_name, $category_id, $exclude_id = null) {
        if ($exclude_id) {
            $sql = "SELECT COUNT(*) as count FROM subcategories WHERE subcategory_name = ? AND category_id = ? AND subcategory_id != ?";
            $result = $this->executeQuerySingle($sql, [$subcategory_name, $category_id, $exclude_id]);
        } else {
            $sql = "SELECT COUNT(*) as count FROM subcategories WHERE subcategory_name = ? AND category_id = ?";
            $result = $this->executeQuerySingle($sql, [$subcategory_name, $category_id]);
        }
        return $result['count'] > 0;
    }
}
?>


