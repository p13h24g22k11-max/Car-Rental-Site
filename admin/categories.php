<?php
$page_title = "Category Management";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$db = getDB();

// Handle Add/Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $category_id = isset($_POST['category_id']) ? (int)$_POST['category_id'] : 0;

    if (!empty($name)) {
        if ($category_id > 0) {
            $stmt = $db->prepare("UPDATE categories SET name = ?, description = ? WHERE id = ?");
            $stmt->execute([$name, $description, $category_id]);
            set_flash('success', 'Category updated successfully.');
        } else {
            $stmt = $db->prepare("INSERT INTO categories (name, description, status) VALUES (?, ?, 'Active')");
            $stmt->execute([$name, $description]);
            set_flash('success', 'New category added.');
        }
    } else {
        set_flash('error', 'Category name is required.');
    }
    redirect(ADMIN_URL . 'categories.php');
}

// Handle Delete
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $del_id = (int)$_GET['id'];
    $stmt = $db->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->execute([$del_id]);
    set_flash('info', 'Category deleted.');
    redirect(ADMIN_URL . 'categories.php');
}

$categories = $db->query("SELECT cat.*, COUNT(c.id) as car_count FROM categories cat LEFT JOIN cars c ON cat.id = c.category_id GROUP BY cat.id ORDER BY cat.id DESC")->fetchAll();

$edit_cat = null;
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id'])) {
    $edit_id = (int)$_GET['id'];
    $stmt = $db->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$edit_id]);
    $edit_cat = $stmt->fetch();
}

?>
<div class="admin-wrapper">
  <?php require_once __DIR__ . '/includes/navbar.php'; ?>

  <div class="admin-content">
    <div class="bg-white rounded-4 p-4 shadow-sm border mb-4 d-flex justify-content-between align-items-center">
      <div>
        <h3 class="fw-bold text-dark mb-0">Vehicle Category Management</h3>
        <p class="text-muted small mb-0">Manage vehicle segments (SUV, Sedan, Luxury, Sports, Hatchback).</p>
      </div>
    </div>

    <div class="row g-4">
      <!-- Add/Edit Form Col -->
      <div class="col-md-4">
        <div class="bg-white rounded-4 p-4 shadow-sm border">
          <h5 class="fw-bold border-bottom pb-2 mb-3"><?php echo $edit_cat ? 'Edit Category' : 'Add New Category'; ?></h5>

          <form action="categories.php" method="POST">
            <?php if ($edit_cat): ?>
              <input type="hidden" name="category_id" value="<?php echo $edit_cat['id']; ?>">
            <?php endif; ?>

            <div class="mb-3">
              <label class="form-label small fw-bold">Category Name *</label>
              <input type="text" name="name" class="form-control" placeholder="e.g. Sports Convertible" value="<?php echo sanitize($edit_cat['name'] ?? ''); ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label small fw-bold">Description</label>
              <textarea name="description" class="form-control" rows="3" placeholder="Category highlights..."><?php echo sanitize($edit_cat['description'] ?? ''); ?></textarea>
            </div>

            <button type="submit" class="btn btn-gold w-100">
              <i class="fa-solid fa-save me-2"></i> <?php echo $edit_cat ? 'Update Category' : 'Add Category'; ?>
            </button>

            <?php if ($edit_cat): ?>
              <a href="categories.php" class="btn btn-outline-secondary w-100 mt-2">Cancel</a>
            <?php endif; ?>
          </form>
        </div>
      </div>

      <!-- Categories Table Col -->
      <div class="col-md-8">
        <div class="admin-table-card">
          <div class="table-responsive">
            <table class="table table-admin align-middle">
              <thead>
                <tr>
                  <th>ID</th>
                  <th>Category Name</th>
                  <th>Description</th>
                  <th>Cars Count</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php if (!empty($categories)): ?>
                  <?php foreach ($categories as $cat): ?>
                    <tr>
                      <td class="fw-bold">#<?php echo $cat['id']; ?></td>
                      <td class="fw-bold text-dark"><?php echo sanitize($cat['name']); ?></td>
                      <td class="small text-muted"><?php echo sanitize($cat['description']); ?></td>
                      <td><span class="badge bg-light text-dark border"><?php echo $cat['car_count']; ?> Cars</span></td>
                      <td>
                        <div class="d-flex gap-2">
                          <a href="categories.php?action=edit&id=<?php echo $cat['id']; ?>" class="btn btn-sm btn-outline-dark"><i class="fa-solid fa-pen"></i> Edit</a>
                          <a href="categories.php?action=delete&id=<?php echo $cat['id']; ?>" class="btn btn-sm btn-outline-danger btn-delete-confirm"><i class="fa-solid fa-trash"></i> Delete</a>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr><td colspan="5" class="text-center py-4 text-muted">No categories found.</td></tr>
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

