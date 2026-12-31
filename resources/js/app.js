// Sidebar (desktop & mobile) & core UI interactions
document.addEventListener('DOMContentLoaded', function () {
    const sidebarToggle = document.getElementById('sidebar-toggle');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    const desktopMedia = window.matchMedia('(min-width: 64rem)');

    const syncToggleState = () => {
        if (!sidebarToggle || !sidebar) return;
        const isOpen = desktopMedia.matches
            ? !document.body.classList.contains('sidebar-collapsed')
            : sidebar.classList.contains('open');
        sidebarToggle.setAttribute('aria-expanded', String(isOpen));
        sidebarToggle.setAttribute('aria-label', isOpen ? 'Tutup menu portal' : 'Buka menu portal');
    };

    const setMobileSidebarOpen = (open) => {
        sidebar?.classList.toggle('open', open);
        overlay?.classList.toggle('active', open);
        syncToggleState();
    };

    if (sidebarToggle && sidebar) {
        syncToggleState();

        sidebar.querySelectorAll('.sidebar-link').forEach((link) => {
            if (!link.hasAttribute('title')) {
                const label = link.querySelector('span:not(.sidebar-badge)')?.textContent?.trim();
                if (label) link.setAttribute('title', label);
            }
        });
        const logoutBtn = sidebar.querySelector('.sidebar-footer button');
        if (logoutBtn && !logoutBtn.hasAttribute('title')) {
            logoutBtn.setAttribute('title', 'Keluar');
        }

        const closeMobileSidebar = () => {
            setMobileSidebarOpen(false);
            sidebarToggle.focus();
        };

        sidebarToggle.addEventListener('click', () => {
            if (desktopMedia.matches) {
                const collapsed = document.body.classList.toggle('sidebar-collapsed');
                try {
                    localStorage.setItem('siakad_sidebar_collapsed', collapsed ? '1' : '0');
                } catch (e) {}
                syncToggleState();
                return;
            }

            const open = !sidebar.classList.contains('open');
            setMobileSidebarOpen(open);
            if (open) (sidebar.querySelector('.sidebar-link.active') ?? sidebar.querySelector('a'))?.focus();
        });

        overlay?.addEventListener('click', closeMobileSidebar);
        desktopMedia.addEventListener('change', () => setMobileSidebarOpen(false));
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !desktopMedia.matches && sidebar.classList.contains('open')) {
                closeMobileSidebar();
            }
        });
    }

    // Profile Dropdown Toggle
    const profileBtn = document.getElementById('profile-dropdown-btn');
    const profileMenu = document.getElementById('profile-menu');
    const profileArrow = document.getElementById('profile-dropdown-arrow');

    if (profileBtn && profileMenu) {
        const showMenu = () => {
            profileMenu.classList.remove('hidden');
            profileBtn.setAttribute('aria-expanded', 'true');
            if (profileArrow) profileArrow.classList.add('rotate-180');
        };

        const hideMenu = () => {
            profileMenu.classList.add('hidden');
            profileBtn.setAttribute('aria-expanded', 'false');
            if (profileArrow) profileArrow.classList.remove('rotate-180');
        };

        profileBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            if (profileMenu.classList.contains('hidden')) {
                showMenu();
            } else {
                hideMenu();
            }
        });

        document.addEventListener('click', function (e) {
            if (!profileMenu.classList.contains('hidden')) {
                if (!profileBtn.contains(e.target) && !profileMenu.contains(e.target)) {
                    hideMenu();
                }
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                hideMenu();
            }
        });
    }

    // Auto-dismiss flash messages
    document.querySelectorAll('[data-flash]').forEach(el => {
        setTimeout(() => {
            el.style.transition = 'opacity 0.25s ease';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 260);
        }, 5000);
    });

    // Confirm delete dialogs
    document.querySelectorAll('[data-confirm]').forEach(el => {
        el.addEventListener('click', function (e) {
            const message = this.getAttribute('data-confirm') || 'Yakin ingin menghapus data ini?';
            if (!confirm(message)) {
                e.preventDefault();
                return false;
            }
        });
    });

    // Form submit with loading state
    document.querySelectorAll('form[data-loading]').forEach(form => {
        form.addEventListener('submit', function () {
            const btn = this.querySelector('[type="submit"]');
            if (btn) {
                btn.disabled = true;
                btn.textContent = 'Menyimpan...';
            }
        });
    });

    // Numeric & Phone Input Enforcer
    document.addEventListener('input', function (e) {
        const target = e.target;
        if (!target || target.tagName !== 'INPUT') return;

        const name = target.getAttribute('name') || '';
        const isNumeric = target.matches('input[data-numeric-only], input[inputmode="numeric"]') ||
            ['nis', 'nisn', 'nip', 'nomor', 'kapasitas', 'urutan_jam', 'bobot_harian', 'bobot_uts', 'bobot_uas', 'radius_meter', 'max_accuracy_meter'].includes(name);

        const isTel = target.matches('input[data-tel-only], input[type="tel"]') ||
            ['no_telepon', 'no_telepon_ortu', 'telepon', 'hp'].includes(name);

        const isDecimal = target.matches('input[data-decimal-only]') ||
            ['kkm', 'nilai_uts', 'nilai_uas', 'nilai'].includes(name);

        if (isNumeric) {
            target.value = target.value.replace(/[^0-9]/g, '');
        } else if (isTel) {
            target.value = target.value.replace(/[^0-9+]/g, '');
        } else if (isDecimal) {
            let val = target.value.replace(/[^0-9.]/g, '');
            const parts = val.split('.');
            if (parts.length > 2) {
                val = parts[0] + '.' + parts.slice(1).join('');
            }
            target.value = val;
        }
    });

    document.addEventListener('keydown', function (e) {
        const target = e.target;
        if (!target || target.tagName !== 'INPUT') return;

        const name = target.getAttribute('name') || '';
        const isStrictDigits = target.matches('input[data-numeric-only], input[inputmode="numeric"]') ||
            ['nis', 'nisn', 'nip', 'nomor', 'kapasitas', 'urutan_jam', 'bobot_harian', 'bobot_uts', 'bobot_uas', 'radius_meter', 'max_accuracy_meter'].includes(name);

        if (isStrictDigits) {
            if (['Backspace', 'Delete', 'Tab', 'ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown', 'Enter', 'Home', 'End'].includes(e.key) ||
                (e.ctrlKey || e.metaKey)) {
                return;
            }
            if (!/^[0-9]$/.test(e.key)) {
                e.preventDefault();
            }
        }
    });
});

