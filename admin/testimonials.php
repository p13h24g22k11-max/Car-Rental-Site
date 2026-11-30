<?php
$page_title = "Testimonials Management";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $designation = sanitize($_POST['designation'] ?? '');
    $review = sanitize($_POST['review'] ?? '');
    $rating = (int)($_POST['rating'] ?? 5);

    if (!empty($name) && !empty($review)) {
        $stmt = $db->prepare("INSERT INTO testimonials (name, designation, review, rating, status) VALUES (?, ?, ?, ?, 'Active')");
        $stmt->execute([$name, $designation, $review, $rating]);
        set_flash('success', 'Testimonial added.');
    } else {
        set_flash('error', 'Name and review text are required.');
    }
    redirect(ADMIN_URL . 'testimonials.php');
}

if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $del_id = (int)$_GET['id'];
    $stmt = $db->prepare("DELETE FROM testimonials WHERE id = ?");
    $stmt->execute([$del_id]);
    set_flash('info', 'Testimonial deleted.');
    redirect(ADMIN_URL . 'testimonials.php');
}

$testimonials = $db->query("SELECT * FROM testimonials ORDER BY id DESC")->fetchAll();

?>
<div class="admin-wrapper">
  <?php require_once __DIR__ . '/includes/navbar.php'; ?>

  <div class="admin-content">
    <div class="bg-white rounded-4 p-4 shadow-sm border mb-4 d-flex justify-content-between align-items-center">
      <div>
        <h3 class="fw-bold text-dark mb-0">Customer Testimonials</h3>
        <p class="text-muted small mb-0">Manage customer reviews displayed on the homepage slider.</p>
      </div>
    </div>

    <div class="row g-4">
      <div class="col-md-5">
        <div class="bg-white rounded-4 p-4 shadow-sm border">
          <h5 class="fw-bold border-bottom pb-2 mb-3">Add Testimonial</h5>
          <form action="testimonials.php" method="POST">
            <div class="mb-3">
              <label class="form-label small fw-bold">Client Name *</label>
              <input type="text" name="name" class="form-control" placeholder="Michael Scott" required>
            </div>
            <div class="mb-3">
              <label class="form-label small fw-bold">Designation / Role</label>
              <input type="text" name="designation" class="form-control" placeholder="Regional Manager">
            </div>
            <div class="mb-3">
              <label class="form-label small fw-bold">Rating</label>
              <select name="rating" class="form-select text-warning fw-bold">
                <option value="5">⭐⭐⭐⭐⭐ 5 Stars</option>
                <option value="4">⭐⭐⭐⭐ 4 Stars</option>
                <option value="3">⭐⭐⭐ 3 Stars</option>
              </select>
            </div>
            <div class="mb-3">
              <label class="form-label small fw-bold">Review Text *</label>
              <textarea name="review" class="form-control" rows="3" required></textarea>
            </div>
            <button type="submit" class="btn btn-gold w-100"><i class="fa-solid fa-plus me-2"></i> Add Testimonial</button>
          </form>
        </div>
      </div>

      <div class="col-md-7">
        <div class="admin-table-card">
          <div class="table-responsive">
            <table class="table table-admin align-middle">
              <thead>
                <tr>
                  <th>Client</th>
                  <th>Review</th>
                  <th>Rating</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php if (!empty($testimonials)): ?>
                  <?php foreach ($testimonials as $t): ?>
                    <tr>
                      <td>
                        <div class="fw-bold text-dark"><?php echo sanitize($t['name']); ?></div>
                        <small class="text-muted"><?php echo sanitize($t['designation']); ?></small>
                      </td>
                      <td class="small text-muted">"<?php echo sanitize($t['review']); ?>"</td>
                      <td class="text-warning">
                        <?php for ($i=0; $i<$t['rating']; $i++): ?><i class="fa-solid fa-star"></i><?php endfor; ?>
                      </td>
                      <td>
                        <a href="testimonials.php?action=delete&id=<?php echo $t['id']; ?>" class="btn btn-sm btn-outline-danger btn-delete-confirm"><i class="fa-solid fa-trash"></i> Delete</a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr><td colspan="4" class="text-center py-4 text-muted">No testimonials found.</td></tr>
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

