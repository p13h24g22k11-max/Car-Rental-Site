<?php
$page_title = "Manage Bookings";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';
require_once __DIR__ . '/../config/notifications.php';

$db = getDB();

// Handle Status Updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_type'])) {
    $booking_id = (int)$_POST['booking_id'];
    
    if ($_POST['action_type'] === 'update_status') {
        $status = sanitize($_POST['booking_status'] ?? '');
        $rejection_reason = sanitize($_POST['rejection_reason'] ?? '');
        
        $stmt = $db->prepare("UPDATE bookings SET booking_status = ?, rejection_reason = ? WHERE id = ?");
        $stmt->execute([$status, $rejection_reason, $booking_id]);

        // Fetch booking + user info to build notification
        $stmt_info = $db->prepare("SELECT b.booking_code, b.pickup_date, b.return_date, b.user_id, c.name as car_name FROM bookings b JOIN cars c ON b.car_id = c.id WHERE b.id = ?");
        $stmt_info->execute([$booking_id]);
        $binfo = $stmt_info->fetch();

        // If approved or completed, set car status
        $stmt_b = $db->prepare("SELECT car_id FROM bookings WHERE id = ?");
        $stmt_b->execute([$booking_id]);
        $car_id = $stmt_b->fetchColumn();

        if ($status === 'Approved') {
            $db->prepare("UPDATE cars SET availability_status = 'Booked' WHERE id = ?")->execute([$car_id]);
            if ($binfo) create_notification(
                $binfo['user_id'], 'booking_approved',
                '🎉 Booking Approved!',
                'Your booking ' . $binfo['booking_code'] . ' for ' . $binfo['car_name'] . ' has been APPROVED. Pickup: ' . date('d M Y', strtotime($binfo['pickup_date'])) . '. Please arrive on time.',
                BASE_URL . 'my-bookings.php'
            );
        } elseif ($status === 'Rejected') {
            $db->prepare("UPDATE cars SET availability_status = 'Available' WHERE id = ?")->execute([$car_id]);
            if ($binfo) create_notification(
                $binfo['user_id'], 'booking_rejected',
                'Booking Rejected',
                'Unfortunately, your booking ' . $binfo['booking_code'] . ' for ' . $binfo['car_name'] . ' has been rejected.' . ($rejection_reason ? ' Reason: ' . $rejection_reason : ' Please contact us for more info.'),
                BASE_URL . 'my-bookings.php'
            );
        } elseif ($status === 'Completed') {
            $db->prepare("UPDATE cars SET availability_status = 'Available' WHERE id = ?")->execute([$car_id]);
            if ($binfo) create_notification(
                $binfo['user_id'], 'booking_completed',
                'Trip Completed — Thank You!',
                'Your rental of ' . $binfo['car_name'] . ' (' . $binfo['booking_code'] . ') is now marked as completed. We hope you had a great experience!',
                BASE_URL . 'reviews.php'
            );
        } elseif ($status === 'Cancelled') {
            $db->prepare("UPDATE cars SET availability_status = 'Available' WHERE id = ?")->execute([$car_id]);
            if ($binfo) create_notification(
                $binfo['user_id'], 'booking_cancelled',
                'Booking Cancelled',
                'Your booking ' . $binfo['booking_code'] . ' for ' . $binfo['car_name'] . ' has been cancelled. Contact us if this was unexpected.',
                BASE_URL . 'my-bookings.php'
            );
        }

        log_activity('Admin', $_SESSION['admin_id'], 'Updated Booking Status', "Booking #$booking_id to $status");
        set_flash('success', 'Booking status updated to ' . $status);
    }

    if ($_POST['action_type'] === 'update_payment') {
        $payment_status = sanitize($_POST['payment_status'] ?? '');
        $stmt = $db->prepare("UPDATE bookings SET payment_status = ? WHERE id = ?");
        $stmt->execute([$payment_status, $booking_id]);
        log_activity('Admin', $_SESSION['admin_id'], 'Updated Payment Status', "Booking #$booking_id payment set to $payment_status");
        set_flash('success', 'Payment status updated to ' . $payment_status);
    }

    redirect(ADMIN_URL . 'bookings.php');
}

// Fetch all bookings
$filter_status = isset($_GET['status']) ? sanitize($_GET['status']) : '';
$where_sql = "";
$params = [];

if (!empty($filter_status)) {
    $where_sql = "WHERE b.booking_status = ?";
    $params = [$filter_status];
}

