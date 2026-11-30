<?php
$page_title = "Hero Slider Management";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title'] ?? '');
    $subtitle = sanitize($_POST['subtitle'] ?? '');
    $button_text = sanitize($_POST['button_text'] ?? 'Explore Fleet');
    $button_link = sanitize($_POST['button_link'] ?? 'cars.php');
    $sort_order = (int)$_POST['sort_order'];

    $image = 'slider1.jpg';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $uploaded = upload_image($_FILES['image'], 'sliders');
        if ($uploaded) $image = $uploaded;
    }

    if (!empty($title)) {
        $stmt = $db->prepare("INSERT INTO sliders (title, subtitle, image, button_text, button_link, sort_order, status) VALUES (?, ?, ?, ?, ?, ?, 'Active')");
        $stmt->execute([$title, $subtitle, $image, $button_text, $button_link, $sort_order]);
        set_flash('success', 'Hero slide added successfully.');
    } else {
        set_flash('error', 'Slide title is required.');
    }
    redirect(ADMIN_URL . 'slider.php');
}

if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $del_id = (int)$_GET['id'];
    $stmt = $db->prepare("DELETE FROM sliders WHERE id = ?");
    $stmt->execute([$del_id]);
    set_flash('info', 'Slide deleted.');
    redirect(ADMIN_URL . 'slider.php');
}

$sliders = $db->query("SELECT * FROM sliders ORDER BY sort_order ASC")->fetchAll();

?>
<div class="admin-wrapper">
  <?php require_once __DIR__ . '/includes/navbar.php'; ?>

  <div class="admin-content">
    <div class="bg-white rounded-4 p-4 shadow-sm border mb-4 d-flex justify-content-between align-items-center">
      <div>
        <h3 class="fw-bold text-dark mb-0">Homepage Hero Slider Management</h3>
        <p class="text-muted small mb-0">Manage slides, banner images, call-to-action buttons, and slide ordering.</p>
      </div>
    </div>

    <div class="row g-4">
      <div class="col-md-5">
        <div class="bg-white rounded-4 p-4 shadow-sm border">
          <h5 class="fw-bold border-bottom pb-2 mb-3">Add Hero Slide</h5>
          <form action="slider.php" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
              <label class="form-label small fw-bold">Heading Title *</label>
              <input type="text" name="title" class="form-control" placeholder="e.g. Drive Your Dreams with GoDrive" required>
            </div>
            <div class="mb-3">
              <label class="form-label small fw-bold">Subtitle</label>
              <input type="text" name="subtitle" class="form-control" placeholder="e.g. Experience peak performance & ultimate luxury.">
            </div>
            <div class="mb-3">
              <label class="form-label small fw-bold">Button Text</label>
              <input type="text" name="button_text" class="form-control" value="Book Now">
            </div>
            <div class="mb-3">
              <label class="form-label small fw-bold">Button Link URL</label>
              <input type="text" name="button_link" class="form-control" value="cars.php">
            </div>
            <div class="mb-3">
              <label class="form-label small fw-bold">Sort Order</label>
              <input type="number" name="sort_order" class="form-control" value="1">
            </div>
            <div class="mb-3">
              <label class="form-label small fw-bold">Slide Background Image *</label>
              <input type="file" name="image" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-gold w-100"><i class="fa-solid fa-plus me-2"></i> Add Slide</button>
          </form>
        </div>
      </div>

      <div class="col-md-7">
        <div class="admin-table-card">
          <div class="table-responsive">
            <table class="table table-admin align-middle">
              <thead>
                <tr>
                  <th>Banner</th>
                  <th>Title & Subtitle</th>
                  <th>Order</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php if (!empty($sliders)): ?>
                  <?php foreach ($sliders as $s): ?>
                    <tr>
                      <td>
                        <img src="<?php echo BASE_URL; ?>assets/images/<?php echo $s['image']; ?>" class="rounded" style="width: 80px; height: 50px; object-fit: cover;" onerror="this.src='https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=150&q=80'">
                      </td>
                      <td>
                        <div class="fw-bold text-dark"><?php echo sanitize($s['title']); ?></div>
                        <small class="text-muted"><?php echo sanitize($s['subtitle']); ?></small>
                      </td>
                      <td class="fw-bold">#<?php echo $s['sort_order']; ?></td>
                      <td>
                        <a href="slider.php?action=delete&id=<?php echo $s['id']; ?>" class="btn btn-sm btn-outline-danger btn-delete-confirm"><i class="fa-solid fa-trash"></i> Delete</a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr><td colspan="4" class="text-center py-4 text-muted">No slides found.</td></tr>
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

