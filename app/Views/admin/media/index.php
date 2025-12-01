<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">Media Library</h4>
        <p class="text-muted mb-0">Manage your uploaded files and images</p>
    </div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadModal">
        <i class="bi bi-cloud-upload me-1"></i> Upload Files
    </button>
</div>

<!-- Upload Zone -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form id="uploadForm" action="<?= base_url('admin/media/upload') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="upload-zone">
                <i class="bi bi-cloud-arrow-up"></i>
                <h5>Drag & Drop files here</h5>
                <p>or click to browse</p>
                <input type="file" id="mediaUpload" name="files[]" multiple accept="image/*,.pdf,.doc,.docx,.xls,.xlsx" style="display: none;">
            </div>
        </form>
    </div>
</div>

<!-- Filter & Search -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body py-3">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="btn-group" role="group">
                    <a href="<?= base_url('admin/media') ?>" class="btn btn-<?= empty($filter) ? 'primary' : 'outline-secondary' ?> btn-sm">
                        All Files
                    </a>
                    <a href="<?= base_url('admin/media?filter=images') ?>" class="btn btn-<?= ($filter ?? '') === 'images' ? 'primary' : 'outline-secondary' ?> btn-sm">
                        <i class="bi bi-image me-1"></i> Images
                    </a>
                    <a href="<?= base_url('admin/media?filter=documents') ?>" class="btn btn-<?= ($filter ?? '') === 'documents' ? 'primary' : 'outline-secondary' ?> btn-sm">
                        <i class="bi bi-file-earmark me-1"></i> Documents
                    </a>
                </div>
            </div>
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0">
                        <i class="bi bi-search text-muted"></i>
                    </span>
                    <input type="text" class="form-control border-start-0" id="mediaSearch" placeholder="Search files...">
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Media Grid -->
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <?php if (empty($media)): ?>
            <div class="empty-state py-5">
                <i class="bi bi-folder2-open"></i>
                <h5>No files uploaded yet</h5>
                <p>Upload images and documents to get started</p>
            </div>
        <?php else: ?>
            <div class="media-grid">
                <?php foreach ($media as $file): ?>
                    <div class="media-item" data-name="<?= esc(strtolower($file['original_name'])) ?>">
                        <?php if (in_array($file['mime_type'], ['image/jpeg', 'image/png', 'image/gif', 'image/webp'])): ?>
                            <img src="<?= base_url('uploads/' . $file['file_path']) ?>" alt="<?= esc($file['original_name']) ?>">
                        <?php else: ?>
                            <div class="file-icon">
                                <?php
                                $iconClass = 'bi-file-earmark';
                                if (strpos($file['mime_type'], 'pdf') !== false) {
                                    $iconClass = 'bi-file-earmark-pdf text-danger';
                                } elseif (strpos($file['mime_type'], 'word') !== false || strpos($file['mime_type'], 'document') !== false) {
                                    $iconClass = 'bi-file-earmark-word text-primary';
                                } elseif (strpos($file['mime_type'], 'excel') !== false || strpos($file['mime_type'], 'spreadsheet') !== false) {
                                    $iconClass = 'bi-file-earmark-excel text-success';
                                }
                                ?>
                                <i class="bi <?= $iconClass ?>"></i>
                            </div>
                        <?php endif; ?>
                        <div class="media-overlay">
                            <div class="media-actions">
                                <button type="button" class="btn btn-light btn-sm" onclick="copyToClipboard('<?= base_url('uploads/' . $file['file_path']) ?>', this)" title="Copy URL">
                                    <i class="bi bi-link"></i>
                                </button>
                                <a href="<?= base_url('uploads/' . $file['file_path']) ?>" target="_blank" class="btn btn-light btn-sm" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="<?= base_url('admin/media/delete/' . $file['id']) ?>" class="btn btn-danger btn-sm" title="Delete" data-confirm="Are you sure you want to delete this file?">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </div>
                        <div class="media-name"><?= esc($file['original_name']) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if (!empty($pager)): ?>
                <div class="mt-4">
                    <?= $pager->links() ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<!-- Upload Modal -->
<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title">Upload Files</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="<?= base_url('admin/media/upload') ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label">Select Files</label>
                        <input type="file" class="form-control" name="files[]" multiple accept="image/*,.pdf,.doc,.docx,.xls,.xlsx">
                        <small class="text-muted">Allowed: Images, PDF, Word, Excel. Max 10MB each.</small>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-cloud-upload me-1"></i> Upload
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Simple search filter
document.getElementById('mediaSearch').addEventListener('input', function() {
    const query = this.value.toLowerCase();
    document.querySelectorAll('.media-item').forEach(function(item) {
        const name = item.dataset.name;
        item.style.display = name.includes(query) ? '' : 'none';
    });
});
</script>
