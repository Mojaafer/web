<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">My Profile</h4>
        <p class="text-muted mb-0">Manage your account settings</p>
    </div>
</div>

<div class="row">
    <div class="col-lg-4">
        <!-- Profile Card -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body text-center py-5">
                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mx-auto mb-4" style="width: 100px; height: 100px; font-size: 2.5rem;">
                    <?= strtoupper(substr($user['name'], 0, 1)) ?>
                </div>
                <h5 class="mb-1"><?= esc($user['name']) ?></h5>
                <p class="text-muted mb-3">@<?= esc($user['username']) ?></p>
                <?php
                $roleBadge = match($user['role']) {
                    'super_admin' => 'bg-danger',
                    'admin' => 'bg-primary',
                    'editor' => 'bg-info',
                    default => 'bg-secondary'
                };
                ?>
                <span class="badge <?= $roleBadge ?> px-3 py-2"><?= ucwords(str_replace('_', ' ', $user['role'])) ?></span>
            </div>
            <div class="card-footer bg-white border-top">
                <div class="row text-center">
                    <div class="col-6 border-end">
                        <small class="text-muted d-block">Member Since</small>
                        <strong><?= date('M Y', strtotime($user['created_at'])) ?></strong>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">Last Login</small>
                        <strong><?= $user['last_login'] ? date('M d', strtotime($user['last_login'])) : 'N/A' ?></strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <!-- Update Profile -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-person me-2"></i>Update Profile
                </h5>
            </div>
            <div class="card-body">
                <form action="<?= base_url('admin/profile/update') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" value="<?= esc($user['name']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">@</span>
                                <input type="text" class="form-control" id="username" name="username" value="<?= esc($user['username']) ?>" required pattern="[a-z0-9_]+">
                            </div>
                        </div>
                        <div class="col-12">
                            <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="email" value="<?= esc($user['email']) ?>" required>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-1"></i> Update Profile
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Change Password -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-key me-2"></i>Change Password
                </h5>
            </div>
            <div class="card-body">
                <form action="<?= base_url('admin/profile/change-password') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="current_password" class="form-label">Current Password <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="current_password" name="current_password" required>
                                <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('current_password')">
                                    <i class="bi bi-eye" id="current_password-icon"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="new_password" class="form-label">New Password <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="new_password" name="new_password" required minlength="8">
                                <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('new_password')">
                                    <i class="bi bi-eye" id="new_password-icon"></i>
                                </button>
                            </div>
                            <small class="text-muted">Minimum 8 characters</small>
                        </div>
                        <div class="col-md-6">
                            <label for="confirm_password" class="form-label">Confirm New Password <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                                <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('confirm_password')">
                                    <i class="bi bi-eye" id="confirm_password-icon"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-key me-1"></i> Change Password
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    const icon = document.getElementById(fieldId + '-icon');

    if (field.type === 'password') {
        field.type = 'text';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    } else {
        field.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    }
}

// Password confirmation validation
document.querySelector('form[action*="change-password"]').addEventListener('submit', function(e) {
    const newPassword = document.getElementById('new_password').value;
    const confirm = document.getElementById('confirm_password').value;

    if (newPassword !== confirm) {
        e.preventDefault();
        alert('New passwords do not match!');
    }
});
</script>
