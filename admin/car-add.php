<?php
$page_title = "Add New Car";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$db = getDB();

$brands = $db->query("SELECT * FROM brands WHERE status = 'Active'")->fetchAll();
$categories = $db->query("SELECT * FROM categories WHERE status = 'Active'")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $brand_id = (int)$_POST['brand_id'];
    $category_id = (int)$_POST['category_id'];
    $model = sanitize($_POST['model'] ?? '');
    $reg_number = sanitize($_POST['reg_number'] ?? '');
    $fuel_type = sanitize($_POST['fuel_type'] ?? 'Petrol');
    $transmission = sanitize($_POST['transmission'] ?? 'Automatic');
    $seats = (int)$_POST['seats'];
    $mileage = sanitize($_POST['mileage'] ?? '15 km/l');
    $color = sanitize($_POST['color'] ?? 'Black');
    $rent_per_day = (float)$_POST['rent_per_day'];
    $security_deposit = (float)$_POST['security_deposit'];
    $description = sanitize($_POST['description'] ?? '');
    $features = sanitize($_POST['features'] ?? '');
    $featured = isset($_POST['featured']) ? 1 : 0;
    $popular = isset($_POST['popular']) ? 1 : 0;

    $main_image = 'car_default.jpg';
    if (isset($_FILES['main_image']) && $_FILES['main_image']['error'] === UPLOAD_ERR_OK) {
        $uploaded = upload_image($_FILES['main_image'], 'cars');
        if ($uploaded) $main_image = $uploaded;
    }

    if (!empty($name) && $brand_id > 0 && $category_id > 0 && !empty($reg_number) && $rent_per_day > 0) {
        $stmt = $db->prepare("INSERT INTO cars (name, brand_id, category_id, model, reg_number, fuel_type, transmission, seats, mileage, color, rent_per_day, security_deposit, description, features, featured, popular, main_image, availability_status, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Available', 'Active')");
        
        if ($stmt->execute([$name, $brand_id, $category_id, $model, $reg_number, $fuel_type, $transmission, $seats, $mileage, $color, $rent_per_day, $security_deposit, $description, $features, $featured, $popular, $main_image])) {
            $car_id = $db->lastInsertId();

            // Handle Gallery Uploads
            if (isset($_FILES['gallery_images'])) {
                $files = $_FILES['gallery_images'];
                for ($i = 0; $i < count($files['name']); $i++) {
                    if ($files['error'][$i] === UPLOAD_ERR_OK) {
                        $single_file = [
                            'name' => $files['name'][$i],
                            'type' => $files['type'][$i],
                            'tmp_name' => $files['tmp_name'][$i],
                            'error' => $files['error'][$i],
                            'size' => $files['size'][$i]
                        ];
                        $g_name = upload_image($single_file, 'cars');
                        if ($g_name) {
                            $stmt_g = $db->prepare("INSERT INTO car_images (car_id, image_path) VALUES (?, ?)");
                            $stmt_g->execute([$car_id, $g_name]);
                        }
                    }
                }
            }

            log_activity('Admin', $_SESSION['admin_id'], 'Added New Car', 'Car: ' . $name);
            set_flash('success', 'New vehicle added to fleet successfully!');
            redirect(ADMIN_URL . 'cars.php');
        } else {
            set_flash('error', 'Failed to add car. Check registration number uniqueness.');
        }
    } else {
        set_flash('error', 'Please fill in all required fields.');
    }
}
?>

