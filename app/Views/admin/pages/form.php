<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1"><?= $action === 'create' ? 'Create New Page' : 'Edit Page' ?></h4>
        <p class="text-muted mb-0"><?= $action === 'create' ? 'Add a new page to your website' : 'Update page content' ?></p>
    </div>
    <a href="<?= base_url('admin/pages') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back to Pages
    </a>
</div>

<form action="<?= $action === 'create' ? base_url('admin/pages/store') : base_url('admin/pages/update/' . $page['id']) ?>" method="post">
    <?= csrf_field() ?>

    <div class="row">
        <div class="col-lg-8">
            <!-- English Content -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-semibold">
                        <i class="bi bi-globe me-2"></i>English Content
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="title_en" class="form-label">Title (English) <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title_en" name="title_en" value="<?= old('title_en', $page['title_en'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="content_en" class="form-label">Content (English)</label>
                        <textarea class="form-control" id="content_en" name="content_en" rows="10"><?= old('content_en', $page['content_en'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="meta_title_en" class="form-label">Meta Title (English)</label>
                        <input type="text" class="form-control" id="meta_title_en" name="meta_title_en" value="<?= old('meta_title_en', $page['meta_title_en'] ?? '') ?>">
                    </div>
                    <div class="mb-0">
                        <label for="meta_description_en" class="form-label">Meta Description (English)</label>
                        <textarea class="form-control" id="meta_description_en" name="meta_description_en" rows="2"><?= old('meta_description_en', $page['meta_description_en'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Arabic Content -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-semibold">
                        <i class="bi bi-translate me-2"></i>Arabic Content
                    </h5>
                </div>
                <div class="card-body" dir="rtl">
                    <div class="mb-3">
                        <label for="title_ar" class="form-label">Title (Arabic) <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="title_ar" name="title_ar" value="<?= old('title_ar', $page['title_ar'] ?? '') ?>" required>
                    </div>
                    <div class="mb-3">
                        <label for="content_ar" class="form-label">Content (Arabic)</label>
                        <textarea class="form-control" id="content_ar" name="content_ar" rows="10"><?= old('content_ar', $page['content_ar'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="meta_title_ar" class="form-label">Meta Title (Arabic)</label>
                        <input type="text" class="form-control" id="meta_title_ar" name="meta_title_ar" value="<?= old('meta_title_ar', $page['meta_title_ar'] ?? '') ?>">
                    </div>
                    <div class="mb-0">
                        <label for="meta_description_ar" class="form-label">Meta Description (Arabic)</label>
                        <textarea class="form-control" id="meta_description_ar" name="meta_description_ar" rows="2"><?= old('meta_description_ar', $page['meta_description_ar'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Page Settings -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-semibold">Page Settings</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="slug" class="form-label">URL Slug <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">/page/</span>
                            <input type="text" class="form-control" id="slug" name="slug" value="<?= old('slug', $page['slug'] ?? '') ?>" required pattern="[a-z0-9\-]+" title="Only lowercase letters, numbers, and hyphens">
                        </div>
                        <small class="text-muted">Only lowercase letters, numbers, and hyphens</small>
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="active" <?= old('status', $page['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Active</option>
                            <option value="inactive" <?= old('status', $page['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <button type="submit" class="btn btn-primary w-100 mb-2">
                        <i class="bi bi-check-lg me-1"></i>
                        <?= $action === 'create' ? 'Create Page' : 'Update Page' ?>
                    </button>
                    <a href="<?= base_url('admin/pages') ?>" class="btn btn-outline-secondary w-100">Cancel</a>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
// Auto-generate slug from English title
document.getElementById('title_en').addEventListener('input', function() {
    const slugField = document.getElementById('slug');
    if (!slugField.value || slugField.dataset.autoGenerated === 'true') {
        slugField.value = this.value
            .toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-')
            .trim();
        slugField.dataset.autoGenerated = 'true';
    }
});

document.getElementById('slug').addEventListener('input', function() {
    this.dataset.autoGenerated = 'false';
});
</script>
