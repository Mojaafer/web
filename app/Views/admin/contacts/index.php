<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">Contact Messages</h4>
        <p class="text-muted mb-0">View and manage contact form submissions</p>
    </div>
</div>

<!-- Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="bi bi-envelope fs-5"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h5 class="mb-0"><?= $totalMessages ?? 0 ?></h5>
                        <small class="text-muted">Total Messages</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="bi bi-envelope-exclamation fs-5"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h5 class="mb-0"><?= $unreadCount ?? 0 ?></h5>
                        <small class="text-muted">Unread Messages</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="bi bi-envelope-check fs-5"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h5 class="mb-0"><?= ($totalMessages ?? 0) - ($unreadCount ?? 0) ?></h5>
                        <small class="text-muted">Read Messages</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Messages Table -->
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <?php if (empty($contacts)): ?>
            <div class="empty-state py-5">
                <i class="bi bi-inbox"></i>
                <h5>No messages yet</h5>
                <p>Contact form submissions will appear here</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th style="width: 40px;"></th>
                            <th>From</th>
                            <th>Subject</th>
                            <th>Date</th>
                            <th style="width: 120px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($contacts as $contact): ?>
                            <tr class="<?= $contact['is_read'] ? '' : 'fw-semibold bg-light' ?>">
                                <td class="text-center">
                                    <?php if (!$contact['is_read']): ?>
                                        <span class="badge bg-primary rounded-pill" title="Unread">
                                            <i class="bi bi-circle-fill" style="font-size: 0.5rem;"></i>
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div><?= esc($contact['name']) ?></div>
                                    <small class="text-muted"><?= esc($contact['email']) ?></small>
                                </td>
                                <td>
                                    <a href="<?= base_url('admin/contacts/view/' . $contact['id']) ?>" class="text-decoration-none text-dark">
                                        <?= esc($contact['subject'] ?: '(No subject)') ?>
                                    </a>
                                    <div class="text-muted small text-truncate" style="max-width: 300px;">
                                        <?= esc(substr($contact['message'], 0, 80)) ?>...
                                    </div>
                                </td>
                                <td>
                                    <small class="text-muted">
                                        <?= date('M d, Y', strtotime($contact['created_at'])) ?><br>
                                        <?= date('h:i A', strtotime($contact['created_at'])) ?>
                                    </small>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="<?= base_url('admin/contacts/view/' . $contact['id']) ?>" class="btn btn-sm btn-outline-primary" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <?php if (!$contact['is_read']): ?>
                                            <a href="<?= base_url('admin/contacts/mark-read/' . $contact['id']) ?>" class="btn btn-sm btn-outline-success" title="Mark as Read">
                                                <i class="bi bi-check2"></i>
                                            </a>
                                        <?php endif; ?>
                                        <a href="<?= base_url('admin/contacts/delete/' . $contact['id']) ?>" class="btn btn-sm btn-outline-danger" title="Delete" data-confirm="Are you sure you want to delete this message?">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <?php if (!empty($pager)): ?>
                <div class="card-footer bg-white border-top">
                    <?= $pager->links() ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
