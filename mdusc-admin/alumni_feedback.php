<?php
ob_start();
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/functions.php';
require_once __DIR__ . '/includes/auth.php';

// Delete feedback
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    db_execute("DELETE FROM sc_alumni_feedback WHERE id=?", [(int)$_GET['delete']]);
    $_SESSION['flash'] = ['type'=>'success','msg'=>'Feedback deleted.'];
    header('Location: alumni_feedback.php'); exit;
}

$feedbacks = db_fetch_all("SELECT * FROM sc_alumni_feedback ORDER BY created_at DESC");
$admin_page = 'Alumni Feedback';
require_once __DIR__ . '/includes/header.php';
?>
<div class="d-flex align-items-center justify-content-between mb-3">
    <div>
        <h5 class="mb-0"><i class="fas fa-envelope mr-2"></i>Alumni Feedback</h5>
        <small class="text-muted"><?= count($feedbacks) ?> submission<?= count($feedbacks)!=1?'s':'' ?> received</small>
    </div>
    <a href="<?= SITE_URL ?>/alumni_feedback.php" target="_blank" class="btn btn-outline-secondary btn-sm">
        <i class="fas fa-eye mr-1"></i>View Form
    </a>
</div>

<?php $flash=$_SESSION['flash']??null; unset($_SESSION['flash']); if($flash): ?>
<div class="alert alert-<?= $flash['type'] ?> alert-dismissible fade show">
    <?= h($flash['msg']) ?><button type="button" class="close" data-dismiss="alert">&times;</button>
</div>
<?php endif; ?>

<div class="admin-card">
    <?php if (empty($feedbacks)): ?>
    <div class="text-center py-5 text-muted">
        <i class="fas fa-inbox fa-3x mb-3 d-block"></i>No feedback received yet.
    </div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Batch</th>
                    <th>Contact</th>
                    <th>Message</th>
                    <th>Date</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($feedbacks as $i => $fb): ?>
            <tr>
                <td><?= $i+1 ?></td>
                <td><strong><?= h($fb['name']) ?></strong></td>
                <td><?= h($fb['batch'] ?: '—') ?></td>
                <td>
                    <?php if ($fb['email']): ?>
                    <div><i class="fas fa-envelope text-muted mr-1"></i><a href="mailto:<?= h($fb['email']) ?>"><?= h($fb['email']) ?></a></div>
                    <?php endif; ?>
                    <?php if ($fb['mobile']): ?>
                    <div><i class="fas fa-phone text-muted mr-1"></i><?= h($fb['mobile']) ?></div>
                    <?php endif; ?>
                </td>
                <td style="max-width:300px;">
                    <div style="font-size:13px;line-height:1.5;"><?= h(mb_substr($fb['message'],0,150)) ?><?= mb_strlen($fb['message'])>150?'…':'' ?></div>
                    <?php if (mb_strlen($fb['message']) > 150): ?>
                    <a href="#" onclick="document.getElementById('msg_<?= $fb['id'] ?>').style.display='block';this.style.display='none';return false;"
                       style="font-size:12px;color:#014406;">Read more</a>
                    <div id="msg_<?= $fb['id'] ?>" style="display:none;font-size:13px;margin-top:6px;"><?= h($fb['message']) ?></div>
                    <?php endif; ?>
                </td>
                <td style="white-space:nowrap;font-size:12px;"><?= date('d M Y', strtotime($fb['created_at'])) ?></td>
                <td>
                    <a href="?delete=<?= $fb['id'] ?>" class="btn btn-sm btn-outline-danger"
                       onclick="return confirm('Delete this feedback?')">
                        <i class="fas fa-trash"></i>
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
