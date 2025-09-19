<?php
require_once 'Database.php';

class EditRequest extends Database {
    
    /**
     * Create a new edit request
     * @param int $article_id The ID of the article
     * @param int $requester_id The ID of the user requesting edit access
     * @param int $author_id The ID of the article author
     * @param string $message Optional message from the requester
     * @return int The ID of the newly created request
     */
    public function createEditRequest($article_id, $requester_id, $author_id, $message = null) {
        $sql = "INSERT INTO edit_requests (article_id, requester_id, author_id, message) VALUES (?, ?, ?, ?)";
        return $this->executeNonQuery($sql, [$article_id, $requester_id, $author_id, $message]);
    }
    
    /**
     * Get all edit requests for a specific author
     * @param int $author_id The ID of the author
     * @param string $status Filter by status (pending, accepted, rejected)
     * @return array Array of edit requests
     */
    public function getEditRequestsForAuthor($author_id, $status = null) {
        $sql = "SELECT er.*, a.title as article_title, a.content as article_content, 
                       a.image_path as article_image, u.username as requester_username,
                       u.email as requester_email
                FROM edit_requests er
                JOIN articles a ON er.article_id = a.article_id
                JOIN users u ON er.requester_id = u.user_id
                WHERE er.author_id = ?";
        $params = [$author_id];
        
        if ($status) {
            $sql .= " AND er.status = ?";
            $params[] = $status;
        }
        
        $sql .= " ORDER BY er.created_at DESC";
        
        return $this->executeQuery($sql, $params);
    }
    
    /**
     * Get all edit requests made by a specific user
     * @param int $requester_id The ID of the requester
     * @param string $status Filter by status (pending, accepted, rejected)
     * @return array Array of edit requests
     */
    public function getEditRequestsByUser($requester_id, $status = null) {
        $sql = "SELECT er.*, a.title as article_title, a.content as article_content,
                       a.image_path as article_image, u.username as author_username
                FROM edit_requests er
                JOIN articles a ON er.article_id = a.article_id
                JOIN users u ON er.author_id = u.user_id
                WHERE er.requester_id = ?";
        $params = [$requester_id];
        
        if ($status) {
            $sql .= " AND er.status = ?";
            $params[] = $status;
        }
        
        $sql .= " ORDER BY er.created_at DESC";
        
        return $this->executeQuery($sql, $params);
    }
    
    /**
     * Update the status of an edit request
     * @param int $request_id The ID of the request
     * @param string $status The new status (accepted, rejected)
     * @return bool True if successful, false otherwise
     */
    public function updateRequestStatus($request_id, $status) {
        $sql = "UPDATE edit_requests SET status = ? WHERE request_id = ?";
        return $this->executeNonQuery($sql, [$status, $request_id]);
    }
    
    /**
     * Get articles that a user has edit access to
     * @param int $user_id The ID of the user
     * @return array Array of articles with edit access
     */
    public function getSharedArticles($user_id) {
        $sql = "SELECT DISTINCT a.*, u.username as author_username, er.created_at as access_granted_at, 
                       c.name as category_name, c.color as category_color
                FROM articles a
                JOIN edit_requests er ON a.article_id = er.article_id
                JOIN users u ON a.author_id = u.user_id
                LEFT JOIN categories c ON a.category_id = c.category_id
                WHERE er.requester_id = ? AND er.status = 'accepted'
                ORDER BY er.created_at DESC";
        
        return $this->executeQuery($sql, [$user_id]);
    }
    
    /**
     * Check if a user has already requested edit access to an article
     * @param int $article_id The ID of the article
     * @param int $requester_id The ID of the requester
     * @return bool True if request exists, false otherwise
     */
    public function hasRequestedEditAccess($article_id, $requester_id) {
        $sql = "SELECT COUNT(*) as count FROM edit_requests 
                WHERE article_id = ? AND requester_id = ? AND status = 'pending'";
        $result = $this->executeQuerySingle($sql, [$article_id, $requester_id]);
        return $result['count'] > 0;
    }
    
    /**
     * Check if a user has edit access to an article
     * @param int $article_id The ID of the article
     * @param int $user_id The ID of the user
     * @return bool True if user has edit access, false otherwise
     */
    public function hasEditAccess($article_id, $user_id) {
        $sql = "SELECT COUNT(*) as count FROM edit_requests 
                WHERE article_id = ? AND requester_id = ? AND status = 'accepted'";
        $result = $this->executeQuerySingle($sql, [$article_id, $user_id]);
        return $result['count'] > 0;
    }
    
    /**
     * Get a specific edit request by ID
     * @param int $request_id The ID of the request
     * @return array|null The request data or null if not found
     */
    public function getEditRequestById($request_id) {
        $sql = "SELECT er.*, a.title as article_title, u.username as requester_username
                FROM edit_requests er
                JOIN articles a ON er.article_id = a.article_id
                JOIN users u ON er.requester_id = u.user_id
                WHERE er.request_id = ?";
        return $this->executeQuerySingle($sql, [$request_id]);
    }
}
?>
