<?php
$page_title = "User Management";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$db = getDB();

// Handle Status Toggle
if (isset($_GET['action']) && $_GET['action'] === 'toggle' && isset($_GET['id'])) {
    $user_id = (int)$_GET['id'];
    $current = sanitize($_GET['status'] ?? 'Active');
    $next_status = ($current === 'Active') ? 'Inactive' : 'Active';
    $stmt = $db->prepare("UPDATE users SET status = ? WHERE id = ?");
    $stmt->execute([$next_status, $user_id]);
    set_flash('info', 'User status set to ' . $next_status);
    redirect(ADMIN_URL . 'users.php');
}

// Handle Delete
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $del_id = (int)$_GET['id'];
    $stmt = $db->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$del_id]);
    set_flash('info', 'User deleted.');
    redirect(ADMIN_URL . 'users.php');
}

$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';
$where = "";
$params = [];
if (!empty($search)) {
    $where = "WHERE name LIKE ? OR email LIKE ? OR phone LIKE ?";
    $params = ["%$search%", "%$search%", "%$search%"];
}

$users = $db->prepare("SELECT u.*, COUNT(b.id) as booking_count FROM users u LEFT JOIN bookings b ON u.id = b.user_id $where GROUP BY u.id ORDER BY u.id DESC");
$users->execute($params);
$user_list = $users->fetchAll();

?>
<div class="admin-wrapper">
  <?php require_once __DIR__ . '/includes/navbar.php'; ?>

  <div class="admin-content">
    <div class="bg-white rounded-4 p-4 shadow-sm border mb-4 d-flex justify-content-between align-items-center">
      <div>
        <h3 class="fw-bold text-dark mb-0">Registered Customer Management</h3>
        <p class="text-muted small mb-0">View registered customers, license records, and account status.</p>
      </div>
    </div>

    <!-- Search Bar -->
    <div class="bg-white p-3 rounded-3 shadow-sm border mb-4">
      <form action="users.php" method="GET" class="row g-2">
        <div class="col-md-10">
          <input type="text" name="search" class="form-control" placeholder="Search customer by name, email, or phone..." value="<?php echo sanitize($search); ?>">
        </div>
        <div class="col-md-2">
          <button type="submit" class="btn btn-dark w-100"><i class="fa-solid fa-magnifying-glass me-1"></i> Search</button>
        </div>
      </form>
    </div>

    <div class="admin-table-card">
      <div class="table-responsive">
        <table class="table table-admin align-middle">
          <thead>
            <tr>
              <th>ID</th>
              <th>Customer</th>
              <th>Phone</th>
              <th>Driving License</th>
              <th>Bookings Count</th>
              <th>Account Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($user_list)): ?>
              <?php foreach ($user_list as $u): ?>
                <tr>
                  <td class="fw-bold">#<?php echo $u['id']; ?></td>
                  <td>
                    <div class="fw-bold text-dark"><?php echo sanitize($u['name']); ?></div>
                    <small class="text-muted"><?php echo sanitize($u['email']); ?></small>
                  </td>
                  <td><?php echo sanitize($u['phone']); ?></td>
                  <td><code class="text-dark fw-bold"><?php echo sanitize($u['license_no'] ?? 'N/A'); ?></code></td>
                  <td><span class="badge bg-light text-dark border"><?php echo $u['booking_count']; ?> Bookings</span></td>
                  <td>
                    <a href="users.php?action=toggle&id=<?php echo $u['id']; ?>&status=<?php echo $u['status']; ?>" class="badge <?php echo ($u['status'] === 'Active') ? 'bg-success' : 'bg-danger'; ?> text-decoration-none" title="Click to toggle status">
                      <?php echo $u['status']; ?>
                    </a>
                  </td>
                  <td>
                    <a href="users.php?action=delete&id=<?php echo $u['id']; ?>" class="btn btn-sm btn-outline-danger btn-delete-confirm"><i class="fa-solid fa-trash"></i> Delete</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="7" class="text-center py-4 text-muted">No users found.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

