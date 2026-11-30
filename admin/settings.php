<?php
$page_title = "Global Site Settings";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$db = getDB();
$settings = get_site_settings();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $company_name = sanitize($_POST['company_name'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $address = sanitize($_POST['address'] ?? '');
    $footer_text = sanitize($_POST['footer_text'] ?? '');
    $facebook = sanitize($_POST['facebook'] ?? '');
    $twitter = sanitize($_POST['twitter'] ?? '');
    $instagram = sanitize($_POST['instagram'] ?? '');
    $linkedin = sanitize($_POST['linkedin'] ?? '');
    $map_iframe = $_POST['map_iframe'] ?? '';

    $stmt = $db->prepare("UPDATE settings SET company_name = ?, phone = ?, email = ?, address = ?, footer_text = ?, facebook = ?, twitter = ?, instagram = ?, linkedin = ?, map_iframe = ? WHERE id = 1");
    $stmt->execute([$company_name, $phone, $email, $address, $footer_text, $facebook, $twitter, $instagram, $linkedin, $map_iframe]);
    
    log_activity('Admin', $_SESSION['admin_id'], 'Updated Settings', 'Updated company settings.');
    set_flash('success', 'Site settings updated successfully.');
    redirect(ADMIN_URL . 'settings.php');
}
?>
<div class="admin-wrapper">
  <?php require_once __DIR__ . '/includes/navbar.php'; ?>

  <div class="admin-content">
    <div class="bg-white rounded-4 p-4 shadow-sm border mb-4 d-flex justify-content-between align-items-center">
      <div>
        <h3 class="fw-bold text-dark mb-0">Global Site Settings</h3>
        <p class="text-muted small mb-0">Manage business information, contact details, social links, and Google Map embed.</p>
      </div>
    </div>

    <div class="bg-white rounded-4 p-4 p-md-5 shadow-sm border">
      <form action="settings.php" method="POST">
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label small fw-bold">Company Name *</label>
            <input type="text" name="company_name" class="form-control" value="<?php echo sanitize($settings['company_name']); ?>" required>
          </div>

          <div class="col-md-6">
            <label class="form-label small fw-bold">Support Phone / WhatsApp *</label>
            <input type="text" name="phone" class="form-control" value="<?php echo sanitize($settings['phone']); ?>" required>
          </div>

          <div class="col-md-6">
            <label class="form-label small fw-bold">Official Support Email *</label>
            <input type="email" name="email" class="form-control" value="<?php echo sanitize($settings['email']); ?>" required>
          </div>

          <div class="col-md-6">
            <label class="form-label small fw-bold">Headquarters Address</label>
            <input type="text" name="address" class="form-control" value="<?php echo sanitize($settings['address']); ?>">
          </div>

          <div class="col-12">
            <label class="form-label small fw-bold">Footer Description Text</label>
            <textarea name="footer_text" class="form-control" rows="2"><?php echo sanitize($settings['footer_text']); ?></textarea>
          </div>

          <h5 class="fw-bold border-bottom pb-2 mt-4 mb-2">Social Media Handles</h5>
          <div class="col-md-3">
            <label class="form-label small fw-bold">Facebook</label>
            <input type="text" name="facebook" class="form-control" value="<?php echo sanitize($settings['facebook']); ?>">
          </div>
          <div class="col-md-3">
            <label class="form-label small fw-bold">Twitter / X</label>
            <input type="text" name="twitter" class="form-control" value="<?php echo sanitize($settings['twitter']); ?>">
          </div>
          <div class="col-md-3">
            <label class="form-label small fw-bold">Instagram</label>
            <input type="text" name="instagram" class="form-control" value="<?php echo sanitize($settings['instagram']); ?>">
          </div>
          <div class="col-md-3">
            <label class="form-label small fw-bold">LinkedIn</label>
            <input type="text" name="linkedin" class="form-control" value="<?php echo sanitize($settings['linkedin']); ?>">
          </div>

          <h5 class="fw-bold border-bottom pb-2 mt-4 mb-2">Google Map Embed iFrame</h5>
          <div class="col-12">
            <textarea name="map_iframe" class="form-control" rows="3"><?php echo $settings['map_iframe']; ?></textarea>
          </div>

          <div class="col-12 mt-4">
            <button type="submit" class="btn btn-gold btn-lg"><i class="fa-solid fa-save me-2"></i> Save Site Settings</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

