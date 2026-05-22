<?php
ob_start();
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/functions.php';
require_once __DIR__ . '/includes/auth.php';

if (isset($_GET['delete'])) { db_execute("DELETE FROM sc_messages WHERE id=?",[(int)$_GET['delete']]); $_SESSION['flash']=['type'=>'success','msg'=>'Deleted.']; header('Location: messages.php'); exit; }
if (isset($_GET['read'])) { db_execute("UPDATE sc_messages SET is_read=1 WHERE id=?",[(int)$_GET['read']]); header('Location: messages.php'); exit; }

$filter = $_GET['type'] ?? 'all';
$where  = '1'; $params = [];
if ($filter !== 'all') { $where .= ' AND type=?'; $params[]=$filter; }

$msgs   = db_fetch_all("SELECT * FROM sc_messages WHERE $where ORDER BY created_at DESC", $params);
$counts = [
    'all'       => db_fetch_one("SELECT COUNT(*) AS c FROM sc_messages")['c']??0,
    'contact'   => db_fetch_one("SELECT COUNT(*) AS c FROM sc_messages WHERE type='contact'")['c']??0,
    'feedback'  => db_fetch_one("SELECT COUNT(*) AS c FROM sc_messages WHERE type='feedback'")['c']??0,
    'grievance' => db_fetch_one("SELECT COUNT(*) AS c FROM sc_messages WHERE type='grievance'")['c']??0,
    'alumni'    => db_fetch_one("SELECT COUNT(*) AS c FROM sc_messages WHERE type='alumni'")['c']??0,
];
$view = null;
if (isset($_GET['view'])) {
    $view = db_fetch_one("SELECT * FROM sc_messages WHERE id=?",[(int)$_GET['view']]);
    if ($view && !$view['is_read']) db_execute("UPDATE sc_messages SET is_read=1 WHERE id=?",[$view['id']]);
}
$admin_page = 'Messages';
require_once __DIR__ . '/includes/header.php';

?>

<div class="d-flex gap-2 mb-3 flex-wrap">
  <?php foreach(['all'=>'All','contact'=>'Contact','feedback'=>'Feedback','grievance'=>'Grievance','alumni'=>'Alumni Feedback'] as $k=>$l): ?>
  <a href="?type=<?= $k ?>" class="btn btn-sm <?= $filter===$k?'btn-sc':'btn-outline-secondary' ?>">
    <?= $l ?> <span class="badge badge-light ml-1"><?= $counts[$k] ?></span>
  </a>
  <?php endforeach; ?>
</div>

<div class="row">
  <div class="<?= $view ? 'col-lg-5' : 'col-lg-12' ?>">
    <div class="admin-table">
      <div class="table-header"><h5><i class="fas fa-envelope mr-2"></i>Messages (<?= count($msgs) ?>)</h5></div>
      <table class="table table-hover mb-0">
        <thead><tr><th>From</th><th>Subject</th><th>Type</th><th>Date</th><th>Actions</th></tr></thead>
        <tbody>
          <?php if (empty($msgs)): ?>
          <tr><td colspan="5" class="text-center text-muted py-4">No messages</td></tr>
          <?php endif; ?>
          <?php foreach ($msgs as $m): ?>
          <tr <?= !$m['is_read']?'style="font-weight:600;background:#fffbf0;"':'' ?>>
            <td>
              <?php if (!$m['is_read']): ?><span class="badge badge-danger mr-1">New</span><?php endif; ?>
              <?= h($m['name']) ?>
              <?php if ($m['email']): ?><br><small class="text-muted font-weight-normal"><?= h($m['email']) ?></small><?php endif; ?>
            </td>
            <td><?= h(mb_substr($m['subject'],0,35)) ?></td>
            <td><span class="badge badge-info"><?= ucfirst($m['type']) ?></span></td>
            <td><?= date('d M Y', strtotime($m['created_at'])) ?></td>
            <td>
              <a href="?type=<?= $filter ?>&view=<?= $m['id'] ?>" class="btn btn-sm btn-sc"><i class="fas fa-eye"></i></a>
              <a href="?type=<?= $filter ?>&delete=<?= $m['id'] ?>" class="btn btn-sm btn-outline-danger ml-1" onclick="return confirm('Delete?')"><i class="fas fa-trash"></i></a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <?php if ($view): ?>
  <div class="col-lg-7">
    <div class="admin-card">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
          <h5 class="mb-1"><?= h($view['subject'] ?: '(No Subject)') ?></h5>
          <small class="text-muted"><span class="badge badge-info"><?= ucfirst($view['type']) ?></span> &nbsp; <?= date('d M Y H:i', strtotime($view['created_at'])) ?></small>
        </div>
        <a href="?type=<?= $filter ?>" class="btn btn-sm btn-outline-secondary"><i class="fas fa-times"></i></a>
      </div>
      <hr>
      <table class="table table-sm table-borderless mb-3">
        <tr><th style="width:100px;">From</th><td><?= h($view['name']) ?></td></tr>
        <?php if ($view['email']): ?><tr><th>Email</th><td><a href="mailto:<?= h($view['email']) ?>"><?= h($view['email']) ?></a></td></tr><?php endif; ?>
        <?php if ($view['phone']): ?><tr><th>Phone</th><td><?= h($view['phone']) ?></td></tr><?php endif; ?>
      </table>
      <div style="background:#f8f9fa;border-radius:8px;padding:16px;line-height:1.8;font-size:14px;">
        <?= nl2br(h($view['message'])) ?>
      </div>
      <?php if ($view['email']): ?>
      <div class="mt-3">
        <a href="mailto:<?= h($view['email']) ?>?subject=Re: <?= h($view['subject']) ?>" class="btn btn-sc">
          <i class="fas fa-reply mr-2"></i>Reply via Email
        </a>
      </div>
      <?php endif; ?>
    </div>
  </div>
  <?php endif; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
