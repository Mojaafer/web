<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">View Message</h4>
        <p class="text-muted mb-0">Contact form submission details</p>
    </div>
    <a href="<?= base_url('admin/contacts') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back to Messages
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <!-- Message Content -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-semibold">
                    <?= esc($contact['subject'] ?: '(No Subject)') ?>
                </h5>
                <?php if (!$contact['is_read']): ?>
                    <span class="badge bg-primary">Unread</span>
                <?php else: ?>
                    <span class="badge bg-secondary">Read</span>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <div class="message-content p-3 bg-light rounded">
                    <?= nl2br(esc($contact['message'])) ?>
                </div>
            </div>
        </div>

        <!-- Reply Section -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-reply me-2"></i>Quick Reply
                </h5>
            </div>
            <div class="card-body">
                <p class="text-muted mb-3">
                    Click the button below to reply via your default email client.
                </p>
                <a href="mailto:<?= esc($contact['email']) ?>?subject=Re: <?= esc($contact['subject']) ?>" class="btn btn-primary">
                    <i class="bi bi-envelope me-1"></i> Reply via Email
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Sender Info -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-semibold">Sender Information</h5>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center mb-4">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                        <i class="bi bi-person fs-4"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="mb-0"><?= esc($contact['name']) ?></h6>
                        <small class="text-muted">Visitor</small>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="small text-muted">Email Address</label>
                    <div class="d-flex align-items-center">
                        <i class="bi bi-envelope text-muted me-2"></i>
                        <a href="mailto:<?= esc($contact['email']) ?>" class="text-decoration-none">
                            <?= esc($contact['email']) ?>
                        </a>
                    </div>
                </div>

                <?php if (!empty($contact['phone'])): ?>
                    <div class="mb-3">
                        <label class="small text-muted">Phone Number</label>
                        <div class="d-flex align-items-center">
                            <i class="bi bi-phone text-muted me-2"></i>
                            <a href="tel:<?= esc($contact['phone']) ?>" class="text-decoration-none">
                                <?= esc($contact['phone']) ?>
                            </a>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="mb-0">
                    <label class="small text-muted">Received On</label>
                    <div class="d-flex align-items-center">
                        <i class="bi bi-calendar text-muted me-2"></i>
                        <span><?= date('F d, Y \a\t h:i A', strtotime($contact['created_at'])) ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-semibold">Actions</h5>
            </div>
            <div class="card-body">
                <?php if (!$contact['is_read']): ?>
                    <a href="<?= base_url('admin/contacts/mark-read/' . $contact['id']) ?>" class="btn btn-success w-100 mb-2">
                        <i class="bi bi-check2 me-1"></i> Mark as Read
                    </a>
                <?php endif; ?>

                <a href="mailto:<?= esc($contact['email']) ?>?subject=Re: <?= esc($contact['subject']) ?>" class="btn btn-outline-primary w-100 mb-2">
                    <i class="bi bi-reply me-1"></i> Reply
                </a>

                <a href="<?= base_url('admin/contacts/delete/' . $contact['id']) ?>" class="btn btn-outline-danger w-100" data-confirm="Are you sure you want to delete this message? This action cannot be undone.">
                    <i class="bi bi-trash me-1"></i> Delete Message
                </a>
            </div>
        </div>
    </div>
</div>