$stmt_bookings = $db->prepare("SELECT b.*, c.name as car_name, c.main_image, u.name as user_name, u.phone as user_phone FROM bookings b 
                               JOIN cars c ON b.car_id = c.id 
                               JOIN users u ON b.user_id = u.id 
                               $where_sql ORDER BY b.id DESC");
$stmt_bookings->execute($params);
$bookings = $stmt_bookings->fetchAll();

?>
<div class="admin-wrapper">
  <?php require_once __DIR__ . '/includes/navbar.php'; ?>

  <div class="admin-content">
    <div class="bg-white rounded-4 p-4 shadow-sm border mb-4 d-flex justify-content-between align-items-center">
      <div>
        <h3 class="fw-bold text-dark mb-0">Vehicle Reservation Management</h3>
        <p class="text-muted small mb-0">Review pending bookings, approve/reject requests, and update offline payment statuses.</p>
      </div>
    </div>

    <!-- Status Tabs Filter -->
    <div class="d-flex gap-2 mb-4 overflow-auto pb-2">
      <a href="bookings.php" class="btn <?php echo empty($filter_status) ? 'btn-gold' : 'btn-light border'; ?>">All Bookings</a>
      <a href="bookings.php?status=Pending" class="btn <?php echo ($filter_status === 'Pending') ? 'btn-warning text-dark fw-bold' : 'btn-light border'; ?>">Pending</a>
      <a href="bookings.php?status=Approved" class="btn <?php echo ($filter_status === 'Approved') ? 'btn-success fw-bold' : 'btn-light border'; ?>">Approved</a>
      <a href="bookings.php?status=Completed" class="btn <?php echo ($filter_status === 'Completed') ? 'btn-primary fw-bold' : 'btn-light border'; ?>">Completed</a>
      <a href="bookings.php?status=Cancelled" class="btn <?php echo ($filter_status === 'Cancelled') ? 'btn-danger fw-bold' : 'btn-light border'; ?>">Cancelled</a>
    </div>

    <!-- Table -->
    <div class="bg-white text-dark rounded-4 shadow-sm border overflow-hidden">
      <div class="table-responsive">
        <table class="table align-middle text-dark mb-0">
          <thead>
            <tr>
              <th>Booking ID</th>
              <th>Customer</th>
              <th>Car</th>
              <th>Rental Dates</th>
              <th>Grand Total</th>
              <th>Payment Status</th>
              <th>Booking Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($bookings)): ?>
              <?php foreach ($bookings as $b): ?>
                <tr>
                  <td class="fw-bold text-dark"><?php echo sanitize($b['booking_code']); ?></td>
                  <td>
                    <div class="fw-bold"><?php echo sanitize($b['user_name']); ?></div>
                    <small class="text-muted"><?php echo sanitize($b['user_phone']); ?></small>
                  </td>
                  <td><?php echo sanitize($b['car_name']); ?></td>
                  <td class="small">
                    <div><?php echo date('M d', strtotime($b['pickup_date'])); ?> - <?php echo date('M d, Y', strtotime($b['return_date'])); ?></div>
                    <small class="text-muted">(<?php echo $b['total_days']; ?> Days)</small>
                  </td>
                  <td class="fw-bold text-success"><?php echo format_price($b['grand_total']); ?></td>
                  <td>
                    <form action="bookings.php" method="POST" class="d-inline">
                      <input type="hidden" name="action_type" value="update_payment">
                      <input type="hidden" name="booking_id" value="<?php echo $b['id']; ?>">
                      <select name="payment_status" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="Pending" <?php echo ($b['payment_status'] === 'Pending') ? 'selected' : ''; ?>>Pending</option>
                        <option value="Paid" <?php echo ($b['payment_status'] === 'Paid') ? 'selected' : ''; ?>>Paid</option>
                        <option value="Refunded" <?php echo ($b['payment_status'] === 'Refunded') ? 'selected' : ''; ?>>Refunded</option>
                      </select>
                    </form>
                  </td>
                  <td>
                    <form action="bookings.php" method="POST" class="d-inline">
                      <input type="hidden" name="action_type" value="update_status">
                      <input type="hidden" name="booking_id" value="<?php echo $b['id']; ?>">
                      <select name="booking_status" class="form-select form-select-sm fw-bold" onchange="this.form.submit()">
                        <option value="Pending" <?php echo ($b['booking_status'] === 'Pending') ? 'selected' : ''; ?>>Pending</option>
                        <option value="Approved" <?php echo ($b['booking_status'] === 'Approved') ? 'selected' : ''; ?>>Approved</option>
                        <option value="Completed" <?php echo ($b['booking_status'] === 'Completed') ? 'selected' : ''; ?>>Completed</option>
                        <option value="Rejected" <?php echo ($b['booking_status'] === 'Rejected') ? 'selected' : ''; ?>>Rejected</option>
                        <option value="Cancelled" <?php echo ($b['booking_status'] === 'Cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                      </select>
                    </form>
                  </td>
                  <td>
                    <a href="<?php echo ADMIN_URL; ?>booking-details.php?id=<?php echo $b['id']; ?>" class="btn btn-sm btn-gold"><i class="fa-solid fa-eye"></i> Details</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="8" class="text-center py-4 text-muted">No reservations found.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
