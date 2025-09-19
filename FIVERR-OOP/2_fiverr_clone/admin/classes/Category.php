<?php  
require_once 'Database.php';
class Category extends Database {
    public function createCategory($category_name, $category_description = '') {
        $sql = "INSERT INTO categories (category_name, category_description) VALUES (?, ?)";
        return $this->executeNonQuery($sql, [$category_name, $category_description]);
    }
    public function getCategories($id = null) {
        if ($id) {
            $sql = "SELECT * FROM categories WHERE category_id = ?";
            return $this->executeQuerySingle($sql, [$id]);
        }
        $sql = "SELECT * FROM categories ORDER BY category_name ASC";
        return $this->executeQuery($sql);
    }
    public function updateCategory($id, $category_name, $category_description = '') {
        $sql = "UPDATE categories SET category_name = ?, category_description = ? WHERE category_id = ?";
        return $this->executeNonQuery($sql, [$category_name, $category_description, $id]);
    }
    public function deleteCategory($id) {
        $sql = "DELETE FROM categories WHERE category_id = ?";
        return $this->executeNonQuery($sql, [$id]);
    }
    public function categoryNameExists($category_name, $exclude_id = null) {
        if ($exclude_id) {
            $sql = "SELECT COUNT(*) as count FROM categories WHERE category_name = ? AND category_id != ?";
            $result = $this->executeQuerySingle($sql, [$category_name, $exclude_id]);
        } else {
            $sql = "SELECT COUNT(*) as count FROM categories WHERE category_name = ?";
            $result = $this->executeQuerySingle($sql, [$category_name]);
        }
        return $result['count'] > 0;
    }
}
?>


