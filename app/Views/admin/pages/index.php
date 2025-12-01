<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">All Pages</h4>
        <p class="text-muted mb-0">Manage your website pages</p>
    </div>
    <a href="<?= base_url('admin/pages/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> New Page
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <?php if (empty($pages)): ?>
            <div class="text-center py-5">
                <i class="bi bi-file-earmark-text fs-1 text-muted mb-3 d-block"></i>
                <h5>No pages yet</h5>
                <p class="text-muted">Create your first page to get started.</p>
                <a href="<?= base_url('admin/pages/create') ?>" class="btn btn-primary">Create Page</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Title (EN)</th>
                            <th>Title (AR)</th>
                            <th>Slug</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th width="120">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pages as $page): ?>
                            <tr>
                                <td>
                                    <a href="<?= base_url('admin/pages/edit/' . $page['id']) ?>" class="fw-semibold text-decoration-none">
                                        <?= esc($page['title_en']) ?>
                                    </a>
                                </td>
                                <td dir="rtl"><?= esc($page['title_ar']) ?></td>
                                <td><code><?= esc($page['slug']) ?></code></td>
                                <td>
                                    <?php if ($page['status'] === 'active'): ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= date('M j, Y', strtotime($page['created_at'])) ?></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?= base_url('en/page/' . $page['slug']) ?>" target="_blank" class="btn btn-outline-secondary" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="<?= base_url('admin/pages/edit/' . $page['id']) ?>" class="btn btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button type="button" class="btn btn-outline-danger" onclick="confirmDelete(<?= $page['id'] ?>)" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                    <form id="delete-form-<?= $page['id'] ?>" action="<?= base_url('admin/pages/delete/' . $page['id']) ?>" method="post" class="d-none">
                                        <?= csrf_field() ?>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function confirmDelete(id) {
    if (confirm('Are you sure you want to delete this page? This action cannot be undone.')) {
        document.getElementById('delete-form-' + id).submit();
    }
}
</script>
