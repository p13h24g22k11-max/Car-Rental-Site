<?php
$page_title = "Edit Vehicle";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$db = getDB();

/**
 * Resolve a stored image filename to a full display URL.
 * Handles both old bare names (fortuner.jpg → assets/images/fortuner.jpg)
 * and new subfolder names (cars/cars_abc.jpg → assets/images/cars/cars_abc.jpg).
 */
function get_car_image_url($filename) {
    if (empty($filename)) return '';
    return BASE_URL . 'assets/images/' . ltrim($filename, '/');
}
$car_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt_car = $db->prepare("SELECT * FROM cars WHERE id = ?");
$stmt_car->execute([$car_id]);
$car = $stmt_car->fetch();

if (!$car) {
    set_flash('error', 'Vehicle not found.');
    redirect(ADMIN_URL . 'cars.php');
}

$brands = $db->query("SELECT * FROM brands WHERE status = 'Active'")->fetchAll();
$categories = $db->query("SELECT * FROM categories WHERE status = 'Active'")->fetchAll();

// Handle Delete Gallery Image
if (isset($_GET['del_img'])) {
    $img_id = (int)$_GET['del_img'];
    $del = $db->prepare("DELETE FROM car_images WHERE id = ? AND car_id = ?");
    $del->execute([$img_id, $car_id]);
    set_flash('info', 'Image removed from gallery.');
    redirect(ADMIN_URL . 'car-edit.php?id=' . $car_id);
}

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
    $availability_status = sanitize($_POST['availability_status'] ?? 'Available');

    $main_image = $car['main_image'];
    if (isset($_FILES['main_image']) && $_FILES['main_image']['error'] === UPLOAD_ERR_OK) {
        $uploaded = upload_image($_FILES['main_image'], 'cars');
        if ($uploaded) $main_image = $uploaded;
    }

    $stmt_update = $db->prepare("UPDATE cars SET name = ?, brand_id = ?, category_id = ?, model = ?, reg_number = ?, fuel_type = ?, transmission = ?, seats = ?, mileage = ?, color = ?, rent_per_day = ?, security_deposit = ?, description = ?, features = ?, featured = ?, popular = ?, main_image = ?, availability_status = ? WHERE id = ?");
    
    if ($stmt_update->execute([$name, $brand_id, $category_id, $model, $reg_number, $fuel_type, $transmission, $seats, $mileage, $color, $rent_per_day, $security_deposit, $description, $features, $featured, $popular, $main_image, $availability_status, $car_id])) {
        
        // Additional gallery images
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

        log_activity('Admin', $_SESSION['admin_id'], 'Updated Car', 'Car ID: ' . $car_id);
        set_flash('success', 'Vehicle updated successfully!');
        redirect(ADMIN_URL . 'cars.php');
    } else {
        set_flash('error', 'Failed to update vehicle.');
    }
}

// Fetch Gallery
$stmt_gallery = $db->prepare("SELECT * FROM car_images WHERE car_id = ?");
$stmt_gallery->execute([$car_id]);
$gallery_images = $stmt_gallery->fetchAll();

