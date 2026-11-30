<?php
$page_title = "Reports & Analytics";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$db = getDB();

$start_date = isset($_GET['start_date']) ? sanitize($_GET['start_date']) : date('Y-m-01');
$end_date = isset($_GET['end_date']) ? sanitize($_GET['end_date']) : date('Y-m-t');
$report_type = isset($_GET['type']) ? sanitize($_GET['type']) : 'bookings';

// Handle CSV / Excel Export
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=GoDrive_Report_' . $report_type . '_' . date('Y-m-d') . '.csv');
    $output = fopen('php://output', 'w');

    if ($report_type === 'revenue' || $report_type === 'bookings') {
        fputcsv($output, ['Booking Code', 'Customer', 'Vehicle', 'Pickup Date', 'Return Date', 'Grand Total', 'Payment Status', 'Booking Status']);
        $stmt_rep = $db->prepare("SELECT b.booking_code, u.name as user_name, c.name as car_name, b.pickup_date, b.return_date, b.grand_total, b.payment_status, b.booking_status FROM bookings b JOIN users u ON b.user_id = u.id JOIN cars c ON b.car_id = c.id WHERE b.pickup_date BETWEEN ? AND ? ORDER BY b.id DESC");
        $stmt_rep->execute([$start_date, $end_date]);
        while ($row = $stmt_rep->fetch(PDO::FETCH_ASSOC)) {
            fputcsv($output, $row);
        }
    } elseif ($report_type === 'vehicles') {
        fputcsv($output, ['Vehicle ID', 'Vehicle Name', 'Registration Number', 'Daily Rent', 'Availability', 'Status']);
        $stmt_rep = $db->query("SELECT id, name, reg_number, rent_per_day, availability_status, status FROM cars");
        while ($row = $stmt_rep->fetch(PDO::FETCH_ASSOC)) {
            fputcsv($output, $row);
        }
    }
    fclose($output);
    exit;
}

// Fetch report data
$stmt_report = $db->prepare("SELECT b.*, c.name as car_name, u.name as user_name FROM bookings b JOIN cars c ON b.car_id = c.id JOIN users u ON b.user_id = u.id WHERE b.pickup_date BETWEEN ? AND ? ORDER BY b.id DESC");
$stmt_report->execute([$start_date, $end_date]);
$report_records = $stmt_report->fetchAll();

$total_period_revenue = 0;
foreach ($report_records as $r) {
    if ($r['payment_status'] === 'Paid') {
        $total_period_revenue += $r['grand_total'];
    }
}
?>

<div class="admin-wrapper">
  <?php require_once __DIR__ . '/includes/navbar.php'; ?>

  <div class="admin-content">
    <div class="bg-white rounded-4 p-4 shadow-sm border mb-4 d-flex justify-content-between align-items-center">
      <div>
        <h3 class="fw-bold text-dark mb-0">Reports & Export Module</h3>
        <p class="text-muted small mb-0">Generate filterable booking, vehicle, and revenue statements with Excel export.</p>
      </div>
      <a href="reports.php?export=csv&type=<?php echo $report_type; ?>&start_date=<?php echo $start_date; ?>&end_date=<?php echo $end_date; ?>" class="btn btn-gold"><i class="fa-solid fa-file-excel me-2"></i> Export to Excel (CSV)</a>
    </div>

    <!-- Filter Form -->
    <div class="bg-white p-4 rounded-4 shadow-sm border mb-4">
      <form action="reports.php" method="GET" class="row g-3 align-items-end">
        <div class="col-md-3">
          <label class="form-label small fw-bold">Report Type</label>
          <select name="type" class="form-select">
            <option value="bookings" <?php echo ($report_type === 'bookings') ? 'selected' : ''; ?>>Reservations Report</option>
            <option value="revenue" <?php echo ($report_type === 'revenue') ? 'selected' : ''; ?>>Revenue Report</option>
            <option value="vehicles" <?php echo ($report_type === 'vehicles') ? 'selected' : ''; ?>>Vehicle Fleet Report</option>
          </select>
        </div>
        <div class="col-md-3">
          <label class="form-label small fw-bold">Start Date</label>
          <input type="date" name="start_date" class="form-control" value="<?php echo $start_date; ?>">
        </div>
        <div class="col-md-3">
          <label class="form-label small fw-bold">End Date</label>
          <input type="date" name="end_date" class="form-control" value="<?php echo $end_date; ?>">
        </div>
        <div class="col-md-3">
          <button type="submit" class="btn btn-dark w-100"><i class="fa-solid fa-filter me-1"></i> Filter Report</button>
        </div>
      </form>
    </div>

    <!-- Summary Box -->
    <div class="row g-3 mb-4">
      <div class="col-md-6">
        <div class="p-3 bg-white rounded-3 shadow-sm border">
          <span class="small text-muted text-uppercase fw-semibold">Period Total Reservations</span>
          <div class="fs-3 fw-bold text-dark"><?php echo count($report_records); ?> Bookings</div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="p-3 bg-white rounded-3 shadow-sm border">
          <span class="small text-muted text-uppercase fw-semibold">Period Settled Revenue</span>
          <div class="fs-3 fw-bold text-success"><?php echo format_price($total_period_revenue); ?></div>
        </div>
      </div>
    </div>

    <!-- Table -->
    <div class="admin-table-card">
      <div class="table-responsive">
        <table class="table table-admin align-middle">
          <thead>
            <tr>
              <th>Booking Code</th>
              <th>Customer Name</th>
              <th>Vehicle Name</th>
              <th>Pickup Date</th>
              <th>Return Date</th>
              <th>Grand Total</th>
              <th>Payment</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($report_records)): ?>
              <?php foreach ($report_records as $rec): ?>
                <tr>
                  <td class="fw-bold"><?php echo sanitize($rec['booking_code']); ?></td>
                  <td><?php echo sanitize($rec['user_name']); ?></td>
                  <td><?php echo sanitize($rec['car_name']); ?></td>
                  <td><?php echo date('M d, Y', strtotime($rec['pickup_date'])); ?></td>
                  <td><?php echo date('M d, Y', strtotime($rec['return_date'])); ?></td>
                  <td class="fw-bold text-success"><?php echo format_price($rec['grand_total']); ?></td>
                  <td><span class="badge bg-light text-dark border"><?php echo $rec['payment_status']; ?></span></td>
                  <td><span class="badge bg-dark"><?php echo $rec['booking_status']; ?></span></td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="8" class="text-center py-4 text-muted">No records match the selected date range.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

