<?php
$page_title = "Admin Dashboard";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$db = getDB();

// Stat Counters
$total_cars = $db->query("SELECT COUNT(*) FROM cars")->fetchColumn();
$available_cars = $db->query("SELECT COUNT(*) FROM cars WHERE availability_status = 'Available'")->fetchColumn();
$booked_cars = $db->query("SELECT COUNT(*) FROM cars WHERE availability_status = 'Booked'")->fetchColumn();
$total_users = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_bookings = $db->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$pending_bookings = $db->query("SELECT COUNT(*) FROM bookings WHERE booking_status = 'Pending'")->fetchColumn();
$total_revenue = $db->query("SELECT SUM(grand_total) FROM bookings WHERE payment_status = 'Paid'")->fetchColumn() ?: 0;
$unread_messages = $db->query("SELECT COUNT(*) FROM contact_messages WHERE is_read = 0")->fetchColumn();

// Recent Bookings
$stmt_recent = $db->query("SELECT b.*, c.name as car_name, u.name as user_name FROM bookings b 
                           JOIN cars c ON b.car_id = c.id 
                           JOIN users u ON b.user_id = u.id 
                           ORDER BY b.id DESC LIMIT 8");
$recent_bookings = $stmt_recent->fetchAll();

?>
<div class="admin-wrapper">
  <?php require_once __DIR__ . '/includes/navbar.php'; ?>

  <div class="admin-content">
    <div class="bg-white rounded-4 p-4 shadow-sm border mb-4 d-flex justify-content-between align-items-center">
      <div>
        <h3 class="fw-bold text-dark mb-0">Dashboard Analytics</h3>
        <p class="text-muted small mb-0">Overview of car availability, revenue, reservations, and customer activity.</p>
      </div>
      <a href="<?php echo ADMIN_URL; ?>car-add.php" class="btn btn-gold"><i class="fa-solid fa-plus me-2"></i> Add New Car</a>
    </div>

    <!-- Stat Cards Row -->
    <div class="row g-3 mb-4">
      <div class="col-xl-3 col-md-6">
        <div class="stat-card">
          <div>
            <div class="stat-number"><?php echo $total_cars; ?></div>
            <div class="stat-label">Total Cars Fleet</div>
          </div>
          <div class="stat-icon"><i class="fa-solid fa-car"></i></div>
        </div>
      </div>

      <div class="col-xl-3 col-md-6">
        <div class="stat-card">
          <div>
            <div class="stat-number text-success"><?php echo $available_cars; ?></div>
            <div class="stat-label">Available Cars</div>
          </div>
          <div class="stat-icon bg-success-subtle text-success"><i class="fa-solid fa-circle-check"></i></div>
        </div>
      </div>

      <div class="col-xl-3 col-md-6">
        <div class="stat-card">
          <div>
            <div class="stat-number text-primary"><?php echo $booked_cars; ?></div>
            <div class="stat-label">Booked Cars</div>
          </div>
          <div class="stat-icon bg-primary-subtle text-primary"><i class="fa-solid fa-road"></i></div>
        </div>
      </div>

      <div class="col-xl-3 col-md-6">
        <div class="stat-card">
          <div>
            <div class="stat-number text-warning"><?php echo $total_users; ?></div>
            <div class="stat-label">Registered Users</div>
          </div>
          <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
        </div>
      </div>

      <div class="col-xl-3 col-md-6">
        <div class="stat-card">
          <div>
            <div class="stat-number"><?php echo $total_bookings; ?></div>
            <div class="stat-label">Total Reservations</div>
          </div>
          <div class="stat-icon"><i class="fa-solid fa-calendar-check"></i></div>
        </div>
      </div>

      <div class="col-xl-3 col-md-6">
        <div class="stat-card">
          <div>
            <div class="stat-number text-warning"><?php echo $pending_bookings; ?></div>
            <div class="stat-label">Pending Approval</div>
          </div>
          <div class="stat-icon"><i class="fa-solid fa-clock"></i></div>
        </div>
      </div>

      <div class="col-xl-3 col-md-6">
        <div class="stat-card">
          <div>
            <div class="stat-number text-success"><?php echo format_price($total_revenue); ?></div>
            <div class="stat-label">Total Revenue</div>
          </div>
          <div class="stat-icon bg-success-subtle text-success"><i class="fa-solid fa-wallet"></i></div>
        </div>
      </div>

      <div class="col-xl-3 col-md-6">
        <div class="stat-card">
          <div>
            <div class="stat-number text-danger"><?php echo $unread_messages; ?></div>
            <div class="stat-label">Unread Messages</div>
          </div>
          <div class="stat-icon bg-danger-subtle text-danger"><i class="fa-solid fa-envelope"></i></div>
        </div>
      </div>
    </div>

    <!-- Recent Reservations Table Card -->
    <div class="bg-white text-dark rounded-4 shadow-sm border overflow-hidden">
      <div class="p-3 border-bottom d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0">Recent Reservations</h5>
        <a href="<?php echo ADMIN_URL; ?>bookings.php" class="btn btn-sm btn-outline-dark">Manage All Bookings</a>
      </div>

      <div class="table-responsive">
        <table class="table align-middle text-dark mb-0">
          <thead>
            <tr>
              <th>Booking Code</th>
              <th>Customer</th>
              <th>Car</th>
              <th>Pickup Date</th>
              <th>Grand Total</th>
              <th>Payment</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($recent_bookings)): ?>
              <?php foreach ($recent_bookings as $b): ?>
                <tr>
                  <td class="fw-bold"><?php echo sanitize($b['booking_code']); ?></td>
                  <td><?php echo sanitize($b['user_name']); ?></td>
                  <td><?php echo sanitize($b['car_name']); ?></td>
                  <td><?php echo date('M d, Y', strtotime($b['pickup_date'])); ?></td>
                  <td class="fw-bold text-success"><?php echo format_price($b['grand_total']); ?></td>
                  <td><span class="badge bg-light text-dark border"><?php echo $b['payment_status']; ?></span></td>
                  <td>
                    <?php
                      $status = $b['booking_status'];
                      $cls = 'badge-pending';
                      if ($status === 'Approved') $cls = 'badge-approved';
                      if ($status === 'Completed') $cls = 'badge-completed';
                      if ($status === 'Cancelled' || $status === 'Rejected') $cls = 'badge-rejected';
                    ?>
                    <span class="badge-status <?php echo $cls; ?>"><?php echo $status; ?></span>
                  </td>
                  <td>
                    <a href="<?php echo ADMIN_URL; ?>booking-details.php?id=<?php echo $b['id']; ?>" class="btn btn-sm btn-gold"><i class="fa-solid fa-eye"></i> View</a>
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
