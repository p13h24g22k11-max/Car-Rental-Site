<?php
$page_title = "Car Details";
require_once __DIR__ . '/config/helpers.php';

$car_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$db = getDB();

$stmt = $db->prepare("SELECT c.*, b.name as brand_name, cat.name as category_name FROM cars c 
                      JOIN brands b ON c.brand_id = b.id 
                      JOIN categories cat ON c.category_id = cat.id 
                      WHERE c.id = ? AND c.status = 'Active'");
$stmt->execute([$car_id]);
$car = $stmt->fetch();

if (!$car) {
    set_flash('error', 'Vehicle not found or unavailable.');
    redirect(BASE_URL . 'cars.php');
}

$page_title = $car['name'];

// Fetch additional car gallery images
$stmt_imgs = $db->prepare("SELECT * FROM car_images WHERE car_id = ?");
$stmt_imgs->execute([$car_id]);
$car_gallery = $stmt_imgs->fetchAll();

// Fetch customer reviews for this car
$stmt_reviews = $db->prepare("SELECT r.*, u.name as user_name, u.photo as user_photo FROM reviews r 
                             JOIN users u ON r.user_id = u.id 
                             WHERE r.car_id = ? AND r.status = 'Approved' ORDER BY r.id DESC");
$stmt_reviews->execute([$car_id]);
$reviews = $stmt_reviews->fetchAll();

// Fetch Related Cars
$stmt_related = $db->prepare("SELECT c.*, b.name as brand_name FROM cars c 
                              JOIN brands b ON c.brand_id = b.id 
                              WHERE c.category_id = ? AND c.id != ? AND c.status = 'Active' 
                              LIMIT 3");
$stmt_related->execute([$car['category_id'], $car_id]);
$related_cars = $stmt_related->fetchAll();

$features_array = !empty($car['features']) ? array_map('trim', explode(',', $car['features'])) : [];

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div class="py-4 bg-dark text-white mb-4" style="background: linear-gradient(135deg, #111827 0%, #1F252A 100%);">
  <div class="container d-flex justify-content-between align-items-center">
    <div>
      <span class="badge bg-gold text-dark mb-1"><?php echo sanitize($car['brand_name']); ?> • <?php echo sanitize($car['category_name']); ?></span>
      <h2 class="fw-bold text-white mb-0"><?php echo sanitize($car['name']); ?></h2>
    </div>
    <div class="text-end">
      <div class="fs-2 fw-bold text-warning"><?php echo format_price($car['rent_per_day']); ?><small class="fs-6 text-white-50">/day</small></div>
      <small class="text-muted">Security Deposit: <?php echo format_price($car['security_deposit']); ?></small>
    </div>
  </div>
</div>

<div class="container mb-5">
  <div class="row g-4">
    <!-- Left Column: Gallery & Description -->
    <div class="col-lg-8">
      <!-- Main Image View -->
      <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-3">
        <img id="mainCarImage" src="<?php echo BASE_URL; ?>assets/images/<?php echo $car['main_image']; ?>" alt="<?php echo sanitize($car['name']); ?>" class="w-100 object-fit-cover" style="max-height: 450px;" onerror="this.src='https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&w=800&q=80'">
      </div>

      <!-- Thumbnail Gallery -->
      <?php if (!empty($car_gallery)): ?>
        <div class="d-flex gap-2 mb-4 overflow-auto pb-2">
          <img src="<?php echo BASE_URL; ?>assets/images/<?php echo $car['main_image']; ?>" class="rounded-3 border cursor-pointer gallery-thumb border-warning" style="width: 100px; height: 70px; object-fit: cover;" onclick="document.getElementById('mainCarImage').src = this.src;">
          <?php foreach ($car_gallery as $img): ?>
            <img src="<?php echo BASE_URL; ?>assets/images/<?php echo $img['image_path']; ?>" class="rounded-3 border cursor-pointer gallery-thumb" style="width: 100px; height: 70px; object-fit: cover;" onclick="document.getElementById('mainCarImage').src = this.src;">
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <!-- Description & Features Card -->
      <div class="bg-white rounded-4 p-4 shadow-sm border mb-4">
        <h4 class="fw-bold mb-3">Vehicle Overview</h4>
        <p class="text-secondary"><?php echo nl2br(sanitize($car['description'])); ?></p>

        <h5 class="fw-bold mt-4 mb-3">Key Features & Amenities</h5>
        <div class="row g-2">
          <?php foreach ($features_array as $feature): ?>
            <div class="col-md-6">
              <div class="d-flex align-items-center gap-2 p-2 bg-light rounded-3">
                <i class="fa-solid fa-circle-check text-warning"></i>
                <span class="fw-medium small"><?php echo sanitize($feature); ?></span>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Customer Reviews for this car -->
      <div class="bg-white rounded-4 p-4 shadow-sm border mb-4">
        <h4 class="fw-bold mb-3">Customer Reviews (<?php echo count($reviews); ?>)</h4>
        <?php if (!empty($reviews)): ?>
          <?php foreach ($reviews as $rev): ?>
            <div class="border-bottom py-3">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <div class="d-flex align-items-center gap-2">
                  <strong class="text-dark"><?php echo sanitize($rev['user_name']); ?></strong>
                  <span class="text-warning small">
                    <?php for ($i=0; $i<$rev['rating']; $i++): ?><i class="fa-solid fa-star"></i><?php endfor; ?>
                  </span>
                </div>
                <small class="text-muted"><?php echo date('M d, Y', strtotime($rev['created_at'])); ?></small>
              </div>
              <p class="text-secondary mb-0 small"><?php echo sanitize($rev['comment']); ?></p>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p class="text-muted mb-0">No reviews yet for this vehicle. Be the first to rent and review!</p>
        <?php endif; ?>
      </div>
    </div>

    <!-- Right Column: Specs & Booking Sidebar -->
    <div class="col-lg-4">
      <div class="bg-white rounded-4 p-4 shadow-sm border sticky-top" style="top: 90px;">
        <h4 class="fw-bold mb-4 border-bottom pb-2">Technical Specs</h4>
        
        <ul class="list-group list-group-flush mb-4">
          <li class="list-group-item d-flex justify-content-between px-0 py-2">
            <span class="text-muted"><i class="fa-solid fa-car me-2 text-warning"></i> Model Year</span>
            <strong class="text-dark"><?php echo sanitize($car['model']); ?></strong>
          </li>
          <li class="list-group-item d-flex justify-content-between px-0 py-2">
            <span class="text-muted"><i class="fa-solid fa-gas-pump me-2 text-warning"></i> Fuel Type</span>
            <strong class="text-dark"><?php echo sanitize($car['fuel_type']); ?></strong>
          </li>
          <li class="list-group-item d-flex justify-content-between px-0 py-2">
            <span class="text-muted"><i class="fa-solid fa-gears me-2 text-warning"></i> Transmission</span>
            <strong class="text-dark"><?php echo sanitize($car['transmission']); ?></strong>
          </li>
          <li class="list-group-item d-flex justify-content-between px-0 py-2">
            <span class="text-muted"><i class="fa-solid fa-chair me-2 text-warning"></i> Seating Capacity</span>
            <strong class="text-dark"><?php echo sanitize($car['seats']); ?> Persons</strong>
          </li>
          <li class="list-group-item d-flex justify-content-between px-0 py-2">
            <span class="text-muted"><i class="fa-solid fa-gauge-high me-2 text-warning"></i> Mileage</span>
            <strong class="text-dark"><?php echo sanitize($car['mileage']); ?></strong>
          </li>
          <li class="list-group-item d-flex justify-content-between px-0 py-2">
            <span class="text-muted"><i class="fa-solid fa-palette me-2 text-warning"></i> Color</span>
            <strong class="text-dark"><?php echo sanitize($car['color']); ?></strong>
          </li>
        </ul>

        <div class="p-3 bg-light rounded-3 mb-4">
          <div class="d-flex justify-content-between mb-2">
            <span>Daily Rent</span>
            <strong><?php echo format_price($car['rent_per_day']); ?></strong>
          </div>
          <div class="d-flex justify-content-between mb-2">
            <span>Refundable Deposit</span>
            <strong><?php echo format_price($car['security_deposit']); ?></strong>
          </div>
          <div class="d-flex justify-content-between text-success">
            <span>Offline Payment</span>
            <strong>Pay at Pickup</strong>
          </div>
        </div>

        <a href="booking.php?car_id=<?php echo $car['id']; ?>" class="btn btn-gold w-100 btn-lg shadow-sm">
          <i class="fa-solid fa-calendar-check me-2"></i> Book This Car
        </a>
      </div>
    </div>
  </div>

  <!-- Related Cars -->
  <?php if (!empty($related_cars)): ?>
    <div class="mt-5">
      <h3 class="fw-bold mb-4">Similar Vehicles</h3>
      <div class="row g-4">
        <?php foreach ($related_cars as $rcar): ?>
          <div class="col-md-4">
            <div class="godrive-card">
              <div class="car-card-img-wrapper">
                <img src="<?php echo BASE_URL; ?>assets/images/<?php echo $rcar['main_image']; ?>" class="car-card-img" onerror="this.src='https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&w=800&q=80'">
                <span class="car-badge-price"><?php echo format_price($rcar['rent_per_day']); ?>/day</span>
              </div>
              <div class="p-3">
                <span class="badge bg-dark text-warning"><?php echo sanitize($rcar['brand_name']); ?></span>
                <h6 class="fw-bold mt-2"><?php echo sanitize($rcar['name']); ?></h6>
                <a href="car-details.php?id=<?php echo $rcar['id']; ?>" class="btn btn-outline-gold btn-sm w-100 mt-2">View Details</a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
