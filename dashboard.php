<?php
$page_title = "User Dashboard";
require_once __DIR__ . '/config/helpers.php';
require_user_login();

$user = get_logged_user();
$db = getDB();

// Booking Statistics
$stmt_total = $db->prepare("SELECT COUNT(*) FROM bookings WHERE user_id = ?");
$stmt_total->execute([$user['id']]);
$total_bookings = $stmt_total->fetchColumn();

$stmt_pending = $db->prepare("SELECT COUNT(*) FROM bookings WHERE user_id = ? AND booking_status = 'Pending'");
$stmt_pending->execute([$user['id']]);
$pending_bookings = $stmt_pending->fetchColumn();

$stmt_approved = $db->prepare("SELECT COUNT(*) FROM bookings WHERE user_id = ? AND booking_status = 'Approved'");
$stmt_approved->execute([$user['id']]);
$approved_bookings = $stmt_approved->fetchColumn();

$stmt_completed = $db->prepare("SELECT COUNT(*) FROM bookings WHERE user_id = ? AND booking_status = 'Completed'");
$stmt_completed->execute([$user['id']]);
$completed_bookings = $stmt_completed->fetchColumn();

$stmt_cancelled = $db->prepare("SELECT COUNT(*) FROM bookings WHERE user_id = ? AND booking_status = 'Cancelled'");
$stmt_cancelled->execute([$user['id']]);
$cancelled_bookings = $stmt_cancelled->fetchColumn();

// Fetch Recent Bookings
$stmt_recent = $db->prepare("SELECT b.*, c.name as car_name, c.main_image FROM bookings b 
                             JOIN cars c ON b.car_id = c.id 
                             WHERE b.user_id = ? ORDER BY b.id DESC LIMIT 5");
$stmt_recent->execute([$user['id']]);
$recent_bookings = $stmt_recent->fetchAll();

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div class="py-4 bg-dark text-white mb-4" style="background: linear-gradient(135deg, #111827 0%, #1F252A 100%); border-bottom: 3px solid #C8A124;">
  <div class="container d-flex justify-content-between align-items-center">
    <div>
      <h3 class="fw-bold text-warning mb-1">Welcome, <?php echo sanitize($user['name']); ?>!</h3>
      <p class="text-muted mb-0">Manage your vehicle reservations, view invoices, and update account profile.</p>
    </div>
    <a href="cars.php" class="btn btn-gold"><i class="fa-solid fa-plus me-2"></i> Book New Car</a>
  </div>
</div>

<div class="container mb-5">
  <!-- Stats Cards -->
  <div class="row g-3 mb-5">
    <div class="col">
      <div class="p-3 bg-white rounded-3 border shadow-sm text-center">
        <div class="fs-3 fw-bold text-dark"><?php echo $total_bookings; ?></div>
        <div class="small text-muted text-uppercase fw-semibold">Total Bookings</div>
      </div>
    </div>
    <div class="col">
      <div class="p-3 bg-white rounded-3 border shadow-sm text-center">
        <div class="fs-3 fw-bold text-warning"><?php echo $pending_bookings; ?></div>
        <div class="small text-muted text-uppercase fw-semibold">Pending</div>
      </div>
    </div>
    <div class="col">
      <div class="p-3 bg-white rounded-3 border shadow-sm text-center">
        <div class="fs-3 fw-bold text-success"><?php echo $approved_bookings; ?></div>
        <div class="small text-muted text-uppercase fw-semibold">Approved</div>
      </div>
    </div>
    <div class="col">
      <div class="p-3 bg-white rounded-3 border shadow-sm text-center">
        <div class="fs-3 fw-bold text-info"><?php echo $completed_bookings; ?></div>
        <div class="small text-muted text-uppercase fw-semibold">Completed</div>
      </div>
    </div>
    <div class="col">
      <div class="p-3 bg-white rounded-3 border shadow-sm text-center">
        <div class="fs-3 fw-bold text-secondary"><?php echo $cancelled_bookings; ?></div>
        <div class="small text-muted text-uppercase fw-semibold">Cancelled</div>
      </div>
    </div>
  </div>

  <!-- Recent Bookings Table -->
  <div class="bg-white rounded-4 p-4 shadow-sm border mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h5 class="fw-bold mb-0">Recent Reservations</h5>
      <a href="my-bookings.php" class="btn btn-outline-gold btn-sm">View All Bookings</a>
    </div>

    <?php if (!empty($recent_bookings)): ?>
      <div class="table-responsive">
        <table class="table align-middle">
          <thead class="table-light">
            <tr>
              <th>Code</th>
              <th>Vehicle</th>
              <th>Dates</th>
              <th>Total Amount</th>
              <th>Payment</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($recent_bookings as $b): ?>
              <tr>
                <td class="fw-bold text-dark"><?php echo sanitize($b['booking_code']); ?></td>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <img src="<?php echo BASE_URL; ?>assets/images/<?php echo $b['main_image']; ?>" class="rounded" style="width: 50px; height: 35px; object-fit: cover;" onerror="this.src='https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&w=100&q=80'">
                    <span class="fw-semibold small"><?php echo sanitize($b['car_name']); ?></span>
                  </div>
                </td>
                <td class="small text-muted">
                  <?php echo date('M d', strtotime($b['pickup_date'])); ?> - <?php echo date('M d, Y', strtotime($b['return_date'])); ?>
                </td>
                <td class="fw-bold text-warning"><?php echo format_price($b['grand_total']); ?></td>
                <td>
                  <span class="badge bg-light text-dark border"><?php echo $b['payment_method']; ?></span>
                </td>
                <td>
                  <?php
                    $status = $b['booking_status'];
                    $badge_class = 'bg-warning text-dark';
                    if ($status === 'Approved') $badge_class = 'bg-success';
                    if ($status === 'Completed') $badge_class = 'bg-primary';
                    if ($status === 'Cancelled' || $status === 'Rejected') $badge_class = 'bg-danger';
                  ?>
                  <span class="badge <?php echo $badge_class; ?>"><?php echo $status; ?></span>
                </td>
                <td>
                  <a href="invoice.php?id=<?php echo $b['id']; ?>" class="btn btn-sm btn-outline-dark" title="View & Print Invoice">
                    <i class="fa-solid fa-file-invoice"></i> Invoice
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <div class="text-center py-4 text-muted">
        <i class="fa-solid fa-calendar-xmark fs-2 mb-2"></i>
        <p class="mb-0">You have no active or previous bookings.</p>
        <a href="cars.php" class="btn btn-gold btn-sm mt-3">Browse Cars to Book</a>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
