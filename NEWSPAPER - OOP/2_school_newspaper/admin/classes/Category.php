<?php
require_once 'Database.php';

class Category extends Database {
    
    /**
     * Create a new category
     * @param string $name The category name
     * @param string $description Optional description
     * @param string $color Optional color code (hex)
     * @return int The ID of the newly created category
     */
    public function createCategory($name, $description = null, $color = '#6CCFF6') {
        $sql = "INSERT INTO categories (name, description, color) VALUES (?, ?, ?)";
        return $this->executeNonQuery($sql, [$name, $description, $color]);
    }
    
    /**
     * Get all categories
     * @return array Array of categories
     */
    public function getAllCategories() {
        $sql = "SELECT * FROM categories ORDER BY name ASC";
        return $this->executeQuery($sql);
    }
    
    /**
     * Get a specific category by ID
     * @param int $id The category ID
     * @return array|null The category data or null if not found
     */
    public function getCategoryById($id) {
        $sql = "SELECT * FROM categories WHERE category_id = ?";
        return $this->executeQuerySingle($sql, [$id]);
    }
    
    /**
     * Update a category
     * @param int $id The category ID
     * @param string $name The new name
     * @param string $description The new description
     * @param string $color The new color
     * @return bool True if successful, false otherwise
     */
    public function updateCategory($id, $name, $description = null, $color = '#6CCFF6') {
        $sql = "UPDATE categories SET name = ?, description = ?, color = ? WHERE category_id = ?";
        return $this->executeNonQuery($sql, [$name, $description, $color, $id]);
    }
    
    /**
     * Delete a category
     * @param int $id The category ID
     * @return bool True if successful, false otherwise
     */
    public function deleteCategory($id) {
        $sql = "DELETE FROM categories WHERE category_id = ?";
        return $this->executeNonQuery($sql, [$id]);
    }
    
    /**
     * Check if a category name already exists
     * @param string $name The category name
     * @param int $exclude_id Optional category ID to exclude from check
     * @return bool True if name exists, false otherwise
     */
    public function categoryNameExists($name, $exclude_id = null) {
        $sql = "SELECT COUNT(*) as count FROM categories WHERE name = ?";
        $params = [$name];
        
        if ($exclude_id) {
            $sql .= " AND category_id != ?";
            $params[] = $exclude_id;
        }
        
        $result = $this->executeQuerySingle($sql, $params);
        return $result['count'] > 0;
    }
    
    /**
     * Get categories with article counts
     * @return array Array of categories with article counts
     */
    public function getCategoriesWithCounts() {
        $sql = "SELECT c.*, COUNT(a.article_id) as article_count 
                FROM categories c 
                LEFT JOIN articles a ON c.category_id = a.category_id 
                GROUP BY c.category_id 
                ORDER BY c.name ASC";
        return $this->executeQuery($sql);
    }
}
?>
