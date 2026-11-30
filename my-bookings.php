<?php
$page_title = "My Bookings";
require_once __DIR__ . '/config/helpers.php';
require_once __DIR__ . '/config/notifications.php';
require_user_login();

$user = get_logged_user();
$db = getDB();

// Handle Cancel Action
if (isset($_GET['action']) && $_GET['action'] === 'cancel' && isset($_GET['id'])) {
    $cancel_id = (int)$_GET['id'];
    $stmt_check = $db->prepare("SELECT booking_status FROM bookings WHERE id = ? AND user_id = ?");
    $stmt_check->execute([$cancel_id, $user['id']]);
    $booking_to_cancel = $stmt_check->fetch();

    if ($booking_to_cancel && $booking_to_cancel['booking_status'] === 'Pending') {
        $update = $db->prepare("UPDATE bookings SET booking_status = 'Cancelled' WHERE id = ?");
        $update->execute([$cancel_id]);
        log_activity('User', $user['id'], 'Cancelled Booking', 'Booking ID: ' . $cancel_id);
        
        // 🔔 Create notification for user cancellation
        create_notification(
            $user['id'],
            'booking_cancelled',
            'Booking Cancelled',
            'You cancelled your booking (ID #' . $cancel_id . ').',
            BASE_URL . 'my-bookings.php'
        );

        set_flash('success', 'Booking cancelled successfully.');
    } else {
        set_flash('error', 'Only pending bookings can be cancelled.');
    }
    redirect(BASE_URL . 'my-bookings.php');
}

// Fetch all bookings for logged user
$stmt = $db->prepare("SELECT b.*, c.name as car_name, c.main_image, b.brand_name FROM (
                        SELECT b_inner.*, br.name as brand_name FROM bookings b_inner 
                        JOIN cars c_inner ON b_inner.car_id = c_inner.id 
                        JOIN brands br ON c_inner.brand_id = br.id
                      ) b JOIN cars c ON b.car_id = c.id WHERE b.user_id = ? ORDER BY b.id DESC");
$stmt->execute([$user['id']]);
$bookings = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div class="py-4 bg-dark text-white mb-4" style="background: linear-gradient(135deg, #111827 0%, #1F252A 100%); border-bottom: 3px solid #C8A124;">
  <div class="container d-flex justify-content-between align-items-center">
    <div>
      <h3 class="fw-bold text-warning mb-1">My Booking History</h3>
      <p class="text-muted mb-0">Track reservation status, download printable PDF invoices, or manage bookings.</p>
    </div>
    <a href="cars.php" class="btn btn-gold"><i class="fa-solid fa-plus me-2"></i> Book Vehicle</a>
  </div>
</div>

<div class="container mb-5">
  <?php if (!empty($bookings)): ?>
    <div class="bg-white rounded-4 p-4 shadow-sm border">
      <div class="table-responsive">
        <table class="table align-middle">
          <thead class="table-light">
            <tr>
              <th>Booking ID</th>
              <th>Vehicle</th>
              <th>Pickup & Return</th>
              <th>Total Amount</th>
              <th>Payment</th>
              <th>Booking Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($bookings as $b): ?>
              <tr>
                <td class="fw-bold text-dark"><?php echo sanitize($b['booking_code']); ?></td>
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <img src="<?php echo BASE_URL; ?>assets/images/<?php echo $b['main_image']; ?>" class="rounded" style="width: 60px; height: 40px; object-fit: cover;" onerror="this.src='https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&w=150&q=80'">
                    <div>
                      <h6 class="fw-bold mb-0 small"><?php echo sanitize($b['car_name']); ?></h6>
                      <small class="text-muted"><?php echo sanitize($b['brand_name']); ?></small>
                    </div>
                  </div>
                </td>
                <td class="small">
                  <div><strong>Pickup:</strong> <?php echo date('M d, Y', strtotime($b['pickup_date'])); ?> (<?php echo date('h:i A', strtotime($b['pickup_time'])); ?>)</div>
                  <div class="text-muted"><strong>Return:</strong> <?php echo date('M d, Y', strtotime($b['return_date'])); ?></div>
                </td>
                <td class="fw-bold text-warning"><?php echo format_price($b['grand_total']); ?></td>
                <td>
                  <span class="badge bg-light text-dark border"><?php echo $b['payment_method']; ?></span>
                  <div class="small text-muted mt-1"><?php echo $b['payment_status']; ?></div>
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
                  <div class="d-flex gap-2">
                    <a href="invoice.php?id=<?php echo $b['id']; ?>" class="btn btn-sm btn-outline-dark" title="Print Invoice">
                      <i class="fa-solid fa-print"></i> Invoice
                    </a>
                    <?php if ($b['booking_status'] === 'Pending'): ?>
                      <a href="my-bookings.php?action=cancel&id=<?php echo $b['id']; ?>"
                         class="btn btn-sm btn-outline-danger cancel-booking-btn"
                         data-booking="<?php echo sanitize($b['booking_code']); ?>"
                         title="Cancel Booking">
                        <i class="fa-solid fa-xmark"></i> Cancel
                      </a>
                    <?php endif; ?>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  <?php else: ?>
    <div class="text-center py-5 bg-white rounded-4 border">
      <i class="fa-solid fa-folder-open fs-1 text-muted mb-3"></i>
      <h4 class="fw-bold">No Bookings Found</h4>
      <p class="text-muted">You haven't placed any car rental reservations yet.</p>
      <a href="cars.php" class="btn btn-gold mt-2">Explore Fleet & Book</a>
    </div>
  <?php endif; ?>
</div>

<script>
  document.querySelectorAll('.cancel-booking-btn').forEach(function(btn) {
    btn.addEventListener('click', function(e) {
      e.preventDefault();
      const href = this.getAttribute('href');
      const code = this.getAttribute('data-booking');
      Swal.fire({
        title: 'Cancel Booking?',
        html: `<p>Are you sure you want to cancel booking <strong>${code}</strong>?</p><p class="text-muted small mb-0">Only pending bookings can be cancelled. This cannot be undone.</p>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#EF4444',
        cancelButtonColor: '#3B82F6',
        confirmButtonText: '<i class="fa-solid fa-xmark me-1"></i> Yes, Cancel Booking',
        cancelButtonText: '<i class="fa-solid fa-arrow-left me-1"></i> Keep My Booking',
        customClass: { popup: 'rounded-4' }
      }).then((result) => {
        if (result.isConfirmed) window.location.href = href;
      });
    });
  });
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
