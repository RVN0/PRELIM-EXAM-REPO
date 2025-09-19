<?php  

require_once 'Database.php';
require_once 'User.php';
/**
 * Class for handling Article-related operations.
 * Inherits CRUD methods from the Database class.
 */
class Article extends Database {
    /**
     * Creates a new article.
     * @param string $title The article title.
     * @param string $content The article content.
     * @param int $author_id The ID of the author.
     * @param bool $is_admin Whether this is an admin article.
     * @param string|null $image_path The path to the uploaded image.
     * @param int|null $category_id The ID of the category.
     * @return int The ID of the newly created article.
     */
    public function createArticle($title, $content, $author_id, $is_admin = false, $image_path = null, $category_id = null) {
        $sql = "INSERT INTO articles (title, content, image_path, author_id, is_active, is_admin, category_id) VALUES (?, ?, ?, ?, 1, ?, ?)";
        return $this->executeNonQuery($sql, [$title, $content, $image_path, $author_id, $is_admin ? 1 : 0, $category_id]);
    }

    /**
     * Retrieves articles from the database.
     * @param int|null $id The article ID to retrieve, or null for all articles.
     * @return array
     */
    public function getArticles($id = null) {
        if ($id) {
            $sql = "SELECT a.*, u.username, c.name as category_name, c.color as category_color 
                    FROM articles a 
                    JOIN users u ON a.author_id = u.user_id 
                    LEFT JOIN categories c ON a.category_id = c.category_id 
                    WHERE a.article_id = ?";
            return $this->executeQuerySingle($sql, [$id]);
        }
        $sql = "SELECT a.*, u.username, c.name as category_name, c.color as category_color 
                FROM articles a 
                JOIN users u ON a.author_id = u.user_id 
                LEFT JOIN categories c ON a.category_id = c.category_id 
                ORDER BY a.created_at DESC";

        return $this->executeQuery($sql);
    }

    public function getActiveArticles($id = null) {
        if ($id) {
            $sql = "SELECT a.*, u.username, c.name as category_name, c.color as category_color 
                    FROM articles a 
                    JOIN users u ON a.author_id = u.user_id 
                    LEFT JOIN categories c ON a.category_id = c.category_id 
                    WHERE a.article_id = ?";
            return $this->executeQuerySingle($sql, [$id]);
        }
        $sql = "SELECT a.*, u.username, c.name as category_name, c.color as category_color 
                FROM articles a 
                JOIN users u ON a.author_id = u.user_id 
                LEFT JOIN categories c ON a.category_id = c.category_id 
                WHERE a.is_active = 1 ORDER BY a.created_at DESC";
                
        return $this->executeQuery($sql);
    }


    public function getArticlesByUserID($user_id) {
        $sql = "SELECT a.*, u.username, c.name as category_name, c.color as category_color 
                FROM articles a 
                JOIN users u ON a.author_id = u.user_id 
                LEFT JOIN categories c ON a.category_id = c.category_id 
                WHERE a.author_id = ? ORDER BY a.created_at DESC";
        return $this->executeQuery($sql, [$user_id]);
    }

    /**
     * Get a specific article by its ID
     * @param int $id The article ID
     * @return array|null The article data or null if not found
     */
    public function getArticleById($id) {
        $sql = "SELECT * FROM articles WHERE article_id = ?";
        return $this->executeQuerySingle($sql, [$id]);
    }

    /**
     * Updates an article.
     * @param int $id The article ID to update.
     * @param string $title The new title.
     * @param string $content The new content.
     * @param int|null $category_id The new category ID.
     * @return int The number of affected rows.
     */
    public function updateArticle($id, $title, $content, $category_id = null) {
        $sql = "UPDATE articles SET title = ?, content = ?, category_id = ? WHERE article_id = ?";
        return $this->executeNonQuery($sql, [$title, $content, $category_id, $id]);
    }
    
    /**
     * Toggles the visibility (is_active status) of an article.
     * This operation is restricted to admin users only.
     * @param int $id The article ID to update.
     * @param bool $is_active The new visibility status.
     * @return int The number of affected rows.
     */
    public function updateArticleVisibility($id, $is_active) {
        $sql = "UPDATE articles SET is_active = ? WHERE article_id = ?";
        return $this->executeNonQuery($sql, [$is_active, $id]);
    }


    /**
     * Deletes an article.
     * @param int $id The article ID to delete.
     * @return int The number of affected rows.
     */
    public function deleteArticle($id) {
        $sql = "DELETE FROM articles WHERE article_id = ?";
        return $this->executeNonQuery($sql, [$id]);
    }

    /**
     * Handles image upload for articles.
     * @param array $file The $_FILES array element for the image.
     * @return string|false The path to the uploaded image or false on failure.
     */
    public function uploadImage($file) {
        // Check if file was uploaded
        if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
            return false;
        }

        // Validate file type
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $file_type = $file['type'];
        
        if (!in_array($file_type, $allowed_types)) {
            return false;
        }

        // Validate file size (max 5MB)
        $max_size = 5 * 1024 * 1024; // 5MB
        if ($file['size'] > $max_size) {
            return false;
        }

        // Generate unique filename
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '_' . time() . '.' . $extension;
        
        // Set upload directory
        $upload_dir = __DIR__ . '/../../uploads/articles/';
        
        // Ensure directory exists
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        $upload_path = $upload_dir . $filename;
        
        // Move uploaded file
        if (move_uploaded_file($file['tmp_name'], $upload_path)) {
            return 'uploads/articles/' . $filename;
        }

        return false;
    }

    /**
     * Deletes an image file from the server.
     * @param string $image_path The path to the image file.
     * @return bool True if successful, false otherwise.
     */
    public function deleteImage($image_path) {
        if ($image_path && file_exists(__DIR__ . '/../../' . $image_path)) {
            return unlink(__DIR__ . '/../../' . $image_path);
        }
        return true; // Return true if file doesn't exist
    }
}
?>