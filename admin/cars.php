<?php
$page_title = "Car Fleet Management";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$db = getDB();

// Delete Action
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $del_id = (int)$_GET['id'];
    $stmt_del = $db->prepare("DELETE FROM cars WHERE id = ?");
    $stmt_del->execute([$del_id]);
    log_activity('Admin', $_SESSION['admin_id'], 'Deleted Car', 'Car ID: ' . $del_id);
    set_flash('success', 'Vehicle removed from fleet successfully.');
    redirect(ADMIN_URL . 'cars.php');
}

// Toggle Availability
if (isset($_GET['action']) && $_GET['action'] === 'toggle' && isset($_GET['id'])) {
    $car_id = (int)$_GET['id'];
    $current = sanitize($_GET['status'] ?? 'Available');
    $next_status = ($current === 'Available') ? 'Maintenance' : 'Available';
    $stmt = $db->prepare("UPDATE cars SET availability_status = ? WHERE id = ?");
    $stmt->execute([$next_status, $car_id]);
    set_flash('info', 'Vehicle availability updated to ' . $next_status);
    redirect(ADMIN_URL . 'cars.php');
}

// Search & List
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$where = "";
$params = [];
if (!empty($search)) {
    $where = "WHERE c.name LIKE ? OR c.reg_number LIKE ? OR b.name LIKE ?";
    $params = ["%$search%", "%$search%", "%$search%"];
}

$stmt_cars = $db->prepare("SELECT c.*, b.name as brand_name, cat.name as category_name FROM cars c 
                           JOIN brands b ON c.brand_id = b.id 
                           JOIN categories cat ON c.category_id = cat.id 
                           $where ORDER BY c.id DESC");
$stmt_cars->execute($params);
$cars = $stmt_cars->fetchAll();

?>
<div class="admin-wrapper">
  <?php require_once __DIR__ . '/includes/navbar.php'; ?>

  <div class="admin-content">
    <div class="bg-white rounded-4 p-4 shadow-sm border mb-4 d-flex justify-content-between align-items-center">
      <div>
        <h3 class="fw-bold text-dark mb-0">Car Fleet Management</h3>
        <p class="text-muted small mb-0">Manage vehicle details, daily rent pricing, security deposits, and maintenance status.</p>
      </div>
      <a href="<?php echo ADMIN_URL; ?>car-add.php" class="btn btn-gold"><i class="fa-solid fa-plus me-2"></i> Add New Vehicle</a>
    </div>

    <!-- Search Bar -->
    <div class="bg-white p-3 rounded-3 shadow-sm border mb-4">
      <form action="cars.php" method="GET" class="row g-2">
        <div class="col-md-10">
          <input type="text" name="search" class="form-control" placeholder="Search by vehicle name, registration number, or brand..." value="<?php echo sanitize($search); ?>">
        </div>
        <div class="col-md-2">
          <button type="submit" class="btn btn-dark w-100"><i class="fa-solid fa-magnifying-glass me-1"></i> Search</button>
        </div>
      </form>
    </div>

    <!-- Table -->
    <div class="admin-table-card">
      <div class="table-responsive">
        <table class="table table-admin align-middle">
          <thead>
            <tr>
              <th>Image</th>
              <th>Vehicle Name</th>
              <th>Brand & Category</th>
              <th>Reg Number</th>
              <th>Daily Rent</th>
              <th>Deposit</th>
              <th>Availability</th>
              <th>Featured</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($cars)): ?>
              <?php foreach ($cars as $car): ?>
                <tr>
                  <td>
                    <img src="<?php echo BASE_URL; ?>assets/images/<?php echo $car['main_image']; ?>" class="rounded" style="width: 70px; height: 45px; object-fit: cover;" onerror="this.src='https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&w=150&q=80'">
                  </td>
                  <td>
                    <div class="fw-bold text-dark"><?php echo sanitize($car['name']); ?></div>
                    <small class="text-muted"><?php echo $car['fuel_type']; ?> • <?php echo $car['transmission']; ?> • <?php echo $car['seats']; ?> Seats</small>
                  </td>
                  <td>
                    <span class="badge bg-dark text-warning"><?php echo sanitize($car['brand_name']); ?></span>
                    <div class="small text-muted mt-1"><?php echo sanitize($car['category_name']); ?></div>
                  </td>
                  <td><code class="text-dark fw-bold"><?php echo sanitize($car['reg_number']); ?></code></td>
                  <td class="fw-bold text-success"><?php echo format_price($car['rent_per_day']); ?></td>
                  <td><?php echo format_price($car['security_deposit']); ?></td>
                  <td>
                    <a href="cars.php?action=toggle&id=<?php echo $car['id']; ?>&status=<?php echo $car['availability_status']; ?>" class="badge-status badge-<?php echo strtolower($car['availability_status']); ?> text-decoration-none" title="Click to toggle availability">
                      <?php echo $car['availability_status']; ?>
                    </a>
                  </td>
                  <td>
                    <?php if ($car['featured']): ?>
                      <span class="badge bg-warning text-dark"><i class="fa-solid fa-star"></i> Featured</span>
                    <?php else: ?>
                      <span class="text-muted small">-</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <div class="d-flex gap-2">
                      <a href="<?php echo ADMIN_URL; ?>car-edit.php?id=<?php echo $car['id']; ?>" class="btn btn-sm btn-outline-dark" title="Edit Car"><i class="fa-solid fa-pen"></i></a>
                      <a href="<?php echo ADMIN_URL; ?>cars.php?action=delete&id=<?php echo $car['id']; ?>" class="btn btn-sm btn-outline-danger btn-delete-confirm" title="Delete Car"><i class="fa-solid fa-trash"></i></a>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="9" class="text-center py-4 text-muted">No vehicles found in fleet.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

