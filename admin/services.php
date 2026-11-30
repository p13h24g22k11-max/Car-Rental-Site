<?php
$page_title = "Services Management";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title'] ?? '');
    $icon = sanitize($_POST['icon'] ?? 'fa-car-side');
    $short_desc = sanitize($_POST['short_desc'] ?? '');
    $full_desc = sanitize($_POST['full_desc'] ?? '');

    if (!empty($title) && !empty($short_desc)) {
        $stmt = $db->prepare("INSERT INTO services (title, icon, short_desc, full_desc, status) VALUES (?, ?, ?, ?, 'Active')");
        $stmt->execute([$title, $icon, $short_desc, $full_desc]);
        set_flash('success', 'Service added successfully.');
    } else {
        set_flash('error', 'Service title and short description required.');
    }
    redirect(ADMIN_URL . 'services.php');
}

if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $del_id = (int)$_GET['id'];
    $stmt = $db->prepare("DELETE FROM services WHERE id = ?");
    $stmt->execute([$del_id]);
    set_flash('info', 'Service deleted.');
    redirect(ADMIN_URL . 'services.php');
}

$services = $db->query("SELECT * FROM services ORDER BY id DESC")->fetchAll();

?>
<div class="admin-wrapper">
  <?php require_once __DIR__ . '/includes/navbar.php'; ?>

  <div class="admin-content">
    <div class="bg-white rounded-4 p-4 shadow-sm border mb-4 d-flex justify-content-between align-items-center">
      <div>
        <h3 class="fw-bold text-dark mb-0">Services Management</h3>
        <p class="text-muted small mb-0">Manage services offered (Airport Pickup, Self Drive, Luxury Cars, Corporate, Wedding).</p>
      </div>
    </div>

    <div class="row g-4">
      <div class="col-md-5">
        <div class="bg-white rounded-4 p-4 shadow-sm border">
          <h5 class="fw-bold border-bottom pb-2 mb-3">Add Service</h5>
          <form action="services.php" method="POST">
            <div class="mb-3">
              <label class="form-label small fw-bold">Service Title *</label>
              <input type="text" name="title" class="form-control" placeholder="e.g. Airport Transfer" required>
            </div>
            <div class="mb-3">
              <label class="form-label small fw-bold">FontAwesome Icon Class</label>
              <input type="text" name="icon" class="form-control" value="fa-plane-departure">
            </div>
            <div class="mb-3">
              <label class="form-label small fw-bold">Short Tagline *</label>
              <input type="text" name="short_desc" class="form-control" placeholder="Seamless airport pickup" required>
            </div>
            <div class="mb-3">
              <label class="form-label small fw-bold">Full Service Description</label>
              <textarea name="full_desc" class="form-control" rows="3"></textarea>
            </div>
            <button type="submit" class="btn btn-gold w-100"><i class="fa-solid fa-plus me-2"></i> Add Service</button>
          </form>
        </div>
      </div>

      <div class="col-md-7">
        <div class="admin-table-card">
          <div class="table-responsive">
            <table class="table table-admin align-middle">
              <thead>
                <tr>
                  <th>Icon</th>
                  <th>Service Title</th>
                  <th>Short Desc</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php if (!empty($services)): ?>
                  <?php foreach ($services as $srv): ?>
                    <tr>
                      <td class="fs-4 text-warning"><i class="fa-solid <?php echo sanitize($srv['icon']); ?>"></i></td>
                      <td class="fw-bold text-dark"><?php echo sanitize($srv['title']); ?></td>
                      <td class="small text-muted"><?php echo sanitize($srv['short_desc']); ?></td>
                      <td>
                        <a href="services.php?action=delete&id=<?php echo $srv['id']; ?>" class="btn btn-sm btn-outline-danger btn-delete-confirm"><i class="fa-solid fa-trash"></i> Delete</a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr><td colspan="4" class="text-center py-4 text-muted">No services found.</td></tr>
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

