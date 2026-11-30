<?php
$page_title = "Gallery Management";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title'] ?? '');
    $category = sanitize($_POST['category'] ?? 'Fleet');

    $image = 'gallery_sedan.jpg';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploaded = upload_image($_FILES['image'], 'gallery');
        if ($uploaded) $image = $uploaded;
    }

    if (!empty($title)) {
        $stmt = $db->prepare("INSERT INTO gallery (title, image, category, status) VALUES (?, ?, ?, 'Active')");
        $stmt->execute([$title, $image, $category]);
        set_flash('success', 'Photo added to gallery.');
    } else {
        set_flash('error', 'Title is required.');
    }
    redirect(ADMIN_URL . 'gallery.php');
}

if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $del_id = (int)$_GET['id'];
    $stmt = $db->prepare("DELETE FROM gallery WHERE id = ?");
    $stmt->execute([$del_id]);
    set_flash('info', 'Photo deleted.');
    redirect(ADMIN_URL . 'gallery.php');
}

$photos = $db->query("SELECT * FROM gallery ORDER BY id DESC")->fetchAll();

?>
<div class="admin-wrapper">
  <?php require_once __DIR__ . '/includes/navbar.php'; ?>

  <div class="admin-content">
    <div class="bg-white rounded-4 p-4 shadow-sm border mb-4 d-flex justify-content-between align-items-center">
      <div>
        <h3 class="fw-bold text-dark mb-0">Photo Gallery Management</h3>
        <p class="text-muted small mb-0">Upload and showcase event, convoy, and fleet photographs.</p>
      </div>
    </div>

    <div class="row g-4">
      <div class="col-md-4">
        <div class="bg-white rounded-4 p-4 shadow-sm border">
          <h5 class="fw-bold border-bottom pb-2 mb-3">Upload Gallery Photo</h5>
          <form action="gallery.php" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
              <label class="form-label small fw-bold">Photo Title *</label>
              <input type="text" name="title" class="form-control" placeholder="e.g. VIP Wedding Convoy" required>
            </div>
            <div class="mb-3">
              <label class="form-label small fw-bold">Category</label>
              <input type="text" name="category" class="form-control" value="Events">
            </div>
            <div class="mb-3">
              <label class="form-label small fw-bold">Image File *</label>
              <input type="file" name="image" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-gold w-100"><i class="fa-solid fa-upload me-2"></i> Upload Photo</button>
          </form>
        </div>
      </div>

      <div class="col-md-8">
        <div class="row g-3">
          <?php if (!empty($photos)): ?>
            <?php foreach ($photos as $p): ?>
              <div class="col-md-4 col-6">
                <div class="bg-white rounded-3 p-2 shadow-sm border text-center">
                  <img src="<?php echo BASE_URL; ?>assets/images/<?php echo $p['image']; ?>" class="rounded w-100 mb-2" style="height: 120px; object-fit: cover;" onerror="this.src='https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&w=300&q=80'">
                  <h6 class="fw-bold small text-dark mb-1"><?php echo sanitize($p['title']); ?></h6>
                  <span class="badge bg-light text-muted border mb-2"><?php echo sanitize($p['category']); ?></span>
                  <a href="gallery.php?action=delete&id=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-danger btn-delete-confirm w-100"><i class="fa-solid fa-trash me-1"></i> Delete</a>
                </div>
              </div>
            <?php endforeach; ?>
          <?php else: ?>
            <div class="col-12 text-center py-4 text-muted bg-white rounded border">No gallery photos uploaded.</div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

