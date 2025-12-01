<aside class="admin-sidebar">
    <div class="sidebar-header">
        <a href="<?= base_url('admin') ?>" class="sidebar-brand">
            <i class="bi bi-grid-fill me-2"></i>
            <span>Admin Panel</span>
        </a>
        <button class="sidebar-toggle d-lg-none" id="sidebarToggle">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <nav class="sidebar-nav">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link <?= uri_string() === 'admin' || uri_string() === 'admin/dashboard' ? 'active' : '' ?>" href="<?= base_url('admin/dashboard') ?>">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="nav-section">Content</li>

            <li class="nav-item">
                <a class="nav-link <?= strpos(uri_string(), 'admin/pages') !== false ? 'active' : '' ?>" href="<?= base_url('admin/pages') ?>">
                    <i class="bi bi-file-earmark-text"></i>
                    <span>Pages</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link <?= strpos(uri_string(), 'admin/media') !== false ? 'active' : '' ?>" href="<?= base_url('admin/media') ?>">
                    <i class="bi bi-images"></i>
                    <span>Media</span>
                </a>
            </li>

            <li class="nav-section">Communication</li>

            <li class="nav-item">
                <a class="nav-link <?= strpos(uri_string(), 'admin/contacts') !== false ? 'active' : '' ?>" href="<?= base_url('admin/contacts') ?>">
                    <i class="bi bi-envelope"></i>
                    <span>Messages</span>
                    <?php if ($unreadMessages > 0): ?>
                        <span class="badge bg-danger ms-auto"><?= $unreadMessages ?></span>
                    <?php endif; ?>
                </a>
            </li>

            <li class="nav-section">Settings</li>

            <li class="nav-item">
                <a class="nav-link <?= strpos(uri_string(), 'admin/settings') !== false ? 'active' : '' ?>" href="<?= base_url('admin/settings') ?>">
                    <i class="bi bi-gear"></i>
                    <span>Settings</span>
                </a>
            </li>

            <?php if ($admin['role'] === 'admin'): ?>
            <li class="nav-item">
                <a class="nav-link <?= strpos(uri_string(), 'admin/users') !== false ? 'active' : '' ?>" href="<?= base_url('admin/users') ?>">
                    <i class="bi bi-people"></i>
                    <span>Users</span>
                </a>
            </li>
            <?php endif; ?>
        </ul>
    </nav>

    <div class="sidebar-footer">
        <a href="<?= base_url('en/') ?>" target="_blank" class="btn btn-outline-light btn-sm w-100">
            <i class="bi bi-box-arrow-up-right me-1"></i> View Site
        </a>
    </div>
</aside>

<!-- Mobile Overlay -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>
