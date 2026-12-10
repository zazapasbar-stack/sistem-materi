(function () {
    const THEME_KEY = 'edumateri_theme';
    const LUXURY_KEY = 'edumateri_luxury';

    function applyTheme(theme) {
        document.documentElement.setAttribute('data-theme', theme);
        const sunIcon = document.getElementById('theme-icon-sun');
        const moonIcon = document.getElementById('theme-icon-moon');
        if (sunIcon && moonIcon) {
            sunIcon.style.display = theme === 'dark' ? 'block' : 'none';
            moonIcon.style.display = theme === 'dark' ? 'none' : 'block';
        }
    }

    function applyLuxury(preset) {
        document.documentElement.setAttribute('data-luxury', preset);
        document.querySelectorAll('[data-luxury-choice]').forEach(function (btn) {
            btn.classList.toggle('active', btn.getAttribute('data-luxury-choice') === preset);
        });
    }

    applyTheme(localStorage.getItem(THEME_KEY) || 'light');
    applyLuxury(localStorage.getItem(LUXURY_KEY) || 'royal');

    document.addEventListener('DOMContentLoaded', function () {
        applyTheme(localStorage.getItem(THEME_KEY) || 'light');
        applyLuxury(localStorage.getItem(LUXURY_KEY) || 'royal');

        // Light/Dark toggle
        const themeToggle = document.getElementById('theme-toggle-btn');
        if (themeToggle) {
            themeToggle.addEventListener('click', function () {
                const current = document.documentElement.getAttribute('data-theme') || 'light';
                const next = current === 'dark' ? 'light' : 'dark';
                localStorage.setItem(THEME_KEY, next);
                applyTheme(next);
            });
        }

        // Luxury preset swatches
        document.querySelectorAll('[data-luxury-choice]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const preset = btn.getAttribute('data-luxury-choice');
                localStorage.setItem(LUXURY_KEY, preset);
                applyLuxury(preset);
            });
        });

        // Dropdown toggles (Theme Palette & Notification Bell)
        document.querySelectorAll('[data-dropdown-toggle]').forEach(function (trigger) {
            trigger.addEventListener('click', function (e) {
                e.stopPropagation();
                const targetId = trigger.getAttribute('data-dropdown-toggle');
                const target = document.getElementById(targetId);
                document.querySelectorAll('.dropdown-menu.open').forEach(function (menu) {
                    if (menu.id !== targetId) menu.classList.remove('open');
                });
                if (target) target.classList.toggle('open');
            });
        });

        document.addEventListener('click', function (e) {
            if (!e.target.closest('.dropdown-box')) {
                document.querySelectorAll('.dropdown-menu.open').forEach(function (m) {
                    m.classList.remove('open');
                });
            }
        });

        // Mobile sidebar drawer
        const menuBtn = document.getElementById('mobile-menu-btn');
        const sidebar = document.getElementById('app-sidebar');
        const overlay = document.getElementById('sidebar-overlay');

        if (menuBtn && sidebar && overlay) {
            menuBtn.addEventListener('click', function () {
                sidebar.classList.toggle('open');
                overlay.classList.toggle('open');
            });

            overlay.addEventListener('click', function () {
                sidebar.classList.remove('open');
                overlay.classList.remove('open');
            });
        }

        // Command Palette (Ctrl + K)
        const cmdModal = document.getElementById('cmd-palette-modal');
        const cmdOpenBtn = document.getElementById('cmd-open-btn');
        const cmdSearchInput = document.getElementById('cmd-search-input');

        function openCmd() {
            if (!cmdModal) return;
            cmdModal.classList.add('open');
            if (cmdSearchInput) {
                cmdSearchInput.value = '';
                filterCmdItems('');
                setTimeout(() => cmdSearchInput.focus(), 40);
            }
        }

        function closeCmd() {
            if (cmdModal) cmdModal.classList.remove('open');
        }

        function filterCmdItems(q) {
            const term = q.trim().toLowerCase();
            document.querySelectorAll('[data-cmd-item]').forEach(function (el) {
                const text = el.textContent.toLowerCase();
                el.style.display = text.includes(term) ? 'flex' : 'none';
            });
        }

        if (cmdOpenBtn) cmdOpenBtn.addEventListener('click', openCmd);
        if (cmdModal) {
            cmdModal.addEventListener('click', function (e) {
                if (e.target === cmdModal) closeCmd();
            });
        }
        if (cmdSearchInput) {
            cmdSearchInput.addEventListener('input', function () {
                filterCmdItems(cmdSearchInput.value);
            });
        }

        document.addEventListener('keydown', function (e) {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                openCmd();
            } else if (e.key === 'Escape') {
                closeCmd();
            }
        });

        // Interactive Drag & Drop file uploader
        document.querySelectorAll('[data-dropzone]').forEach(function (zone) {
            const input = zone.querySelector('input[type="file"]');
            const previewList = document.getElementById(zone.getAttribute('data-preview-id'));
            if (!input) return;

            function renderFiles(fileList) {
                if (!previewList) return;
                previewList.innerHTML = '';
                Array.from(fileList).forEach(function (file) {
                    const sizeKB = file.size < 1048576
                        ? Math.round(file.size / 1024) + ' KB'
                        : (file.size / 1048576).toFixed(2) + ' MB';

                    const item = document.createElement('div');
                    item.className = 'file-chip';
                    item.innerHTML =
                        '<div style="display:flex;align-items:center;gap:8px;min-width:0;">' +
                        '<span class="badge badge-indigo">File</span>' +
                        '<span style="font-weight:600;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"></span>' +
                        '</div>' +
                        '<span style="color:var(--text-muted);font-size:12px;flex-shrink:0;">' + sizeKB + '</span>';
                    item.querySelector('span:nth-child(2)').textContent = file.name;
                    previewList.appendChild(item);
                });
            }

            zone.addEventListener('click', function (e) {
                if (e.target !== input) input.click();
            });

            zone.addEventListener('dragover', function (e) {
                e.preventDefault();
                zone.classList.add('dragover');
            });

            zone.addEventListener('dragleave', function () {
                zone.classList.remove('dragover');
            });

            zone.addEventListener('drop', function (e) {
                e.preventDefault();
                zone.classList.remove('dragover');
                if (e.dataTransfer.files.length) {
                    input.files = e.dataTransfer.files;
                    renderFiles(input.files);
                }
            });

            input.addEventListener('change', function () {
                renderFiles(input.files);
            });
        });
    });
})();
