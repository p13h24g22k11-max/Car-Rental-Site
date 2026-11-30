<?php
$page_title = "My Notifications";
require_once __DIR__ . '/config/helpers.php';
require_once __DIR__ . '/config/notifications.php';
require_user_login();

$user = get_logged_user();
$user_id = $user['id'];

// Handle notification actions
$action = $_GET['action'] ?? '';
$notif_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($action === 'read' && $notif_id > 0) {
    // Fetch notification link before marking read
    $db = getDB();
    $stmt = $db->prepare("SELECT link FROM notifications WHERE id = ? AND user_id = ?");
    $stmt->execute([$notif_id, $user_id]);
    $link = $stmt->fetchColumn();

    mark_notification_read($notif_id, $user_id);
    
    if (!empty($link)) {
        redirect($link);
    } else {
        redirect(BASE_URL . 'notifications.php');
    }
}

if ($action === 'mark_all_read') {
    mark_all_notifications_read($user_id);
    set_flash('success', 'All notifications marked as read.');
    redirect(BASE_URL . 'notifications.php');
}

if ($action === 'delete' && $notif_id > 0) {
    delete_notification($notif_id, $user_id);
    set_flash('success', 'Notification deleted.');
    redirect(BASE_URL . 'notifications.php');
}

if ($action === 'clear_all') {
    delete_all_notifications($user_id);
    set_flash('success', 'All notifications cleared.');
    redirect(BASE_URL . 'notifications.php');
}

