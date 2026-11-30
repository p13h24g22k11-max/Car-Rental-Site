<?php
$page_title = "Booking Invoice";
require_once __DIR__ . '/config/helpers.php';
require_user_login();

$user = get_logged_user();
$db = getDB();
$settings = get_site_settings();

$booking_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $db->prepare("SELECT b.*, c.name as car_name, c.model, c.reg_number, c.fuel_type, c.transmission, br.name as brand_name, u.name as user_name, u.email as user_email, u.phone as user_phone, u.address as user_address, u.license_no as user_license FROM bookings b 
                      JOIN cars c ON b.car_id = c.id 
                      JOIN brands br ON c.brand_id = br.id 
                      JOIN users u ON b.user_id = u.id 
                      WHERE b.id = ?");
$stmt->execute([$booking_id]);
$booking = $stmt->fetch();

if (!$booking) {
    set_flash('error', 'Invoice not found.');
    redirect(BASE_URL . 'my-bookings.php');
}

// User authorization check: User can only view their own invoice unless admin
if (!is_admin_logged_in() && $booking['user_id'] != $user['id']) {
    set_flash('error', 'Unauthorized access to invoice.');
    redirect(BASE_URL . 'my-bookings.php');
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
  <div class="d-flex justify-content-between align-items-center mb-4 btn-print-hide">
    <a href="my-bookings.php" class="btn btn-outline-dark"><i class="fa-solid fa-arrow-left me-2"></i> Back to My Bookings</a>
    <button onclick="window.print();" class="btn btn-gold btn-lg"><i class="fa-solid fa-print me-2"></i> Print / Download PDF Invoice</button>
  </div>

  <div class="bg-white rounded-4 p-5 shadow border invoice-container">
    <!-- Header -->
    <div class="row align-items-center border-bottom pb-4 mb-4">
      <div class="col-md-6">
        <img src="<?php echo BASE_URL; ?>logo.jpg" alt="GoDrive Logo" style="max-width: 200px; width: 100%; height: auto;" onerror="this.src='<?php echo BASE_URL; ?>assets/images/logo.jpg'">
        <p class="text-muted small mt-2 mb-0"><?php echo sanitize($settings['company_name']); ?><br><?php echo sanitize($settings['address']); ?><br>Phone: <?php echo sanitize($settings['phone']); ?></p>
      </div>
      <div class="col-md-6 text-md-end mt-3 mt-md-0">
        <h2 class="fw-bold text-dark mb-1">RENTAL INVOICE</h2>
        <div class="fs-5 fw-bold text-warning mb-1">Invoice #: <?php echo sanitize($booking['booking_code']); ?></div>
        <small class="text-muted">Issue Date: <?php echo date('M d, Y', strtotime($booking['created_at'])); ?></small>
        <div class="mt-2">
          <span class="badge bg-dark text-warning fs-6 px-3 py-2">Booking Status: <?php echo $booking['booking_status']; ?></span>
        </div>
      </div>
    </div>

    <!-- Customer & Vehicle Details -->
    <div class="row g-4 mb-4">
      <div class="col-md-6">
        <div class="p-3 bg-light rounded-3 h-100">
          <h6 class="fw-bold text-dark border-bottom pb-2 mb-2"><i class="fa-solid fa-user me-2 text-warning"></i> Customer Information</h6>
          <p class="mb-1"><strong>Name:</strong> <?php echo sanitize($booking['user_name']); ?></p>
          <p class="mb-1"><strong>Email:</strong> <?php echo sanitize($booking['user_email']); ?></p>
          <p class="mb-1"><strong>Phone:</strong> <?php echo sanitize($booking['user_phone']); ?></p>
          <p class="mb-1"><strong>License No:</strong> <?php echo sanitize($booking['user_license'] ?? 'N/A'); ?></p>
          <p class="mb-0"><strong>Address:</strong> <?php echo sanitize($booking['user_address'] ?? 'N/A'); ?></p>
        </div>
      </div>

      <div class="col-md-6">
        <div class="p-3 bg-light rounded-3 h-100">
          <h6 class="fw-bold text-dark border-bottom pb-2 mb-2"><i class="fa-solid fa-car me-2 text-warning"></i> Vehicle & Schedule Details</h6>
          <p class="mb-1"><strong>Vehicle:</strong> <?php echo sanitize($booking['brand_name'] . ' ' . $booking['car_name']); ?> (<?php echo sanitize($booking['model']); ?>)</p>
          <p class="mb-1"><strong>Registration:</strong> <?php echo sanitize($booking['reg_number']); ?></p>
          <p class="mb-1"><strong>Pickup:</strong> <?php echo date('M d, Y', strtotime($booking['pickup_date'])); ?> (<?php echo date('h:i A', strtotime($booking['pickup_time'])); ?>) @ <?php echo sanitize($booking['pickup_location']); ?></p>
          <p class="mb-0"><strong>Return:</strong> <?php echo date('M d, Y', strtotime($booking['return_date'])); ?> (<?php echo date('h:i A', strtotime($booking['return_time'])); ?>) @ <?php echo sanitize($booking['return_location']); ?></p>
        </div>
      </div>
    </div>

    <!-- Charges Breakdown Table -->
    <div class="table-responsive mb-4">
      <table class="table table-bordered align-middle">
        <thead class="table-dark">
          <tr>
            <th>Description</th>
            <th class="text-center">Days / Units</th>
            <th class="text-end">Rate / Charge</th>
            <th class="text-end">Total</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>
              <strong>Vehicle Daily Rent</strong>
              <div class="small text-muted"><?php echo sanitize($booking['car_name']); ?> (<?php echo $booking['fuel_type']; ?>, <?php echo $booking['transmission']; ?>)</div>
            </td>
            <td class="text-center"><?php echo $booking['total_days']; ?> Days</td>
            <td class="text-end"><?php echo format_price($booking['rent_amount'] / $booking['total_days']); ?></td>
            <td class="text-end fw-bold"><?php echo format_price($booking['rent_amount']); ?></td>
          </tr>
          <?php if ($booking['driver_required']): ?>
            <tr>
              <td>
                <strong>Professional Driver Service</strong>
                <div class="small text-muted">Chauffeur driver allowance</div>
              </td>
              <td class="text-center"><?php echo $booking['total_days']; ?> Days</td>
              <td class="text-end">$50.00</td>
              <td class="text-end fw-bold"><?php echo format_price($booking['driver_charges']); ?></td>
            </tr>
          <?php endif; ?>
          <tr>
            <td>
              <strong>Refundable Security Deposit</strong>
              <div class="small text-muted">Returned upon vehicle inspection</div>
            </td>
            <td class="text-center">1</td>
            <td class="text-end"><?php echo format_price($booking['security_deposit']); ?></td>
            <td class="text-end fw-bold"><?php echo format_price($booking['security_deposit']); ?></td>
          </tr>
        </tbody>
        <tfoot>
          <tr>
            <th colspan="3" class="text-end fs-5">Grand Total Amount:</th>
            <th class="text-end fs-4 text-warning"><?php echo format_price($booking['grand_total']); ?></th>
          </tr>
        </tfoot>
      </table>
    </div>

    <!-- Offline Payment & Terms -->
    <div class="row g-4 border-top pt-4">
      <div class="col-md-6">
        <h6 class="fw-bold text-dark">Payment Method</h6>
        <div class="p-3 bg-light rounded-3">
          <p class="mb-1"><strong>Selected Method:</strong> <?php echo $booking['payment_method']; ?></p>
          <p class="mb-0"><strong>Payment Status:</strong> <span class="badge bg-warning text-dark"><?php echo $booking['payment_status']; ?></span></p>
          <small class="text-muted d-block mt-2">Note: Please pay in cash or card at the pickup location / office counter before vehicle dispatch.</small>
        </div>
      </div>
      <div class="col-md-6 text-md-end">
        <h6 class="fw-bold text-dark">Authorized Signature</h6>
        <div class="mt-4 pt-3">
          <div class="border-top border-dark d-inline-block px-4 pt-1">
            <strong>GoDrive Rental Operations Manager</strong>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

</body>
</html>
