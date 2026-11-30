<?php
$page_title = "Booking Details";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$db = getDB();
$booking_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $db->prepare("SELECT b.*, c.name as car_name, c.main_image, c.reg_number, c.model, br.name as brand_name, u.name as user_name, u.email as user_email, u.phone as user_phone, u.license_no as user_license, u.address as user_address FROM bookings b 
                      JOIN cars c ON b.car_id = c.id 
                      JOIN brands br ON c.brand_id = br.id 
                      JOIN users u ON b.user_id = u.id 
                      WHERE b.id = ?");
$stmt->execute([$booking_id]);
$booking = $stmt->fetch();

if (!$booking) {
    set_flash('error', 'Booking record not found.');
    redirect(ADMIN_URL . 'bookings.php');
}
?>

<div class="admin-wrapper">
  <?php require_once __DIR__ . '/includes/navbar.php'; ?>

  <div class="admin-content">
    <div class="bg-white rounded-4 p-4 shadow-sm border mb-4 d-flex justify-content-between align-items-center">
      <div>
        <h3 class="fw-bold text-dark mb-0">Reservation Details: <?php echo sanitize($booking['booking_code']); ?></h3>
        <p class="text-muted small mb-0">View customer information, schedule, and charges breakdown.</p>
      </div>
      <div>
        <a href="<?php echo BASE_URL; ?>invoice.php?id=<?php echo $booking['id']; ?>" target="_blank" class="btn btn-gold me-2"><i class="fa-solid fa-print me-1"></i> Print Invoice</a>
        <a href="<?php echo ADMIN_URL; ?>bookings.php" class="btn btn-outline-dark"><i class="fa-solid fa-arrow-left me-1"></i> Back</a>
      </div>
    </div>

    <div class="row g-4">
      <!-- Left Info -->
      <div class="col-lg-8">
        <div class="bg-white text-dark rounded-4 p-4 shadow-sm border mb-4">
          <h5 class="fw-bold border-bottom pb-2 mb-3"><i class="fa-solid fa-user text-warning me-2"></i> Customer Information</h5>
          <div class="row g-3">
            <div class="col-md-6"><strong>Customer Name:</strong> <?php echo sanitize($booking['user_name']); ?></div>
            <div class="col-md-6"><strong>Email:</strong> <?php echo sanitize($booking['user_email']); ?></div>
            <div class="col-md-6"><strong>Phone:</strong> <?php echo sanitize($booking['user_phone']); ?></div>
            <div class="col-md-6"><strong>Driving License:</strong> <?php echo sanitize($booking['user_license'] ?? 'N/A'); ?></div>
            <div class="col-12"><strong>Address:</strong> <?php echo sanitize($booking['user_address'] ?? 'N/A'); ?></div>
          </div>
        </div>

        <div class="bg-white text-dark rounded-4 p-4 shadow-sm border">
          <h5 class="fw-bold border-bottom pb-2 mb-3"><i class="fa-solid fa-route text-warning me-2"></i> Trip & Location Schedule</h5>
          <div class="row g-3">
            <div class="col-md-6"><strong>Pickup Date & Time:</strong> <?php echo date('M d, Y', strtotime($booking['pickup_date'])); ?> (<?php echo date('h:i A', strtotime($booking['pickup_time'])); ?>)</div>
            <div class="col-md-6"><strong>Return Date & Time:</strong> <?php echo date('M d, Y', strtotime($booking['return_date'])); ?> (<?php echo date('h:i A', strtotime($booking['return_time'])); ?>)</div>
            <div class="col-md-6"><strong>Pickup Location:</strong> <?php echo sanitize($booking['pickup_location']); ?></div>
            <div class="col-md-6"><strong>Return Location:</strong> <?php echo sanitize($booking['return_location']); ?></div>
            <div class="col-md-6"><strong>Driver Required:</strong> <?php echo $booking['driver_required'] ? '<span class="badge bg-success">Yes (Chauffeur)</span>' : '<span class="badge bg-secondary">Self Drive</span>'; ?></div>
            <div class="col-12"><strong>Special Instructions:</strong> <?php echo sanitize($booking['special_instructions'] ?: 'None'); ?></div>
          </div>
        </div>
      </div>

      <!-- Right Card -->
      <div class="col-lg-4">
        <div class="bg-white text-dark rounded-4 p-4 shadow-sm border">
          <h5 class="fw-bold border-bottom pb-2 mb-3">Vehicle Reserved</h5>
          
          <div class="text-center mb-3">
            <img src="<?php echo BASE_URL; ?>assets/images/<?php echo $booking['main_image']; ?>" class="rounded img-fluid mb-2" style="max-height: 140px; object-fit: cover;" onerror="this.src='https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&w=300&q=80'">
            <h6 class="fw-bold mb-0"><?php echo sanitize($booking['car_name']); ?></h6>
            <span class="badge bg-dark text-warning"><?php echo sanitize($booking['brand_name']); ?></span>
          </div>

          <hr>

          <h6 class="fw-bold">Payment Summary</h6>
          <div class="d-flex justify-content-between mb-2"><span>Total Days:</span> <strong><?php echo $booking['total_days']; ?></strong></div>
          <div class="d-flex justify-content-between mb-2"><span>Rent Amount:</span> <strong><?php echo format_price($booking['rent_amount']); ?></strong></div>
          <div class="d-flex justify-content-between mb-2"><span>Driver Charges:</span> <strong><?php echo format_price($booking['driver_charges']); ?></strong></div>
          <div class="d-flex justify-content-between mb-2"><span>Deposit:</span> <strong><?php echo format_price($booking['security_deposit']); ?></strong></div>
          <div class="d-flex justify-content-between border-top pt-2 fs-5 fw-bold text-success">
            <span>Grand Total:</span> <span><?php echo format_price($booking['grand_total']); ?></span>
          </div>

          <div class="mt-3 p-3 bg-light text-dark rounded-3 text-center">
            <small class="text-muted d-block">Offline Payment Method:</small>
            <strong class="text-dark"><?php echo $booking['payment_method']; ?></strong>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