$all_notifications = get_all_notifications($user_id);
$unread_count = count_unread_notifications($user_id);

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div class="py-4 text-white mb-4" style="background: linear-gradient(135deg, #050C1A 0%, #0D1B2E 100%); border-bottom: 1px solid rgba(59, 130, 246, 0.2);">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center">
      <div>
        <h2 class="fw-bold text-warning mb-1"><i class="fa-solid fa-bell me-2"></i> Notifications Center</h2>
        <p class="text-muted mb-0">Stay updated on your vehicle reservations, approval status, and trip updates.</p>
      </div>
      <div>
        <?php if ($unread_count > 0): ?>
          <a href="notifications.php?action=mark_all_read" class="btn btn-outline-warning me-2">
            <i class="fa-solid fa-check-double me-1"></i> Mark All as Read
          </a>
        <?php endif; ?>
        <?php if (!empty($all_notifications)): ?>
          <a href="notifications.php?action=clear_all" class="btn btn-outline-danger" onclick="return confirm('Are you sure you want to clear all notifications?');">
            <i class="fa-solid fa-trash me-1"></i> Clear All
          </a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<div class="container mb-5">
  <div class="row g-4">
    <!-- Sidebar nav -->
    <div class="col-lg-3">
      <div class="bg-white rounded-4 p-3 shadow-sm border mb-4">
        <div class="list-group list-group-flush rounded-3">
          <a href="dashboard.php" class="list-group-item list-group-item-action py-3 px-3"><i class="fa-solid fa-gauge me-2 text-warning"></i> Dashboard</a>
          <a href="my-bookings.php" class="list-group-item list-group-item-action py-3 px-3"><i class="fa-solid fa-calendar-check me-2 text-warning"></i> My Bookings</a>
          <a href="notifications.php" class="list-group-item list-group-item-action active py-3 px-3 d-flex justify-content-between align-items-center fw-bold">
            <span><i class="fa-solid fa-bell me-2"></i> Notifications</span>
            <?php if ($unread_count > 0): ?>
              <span class="badge bg-danger rounded-pill"><?php echo $unread_count; ?></span>
            <?php endif; ?>
          </a>
          <a href="wishlist.php" class="list-group-item list-group-item-action py-3 px-3"><i class="fa-solid fa-heart me-2 text-warning"></i> Wishlist</a>
          <a href="profile.php" class="list-group-item list-group-item-action py-3 px-3"><i class="fa-solid fa-user-gear me-2 text-warning"></i> Profile Settings</a>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div class="col-lg-9">
      <div class="bg-white rounded-4 p-4 p-md-5 shadow-sm border">
        <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
          <h4 class="fw-bold mb-0 text-white">Your Activity Alerts</h4>
          <span class="badge bg-dark text-warning px-3 py-2 fs-6 rounded-3"><?php echo count($all_notifications); ?> Total</span>
        </div>

        <?php if (!empty($all_notifications)): ?>
          <div class="d-flex flex-column gap-3">
            <?php foreach ($all_notifications as $notif): 
              $style = get_notification_style($notif['type']);
              $is_unread = !$notif['is_read'];
            ?>
              <div class="p-3 p-md-4 rounded-4 border transition-all position-relative <?php echo $is_unread ? 'border-primary shadow-sm' : 'border-secondary'; ?>" 
                   style="background: <?php echo $is_unread ? 'rgba(59, 130, 246, 0.12)' : '#0D1B2E'; ?>;">
                <div class="d-flex gap-3 align-items-start">
                  <!-- Icon -->
                  <div class="rounded-circle p-3 d-flex align-items-center justify-content-center flex-shrink-0" 
                       style="width: 48px; height: 48px; background: <?php echo $style['bg']; ?>; color: <?php echo $style['color']; ?>; font-size: 1.25rem;">
                    <i class="fa-solid <?php echo $style['icon']; ?>"></i>
                  </div>

                  <!-- Text Body -->
                  <div class="flex-grow-1">
                    <div class="d-flex justify-content-between align-items-center flex-wrap mb-1 gap-2">
                      <h5 class="fw-bold mb-0 text-white <?php echo $is_unread ? 'text-primary' : ''; ?>">
                        <?php echo sanitize($notif['title']); ?>
                        <?php if ($is_unread): ?>
                          <span class="badge bg-primary text-white ms-2 align-middle" style="font-size: 0.70rem;">NEW</span>
                        <?php endif; ?>
                      </h5>
                      <small class="text-muted"><i class="fa-regular fa-clock me-1"></i><?php echo time_elapsed_string($notif['created_at']); ?> (<?php echo date('M d, Y h:i A', strtotime($notif['created_at'])); ?>)</small>
                    </div>

                    <p class="text-light mb-2" style="font-size: 0.95rem; line-height: 1.5; color: #CBD5E1 !important;"><?php echo sanitize($notif['message']); ?></p>

                    <div class="d-flex gap-2 align-items-center">
                      <?php if (!empty($notif['link'])): ?>
                        <a href="notifications.php?action=read&id=<?php echo $notif['id']; ?>" class="btn btn-sm btn-gold">
                          View Details <i class="fa-solid fa-arrow-right me-1"></i>
                        </a>
                      <?php endif; ?>
                      <?php if ($is_unread): ?>
                        <a href="notifications.php?action=read&id=<?php echo $notif['id']; ?>" class="btn btn-sm btn-outline-secondary">
                          <i class="fa-solid fa-check me-1"></i> Mark as Read
                        </a>
                      <?php endif; ?>
                      <a href="notifications.php?action=delete&id=<?php echo $notif['id']; ?>" class="btn btn-sm btn-link text-danger text-decoration-none ms-auto" title="Delete">
                        <i class="fa-solid fa-trash-can me-1"></i> Delete
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <div class="text-center py-5">
            <div class="bg-light rounded-circle d-inline-flex p-4 mb-3 text-muted">
              <i class="fa-solid fa-bell-slash fs-1"></i>
            </div>
            <h5 class="fw-bold text-white">No Notifications</h5>
            <p class="text-muted">You're all caught up! You will receive notifications here when you make or update car reservations.</p>
            <a href="cars.php" class="btn btn-gold px-4 py-2 mt-2"><i class="fa-solid fa-car me-2"></i> Browse Cars to Book</a>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
