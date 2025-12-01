<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1"><?= $action === 'create' ? 'Create New User' : 'Edit User' ?></h4>
        <p class="text-muted mb-0"><?= $action === 'create' ? 'Add a new admin user' : 'Update user information' ?></p>
    </div>
    <a href="<?= base_url('admin/users') ?>" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back to Users
    </a>
</div>

<form action="<?= $action === 'create' ? base_url('admin/users/store') : base_url('admin/users/update/' . $user['id']) ?>" method="post">
    <?= csrf_field() ?>

    <div class="row">
        <div class="col-lg-8">
            <!-- User Information -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-semibold">
                        <i class="bi bi-person me-2"></i>User Information
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name" value="<?= old('name', $user['name'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">@</span>
                                <input type="text" class="form-control" id="username" name="username" value="<?= old('username', $user['username'] ?? '') ?>" required pattern="[a-z0-9_]+" title="Only lowercase letters, numbers, and underscores">
                            </div>
                            <small class="text-muted">Only lowercase letters, numbers, and underscores</small>
                        </div>
                        <div class="col-12">
                            <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="email" value="<?= old('email', $user['email'] ?? '') ?>" required>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Password -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-semibold">
                        <i class="bi bi-key me-2"></i>Password
                    </h5>
                </div>
                <div class="card-body">
                    <?php if ($action === 'edit'): ?>
                        <div class="alert alert-info mb-3">
                            <i class="bi bi-info-circle me-2"></i>
                            Leave password fields empty to keep the current password.
                        </div>
                    <?php endif; ?>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="password" class="form-label">
                                Password <?= $action === 'create' ? '<span class="text-danger">*</span>' : '' ?>
                            </label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="password" name="password" <?= $action === 'create' ? 'required' : '' ?> minlength="8">
                                <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('password')">
                                    <i class="bi bi-eye" id="password-icon"></i>
                                </button>
                            </div>
                            <small class="text-muted">Minimum 8 characters</small>
                        </div>
                        <div class="col-md-6">
                            <label for="password_confirm" class="form-label">
                                Confirm Password <?= $action === 'create' ? '<span class="text-danger">*</span>' : '' ?>
                            </label>
                            <div class="input-group">
                                <input type="password" class="form-control" id="password_confirm" name="password_confirm" <?= $action === 'create' ? 'required' : '' ?>>
                                <button type="button" class="btn btn-outline-secondary" onclick="togglePassword('password_confirm')">
                                    <i class="bi bi-eye" id="password_confirm-icon"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Role & Status -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-semibold">Role & Status</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="role" class="form-label">User Role <span class="text-danger">*</span></label>
                        <select class="form-select" id="role" name="role" required>
                            <option value="editor" <?= old('role', $user['role'] ?? '') === 'editor' ? 'selected' : '' ?>>Editor</option>
                            <option value="admin" <?= old('role', $user['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
                            <option value="super_admin" <?= old('role', $user['role'] ?? '') === 'super_admin' ? 'selected' : '' ?>>Super Admin</option>
                        </select>
                    </div>
                    <div class="mb-0">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="active" <?= old('status', $user['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Active</option>
                            <option value="inactive" <?= old('status', $user['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <button type="submit" class="btn btn-primary w-100 mb-2">
                        <i class="bi bi-check-lg me-1"></i>
                        <?= $action === 'create' ? 'Create User' : 'Update User' ?>
                    </button>
                    <a href="<?= base_url('admin/users') ?>" class="btn btn-outline-secondary w-100">Cancel</a>
                </div>
            </div>

            <?php if ($action === 'edit' && !empty($user['last_login'])): ?>
                <!-- User Activity -->
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-semibold">User Activity</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-2">
                            <small class="text-muted">Last Login</small>
                            <div><?= date('M d, Y \a\t h:i A', strtotime($user['last_login'])) ?></div>
                        </div>
                        <div class="mb-0">
                            <small class="text-muted">Account Created</small>
                            <div><?= date('M d, Y', strtotime($user['created_at'])) ?></div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</form>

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
document.querySelector('form').addEventListener('submit', function(e) {
    const password = document.getElementById('password').value;
    const confirm = document.getElementById('password_confirm').value;

    if (password && password !== confirm) {
        e.preventDefault();
        alert('Passwords do not match!');
    }
});
</script>
