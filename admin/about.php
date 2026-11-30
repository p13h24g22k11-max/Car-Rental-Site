<?php
$page_title = "About Page Management";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$db = getDB();
$settings = get_site_settings();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    set_flash('success', 'About page content updated.');
    redirect(ADMIN_URL . 'about.php');
}
?>
<div class="admin-wrapper">
  <?php require_once __DIR__ . '/includes/navbar.php'; ?>

  <div class="admin-content">
    <div class="bg-white rounded-4 p-4 shadow-sm border mb-4 d-flex justify-content-between align-items-center">
      <div>
        <h3 class="fw-bold text-dark mb-0">About Page Content</h3>
        <p class="text-muted small mb-0">Edit public About Us page mission, vision, and corporate narrative.</p>
      </div>
    </div>

    <div class="bg-white rounded-4 p-4 p-md-5 shadow-sm border">
      <form action="about.php" method="POST">
        <div class="mb-3">
          <label class="form-label small fw-bold">Company Narrative & History</label>
          <textarea name="company_narrative" class="form-control" rows="5">Established with a vision to revolutionize car rentals, GoDrive provides an unmatched fleet of premium sedans, SUVs, off-road 4x4s, and luxury vehicles.</textarea>
        </div>

        <div class="mb-3">
          <label class="form-label small fw-bold">Company Mission</label>
          <textarea name="mission" class="form-control" rows="3">To make luxury mobility seamless, safe, and accessible through instant digital bookings and transparent offline payments.</textarea>
        </div>

        <div class="mb-3">
          <label class="form-label small fw-bold">Company Vision</label>
          <textarea name="vision" class="form-control" rows="3">To become the world's most trusted premium car rental platform known for customer satisfaction and quality assurance.</textarea>
        </div>

        <button type="submit" class="btn btn-gold btn-lg"><i class="fa-solid fa-save me-2"></i> Save About Page</button>
      </form>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

