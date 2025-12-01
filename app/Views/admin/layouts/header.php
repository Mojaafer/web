<header class="admin-header">
    <div class="d-flex align-items-center">
        <button class="sidebar-toggle-btn d-lg-none me-3" id="mobileSidebarToggle">
            <i class="bi bi-list"></i>
        </button>
        <h1 class="admin-page-title mb-0"><?= esc($pageTitle ?? 'Dashboard') ?></h1>
    </div>

    <div class="header-actions">
        <!-- Quick Actions -->
        <div class="dropdown me-3">
            <button class="btn btn-light btn-sm" data-bs-toggle="dropdown">
                <i class="bi bi-plus-lg me-1"></i> New
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="<?= base_url('admin/pages/create') ?>"><i class="bi bi-file-earmark-plus me-2"></i>New Page</a></li>
                <li><a class="dropdown-item" href="<?= base_url('admin/media') ?>"><i class="bi bi-upload me-2"></i>Upload Media</a></li>
            </ul>
        </div>

        <!-- User Menu -->
        <div class="dropdown">
            <button class="btn btn-light btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                <div class="avatar-sm bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center me-2" style="width: 28px; height: 28px;">
                    <?= strtoupper(substr($admin['name'] ?: $admin['username'], 0, 1)) ?>
                </div>
                <span class="d-none d-md-inline"><?= esc($admin['name'] ?: $admin['username']) ?></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li class="dropdown-header">
                    <small class="text-muted"><?= esc($admin['email']) ?></small>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="<?= base_url('admin/profile') ?>"><i class="bi bi-person me-2"></i>Profile</a></li>
                <li><a class="dropdown-item" href="<?= base_url('admin/settings') ?>"><i class="bi bi-gear me-2"></i>Settings</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger" href="<?= base_url('admin/logout') ?>"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
            </ul>
        </div>
    </div>
</header>
