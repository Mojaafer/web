<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary rounded-3 p-3 me-3">
                        <i class="bi bi-file-earmark-text fs-4"></i>
                    </div>
                    <div>
                        <h3 class="mb-0 fw-bold"><?= $stats['pages'] ?></h3>
                        <span class="text-muted">Total Pages</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-success bg-opacity-10 text-success rounded-3 p-3 me-3">
                        <i class="bi bi-envelope fs-4"></i>
                    </div>
                    <div>
                        <h3 class="mb-0 fw-bold"><?= $stats['contacts'] ?></h3>
                        <span class="text-muted">Messages</span>
                        <?php if ($stats['unreadContacts'] > 0): ?>
                            <span class="badge bg-danger ms-2"><?= $stats['unreadContacts'] ?> new</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning rounded-3 p-3 me-3">
                        <i class="bi bi-images fs-4"></i>
                    </div>
                    <div>
                        <h3 class="mb-0 fw-bold"><?= $stats['media'] ?></h3>
                        <span class="text-muted">Media Files</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-info bg-opacity-10 text-info rounded-3 p-3 me-3">
                        <i class="bi bi-people fs-4"></i>
                    </div>
                    <div>
                        <h3 class="mb-0 fw-bold"><?= $stats['users'] ?></h3>
                        <span class="text-muted">Users</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Messages -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3">
                <div class="d-flex align-items-center justify-content-between">
                    <h5 class="mb-0 fw-semibold">Recent Messages</h5>
                    <a href="<?= base_url('admin/contacts') ?>" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
            </div>
            <div class="card-body p-0">
                <?php if (empty($recentContacts)): ?>
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-inbox fs-1 mb-2 d-block"></i>
                        <p class="mb-0">No messages yet</p>
                    </div>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($recentContacts as $contact): ?>
                            <a href="<?= base_url('admin/contacts/view/' . $contact['id']) ?>" class="list-group-item list-group-item-action py-3 <?= !$contact['is_read'] ? 'bg-light' : '' ?>">
                                <div class="d-flex align-items-center">
                                    <div class="avatar bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <?= strtoupper(substr($contact['name'], 0, 1)) ?>
                                    </div>
                                    <div class="flex-grow-1 min-width-0">
                                        <div class="d-flex justify-content-between">
                                            <h6 class="mb-0 fw-semibold <?= !$contact['is_read'] ? '' : 'text-muted' ?>"><?= esc($contact['name']) ?></h6>
                                            <small class="text-muted"><?= date('M j', strtotime($contact['created_at'])) ?></small>
                                        </div>
                                        <p class="mb-0 text-muted small text-truncate"><?= esc($contact['subject'] ?: substr($contact['message'], 0, 50)) ?></p>
                                    </div>
                                    <?php if (!$contact['is_read']): ?>
                                        <span class="badge bg-primary rounded-pill ms-2">New</span>
                                    <?php endif; ?>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3">
                <h5 class="mb-0 fw-semibold">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-6">
                        <a href="<?= base_url('admin/pages/create') ?>" class="card border text-decoration-none h-100 hover-shadow">
                            <div class="card-body text-center py-4">
                                <i class="bi bi-file-earmark-plus fs-1 text-primary mb-2 d-block"></i>
                                <h6 class="mb-0">New Page</h6>
                            </div>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="<?= base_url('admin/media') ?>" class="card border text-decoration-none h-100 hover-shadow">
                            <div class="card-body text-center py-4">
                                <i class="bi bi-cloud-upload fs-1 text-success mb-2 d-block"></i>
                                <h6 class="mb-0">Upload Media</h6>
                            </div>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="<?= base_url('admin/settings') ?>" class="card border text-decoration-none h-100 hover-shadow">
                            <div class="card-body text-center py-4">
                                <i class="bi bi-gear fs-1 text-warning mb-2 d-block"></i>
                                <h6 class="mb-0">Settings</h6>
                            </div>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="<?= base_url('en/') ?>" target="_blank" class="card border text-decoration-none h-100 hover-shadow">
                            <div class="card-body text-center py-4">
                                <i class="bi bi-box-arrow-up-right fs-1 text-info mb-2 d-block"></i>
                                <h6 class="mb-0">View Site</h6>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
