<?php
$page_title = "User Profile";
require_once __DIR__ . '/config/helpers.php';
require_user_login();

$user = get_logged_user();
$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = sanitize($_POST['action'] ?? '');

    if ($action === 'update_profile') {
        $name = sanitize($_POST['name'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $license_no = sanitize($_POST['license_no'] ?? '');
        $address = sanitize($_POST['address'] ?? '');
        $photo = $user['photo'];

        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $uploaded_photo = upload_image($_FILES['photo'], 'users');
            if ($uploaded_photo) {
                $photo = $uploaded_photo;
            }
        }

        $stmt = $db->prepare("UPDATE users SET name = ?, phone = ?, license_no = ?, address = ?, photo = ? WHERE id = ?");
        $stmt->execute([$name, $phone, $license_no, $address, $photo, $user['id']]);
        $_SESSION['user_name'] = $name;
        log_activity('User', $user['id'], 'Updated Profile', 'User updated profile details.');
        set_flash('success', 'Profile updated successfully.');
        redirect(BASE_URL . 'profile.php');
    }

    if ($action === 'change_password') {
        $current_password = $_POST['current_password'] ?? '';
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        if (password_verify($current_password, $user['password'])) {
            if ($new_password === $confirm_password) {
                $hashed = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $db->prepare("UPDATE users SET password = ? WHERE id = ?");
                $stmt->execute([$hashed, $user['id']]);
                set_flash('success', 'Password changed successfully.');
            } else {
                set_flash('error', 'New passwords do not match.');
            }
        } else {
            set_flash('error', 'Current password is incorrect.');
        }
        redirect(BASE_URL . 'profile.php');
    }
}

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div class="py-4 bg-dark text-white mb-4" style="background: linear-gradient(135deg, #111827 0%, #1F252A 100%); border-bottom: 3px solid #C8A124;">
  <div class="container">
    <h3 class="fw-bold text-warning mb-1">My Account Profile</h3>
    <p class="text-muted mb-0">Update your profile details, driving license information, and password.</p>
  </div>
</div>

<div class="container mb-5">
  <div class="row g-4">
    <!-- Left Profile Card -->
    <div class="col-lg-4">
      <div class="bg-white rounded-4 p-4 text-center shadow-sm border">
        <img src="<?php echo BASE_URL; ?>assets/uploads/users/<?php echo $user['photo']; ?>" alt="<?php echo sanitize($user['name']); ?>" class="rounded-circle mb-3 border border-3 border-warning" style="width: 120px; height: 120px; object-fit: cover;" onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($user['name']); ?>&background=C8A124&color=fff'">
        <h5 class="fw-bold mb-1"><?php echo sanitize($user['name']); ?></h5>
        <span class="badge bg-light text-dark border mb-3"><?php echo sanitize($user['email']); ?></span>
        
        <div class="text-start small text-muted border-top pt-3">
          <p class="mb-2"><strong>Phone:</strong> <?php echo sanitize($user['phone']); ?></p>
          <p class="mb-2"><strong>Driving License:</strong> <?php echo sanitize($user['license_no'] ?? 'Not set'); ?></p>
          <p class="mb-0"><strong>Joined:</strong> <?php echo date('M Y', strtotime($user['created_at'])); ?></p>
        </div>
      </div>
    </div>

    <!-- Right Edit Tabs/Forms -->
    <div class="col-lg-8">
      <div class="bg-white rounded-4 p-4 p-md-5 shadow-sm border mb-4">
        <h5 class="fw-bold border-bottom pb-2 mb-4">Edit Personal Information</h5>

        <form action="profile.php" method="POST" enctype="multipart/form-data">
          <input type="hidden" name="action" value="update_profile">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label small fw-bold">Full Name</label>
              <input type="text" name="name" class="form-control" value="<?php echo sanitize($user['name']); ?>" required>
            </div>

            <div class="col-md-6">
              <label class="form-label small fw-bold">Email Address (Read-only)</label>
              <input type="email" class="form-control bg-light" value="<?php echo sanitize($user['email']); ?>" readonly>
            </div>

            <div class="col-md-6">
              <label class="form-label small fw-bold">Phone Number</label>
              <input type="text" name="phone" class="form-control" value="<?php echo sanitize($user['phone']); ?>" required>
            </div>

            <div class="col-md-6">
              <label class="form-label small fw-bold">Driving License Number</label>
              <input type="text" name="license_no" class="form-control" value="<?php echo sanitize($user['license_no'] ?? ''); ?>">
            </div>

            <div class="col-12">
              <label class="form-label small fw-bold">Address</label>
              <textarea name="address" class="form-control" rows="2"><?php echo sanitize($user['address'] ?? ''); ?></textarea>
            </div>

            <div class="col-12">
              <label class="form-label small fw-bold">Profile Photo</label>
              <input type="file" name="photo" class="form-control">
            </div>

            <div class="col-12 mt-3">
              <button type="submit" class="btn btn-gold"><i class="fa-solid fa-save me-2"></i> Save Changes</button>
            </div>
          </div>
        </form>
      </div>

      <div class="bg-white rounded-4 p-4 p-md-5 shadow-sm border">
        <h5 class="fw-bold border-bottom pb-2 mb-4">Change Password</h5>

        <form action="profile.php" method="POST">
          <input type="hidden" name="action" value="change_password">
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label small fw-bold">Current Password</label>
              <input type="password" name="current_password" class="form-control" required>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-bold">New Password</label>
              <input type="password" name="new_password" class="form-control" required>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-bold">Confirm Password</label>
              <input type="password" name="confirm_password" class="form-control" required>
            </div>
            <div class="col-12 mt-3">
              <button type="submit" class="btn btn-outline-dark"><i class="fa-solid fa-key me-2"></i> Update Password</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
