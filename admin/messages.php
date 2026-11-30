<?php
$page_title = "Contact Messages";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/sidebar.php';

$db = getDB();

if (isset($_GET['action']) && $_GET['action'] === 'mark_read' && isset($_GET['id'])) {
    $msg_id = (int)$_GET['id'];
    $stmt = $db->prepare("UPDATE contact_messages SET is_read = 1 WHERE id = ?");
    $stmt->execute([$msg_id]);
    set_flash('info', 'Message marked as read.');
    redirect(ADMIN_URL . 'messages.php');
}

if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $msg_id = (int)$_GET['id'];
    $stmt = $db->prepare("DELETE FROM contact_messages WHERE id = ?");
    $stmt->execute([$msg_id]);
    set_flash('info', 'Message deleted.');
    redirect(ADMIN_URL . 'messages.php');
}

$messages = $db->query("SELECT * FROM contact_messages ORDER BY id DESC")->fetchAll();

?>
<div class="admin-wrapper">
  <?php require_once __DIR__ . '/includes/navbar.php'; ?>

  <div class="admin-content">
    <div class="bg-white rounded-4 p-4 shadow-sm border mb-4 d-flex justify-content-between align-items-center">
      <div>
        <h3 class="fw-bold text-dark mb-0">Customer Inquiry Messages</h3>
        <p class="text-muted small mb-0">View messages submitted via public website contact form.</p>
      </div>
    </div>

    <div class="admin-table-card">
      <div class="table-responsive">
        <table class="table table-admin align-middle">
          <thead>
            <tr>
              <th>Sender Info</th>
              <th>Subject</th>
              <th>Message Content</th>
              <th>Date Received</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($messages)): ?>
              <?php foreach ($messages as $m): ?>
                <tr class="<?php echo ($m['is_read'] == 0) ? 'table-warning' : ''; ?>">
                  <td>
                    <div class="fw-bold text-dark"><?php echo sanitize($m['name']); ?></div>
                    <small class="text-muted"><?php echo sanitize($m['email']); ?> • <?php echo sanitize($m['phone'] ?? 'N/A'); ?></small>
                  </td>
                  <td class="fw-bold"><?php echo sanitize($m['subject']); ?></td>
                  <td class="small text-secondary" style="max-width: 300px;"><?php echo sanitize($m['message']); ?></td>
                  <td class="small text-muted"><?php echo date('M d, Y h:i A', strtotime($m['created_at'])); ?></td>
                  <td>
                    <?php if ($m['is_read']): ?>
                      <span class="badge bg-light text-dark border">Read</span>
                    <?php else: ?>
                      <span class="badge bg-danger">New Unread</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <div class="d-flex gap-2">
                      <?php if (!$m['is_read']): ?>
                        <a href="messages.php?action=mark_read&id=<?php echo $m['id']; ?>" class="btn btn-sm btn-outline-success" title="Mark Read"><i class="fa-solid fa-check"></i></a>
                      <?php endif; ?>
                      <a href="messages.php?action=delete&id=<?php echo $m['id']; ?>" class="btn btn-sm btn-outline-danger btn-delete-confirm" title="Delete"><i class="fa-solid fa-trash"></i></a>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="6" class="text-center py-4 text-muted">No messages received yet.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

