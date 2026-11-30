<?php
$admin_info = get_logged_admin();
$db = getDB();
$pending_bookings_count = 0;
try {
    $stmt_p = $db->query("SELECT COUNT(*) FROM bookings WHERE booking_status = 'Pending'");
    $pending_bookings_count = (int)$stmt_p->fetchColumn();
} catch (Exception $e) {}
?>
<nav class="admin-navbar">
  <div class="d-flex align-items-center gap-3">
    <button id="admin-sidebar-toggle" class="btn btn-light d-md-none"><i class="fa-solid fa-bars"></i></button>
    <a href="<?php echo BASE_URL; ?>" target="_blank" class="btn btn-sm btn-outline-warning"><i class="fa-solid fa-globe me-1"></i> View Live Site</a>
  </div>

  <div class="d-flex align-items-center gap-2">
    <!-- Admin Pending Reservations Notification Quick Link -->
    <a href="<?php echo ADMIN_URL; ?>bookings.php?status=Pending" class="btn btn-light position-relative rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;" title="Pending Booking Requests">
      <i class="fa-solid fa-bell text-warning"></i>
      <?php if ($pending_bookings_count > 0): ?>
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">
          <?php echo $pending_bookings_count; ?>
        </span>
      <?php endif; ?>
    </a>

    <!-- Admin User Menu -->
    <div class="dropdown">
      <button class="btn btn-light dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="fa-solid fa-user-shield text-warning"></i>
        <span class="fw-semibold small"><?php echo sanitize($admin_info['name'] ?? 'Admin'); ?></span>
      </button>
      <ul class="dropdown-menu dropdown-menu-end shadow border-0">
        <li><a class="dropdown-item" href="<?php echo ADMIN_URL; ?>settings.php"><i class="fa-solid fa-sliders me-2"></i> Settings</a></li>
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item text-danger" href="<?php echo ADMIN_URL; ?>logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</a></li>
      </ul>
    </div>
  </div>
</nav>
