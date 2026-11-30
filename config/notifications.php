<?php
/**
 * GoDrive Notification System Helper
 * Handles creating, reading, and managing user notifications.
 */

// Ensure notification table exists automatically
function ensure_notifications_table() {
    static $checked = false;
    if ($checked) return;
    try {
        $db = getDB();
        $sql = "CREATE TABLE IF NOT EXISTS `notifications` (
          `id`         INT AUTO_INCREMENT PRIMARY KEY,
          `user_id`    INT NOT NULL,
          `type`       ENUM('booking_created','booking_approved','booking_rejected','booking_completed','booking_cancelled','general') NOT NULL DEFAULT 'general',
          `title`      VARCHAR(150) NOT NULL,
          `message`    TEXT NOT NULL,
          `link`       VARCHAR(255) DEFAULT '',
          `is_read`    TINYINT(1) NOT NULL DEFAULT 0,
          `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
          FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
          INDEX `idx_user_read` (`user_id`, `is_read`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";
        $db->exec($sql);
        $checked = true;
    } catch (Exception $e) {
        // Silent catch
    }
}

/**
 * Create a notification for a specific user.
 */
function create_notification($user_id, $type, $title, $message, $link = '') {
    ensure_notifications_table();
    try {
        $db = getDB();
        $stmt = $db->prepare("INSERT INTO notifications (user_id, type, title, message, link) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $type, $title, $message, $link]);
    } catch (Exception $e) {
        // Silent
    }
}

/**
 * Count unread notifications for a user.
 */
function count_unread_notifications($user_id) {
    ensure_notifications_table();
    try {
        $db = getDB();
        $stmt = $db->prepare("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0");
        $stmt->execute([$user_id]);
        return (int)$stmt->fetchColumn();
    } catch (Exception $e) {
        return 0;
    }
}

/**
 * Get recent notifications for a user (for dropdown).
 */
function get_recent_notifications($user_id, $limit = 6) {
    ensure_notifications_table();
    try {
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT " . (int)$limit);
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    } catch (Exception $e) {
        return [];
    }
}

/**
 * Get all notifications for a user.
 */
function get_all_notifications($user_id) {
    ensure_notifications_table();
    try {
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC");
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    } catch (Exception $e) {
        return [];
    }
}

/**
 * Mark a single notification as read.
 */
function mark_notification_read($notif_id, $user_id) {
    ensure_notifications_table();
    try {
        $db = getDB();
        $stmt = $db->prepare("UPDATE notifications SET is_read = 1 WHERE id = ? AND user_id = ?");
        $stmt->execute([$notif_id, $user_id]);
    } catch (Exception $e) {}
}

/**
 * Mark all notifications as read for a user.
 */
function mark_all_notifications_read($user_id) {
    ensure_notifications_table();
    try {
        $db = getDB();
        $stmt = $db->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ?");
        $stmt->execute([$user_id]);
    } catch (Exception $e) {}
}

/**
 * Delete a notification.
 */
function delete_notification($notif_id, $user_id) {
    ensure_notifications_table();
    try {
        $db = getDB();
        $stmt = $db->prepare("DELETE FROM notifications WHERE id = ? AND user_id = ?");
        $stmt->execute([$notif_id, $user_id]);
    } catch (Exception $e) {}
}

/**
 * Clear all notifications for a user.
 */
function delete_all_notifications($user_id) {
    ensure_notifications_table();
    try {
        $db = getDB();
        $stmt = $db->prepare("DELETE FROM notifications WHERE user_id = ?");
        $stmt->execute([$user_id]);
    } catch (Exception $e) {}
}

/**
 * Return style parameters based on type.
 */
function get_notification_style($type) {
    $map = [
        'booking_created'   => ['icon' => 'fa-calendar-plus',    'color' => '#3B82F6', 'bg' => 'rgba(59,130,246,0.15)'],
        'booking_approved'  => ['icon' => 'fa-circle-check',     'color' => '#22C55E', 'bg' => 'rgba(34,197,94,0.15)'],
        'booking_rejected'  => ['icon' => 'fa-circle-xmark',     'color' => '#EF4444', 'bg' => 'rgba(239,68,68,0.15)'],
        'booking_completed' => ['icon' => 'fa-flag-checkered',   'color' => '#8B5CF6', 'bg' => 'rgba(139,92,246,0.15)'],
        'booking_cancelled' => ['icon' => 'fa-ban',              'color' => '#F59E0B', 'bg' => 'rgba(245,158,11,0.15)'],
        'general'           => ['icon' => 'fa-bell',             'color' => '#38BDF8', 'bg' => 'rgba(56,189,248,0.15)'],
    ];
    return $map[$type] ?? $map['general'];
}

/**
 * Relative time helper function.
 */
function time_elapsed_string($datetime, $full = false) {
    $now = new DateTime;
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    $diff->w = floor($diff->d / 7);
    $diff->d -= $diff->w * 7;

    $string = array(
        'y' => 'year',
        'm' => 'month',
        'w' => 'week',
        'd' => 'day',
        'h' => 'hour',
        'i' => 'min',
        's' => 'sec',
    );
    foreach ($string as $k => &$v) {
        if ($diff->$k) {
            $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
        } else {
            unset($string[$k]);
        }
    }

    if (!$full) $string = array_slice($string, 0, 1);
    return $string ? implode(', ', $string) . ' ago' : 'just now';
}
