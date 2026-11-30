<?php
$page_title = "Vehicle Reviews";
require_once __DIR__ . '/config/helpers.php';
require_user_login();

$user = get_logged_user();
$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $booking_id = (int)$_POST['booking_id'];
    $car_id = (int)$_POST['car_id'];
    $rating = (int)$_POST['rating'];
    $comment = sanitize($_POST['comment'] ?? '');

    if ($booking_id > 0 && $car_id > 0 && $rating >= 1 && !empty($comment)) {
        $stmt = $db->prepare("INSERT INTO reviews (booking_id, user_id, car_id, rating, comment, status) VALUES (?, ?, ?, ?, ?, 'Approved')");
        $stmt->execute([$booking_id, $user['id'], $car_id, $rating, $comment]);
        log_activity('User', $user['id'], 'Submitted Review', 'Car ID: ' . $car_id);
        set_flash('success', 'Thank you for your rating & review!');
    } else {
        set_flash('error', 'Please provide a valid rating and review comment.');
    }
    redirect(BASE_URL . 'reviews.php');
}

// Fetch completed bookings eligible for review
$stmt_completed = $db->prepare("SELECT b.*, c.name as car_name FROM bookings b JOIN cars c ON b.car_id = c.id WHERE b.user_id = ? AND b.booking_status = 'Completed' ORDER BY b.id DESC");
$stmt_completed->execute([$user['id']]);
$completed_bookings = $stmt_completed->fetchAll();

// Fetch reviews submitted by user
$stmt_my_reviews = $db->prepare("SELECT r.*, c.name as car_name FROM reviews r JOIN cars c ON r.car_id = c.id WHERE r.user_id = ? ORDER BY r.id DESC");
$stmt_my_reviews->execute([$user['id']]);
$my_reviews = $stmt_my_reviews->fetchAll();

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>

<div class="py-4 bg-dark text-white mb-4" style="background: linear-gradient(135deg, #111827 0%, #1F252A 100%); border-bottom: 3px solid #C8A124;">
  <div class="container">
    <h3 class="fw-bold text-warning mb-1">Reviews & Driver Ratings</h3>
    <p class="text-muted mb-0">Share your rental experience and view your feedback history.</p>
  </div>
</div>

<div class="container mb-5">
  <div class="row g-4">
    <!-- Submit Review Col -->
    <div class="col-lg-5">
      <div class="bg-white rounded-4 p-4 shadow-sm border">
        <h5 class="fw-bold border-bottom pb-2 mb-3">Rate Your Completed Rental</h5>

        <?php if (!empty($completed_bookings)): ?>
          <form action="reviews.php" method="POST">
            <div class="mb-3">
              <label class="form-label small fw-bold">Select Vehicle & Trip</label>
              <select name="booking_id" class="form-select" required onchange="const carId = this.options[this.selectedIndex].dataset.carId; document.getElementById('review_car_id').value = carId;">
                <option value="">Select a completed booking...</option>
                <?php foreach ($completed_bookings as $cb): ?>
                  <option value="<?php echo $cb['id']; ?>" data-car-id="<?php echo $cb['car_id']; ?>">
                    <?php echo sanitize($cb['booking_code']); ?> - <?php echo sanitize($cb['car_name']); ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <input type="hidden" name="car_id" id="review_car_id">
            </div>

            <div class="mb-3">
              <label class="form-label small fw-bold">Rating (1 to 5 Stars)</label>
              <select name="rating" class="form-select text-warning fw-bold" required>
                <option value="5">⭐⭐⭐⭐⭐ 5 Stars (Excellent)</option>
                <option value="4">⭐⭐⭐⭐ 4 Stars (Very Good)</option>
                <option value="3">⭐⭐⭐ 3 Stars (Average)</option>
                <option value="2">⭐⭐ 2 Stars (Poor)</option>
                <option value="1">⭐ 1 Star (Terrible)</option>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label small fw-bold">Your Review & Comments</label>
              <textarea name="comment" class="form-control" rows="4" placeholder="How was the vehicle condition, delivery, and driving comfort?" required></textarea>
            </div>

            <button type="submit" class="btn btn-gold w-100"><i class="fa-solid fa-paper-plane me-2"></i> Submit Review</button>
          </form>
        <?php else: ?>
          <div class="p-3 bg-light rounded-3 text-center text-muted">
            <p class="mb-0 small">You do not have any completed bookings available to review at this moment.</p>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- My Reviews List Col -->
    <div class="col-lg-7">
      <div class="bg-white rounded-4 p-4 shadow-sm border">
        <h5 class="fw-bold border-bottom pb-2 mb-3">Your Feedback History</h5>

        <?php if (!empty($my_reviews)): ?>
          <?php foreach ($my_reviews as $r): ?>
            <div class="border-bottom py-3">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <h6 class="fw-bold text-dark mb-0"><?php echo sanitize($r['car_name']); ?></h6>
                <span class="text-warning">
                  <?php for ($i=0; $i<$r['rating']; $i++): ?><i class="fa-solid fa-star"></i><?php endfor; ?>
                </span>
              </div>
              <small class="text-muted d-block mb-2">Posted on <?php echo date('M d, Y', strtotime($r['created_at'])); ?></small>
              <p class="text-secondary small mb-0">"<?php echo sanitize($r['comment']); ?>"</p>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p class="text-muted text-center py-4">No reviews submitted yet.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