const publicMenu = document.querySelector('[data-public-menu]');
if (publicMenu) {
    const navigation = document.getElementById(publicMenu.getAttribute('aria-controls'));
    const mobileLayout = window.matchMedia('(max-width: 45rem)');
    const showNavigation = (open) => {
        navigation.toggleAttribute('data-open', open);
        publicMenu.setAttribute('aria-expanded', String(open));
        publicMenu.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
    };

    navigation.setAttribute('data-menu-ready', '');
    publicMenu.setAttribute('data-menu-ready', '');
    publicMenu.addEventListener('click', () => showNavigation(!navigation.hasAttribute('data-open')));
    navigation.addEventListener('click', (event) => {
        if (mobileLayout.matches && event.target.closest('a')) {
            showNavigation(false);
            publicMenu.focus({ preventScroll: true });
        }
    });
    mobileLayout.addEventListener('change', () => showNavigation(false));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && navigation.hasAttribute('data-open')) {
            showNavigation(false);
            publicMenu.focus();
        }
    });
}

const loginForm = document.querySelector('[data-login-form]');
if (loginForm) {
    const password = loginForm.elements.password;
    const togglePassword = loginForm.querySelector('[data-password-toggle]');
    togglePassword.hidden = false;
    togglePassword.addEventListener('click', () => {
        const show = password.type === 'password';
        password.type = show ? 'text' : 'password';
        togglePassword.textContent = show ? 'Sembunyikan' : 'Lihat';
    });

    const demo = document.getElementById('demo');
    demo.addEventListener('click', (event) => {
        const account = event.target.closest('[data-demo-email]');
        if (!account) return;

        loginForm.elements.email.value = account.dataset.demoEmail;
        password.value = account.dataset.demoPassword;
        document.getElementById('demo-help').textContent = 'Akun demo ' + account.textContent + ' sudah diisi. Klik Masuk untuk melanjutkan.';
        loginForm.querySelector('[type="submit"]').focus();
    });
}
