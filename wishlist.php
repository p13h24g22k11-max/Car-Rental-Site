<?php
require_once __DIR__ . '/config/helpers.php';

// AJAX Wishlist Toggle Endpoint
if (isset($_GET['action']) && $_GET['action'] === 'toggle') {
    header('Content-Type: application/json');
    if (!is_user_logged_in()) {
        echo json_encode(['status' => 'unauthorized']);
        exit;
    }
    $user_id = $_SESSION['user_id'];
    $car_id = isset($_GET['car_id']) ? (int)$_GET['car_id'] : 0;
    $db = getDB();

    // Check if exists
    $check = $db->prepare("SELECT id FROM wishlist WHERE user_id = ? AND car_id = ?");
    $check->execute([$user_id, $car_id]);
    if ($check->fetch()) {
        $delete = $db->prepare("DELETE FROM wishlist WHERE user_id = ? AND car_id = ?");
        $delete->execute([$user_id, $car_id]);
        echo json_encode(['status' => 'success', 'action' => 'removed']);
    } else {
        $insert = $db->prepare("INSERT INTO wishlist (user_id, car_id) VALUES (?, ?)");
        $insert->execute([$user_id, $car_id]);
        echo json_encode(['status' => 'success', 'action' => 'added']);
    }
    exit;
}

$page_title = "My Wishlist";
require_user_login();
$user = get_logged_user();
$db = getDB();

if (isset($_GET['remove_id'])) {
    $remove_id = (int)$_GET['remove_id'];
    $del = $db->prepare("DELETE FROM wishlist WHERE id = ? AND user_id = ?");
    $del->execute([$remove_id, $user['id']]);
    set_flash('info', 'Vehicle removed from wishlist.');
    redirect(BASE_URL . 'wishlist.php');
}

// Fetch Wishlist Items
$stmt = $db->prepare("SELECT w.id as wishlist_id, c.*, b.name as brand_name, cat.name as category_name FROM wishlist w 
                      JOIN cars c ON w.car_id = c.id 
                      JOIN brands b ON c.brand_id = b.id 
                      JOIN categories cat ON c.category_id = cat.id 
                      WHERE w.user_id = ? ORDER BY w.id DESC");
$stmt->execute([$user['id']]);
$wishlist_items = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div class="py-4 bg-dark text-white mb-4" style="background: linear-gradient(135deg, #111827 0%, #1F252A 100%); border-bottom: 3px solid #C8A124;">
  <div class="container">
    <h3 class="fw-bold text-warning mb-1">My Saved Wishlist Vehicles</h3>
    <p class="text-muted mb-0">Quickly access your favorite cars and plan future rentals.</p>
  </div>
</div>

<div class="container mb-5">
  <?php if (!empty($wishlist_items)): ?>
    <div class="row g-4">
      <?php foreach ($wishlist_items as $car): ?>
        <div class="col-md-6 col-lg-4">
          <div class="godrive-card h-100 d-flex flex-column position-relative">
            <a href="wishlist.php?remove_id=<?php echo $car['wishlist_id']; ?>" class="btn-wishlist text-danger border shadow-sm" title="Remove from wishlist">
              <i class="fa-solid fa-trash"></i>
            </a>

            <div class="car-card-img-wrapper">
              <img src="<?php echo BASE_URL; ?>assets/images/<?php echo $car['main_image']; ?>" class="car-card-img" onerror="this.src='https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&w=800&q=80'">
              <span class="car-badge-price"><?php echo format_price($car['rent_per_day']); ?>/day</span>
            </div>

            <div class="p-4 d-flex flex-column flex-grow-1">
              <span class="badge bg-dark text-warning w-auto align-self-start mb-2"><?php echo sanitize($car['brand_name']); ?></span>
              <h5 class="fw-bold mb-3"><?php echo sanitize($car['name']); ?></h5>
              
              <div class="car-specs-grid mt-auto">
                <div class="car-spec-item"><i class="fa-solid fa-chair"></i> <?php echo $car['seats']; ?> Seats</div>
                <div class="car-spec-item"><i class="fa-solid fa-gas-pump"></i> <?php echo $car['fuel_type']; ?></div>
              </div>

              <div class="d-flex gap-2 mt-3">
                <a href="car-details.php?id=<?php echo $car['id']; ?>" class="btn btn-outline-gold flex-grow-1">Details</a>
                <a href="booking.php?car_id=<?php echo $car['id']; ?>" class="btn btn-gold flex-grow-1">Book Now</a>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div class="text-center py-5 bg-white rounded-4 border">
      <i class="fa-solid fa-heart-crack fs-1 text-muted mb-3"></i>
      <h4 class="fw-bold">Your Wishlist is Empty</h4>
      <p class="text-muted">Browse our cars and click the heart icon to save vehicles for later.</p>
      <a href="cars.php" class="btn btn-gold mt-2">Explore Fleet</a>
    </div>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
