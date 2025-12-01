<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">User Management</h4>
        <p class="text-muted mb-0">Manage admin users and their permissions</p>
    </div>
    <a href="<?= base_url('admin/users/create') ?>" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Add User
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <?php if (empty($users)): ?>
            <div class="empty-state py-5">
                <i class="bi bi-people"></i>
                <h5>No users found</h5>
                <p>Create your first admin user to get started</p>
                <a href="<?= base_url('admin/users/create') ?>" class="btn btn-primary mt-2">
                    <i class="bi bi-plus-lg me-1"></i> Add User
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Last Login</th>
                            <th style="width: 120px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <?= strtoupper(substr($user['name'], 0, 1)) ?>
                                        </div>
                                        <div>
                                            <div class="fw-semibold"><?= esc($user['name']) ?></div>
                                            <small class="text-muted">@<?= esc($user['username']) ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <a href="mailto:<?= esc($user['email']) ?>" class="text-decoration-none">
                                        <?= esc($user['email']) ?>
                                    </a>
                                </td>
                                <td>
                                    <?php
                                    $roleBadge = match($user['role']) {
                                        'super_admin' => 'bg-danger',
                                        'admin' => 'bg-primary',
                                        'editor' => 'bg-info',
                                        default => 'bg-secondary'
                                    };
                                    ?>
                                    <span class="badge <?= $roleBadge ?>"><?= ucwords(str_replace('_', ' ', $user['role'])) ?></span>
                                </td>
                                <td>
                                    <?php if ($user['status'] === 'active'): ?>
                                        <span class="badge badge-active">Active</span>
                                    <?php else: ?>
                                        <span class="badge badge-inactive">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($user['last_login']): ?>
                                        <small><?= date('M d, Y H:i', strtotime($user['last_login'])) ?></small>
                                    <?php else: ?>
                                        <small class="text-muted">Never</small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="<?= base_url('admin/users/edit/' . $user['id']) ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <?php if ($user['id'] != session()->get('admin_id')): ?>
                                            <a href="<?= base_url('admin/users/delete/' . $user['id']) ?>" class="btn btn-sm btn-outline-danger" title="Delete" data-confirm="Are you sure you want to delete this user?">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        <?php endif; ?>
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

<!-- Role Legend -->
<div class="card border-0 shadow-sm mt-4">
    <div class="card-header bg-white py-3">
        <h6 class="mb-0 fw-semibold">Role Permissions</h6>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4">
                <div class="d-flex align-items-start">
                    <span class="badge bg-danger me-2">Super Admin</span>
                    <small class="text-muted">Full access to all features including user management</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="d-flex align-items-start">
                    <span class="badge bg-primary me-2">Admin</span>
                    <small class="text-muted">Can manage content, settings, and media</small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="d-flex align-items-start">
                    <span class="badge bg-info me-2">Editor</span>
                    <small class="text-muted">Can create and edit content only</small>
                </div>
            </div>
        </div>
    </div>
</div>
