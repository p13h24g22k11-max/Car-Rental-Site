<?php
$page_title = "Book Vehicle";
require_once __DIR__ . '/config/helpers.php';
require_once __DIR__ . '/config/notifications.php';
require_user_login();

$user = get_logged_user();
$db = getDB();

$car_id = isset($_GET['car_id']) ? (int)$_GET['car_id'] : 0;
$stmt_car = $db->prepare("SELECT c.*, b.name as brand_name FROM cars c JOIN brands b ON c.brand_id = b.id WHERE c.id = ? AND c.status = 'Active'");
$stmt_car->execute([$car_id]);
$car = $stmt_car->fetch();

if (!$car) {
    set_flash('error', 'Selected car is invalid or unavailable.');
    redirect(BASE_URL . 'cars.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pickup_date = sanitize($_POST['pickup_date'] ?? '');
    $return_date = sanitize($_POST['return_date'] ?? '');
    $pickup_time = sanitize($_POST['pickup_time'] ?? '10:00');
    $return_time = sanitize($_POST['return_time'] ?? '18:00');
    $pickup_location = sanitize($_POST['pickup_location'] ?? '');
    $return_location = sanitize($_POST['return_location'] ?? '');
    $driver_required = isset($_POST['driver_required']) ? 1 : 0;
    $special_instructions = sanitize($_POST['special_instructions'] ?? '');
    $payment_method = sanitize($_POST['payment_method'] ?? 'Cash at Pickup');

    if (!empty($pickup_date) && !empty($return_date) && !empty($pickup_location) && !empty($return_location)) {

        // --- Date overlap validation ---
        // Check if the car is already booked (Pending or Approved) for any overlapping dates
        $overlap_stmt = $db->prepare("
            SELECT id, booking_code, pickup_date, return_date
            FROM bookings
            WHERE car_id = ?
              AND booking_status IN ('Pending', 'Approved')
              AND pickup_date <= ?
              AND return_date >= ?
            LIMIT 1
        ");
        $overlap_stmt->execute([$car['id'], $return_date, $pickup_date]);
        $conflict = $overlap_stmt->fetch();

        if ($conflict) {
            $conflict_from = date('d M Y', strtotime($conflict['pickup_date']));
            $conflict_to   = date('d M Y', strtotime($conflict['return_date']));
            set_flash('error', '<p class=\"mb-2\">This vehicle is already booked during:</p><p class=\"mb-3\"><span style=\"background:#fff3cd;color:#856404;padding:4px 12px;border-radius:6px;font-weight:700;font-size:1rem;\">&#128197; ' . $conflict_from . ' &mdash; ' . $conflict_to . '</span></p><p class=\"text-muted small mb-0\">Please select dates outside this range to proceed.</p>');
        } else {
            // Calculate days
            $start = new DateTime($pickup_date);
            $end = new DateTime($return_date);
            $diff = $start->diff($end);
            $total_days = max(1, $diff->days);

            $rent_amount = $total_days * $car['rent_per_day'];
            $driver_charges = $driver_required ? ($total_days * 50.00) : 0.00;
            $security_deposit = $car['security_deposit'];
            $grand_total = $rent_amount + $driver_charges + $security_deposit;

            $booking_code = 'GD-' . date('Y') . '-' . rand(1000, 9999);

            $insert = $db->prepare("INSERT INTO bookings (booking_code, user_id, car_id, pickup_date, return_date, pickup_time, return_time, pickup_location, return_location, driver_required, special_instructions, total_days, rent_amount, driver_charges, security_deposit, grand_total, payment_method, payment_status, booking_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending', 'Pending')");
            
            if ($insert->execute([$booking_code, $user['id'], $car['id'], $pickup_date, $return_date, $pickup_time, $return_time, $pickup_location, $return_location, $driver_required, $special_instructions, $total_days, $rent_amount, $driver_charges, $security_deposit, $grand_total, $payment_method])) {
                $booking_id = $db->lastInsertId();
                log_activity('User', $user['id'], 'Created Booking', 'Booking code: ' . $booking_code);

                // 🔔 Notify user about new booking
                create_notification(
                    $user['id'],
                    'booking_created',
                    'Booking Submitted Successfully',
                    'Your booking for ' . $car['name'] . ' (' . $booking_code . ') has been received. Pickup: ' . date('d M Y', strtotime($pickup_date)) . ' → Return: ' . date('d M Y', strtotime($return_date)) . '. We will confirm shortly.',
                    BASE_URL . 'invoice.php?id=' . $db->lastInsertId()
                );

                set_flash('success', 'Booking submitted successfully! Booking Code: ' . $booking_code);
                redirect(BASE_URL . 'invoice.php?id=' . $booking_id);
            } else {
                set_flash('error', 'Failed to place booking. Please try again.');
            }
        }
    } else {
        set_flash('error', 'Please complete all required fields.');
    }
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div class="py-4 bg-dark text-white mb-4" style="background: linear-gradient(135deg, #111827 0%, #1F252A 100%);">
  <div class="container">
    <h2 class="fw-bold text-warning mb-1">Book <?php echo sanitize($car['name']); ?></h2>
    <p class="text-muted mb-0">Fill out your travel details. Offline payment settled at office pickup.</p>
  </div>
</div>

<div class="container mb-5">
  <!-- Hidden Inputs for JS Calculator -->
  <input type="hidden" id="rent_per_day" value="<?php echo $car['rent_per_day']; ?>">
  <input type="hidden" id="security_deposit" value="<?php echo $car['security_deposit']; ?>">

  <form action="booking.php?car_id=<?php echo $car['id']; ?>" method="POST">
    <div class="row g-4">
      <!-- Left Form Col -->
      <div class="col-lg-8">
        <div class="bg-white rounded-4 p-4 p-md-5 shadow-sm border mb-4">
          <h4 class="fw-bold mb-4 text-white border-bottom pb-2"><i class="fa-solid fa-calendar-days text-warning me-2"></i> Rental Schedule</h4>

          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label small fw-bold">Pickup Date *</label>
              <input type="date" name="pickup_date" id="pickup_date" class="form-control" min="<?php echo date('Y-m-d'); ?>" value="<?php echo date('Y-m-d'); ?>" required>
            </div>

            <div class="col-md-6">
              <label class="form-label small fw-bold">Return Date *</label>
              <input type="date" name="return_date" id="return_date" class="form-control" min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" value="<?php echo date('Y-m-d', strtotime('+3 days')); ?>" required>
            </div>

            <div class="col-md-6">
              <label class="form-label small fw-bold">Pickup Time *</label>
              <input type="time" name="pickup_time" class="form-control" value="10:00" required>
            </div>

            <div class="col-md-6">
              <label class="form-label small fw-bold">Return Time *</label>
              <input type="time" name="return_time" class="form-control" value="18:00" required>
            </div>

            <div class="col-md-6">
              <label class="form-label small fw-bold">Pickup Location *</label>
              <input type="text" name="pickup_location" class="form-control" placeholder="e.g. Airport Terminal 2 / Office" required>
            </div>

            <div class="col-md-6">
              <label class="form-label small fw-bold">Return Location *</label>
              <input type="text" name="return_location" class="form-control" placeholder="e.g. City Branch Office" required>
            </div>

            <div class="col-12">
              <div class="form-check form-switch p-3 bg-light rounded-3 mt-2">
                <input class="form-check-input ms-0 me-2" type="checkbox" name="driver_required" id="driver_required" value="1">
                <label class="form-check-input-label fw-bold text-white" for="driver_required">
                  Request Professional Chauffeur Driver (+$50.00 / day)
                </label>
              </div>
            </div>

            <div class="col-12">
              <label class="form-label small fw-bold">Special Instructions / Requests</label>
              <textarea name="special_instructions" class="form-control" rows="3" placeholder="Child seat, GPS preference, flight number..."></textarea>
            </div>
          </div>

          <h4 class="fw-bold mt-4 mb-3 text-white border-bottom pb-2"><i class="fa-solid fa-wallet text-warning me-2"></i> Payment Selection</h4>
          <div class="row g-3">
            <div class="col-md-6">
              <div class="form-check p-3 bg-light rounded-3 border">
                <input class="form-check-input ms-0 me-2" type="radio" name="payment_method" id="pay1" value="Cash at Pickup" checked>
                <label class="form-check-label fw-bold" for="pay1">💵 Cash at Pickup</label>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-check p-3 bg-light rounded-3 border">
                <input class="form-check-input ms-0 me-2" type="radio" name="payment_method" id="pay2" value="Pay at Office">
                <label class="form-check-label fw-bold" for="pay2">🏢 Pay at Office Branch</label>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Right Summary Col -->
      <div class="col-lg-4">
        <div class="bg-white rounded-4 p-4 shadow-sm border sticky-top" style="top: 90px;">
          <h4 class="fw-bold mb-3 border-bottom pb-2">Booking Summary</h4>

          <div class="d-flex align-items-center gap-3 mb-3">
            <img src="<?php echo BASE_URL; ?>assets/images/<?php echo $car['main_image']; ?>" class="rounded" style="width: 80px; height: 55px; object-fit: cover;" onerror="this.src='https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&w=150&q=80'">
            <div>
              <h6 class="fw-bold mb-0"><?php echo sanitize($car['name']); ?></h6>
              <span class="badge bg-dark text-warning"><?php echo sanitize($car['brand_name']); ?></span>
            </div>
          </div>

          <ul class="list-group list-group-flush mb-3">
            <li class="list-group-item d-flex justify-content-between px-0">
              <span class="text-muted">Total Days:</span>
              <strong id="calc_days">3</strong>
            </li>
            <li class="list-group-item d-flex justify-content-between px-0">
              <span class="text-muted">Vehicle Rent:</span>
              <strong id="calc_rent"><?php echo format_price($car['rent_per_day'] * 3); ?></strong>
            </li>
            <li class="list-group-item d-flex justify-content-between px-0">
              <span class="text-muted">Driver Charges:</span>
              <strong id="calc_driver">$0.00</strong>
            </li>
            <li class="list-group-item d-flex justify-content-between px-0">
              <span class="text-muted">Refundable Deposit:</span>
              <strong id="calc_deposit"><?php echo format_price($car['security_deposit']); ?></strong>
            </li>
          </ul>

          <div class="p-3 bg-light rounded-3 mb-4 text-center border border-warning">
            <span class="small text-muted text-uppercase fw-semibold d-block">Grand Total Amount</span>
            <div id="calc_total" class="fs-2 fw-bold text-warning"><?php echo format_price(($car['rent_per_day'] * 3) + $car['security_deposit']); ?></div>
            <small class="text-success"><i class="fa-solid fa-circle-info"></i> Offline Payment</small>
          </div>

          <!-- Confirm Booking Button -->
          <button type="submit" id="confirmBookingBtn" class="btn btn-gold btn-lg w-100 shadow-sm mb-2">
            <i class="fa-solid fa-check-circle me-2"></i> Confirm Booking
          </button>

          <!-- Cancel / Go Back Button -->
          <a href="car-details.php?id=<?php echo $car['id']; ?>" class="btn btn-outline-danger btn-lg w-100" id="cancelBookingBtn">
            <i class="fa-solid fa-xmark me-2"></i> Cancel
          </a>
        </div>
      </div>
    </div>
  </form>
</div>

<script>
  // SweetAlert2 Confirm before submitting booking
  document.getElementById('confirmBookingBtn').addEventListener('click', function(e) {
    e.preventDefault();
    const form = this.closest('form');
    Swal.fire({
      title: 'Confirm Your Booking?',
      html: `<p class="mb-1">You are about to confirm the booking for <strong><?php echo sanitize($car['name']); ?></strong>.</p>
             <p class="text-muted small">Grand Total: <strong id="swal-total">${document.getElementById('calc_total').innerText}</strong></p>
             <p class="text-muted small mb-0">Payment is settled offline at office/pickup.</p>`,
      icon: 'question',
      showCancelButton: true,
      confirmButtonColor: '#3B82F6',
      cancelButtonColor: '#EF4444',
      confirmButtonText: '<i class="fa-solid fa-check me-1"></i> Yes, Confirm!',
      cancelButtonText: '<i class="fa-solid fa-xmark me-1"></i> No, Go Back',
      customClass: { popup: 'rounded-4' }
    }).then((result) => {
      if (result.isConfirmed) {
        form.submit();
      }
    });
  });

  // SweetAlert2 Cancel warning
  document.getElementById('cancelBookingBtn').addEventListener('click', function(e) {
    e.preventDefault();
    const href = this.getAttribute('href');
    Swal.fire({
      title: 'Cancel Booking?',
      text: 'Are you sure you want to go back? Your booking details will not be saved.',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#EF4444',
      cancelButtonColor: '#3B82F6',
      confirmButtonText: 'Yes, Cancel',
      cancelButtonText: 'Stay Here',
      customClass: { popup: 'rounded-4' }
    }).then((result) => {
      if (result.isConfirmed) {
        window.location.href = href;
      }
    });
  });
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
