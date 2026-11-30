<?php
$page_title = "FAQ Management";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$db = getDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $question = sanitize($_POST['question'] ?? '');
    $answer = sanitize($_POST['answer'] ?? '');

    if (!empty($question) && !empty($answer)) {
        $stmt = $db->prepare("INSERT INTO faq (question, answer, status) VALUES (?, ?, 'Active')");
        $stmt->execute([$question, $answer]);
        set_flash('success', 'FAQ added.');
    } else {
        set_flash('error', 'Question and Answer are required.');
    }
    redirect(ADMIN_URL . 'faq.php');
}

if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $del_id = (int)$_GET['id'];
    $stmt = $db->prepare("DELETE FROM faq WHERE id = ?");
    $stmt->execute([$del_id]);
    set_flash('info', 'FAQ deleted.');
    redirect(ADMIN_URL . 'faq.php');
}

$faqs = $db->query("SELECT * FROM faq ORDER BY id DESC")->fetchAll();

?>
<div class="admin-wrapper">
  <?php require_once __DIR__ . '/includes/navbar.php'; ?>

  <div class="admin-content">
    <div class="bg-white rounded-4 p-4 shadow-sm border mb-4 d-flex justify-content-between align-items-center">
      <div>
        <h3 class="fw-bold text-dark mb-0">FAQ Accordion Management</h3>
        <p class="text-muted small mb-0">Manage Frequently Asked Questions for customer clarity.</p>
      </div>
    </div>

    <div class="row g-4">
      <div class="col-md-5">
        <div class="bg-white rounded-4 p-4 shadow-sm border">
          <h5 class="fw-bold border-bottom pb-2 mb-3">Add FAQ</h5>
          <form action="faq.php" method="POST">
            <div class="mb-3">
              <label class="form-label small fw-bold">Question *</label>
              <input type="text" name="question" class="form-control" placeholder="What documents are required?" required>
            </div>
            <div class="mb-3">
              <label class="form-label small fw-bold">Answer *</label>
              <textarea name="answer" class="form-control" rows="4" placeholder="Detailed answer..." required></textarea>
            </div>
            <button type="submit" class="btn btn-gold w-100"><i class="fa-solid fa-plus me-2"></i> Save FAQ</button>
          </form>
        </div>
      </div>

      <div class="col-md-7">
        <div class="admin-table-card">
          <div class="table-responsive">
            <table class="table table-admin align-middle">
              <thead>
                <tr>
                  <th>Question</th>
                  <th>Answer</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php if (!empty($faqs)): ?>
                  <?php foreach ($faqs as $f): ?>
                    <tr>
                      <td class="fw-bold text-dark"><?php echo sanitize($f['question']); ?></td>
                      <td class="small text-muted"><?php echo sanitize($f['answer']); ?></td>
                      <td>
                        <a href="faq.php?action=delete&id=<?php echo $f['id']; ?>" class="btn btn-sm btn-outline-danger btn-delete-confirm"><i class="fa-solid fa-trash"></i> Delete</a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr><td colspan="3" class="text-center py-4 text-muted">No FAQs found.</td></tr>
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