<div class="admin-wrapper">
  <?php require_once __DIR__ . '/includes/navbar.php'; ?>

  <div class="admin-content">
    <div class="bg-white rounded-4 p-4 shadow-sm border mb-4 d-flex justify-content-between align-items-center">
      <div>
        <h3 class="fw-bold text-dark mb-0">Add New Vehicle</h3>
        <p class="text-muted small mb-0">Create new vehicle listing with specifications and daily rates.</p>
      </div>
      <a href="<?php echo ADMIN_URL; ?>cars.php" class="btn btn-outline-dark"><i class="fa-solid fa-arrow-left me-1"></i> Back to Fleet</a>
    </div>

    <div class="bg-white rounded-4 p-4 p-md-5 shadow-sm border">
      <form action="car-add.php" method="POST" enctype="multipart/form-data">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label small fw-bold">Vehicle Name *</label>
            <input type="text" name="name" class="form-control" placeholder="e.g. Toyota Fortuner Legender" required>
          </div>

          <div class="col-md-3">
            <label class="form-label small fw-bold">Brand *</label>
            <select name="brand_id" class="form-select" required>
              <option value="">Select Brand</option>
              <?php foreach ($brands as $b): ?>
                <option value="<?php echo $b['id']; ?>"><?php echo sanitize($b['name']); ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-md-3">
            <label class="form-label small fw-bold">Category *</label>
            <select name="category_id" class="form-select" required>
              <option value="">Select Category</option>
              <?php foreach ($categories as $c): ?>
                <option value="<?php echo $c['id']; ?>"><?php echo sanitize($c['name']); ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-md-4">
            <label class="form-label small fw-bold">Model Year *</label>
            <input type="text" name="model" class="form-control" placeholder="2024" required>
          </div>

          <div class="col-md-4">
            <label class="form-label small fw-bold">Registration Number *</label>
            <input type="text" name="reg_number" class="form-control" placeholder="MH-12-GD-1001" required>
          </div>

          <div class="col-md-4">
            <label class="form-label small fw-bold">Fuel Type</label>
            <select name="fuel_type" class="form-select">
              <option value="Petrol">Petrol</option>
              <option value="Diesel">Diesel</option>
              <option value="Electric">Electric</option>
              <option value="Hybrid">Hybrid</option>
            </select>
          </div>

          <div class="col-md-4">
            <label class="form-label small fw-bold">Transmission</label>
            <select name="transmission" class="form-select">
              <option value="Automatic">Automatic</option>
              <option value="Manual">Manual</option>
            </select>
          </div>

          <div class="col-md-4">
            <label class="form-label small fw-bold">Seating Capacity</label>
            <input type="number" name="seats" class="form-control" value="5" required>
          </div>

          <div class="col-md-4">
            <label class="form-label small fw-bold">Mileage</label>
            <input type="text" name="mileage" class="form-control" value="15.0 km/l">
          </div>

          <div class="col-md-4">
            <label class="form-label small fw-bold">Vehicle Color</label>
            <input type="text" name="color" class="form-control" value="Black">
          </div>

          <div class="col-md-4">
            <label class="form-label small fw-bold">Rent Per Day ($) *</label>
            <input type="number" step="0.01" name="rent_per_day" class="form-control" placeholder="4500.00" required>
          </div>

          <div class="col-md-4">
            <label class="form-label small fw-bold">Security Deposit ($) *</label>
            <input type="number" step="0.01" name="security_deposit" class="form-control" placeholder="5000.00" required>
          </div>

          <div class="col-12">
            <label class="form-label small fw-bold">Vehicle Description</label>
            <textarea name="description" class="form-control" rows="3" placeholder="Enter detailed vehicle description..."></textarea>
          </div>

          <div class="col-12">
            <label class="form-label small fw-bold">Features (Comma Separated)</label>
            <input type="text" name="features" class="form-control" placeholder="Leather Seats, 360 Camera, Sunroof, Apple CarPlay, AWD">
          </div>

          <div class="col-md-6">
            <label class="form-label small fw-bold">Main Display Image *</label>
            <input type="file" name="main_image" class="form-control" required>
          </div>

          <div class="col-md-6">
            <label class="form-label small fw-bold">Additional Gallery Images (Multiple)</label>
            <input type="file" name="gallery_images[]" class="form-control" multiple>
          </div>

          <div class="col-md-6 mt-3">
            <div class="form-check me-4 d-inline-block">
              <input class="form-check-input" type="checkbox" name="featured" id="chk_featured" value="1">
              <label class="form-check-label fw-bold" for="chk_featured">Mark as Featured Car</label>
            </div>
            <div class="form-check d-inline-block">
              <input class="form-check-input" type="checkbox" name="popular" id="chk_popular" value="1">
              <label class="form-check-label fw-bold" for="chk_popular">Mark as Popular Car</label>
            </div>
          </div>

          <div class="col-12 mt-4">
            <button type="submit" class="btn btn-gold btn-lg"><i class="fa-solid fa-plus me-2"></i> Save & Publish Vehicle</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

