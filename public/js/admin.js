/**
 * Admin Dashboard JavaScript
 */

(function() {
    'use strict';

    // ============================================
    // DOM Ready
    // ============================================
    document.addEventListener('DOMContentLoaded', function() {
        initSidebar();
        initDropdowns();
        initAlerts();
        initConfirmDelete();
        initMediaManager();
        initSearchShortcut();
        initFormHelpers();
    });

    // ============================================
    // Sidebar Toggle
    // ============================================
    function initSidebar() {
        const sidebar = document.querySelector('.admin-sidebar');
        const toggle = document.querySelector('.sidebar-toggle');
        const overlay = document.querySelector('.sidebar-overlay');
        const content = document.querySelector('.admin-content');

        if (!sidebar || !toggle) return;

        // Create overlay if it doesn't exist
        let sidebarOverlay = overlay;
        if (!sidebarOverlay) {
            sidebarOverlay = document.createElement('div');
            sidebarOverlay.className = 'sidebar-overlay';
            document.body.appendChild(sidebarOverlay);
        }

        toggle.addEventListener('click', function() {
            sidebar.classList.toggle('show');
            sidebarOverlay.classList.toggle('show');
            document.body.style.overflow = sidebar.classList.contains('show') ? 'hidden' : '';
        });

        sidebarOverlay.addEventListener('click', function() {
            sidebar.classList.remove('show');
            sidebarOverlay.classList.remove('show');
            document.body.style.overflow = '';
        });

        // Close sidebar on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && sidebar.classList.contains('show')) {
                sidebar.classList.remove('show');
                sidebarOverlay.classList.remove('show');
                document.body.style.overflow = '';
            }
        });
    }

    // ============================================
    // Dropdowns (Bootstrap enhancement)
    // ============================================
    function initDropdowns() {
        // Auto-close dropdowns when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.dropdown')) {
                document.querySelectorAll('.dropdown-menu.show').forEach(function(menu) {
                    menu.classList.remove('show');
                });
            }
        });
    }

    // ============================================
    // Alert Auto-dismiss
    // ============================================
    function initAlerts() {
        document.querySelectorAll('.alert-dismissible').forEach(function(alert) {
            setTimeout(function() {
                const closeBtn = alert.querySelector('.btn-close');
                if (closeBtn) {
                    alert.style.transition = 'opacity 0.3s ease';
                    alert.style.opacity = '0';
                    setTimeout(function() {
                        closeBtn.click();
                    }, 300);
                }
            }, 5000);
        });
    }

    // ============================================
    // Confirm Delete
    // ============================================
    function initConfirmDelete() {
        document.querySelectorAll('[data-confirm]').forEach(function(element) {
            element.addEventListener('click', function(e) {
                const message = this.dataset.confirm || 'Are you sure you want to delete this item?';
                if (!confirm(message)) {
                    e.preventDefault();
                    return false;
                }
            });
        });

        // Form submission confirmation
        document.querySelectorAll('form[data-confirm]').forEach(function(form) {
            form.addEventListener('submit', function(e) {
                const message = this.dataset.confirm || 'Are you sure?';
                if (!confirm(message)) {
                    e.preventDefault();
                    return false;
                }
            });
        });
    }

    // ============================================
    // Media Manager
    // ============================================
    function initMediaManager() {
        const uploadZone = document.querySelector('.upload-zone');
        const fileInput = document.getElementById('mediaUpload');

        if (!uploadZone || !fileInput) return;

        // Click to upload
        uploadZone.addEventListener('click', function() {
            fileInput.click();
        });

        // Drag and drop
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(function(eventName) {
            uploadZone.addEventListener(eventName, function(e) {
                e.preventDefault();
                e.stopPropagation();
            });
        });

        ['dragenter', 'dragover'].forEach(function(eventName) {
            uploadZone.addEventListener(eventName, function() {
                uploadZone.classList.add('dragover');
            });
        });

        ['dragleave', 'drop'].forEach(function(eventName) {
            uploadZone.addEventListener(eventName, function() {
                uploadZone.classList.remove('dragover');
            });
        });

        uploadZone.addEventListener('drop', function(e) {
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                fileInput.files = files;
                handleFileUpload(files);
            }
        });

        fileInput.addEventListener('change', function() {
            if (this.files.length > 0) {
                handleFileUpload(this.files);
            }
        });
    }

    function handleFileUpload(files) {
        const uploadForm = document.getElementById('uploadForm');
        if (uploadForm) {
            uploadForm.submit();
        }
    }

    // ============================================
    // Search Shortcut (Ctrl/Cmd + K)
    // ============================================
    function initSearchShortcut() {
        const searchInput = document.querySelector('.header-search input');
        if (!searchInput) return;

        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                searchInput.focus();
            }
        });
    }

    // ============================================
    // Form Helpers
    // ============================================
    function initFormHelpers() {
        // Auto-resize textareas
        document.querySelectorAll('textarea.auto-resize').forEach(function(textarea) {
            textarea.style.overflow = 'hidden';
            textarea.style.resize = 'none';

            function autoResize() {
                textarea.style.height = 'auto';
                textarea.style.height = textarea.scrollHeight + 'px';
            }

            textarea.addEventListener('input', autoResize);
            autoResize();
        });

        // Character counter
        document.querySelectorAll('[data-max-chars]').forEach(function(input) {
            const maxChars = parseInt(input.dataset.maxChars, 10);
            const counter = document.createElement('small');
            counter.className = 'text-muted d-block mt-1';
            counter.textContent = `0 / ${maxChars} characters`;
            input.parentNode.appendChild(counter);

            input.addEventListener('input', function() {
                const remaining = this.value.length;
                counter.textContent = `${remaining} / ${maxChars} characters`;
                counter.classList.toggle('text-danger', remaining > maxChars);
            });
        });

        // Slug generator
        const titleInput = document.getElementById('title_en');
        const slugInput = document.getElementById('slug');

        if (titleInput && slugInput) {
            titleInput.addEventListener('input', function() {
                if (!slugInput.value || slugInput.dataset.autoGenerated === 'true') {
                    slugInput.value = generateSlug(this.value);
                    slugInput.dataset.autoGenerated = 'true';
                }
            });

            slugInput.addEventListener('input', function() {
                this.dataset.autoGenerated = 'false';
            });
        }
    }

    function generateSlug(text) {
        return text
            .toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-')
            .trim();
    }

    // ============================================
    // Utility Functions
    // ============================================

    // Copy to clipboard
    window.copyToClipboard = function(text, button) {
        navigator.clipboard.writeText(text).then(function() {
            const originalText = button.innerHTML;
            button.innerHTML = '<i class="bi bi-check"></i> Copied!';
            setTimeout(function() {
                button.innerHTML = originalText;
            }, 2000);
        });
    };

    // Format date
    window.formatDate = function(dateString) {
        const options = { year: 'numeric', month: 'short', day: 'numeric' };
        return new Date(dateString).toLocaleDateString('en-US', options);
    };

    // Format file size
    window.formatFileSize = function(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    };

    // ============================================
    // DataTable-like Features (Simple)
    // ============================================
    window.initSimpleTable = function(tableId) {
        const table = document.getElementById(tableId);
        if (!table) return;

        const headers = table.querySelectorAll('th[data-sortable]');
        headers.forEach(function(header, index) {
            header.style.cursor = 'pointer';
            header.addEventListener('click', function() {
                sortTable(table, index);
            });
        });
    };

    function sortTable(table, columnIndex) {
        const tbody = table.querySelector('tbody');
        const rows = Array.from(tbody.querySelectorAll('tr'));
        const header = table.querySelectorAll('th')[columnIndex];
        const isAsc = header.classList.contains('sort-asc');

        // Remove sorting classes from all headers
        table.querySelectorAll('th').forEach(function(th) {
            th.classList.remove('sort-asc', 'sort-desc');
        });

        // Sort rows
        rows.sort(function(a, b) {
            const aValue = a.cells[columnIndex].textContent.trim();
            const bValue = b.cells[columnIndex].textContent.trim();

            if (!isNaN(aValue) && !isNaN(bValue)) {
                return isAsc ? bValue - aValue : aValue - bValue;
            }
            return isAsc
                ? bValue.localeCompare(aValue)
                : aValue.localeCompare(bValue);
        });

        // Update header class
        header.classList.add(isAsc ? 'sort-desc' : 'sort-asc');

        // Re-append rows
        rows.forEach(function(row) {
            tbody.appendChild(row);
        });
    }

    // ============================================
    // Toast Notifications
    // ============================================
    window.showToast = function(message, type) {
        type = type || 'info';

        const toastContainer = document.getElementById('toastContainer') || createToastContainer();

        const toast = document.createElement('div');
        toast.className = `toast align-items-center text-white bg-${type} border-0`;
        toast.setAttribute('role', 'alert');
        toast.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">${message}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        `;

        toastContainer.appendChild(toast);

        const bsToast = new bootstrap.Toast(toast, { delay: 3000 });
        bsToast.show();

        toast.addEventListener('hidden.bs.toast', function() {
            toast.remove();
        });
    };

    function createToastContainer() {
        const container = document.createElement('div');
        container.id = 'toastContainer';
        container.className = 'toast-container position-fixed bottom-0 end-0 p-3';
        container.style.zIndex = '1100';
        document.body.appendChild(container);
        return container;
    }

    // ============================================
    // Loading Overlay
    // ============================================
    window.showLoading = function(text) {
        text = text || 'Loading...';

        const overlay = document.createElement('div');
        overlay.id = 'loadingOverlay';
        overlay.className = 'position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center';
        overlay.style.cssText = 'background: rgba(255,255,255,0.9); z-index: 9999;';
        overlay.innerHTML = `
            <div class="text-center">
                <div class="spinner-border text-primary mb-3" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mb-0 text-muted">${text}</p>
            </div>
        `;

        document.body.appendChild(overlay);
    };

    window.hideLoading = function() {
        const overlay = document.getElementById('loadingOverlay');
        if (overlay) {
            overlay.remove();
        }
    };

})();
