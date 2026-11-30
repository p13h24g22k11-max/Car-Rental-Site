<?php
$page_title = "Our Services";
require_once __DIR__ . '/config/helpers.php';

$db = getDB();
$services = $db->query("SELECT * FROM services WHERE status = 'Active'")->fetchAll();

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div class="py-5 bg-dark text-white text-center" style="background: linear-gradient(135deg, #111827 0%, #1F252A 100%); border-bottom: 3px solid #C8A124;">
  <div class="container">
    <h1 class="fw-bold text-warning mb-2">Premium Mobility Services</h1>
    <p class="lead text-muted mb-0">Customized car rental packages designed for business, luxury, travel, and grand events.</p>
  </div>
</div>

<div class="container py-5">
  <div class="row g-4">
    <?php foreach ($services as $service): ?>
      <div class="col-lg-4 col-md-6" data-aos="fade-up">
        <div class="godrive-card h-100 p-4 d-flex flex-column text-center">
          <div class="process-number mb-3">
            <i class="fa-solid <?php echo sanitize($service['icon']); ?> fs-2"></i>
          </div>
          <h4 class="fw-bold mb-2"><?php echo sanitize($service['title']); ?></h4>
          <p class="text-warning small fw-semibold mb-3"><?php echo sanitize($service['short_desc']); ?></p>
          <p class="text-secondary small flex-grow-1"><?php echo sanitize($service['full_desc']); ?></p>
          <a href="cars.php" class="btn btn-outline-gold mt-3">Book for This Service</a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