?>
<div class="admin-wrapper">
  <?php require_once __DIR__ . '/includes/navbar.php'; ?>

  <div class="admin-content">
    <div class="bg-white rounded-4 p-4 shadow-sm border mb-4 d-flex justify-content-between align-items-center">
      <div>
        <h3 class="fw-bold text-dark mb-0">Edit Vehicle: <?php echo sanitize($car['name']); ?></h3>
        <p class="text-muted small mb-0">Update specifications, pricing, and upload additional gallery images.</p>
      </div>
      <a href="<?php echo ADMIN_URL; ?>cars.php" class="btn btn-outline-dark"><i class="fa-solid fa-arrow-left me-1"></i> Back to Fleet</a>
    </div>

    <div class="bg-white rounded-4 p-4 p-md-5 shadow-sm border mb-4">
      <form action="car-edit.php?id=<?php echo $car_id; ?>" method="POST" enctype="multipart/form-data">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label small fw-bold">Vehicle Name *</label>
            <input type="text" name="name" class="form-control" value="<?php echo sanitize($car['name']); ?>" required>
          </div>

          <div class="col-md-3">
            <label class="form-label small fw-bold">Brand *</label>
            <select name="brand_id" class="form-select" required>
              <?php foreach ($brands as $b): ?>
                <option value="<?php echo $b['id']; ?>" <?php echo ($b['id'] == $car['brand_id']) ? 'selected' : ''; ?>>
                  <?php echo sanitize($b['name']); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-md-3">
            <label class="form-label small fw-bold">Category *</label>
            <select name="category_id" class="form-select" required>
              <?php foreach ($categories as $c): ?>
                <option value="<?php echo $c['id']; ?>" <?php echo ($c['id'] == $car['category_id']) ? 'selected' : ''; ?>>
                  <?php echo sanitize($c['name']); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-md-4">
            <label class="form-label small fw-bold">Model Year *</label>
            <input type="text" name="model" class="form-control" value="<?php echo sanitize($car['model']); ?>" required>
          </div>

          <div class="col-md-4">
            <label class="form-label small fw-bold">Registration Number *</label>
            <input type="text" name="reg_number" class="form-control" value="<?php echo sanitize($car['reg_number']); ?>" required>
          </div>

          <div class="col-md-4">
            <label class="form-label small fw-bold">Availability Status</label>
            <select name="availability_status" class="form-select">
              <option value="Available" <?php echo ($car['availability_status'] === 'Available') ? 'selected' : ''; ?>>Available</option>
              <option value="Booked" <?php echo ($car['availability_status'] === 'Booked') ? 'selected' : ''; ?>>Booked</option>
              <option value="Maintenance" <?php echo ($car['availability_status'] === 'Maintenance') ? 'selected' : ''; ?>>Maintenance</option>
            </select>
          </div>

          <div class="col-md-4">
            <label class="form-label small fw-bold">Fuel Type</label>
            <select name="fuel_type" class="form-select">
              <option value="Petrol" <?php echo ($car['fuel_type'] === 'Petrol') ? 'selected' : ''; ?>>Petrol</option>
              <option value="Diesel" <?php echo ($car['fuel_type'] === 'Diesel') ? 'selected' : ''; ?>>Diesel</option>
              <option value="Electric" <?php echo ($car['fuel_type'] === 'Electric') ? 'selected' : ''; ?>>Electric</option>
              <option value="Hybrid" <?php echo ($car['fuel_type'] === 'Hybrid') ? 'selected' : ''; ?>>Hybrid</option>
            </select>
          </div>

          <div class="col-md-4">
            <label class="form-label small fw-bold">Transmission</label>
            <select name="transmission" class="form-select">
              <option value="Automatic" <?php echo ($car['transmission'] === 'Automatic') ? 'selected' : ''; ?>>Automatic</option>
              <option value="Manual" <?php echo ($car['transmission'] === 'Manual') ? 'selected' : ''; ?>>Manual</option>
            </select>
          </div>

          <div class="col-md-4">
            <label class="form-label small fw-bold">Seating Capacity</label>
            <input type="number" name="seats" class="form-control" value="<?php echo $car['seats']; ?>" required>
          </div>

          <div class="col-md-4">
            <label class="form-label small fw-bold">Mileage</label>
            <input type="text" name="mileage" class="form-control" value="<?php echo sanitize($car['mileage']); ?>">
          </div>

          <div class="col-md-4">
            <label class="form-label small fw-bold">Rent Per Day ($) *</label>
            <input type="number" step="0.01" name="rent_per_day" class="form-control" value="<?php echo $car['rent_per_day']; ?>" required>
          </div>

          <div class="col-md-4">
            <label class="form-label small fw-bold">Security Deposit ($) *</label>
            <input type="number" step="0.01" name="security_deposit" class="form-control" value="<?php echo $car['security_deposit']; ?>" required>
          </div>

          <div class="col-12">
            <label class="form-label small fw-bold">Vehicle Description</label>
            <textarea name="description" class="form-control" rows="3"><?php echo sanitize($car['description']); ?></textarea>
          </div>

          <div class="col-12">
            <label class="form-label small fw-bold">Features (Comma Separated)</label>
            <input type="text" name="features" class="form-control" value="<?php echo sanitize($car['features']); ?>">
          </div>

          <div class="col-md-6">
            <label class="form-label small fw-bold">Main Image</label>
            <div class="d-flex align-items-center gap-3">
              <img id="main_img_preview" src="<?php echo get_car_image_url($car['main_image']); ?>" class="rounded border" style="width: 90px; height: 60px; object-fit: cover;" onerror="this.src='https://via.placeholder.com/90x60?text=No+Image'" title="Current image">
              <div class="flex-grow-1">
                <input type="file" name="main_image" id="main_image_input" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif"
                  onchange="previewMainImage(this)">
                <small class="text-muted">Leave blank to keep current image. Max 5MB.</small>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <label class="form-label small fw-bold">Add More Gallery Images</label>
            <input type="file" name="gallery_images[]" class="form-control" multiple>
          </div>

          <div class="col-md-6 mt-3">
            <div class="form-check me-4 d-inline-block">
              <input class="form-check-input" type="checkbox" name="featured" id="chk_featured" value="1" <?php echo ($car['featured']) ? 'checked' : ''; ?>>
              <label class="form-check-label fw-bold" for="chk_featured">Featured Vehicle</label>
            </div>
            <div class="form-check d-inline-block">
              <input class="form-check-input" type="checkbox" name="popular" id="chk_popular" value="1" <?php echo ($car['popular']) ? 'checked' : ''; ?>>
              <label class="form-check-label fw-bold" for="chk_popular">Popular Vehicle</label>
            </div>
          </div>

          <div class="col-12 mt-4">
            <button type="submit" class="btn btn-gold btn-lg"><i class="fa-solid fa-save me-2"></i> Update Vehicle</button>
          </div>
        </div>
      </form>
    </div>

    <!-- Gallery Images Section -->
    <?php if (!empty($gallery_images)): ?>
      <div class="bg-white rounded-4 p-4 shadow-sm border">
        <h5 class="fw-bold mb-3">Vehicle Image Gallery</h5>
        <div class="row g-3">
          <?php foreach ($gallery_images as $gimg): ?>
            <div class="col-md-3 col-6 text-center">
              <div class="border rounded p-2 position-relative">
                <img src="<?php echo get_car_image_url($gimg['image_path']); ?>" class="rounded w-100 mb-2" style="height: 120px; object-fit: cover;" onerror="this.src='https://via.placeholder.com/200x120?text=No+Img'">
                <a href="car-edit.php?id=<?php echo $car_id; ?>&del_img=<?php echo $gimg['id']; ?>" class="btn btn-sm btn-danger btn-delete-confirm w-100"><i class="fa-solid fa-trash me-1"></i> Delete Image</a>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</div>

<script>
// Live preview: show selected file immediately in the thumbnail
function previewMainImage(input) {
    if (input.files && input.files[0]) {
        var file = input.files[0];
        // Validate size (5MB)
        if (file.size > 5 * 1024 * 1024) {
            alert('File size exceeds 5MB. Please choose a smaller image.');
            input.value = '';
            return;
        }
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('main_img_preview').src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

