<?php
require_once 'Database.php';

class Notification extends Database {
    
    /**
     * Create a new notification for a user
     * @param int $user_id The ID of the user to notify
     * @param string $message The notification message
     * @param string $type The type of notification (info, warning, error, success)
     * @return bool True if successful, false otherwise
     */
    public function createNotification($user_id, $message, $type = 'info') {
        $sql = "INSERT INTO notifications (user_id, message, type) VALUES (?, ?, ?)";
        return $this->executeNonQuery($sql, [$user_id, $message, $type]);
    }
    
    /**
     * Get all notifications for a specific user
     * @param int $user_id The ID of the user
     * @param bool $unread_only Whether to get only unread notifications
     * @return array Array of notifications
     */
    public function getUserNotifications($user_id, $unread_only = false) {
        $sql = "SELECT * FROM notifications WHERE user_id = ?";
        $params = [$user_id];
        
        if ($unread_only) {
            $sql .= " AND is_read = 0";
        }
        
        $sql .= " ORDER BY created_at DESC";
        
        return $this->executeQuery($sql, $params);
    }
    
    /**
     * Mark a notification as read
     * @param int $notification_id The ID of the notification
     * @return bool True if successful, false otherwise
     */
    public function markAsRead($notification_id) {
        $sql = "UPDATE notifications SET is_read = 1 WHERE notification_id = ?";
        return $this->executeNonQuery($sql, [$notification_id]);
    }
    
    /**
     * Mark all notifications as read for a user
     * @param int $user_id The ID of the user
     * @return bool True if successful, false otherwise
     */
    public function markAllAsRead($user_id) {
        $sql = "UPDATE notifications SET is_read = 1 WHERE user_id = ?";
        return $this->executeNonQuery($sql, [$user_id]);
    }
    
    /**
     * Get the count of unread notifications for a user
     * @param int $user_id The ID of the user
     * @return int Number of unread notifications
     */
    public function getUnreadCount($user_id) {
        $sql = "SELECT COUNT(*) as count FROM notifications WHERE user_id = ? AND is_read = 0";
        $result = $this->executeQuerySingle($sql, [$user_id]);
        return $result['count'] ?? 0;
    }
    
    /**
     * Delete a notification
     * @param int $notification_id The ID of the notification
     * @return bool True if successful, false otherwise
     */
    public function deleteNotification($notification_id) {
        $sql = "DELETE FROM notifications WHERE notification_id = ?";
        return $this->executeNonQuery($sql, [$notification_id]);
    }
}
?>
