<?php
$admin_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="admin-sidebar">
  <div class="admin-sidebar-header">
    <a href="<?php echo ADMIN_URL; ?>dashboard.php">
      <img src="<?php echo BASE_URL; ?>logo.jpg" alt="GoDrive Admin" class="admin-sidebar-logo" onerror="this.src='<?php echo BASE_URL; ?>assets/images/logo.jpg'">
    </a>
  </div>

  <ul class="admin-nav-menu">
    <li class="admin-nav-item">
      <a href="<?php echo ADMIN_URL; ?>dashboard.php" class="admin-nav-link <?php echo ($admin_page === 'dashboard.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-gauge"></i> <span>Dashboard</span>
      </a>
    </li>

    <li class="admin-nav-item">
      <a href="<?php echo ADMIN_URL; ?>cars.php" class="admin-nav-link <?php echo ($admin_page === 'cars.php' || $admin_page === 'car-add.php' || $admin_page === 'car-edit.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-car"></i> <span>Car Management</span>
      </a>
    </li>

    <li class="admin-nav-item">
      <a href="<?php echo ADMIN_URL; ?>brands.php" class="admin-nav-link <?php echo ($admin_page === 'brands.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-copyright"></i> <span>Brands</span>
      </a>
    </li>

    <li class="admin-nav-item">
      <a href="<?php echo ADMIN_URL; ?>categories.php" class="admin-nav-link <?php echo ($admin_page === 'categories.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-layer-group"></i> <span>Categories</span>
      </a>
    </li>

    <li class="admin-nav-item">
      <a href="<?php echo ADMIN_URL; ?>bookings.php" class="admin-nav-link <?php echo ($admin_page === 'bookings.php' || $admin_page === 'booking-details.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-calendar-check"></i> <span>Bookings</span>
      </a>
    </li>

    <li class="admin-nav-item">
      <a href="<?php echo ADMIN_URL; ?>users.php" class="admin-nav-link <?php echo ($admin_page === 'users.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-users"></i> <span>Users</span>
      </a>
    </li>

    <li class="admin-nav-item">
      <a href="<?php echo ADMIN_URL; ?>reports.php" class="admin-nav-link <?php echo ($admin_page === 'reports.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-chart-line"></i> <span>Reports</span>
      </a>
    </li>

    <li class="admin-nav-item">
      <a href="<?php echo ADMIN_URL; ?>slider.php" class="admin-nav-link <?php echo ($admin_page === 'slider.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-sliders"></i> <span>Hero Sliders</span>
      </a>
    </li>

    <li class="admin-nav-item">
      <a href="<?php echo ADMIN_URL; ?>services.php" class="admin-nav-link <?php echo ($admin_page === 'services.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-concierge-bell"></i> <span>Services</span>
      </a>
    </li>

    <li class="admin-nav-item">
      <a href="<?php echo ADMIN_URL; ?>testimonials.php" class="admin-nav-link <?php echo ($admin_page === 'testimonials.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-comment-dots"></i> <span>Testimonials</span>
      </a>
    </li>

    <li class="admin-nav-item">
      <a href="<?php echo ADMIN_URL; ?>gallery.php" class="admin-nav-link <?php echo ($admin_page === 'gallery.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-images"></i> <span>Gallery</span>
      </a>
    </li>

    <li class="admin-nav-item">
      <a href="<?php echo ADMIN_URL; ?>faq.php" class="admin-nav-link <?php echo ($admin_page === 'faq.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-circle-question"></i> <span>FAQs</span>
      </a>
    </li>

    <li class="admin-nav-item">
      <a href="<?php echo ADMIN_URL; ?>messages.php" class="admin-nav-link <?php echo ($admin_page === 'messages.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-envelope"></i> <span>Contact Messages</span>
      </a>
    </li>

    <li class="admin-nav-item">
      <a href="<?php echo ADMIN_URL; ?>settings.php" class="admin-nav-link <?php echo ($admin_page === 'settings.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-gear"></i> <span>Site Settings</span>
      </a>
    </li>

    <li class="admin-nav-item">
      <a href="<?php echo ADMIN_URL; ?>admins.php" class="admin-nav-link <?php echo ($admin_page === 'admins.php') ? 'active' : ''; ?>">
        <i class="fa-solid fa-user-shield"></i> <span>Admin Staff</span>
      </a>
    </li>

    <li class="admin-nav-item mt-3">
      <a href="<?php echo ADMIN_URL; ?>logout.php" class="admin-nav-link text-danger">
        <i class="fa-solid fa-right-from-bracket"></i> <span>Logout</span>
      </a>
    </li>
  </ul>
</aside>
