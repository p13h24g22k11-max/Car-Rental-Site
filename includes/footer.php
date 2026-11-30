<?php
$settings = get_site_settings();
?>
<!-- Footer -->
<footer class="footer-godrive">
  <div class="container">
    <div class="row g-4 mb-5">
      <!-- Col 1: Brand Info -->
      <div class="col-lg-4 col-md-6">
        <a href="<?php echo BASE_URL; ?>">
          <img src="<?php echo BASE_URL; ?>logo.jpg" alt="GoDrive Logo" class="footer-brand-logo" onerror="this.src='<?php echo BASE_URL; ?>assets/images/logo.jpg'">
        </a>
        <p class="mt-3"><?php echo sanitize($settings['footer_text']); ?></p>
        <div class="d-flex mt-4">
          <?php if (!empty($settings['facebook'])): ?>
            <a href="<?php echo $settings['facebook']; ?>" class="footer-social-icon" target="_blank"><i class="fa-brands fa-facebook-f"></i></a>
          <?php endif; ?>
          <?php if (!empty($settings['twitter'])): ?>
            <a href="<?php echo $settings['twitter']; ?>" class="footer-social-icon" target="_blank"><i class="fa-brands fa-x-twitter"></i></a>
          <?php endif; ?>
          <?php if (!empty($settings['instagram'])): ?>
            <a href="<?php echo $settings['instagram']; ?>" class="footer-social-icon" target="_blank"><i class="fa-brands fa-instagram"></i></a>
          <?php endif; ?>
          <?php if (!empty($settings['linkedin'])): ?>
            <a href="<?php echo $settings['linkedin']; ?>" class="footer-social-icon" target="_blank"><i class="fa-brands fa-linkedin-in"></i></a>
          <?php endif; ?>
        </div>
      </div>

      <!-- Col 2: Quick Links -->
      <div class="col-lg-2 col-md-6">
        <h5 class="footer-title">Quick Links</h5>
        <ul class="footer-links">
          <li><a href="<?php echo BASE_URL; ?>index.php">Home</a></li>
          <li><a href="<?php echo BASE_URL; ?>cars.php">Fleet & Cars</a></li>
          <li><a href="<?php echo BASE_URL; ?>services.php">Services</a></li>
          <li><a href="<?php echo BASE_URL; ?>about.php">About Us</a></li>
          <li><a href="<?php echo BASE_URL; ?>contact.php">Contact</a></li>
        </ul>
      </div>

      <!-- Col 3: Vehicle Types -->
      <div class="col-lg-3 col-md-6">
        <h5 class="footer-title">Vehicle Fleet</h5>
        <ul class="footer-links">
          <li><a href="<?php echo BASE_URL; ?>cars.php?category=1">Luxury SUVs</a></li>
          <li><a href="<?php echo BASE_URL; ?>cars.php?category=2">Executive Sedans</a></li>
          <li><a href="<?php echo BASE_URL; ?>cars.php?category=3">Premium Sports</a></li>
          <li><a href="<?php echo BASE_URL; ?>cars.php?category=4">Off-Road 4x4</a></li>
          <li><a href="<?php echo BASE_URL; ?>cars.php?category=5">City Hatchbacks</a></li>
        </ul>
      </div>

      <!-- Col 4: Contact Info -->
      <div class="col-lg-3 col-md-6">
        <h5 class="footer-title">Headquarters</h5>
        <p><i class="fa-solid fa-location-dot me-2 text-warning"></i> <?php echo sanitize($settings['address']); ?></p>
        <p><i class="fa-solid fa-phone me-2 text-warning"></i> <?php echo sanitize($settings['phone']); ?></p>
        <p><i class="fa-solid fa-envelope me-2 text-warning"></i> <?php echo sanitize($settings['email']); ?></p>
      </div>
    </div>

    <hr class="border-secondary">

    <div class="row align-items-center py-3">
      <div class="col-md-6 text-center text-md-start">
        <p class="mb-0 text-muted">&copy; <?php echo date('Y'); ?> <strong>GoDrive</strong>. All Rights Reserved.</p>
      </div>
      <div class="col-md-6 text-center text-md-end mt-2 mt-md-0">
        <span class="text-muted small me-3"><i class="fa-solid fa-shield-halved text-success me-1"></i> Safe & Secure Offline Payments</span>
      </div>
    </div>
  </div>
</footer>

<!-- Scroll To Top Button -->
<button id="scroll-to-top" title="Go to top">
  <i class="fa-solid fa-arrow-up"></i>
</button>

<!-- Bootstrap 5 Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Swiper Slider JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<!-- AOS Animation JS -->
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Main JS -->
<script src="<?php echo BASE_URL; ?>assets/js/main.js"></script>

<script>
  // Initialize AOS
  AOS.init({ duration: 800, once: true });

  // Handle Flash Messages with SweetAlert2
  <?php $flash = get_flash(); if ($flash): ?>
  Swal.fire({
    icon: '<?php echo $flash['type']; ?>',
    title: '<?php echo ($flash['type'] === 'error') ? 'Booking Unavailable' : ucfirst($flash['type']); ?>',
    html: '<?php echo addslashes($flash['message']); ?>',
    confirmButtonColor: '#C8A124',
    confirmButtonText: 'OK, Got it',
    customClass: { popup: 'rounded-4' }
  });
  <?php endif; ?>
</script>

</body>
</html>
