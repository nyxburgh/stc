<?php
$admin_page = 'Pages';
require_once __DIR__ . '/includes/header.php';

$pages = db_fetch_all("SELECT * FROM sc_pages ORDER BY sort_order, page_name");
?>

<div class="admin-table">
  <div class="table-header">
    <h5><i class="fas fa-file-alt mr-2 text-primary"></i>All Pages</h5>
    <small class="text-muted">Click Edit to update page content</small>
  </div>
  <table id="pagesTable" class="table table-hover mb-0">
    <thead><tr><th>#</th><th>Page Name</th><th>Slug</th><th>Template</th><th>Status</th><th>Last Updated</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach ($pages as $i => $p): ?>
      <tr>
        <td><?= $i+1 ?></td>
        <td><strong><?= h($p['page_name']) ?></strong></td>
        <td><code><?= h($p['slug']) ?></code></td>
        <td><span class="badge badge-info"><?= ucfirst($p['template']) ?></span></td>
        <td><span class="badge-status-<?= $p['status'] ?>"><?= $p['status']?'Active':'Hidden' ?></span></td>
        <td><?= date('d M Y', strtotime($p['updated_at'])) ?></td>
        <td>
          <a href="page_edit.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-sc">
            <i class="fas fa-edit mr-1"></i>Edit
          </a>
          <a href="<?= SITE_URL ?>/<?= h($p['slug']) ?>.php" target="_blank" class="btn btn-sm btn-outline-secondary ml-1">
            <i class="fas fa-eye"></i>
          </a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
<script>
$(document).ready(function () {

    $('#pagesTable').DataTable({
        "pageLength": 10,
        "ordering": true,
        "searching": true,
        "lengthChange": true,
        "language": {
            search: "Search Pages:"
        }
    });

});
</script>