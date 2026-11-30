<?php
$page_title = "Admin Staff Management";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!empty($name) && !empty($email) && !empty($password)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $db->prepare("INSERT INTO admins (name, email, password, phone) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $hashed, $phone]);
        set_flash('success', 'New admin staff added.');
    } else {
        set_flash('error', 'Name, email, and password required.');
    }
    redirect(ADMIN_URL . 'admins.php');
}

if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $del_id = (int)$_GET['id'];
    if ($del_id === 1) {
        set_flash('error', 'Super Admin account cannot be deleted.');
    } else {
        $stmt = $db->prepare("DELETE FROM admins WHERE id = ?");
        $stmt->execute([$del_id]);
        set_flash('info', 'Admin account deleted.');
    }
    redirect(ADMIN_URL . 'admins.php');
}

$admins_list = $db->query("SELECT * FROM admins ORDER BY id ASC")->fetchAll();

?>
<div class="admin-wrapper">
  <?php require_once __DIR__ . '/includes/navbar.php'; ?>

  <div class="admin-content">
    <div class="bg-white rounded-4 p-4 shadow-sm border mb-4 d-flex justify-content-between align-items-center">
      <div>
        <h3 class="fw-bold text-dark mb-0">System Admin Accounts</h3>
        <p class="text-muted small mb-0">Manage administrative staff and system access rights.</p>
      </div>
    </div>

    <div class="row g-4">
      <div class="col-md-5">
        <div class="bg-white rounded-4 p-4 shadow-sm border">
          <h5 class="fw-bold border-bottom pb-2 mb-3">Create Admin Account</h5>
          <form action="admins.php" method="POST">
            <div class="mb-3">
              <label class="form-label small fw-bold">Admin Name *</label>
              <input type="text" name="name" class="form-control" placeholder="Admin Staff" required>
            </div>
            <div class="mb-3">
              <label class="form-label small fw-bold">Email Address *</label>
              <input type="email" name="name" class="form-control" placeholder="admin2@godrive.com" required>
            </div>
            <div class="mb-3">
              <label class="form-label small fw-bold">Phone</label>
              <input type="text" name="phone" class="form-control" placeholder="+1 (555) 000-0000">
            </div>
            <div class="mb-3">
              <label class="form-label small fw-bold">Password *</label>
              <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-gold w-100"><i class="fa-solid fa-user-shield me-2"></i> Create Admin</button>
          </form>
        </div>
      </div>

      <div class="col-md-7">
        <div class="admin-table-card">
          <div class="table-responsive">
            <table class="table table-admin align-middle">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Phone</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php if (!empty($admins_list)): ?>
                  <?php foreach ($admins_list as $a): ?>
                    <tr>
                      <td class="fw-bold">#<?php echo $a['id']; ?></td>
                      <td class="fw-bold text-dark"><?php echo sanitize($a['name']); ?></td>
                      <td><?php echo sanitize($a['email']); ?></td>
                      <td><?php echo sanitize($a['phone'] ?? 'N/A'); ?></td>
                      <td>
                        <?php if ($a['id'] != 1): ?>
                          <a href="admins.php?action=delete&id=<?php echo $a['id']; ?>" class="btn btn-sm btn-outline-danger btn-delete-confirm"><i class="fa-solid fa-trash"></i> Delete</a>
                        <?php else: ?>
                          <span class="badge bg-warning text-dark">Super Admin</span>
                        <?php endif; ?>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr><td colspan="5" class="text-center py-4 text-muted">No admin records.</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

