<?php
require_once __DIR__ . '/../config/notifications.php';
$current_page = basename($_SERVER['PHP_SELF']);
$logged_user = get_logged_user();

if ($logged_user) {
    $unread_count = count_unread_notifications($logged_user['id']);
    $recent_notifications = get_recent_notifications($logged_user['id'], 5);
}
?>
<nav class="navbar navbar-expand-lg navbar-godrive sticky-top">
  <div class="container">
    <!-- Brand Logo -->
    <a class="navbar-brand" href="<?php echo BASE_URL; ?>index.php">
      <img src="<?php echo BASE_URL; ?>logo.jpg" alt="GoDrive Logo" onerror="this.src='<?php echo BASE_URL; ?>assets/images/logo.jpg'">
    </a>

    <!-- Mobile Toggler -->
    <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarGoDrive" aria-controls="navbarGoDrive" aria-expanded="false" aria-label="Toggle navigation">
      <i class="fa-solid fa-bars text-dark fs-3"></i>
    </button>

    <!-- Menu Links -->
    <div class="collapse navbar-collapse" id="navbarGoDrive">
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link <?php echo ($current_page === 'index.php') ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo ($current_page === 'cars.php' || $current_page === 'car-details.php') ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>cars.php">Fleet & Cars</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo ($current_page === 'services.php') ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>services.php">Services</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo ($current_page === 'about.php') ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>about.php">About Us</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php echo ($current_page === 'contact.php') ? 'active' : ''; ?>" href="<?php echo BASE_URL; ?>contact.php">Contact</a>
        </li>
      </ul>

      <!-- User Auth Actions -->
      <div class="d-flex align-items-center gap-3">
        <?php if ($logged_user): ?>
          <!-- 🔔 Notifications Bell Dropdown -->
          <div class="dropdown">
            <button class="btn btn-outline-light position-relative rounded-circle p-2 d-flex align-items-center justify-content-center" type="button" id="notifDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="width: 42px; height: 42px; border-color: rgba(255,255,255,0.2);">
              <i class="fa-solid fa-bell text-warning fs-5"></i>
              <?php if ($unread_count > 0): ?>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-light" style="font-size: 0.70rem;">
                  <?php echo $unread_count > 99 ? '99+' : $unread_count; ?>
                  <span class="visually-hidden">unread notifications</span>
                </span>
              <?php endif; ?>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 p-0 rounded-4" aria-labelledby="notifDropdown" style="width: 360px; max-width: 90vw; background: #0D1B2E; color: #E2E8F0;">
              <li class="p-3 border-bottom border-secondary d-flex justify-content-between align-items-center" style="background: rgba(255,255,255,0.03); border-top-left-radius: 1rem; border-top-right-radius: 1rem;">
                <div class="d-flex align-items-center gap-2">
                  <i class="fa-solid fa-bell text-warning"></i>
                  <span class="fw-bold text-white mb-0">Notifications</span>
                  <?php if ($unread_count > 0): ?>
                    <span class="badge bg-warning text-dark fw-bold"><?php echo $unread_count; ?> New</span>
                  <?php endif; ?>
                </div>
                <?php if ($unread_count > 0): ?>
                  <a href="<?php echo BASE_URL; ?>notifications.php?action=mark_all_read" class="small text-warning text-decoration-none hover-underline"><i class="fa-solid fa-check-double me-1"></i> Mark read</a>
                <?php endif; ?>
              </li>

              <div style="max-height: 320px; overflow-y: auto;">
                <?php if (!empty($recent_notifications)): ?>
                  <?php foreach ($recent_notifications as $notif): 
                    $style = get_notification_style($notif['type']);
                    $is_unread = !$notif['is_read'];
                  ?>
                    <li>
                      <a class="dropdown-item p-3 border-bottom border-secondary d-flex gap-3 align-items-start text-wrap <?php echo $is_unread ? 'bg-dark-subtle' : ''; ?>" 
                         href="<?php echo BASE_URL; ?>notifications.php?action=read&id=<?php echo $notif['id']; ?>" 
                         style="background: <?php echo $is_unread ? 'rgba(59, 130, 246, 0.08)' : 'transparent'; ?>; color: #CBD5E1; transition: background 0.2s;">
                        <div class="rounded-circle p-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px; background: <?php echo $style['bg']; ?>; color: <?php echo $style['color']; ?>;">
                          <i class="fa-solid <?php echo $style['icon']; ?>"></i>
                        </div>
                        <div class="flex-grow-1">
                          <div class="d-flex justify-content-between align-items-center mb-1">
                            <strong class="text-white small <?php echo $is_unread ? 'fw-bold' : ''; ?>"><?php echo sanitize($notif['title']); ?></strong>
                            <small class="text-muted ms-2" style="font-size: 0.72rem;"><?php echo time_elapsed_string($notif['created_at']); ?></small>
                          </div>
                          <p class="mb-0 text-muted small text-truncate-2" style="font-size: 0.82rem; line-height: 1.3;"><?php echo sanitize($notif['message']); ?></p>
                        </div>
                        <?php if ($is_unread): ?>
                          <span class="rounded-circle bg-warning flex-shrink-0 mt-1" style="width: 8px; height: 8px;" title="Unread"></span>
                        <?php endif; ?>
                      </a>
                    </li>
                  <?php endforeach; ?>
                <?php else: ?>
                  <li class="p-4 text-center text-muted">
                    <i class="fa-solid fa-bell-slash fs-3 d-block mb-2 opacity-50"></i>
                    <small>No notifications yet</small>
                  </li>
                <?php endif; ?>
              </div>

              <li class="p-2 text-center border-top border-secondary bg-dark-subtle" style="border-bottom-left-radius: 1rem; border-bottom-right-radius: 1rem;">
                <a href="<?php echo BASE_URL; ?>notifications.php" class="btn btn-sm btn-link text-warning fw-bold text-decoration-none w-100">
                  View All Notifications <i class="fa-solid fa-arrow-right ms-1"></i>
                </a>
              </li>
            </ul>
          </div>

          <!-- User Menu Dropdown -->
          <div class="dropdown">
            <button class="btn btn-outline-gold dropdown-toggle d-flex align-items-center gap-2" type="button" id="userMenuDropdown" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="fa-solid fa-user-circle"></i>
              <span><?php echo sanitize($logged_user['name']); ?></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0" aria-labelledby="userMenuDropdown">
              <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>dashboard.php"><i class="fa-solid fa-gauge me-2 text-warning"></i> Dashboard</a></li>
              <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>my-bookings.php"><i class="fa-solid fa-calendar-check me-2 text-warning"></i> My Bookings</a></li>
              <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>notifications.php"><i class="fa-solid fa-bell me-2 text-warning"></i> Notifications <?php if ($unread_count > 0): ?><span class="badge bg-danger ms-1"><?php echo $unread_count; ?></span><?php endif; ?></a></li>
              <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>wishlist.php"><i class="fa-solid fa-heart me-2 text-warning"></i> Wishlist</a></li>
              <li><a class="dropdown-item" href="<?php echo BASE_URL; ?>profile.php"><i class="fa-solid fa-id-card me-2 text-warning"></i> Edit Profile</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item text-danger" href="<?php echo BASE_URL; ?>logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</a></li>
            </ul>
          </div>
        <?php else: ?>
          <a href="<?php echo BASE_URL; ?>login.php" class="btn btn-outline-gold">Login</a>
          <a href="<?php echo BASE_URL; ?>register.php" class="btn btn-gold">Register</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
