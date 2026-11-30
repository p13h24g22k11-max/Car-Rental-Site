<?php
$page_title = "Brand Management";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$db = getDB();

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $brand_id = isset($_POST['brand_id']) ? (int)$_POST['brand_id'] : 0;

    if (!empty($name)) {
        if ($brand_id > 0) {
            $stmt = $db->prepare("UPDATE brands SET name = ? WHERE id = ?");
            $stmt->execute([$name, $brand_id]);
            set_flash('success', 'Brand updated successfully.');
        } else {
            $stmt = $db->prepare("INSERT INTO brands (name, status) VALUES (?, 'Active')");
            $stmt->execute([$name]);
            set_flash('success', 'New brand added.');
        }
    } else {
        set_flash('error', 'Brand name is required.');
    }
    redirect(ADMIN_URL . 'brands.php');
}

// Handle Delete
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $del_id = (int)$_GET['id'];
    $stmt = $db->prepare("DELETE FROM brands WHERE id = ?");
    $stmt->execute([$del_id]);
    set_flash('info', 'Brand deleted.');
    redirect(ADMIN_URL . 'brands.php');
}

$brands = $db->query("SELECT b.*, COUNT(c.id) as car_count FROM brands b LEFT JOIN cars c ON b.id = c.brand_id GROUP BY b.id ORDER BY b.id DESC")->fetchAll();

$edit_brand = null;
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $edit_id = (int)$_GET['id'];
    $stmt = $db->prepare("SELECT * FROM brands WHERE id = ?");
    $stmt->execute([$edit_id]);
    $edit_brand = $stmt->fetch();
}

?>
<div class="admin-wrapper">
  <?php require_once __DIR__ . '/includes/navbar.php'; ?>

  <div class="admin-content">
    <div class="bg-white rounded-4 p-4 shadow-sm border mb-4 d-flex justify-content-between align-items-center">
      <div>
        <h3 class="fw-bold text-dark mb-0">Vehicle Brand Management</h3>
        <p class="text-muted small mb-0">Add, edit, or remove vehicle manufacturers (Toyota, BMW, Audi, etc.).</p>
      </div>
    </div>

    <div class="row g-4">
      <!-- Add/Edit Form Col -->
      <div class="col-md-4">
        <div class="bg-white rounded-4 p-4 shadow-sm border">
          <h5 class="fw-bold border-bottom pb-2 mb-3"><?php echo $edit_brand ? 'Edit Brand' : 'Add New Brand'; ?></h5>

          <form action="brands.php" method="POST">
            <?php if ($edit_brand): ?>
              <input type="hidden" name="brand_id" value="<?php echo $edit_brand['id']; ?>">
            <?php endif; ?>

            <div class="mb-3">
              <label class="form-label small fw-bold">Brand Name *</label>
              <input type="text" name="name" class="form-control" placeholder="e.g. Mercedes-Benz" value="<?php echo sanitize($edit_brand['name'] ?? ''); ?>" required>
            </div>

            <button type="submit" class="btn btn-gold w-100">
              <i class="fa-solid fa-save me-2"></i> <?php echo $edit_brand ? 'Update Brand' : 'Add Brand'; ?>
            </button>

            <?php if ($edit_brand): ?>
              <a href="brands.php" class="btn btn-outline-secondary w-100 mt-2">Cancel</a>
            <?php endif; ?>
          </form>
        </div>
      </div>

      <!-- Brands Table Col -->
      <div class="col-md-8">
        <div class="admin-table-card">
          <div class="table-responsive">
            <table class="table table-admin align-middle">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Brand Name</th>
                  <th>Total Cars</th>
                  <th>Status</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php if (!empty($brands)): ?>
                  <?php foreach ($brands as $b): ?>
                    <tr>
                      <td class="fw-bold">#<?php echo $b['id']; ?></td>
                      <td class="fw-bold text-dark"><?php echo sanitize($b['name']); ?></td>
                      <td><span class="badge bg-light text-dark border"><?php echo $b['car_count']; ?> Vehicles</span></td>
                      <td><span class="badge bg-success"><?php echo $b['status']; ?></span></td>
                      <td>
                        <div class="d-flex gap-2">
                          <a href="brands.php?action=edit&id=<?php echo $b['id']; ?>" class="btn btn-sm btn-outline-dark"><i class="fa-solid fa-pen"></i> Edit</a>
                          <a href="brands.php?action=delete&id=<?php echo $b['id']; ?>" class="btn btn-sm btn-outline-danger btn-delete-confirm"><i class="fa-solid fa-trash"></i> Delete</a>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr><td colspan="5" class="text-center py-4 text-muted">No brands found.</td></tr>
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

