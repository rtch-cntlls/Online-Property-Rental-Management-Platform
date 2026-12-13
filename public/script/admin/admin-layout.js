document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.getElementById('adminSidebar');
    const toggleBtn = document.getElementById('adminSidebarToggleBtn');
    const closeBtn = document.getElementById('adminSidebarCloseBtn');
    const backdrop = document.getElementById('adminSidebarBackdrop');

    if (!sidebar) {
        return;
    }

    function openSidebar() {
        sidebar.classList.add('is-open');
        if (backdrop) {
            backdrop.classList.add('is-open');
        }
        document.body.style.overflow = 'hidden';
    }

    function closeSidebar() {
        sidebar.classList.remove('is-open');
        if (backdrop) {
            backdrop.classList.remove('is-open');
        }
        document.body.style.overflow = '';
    }

    if (toggleBtn) {
        toggleBtn.addEventListener('click', openSidebar);
    }

    if (closeBtn) {
        closeBtn.addEventListener('click', closeSidebar);
    }

    if (backdrop) {
        backdrop.addEventListener('click', closeSidebar);
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && sidebar.classList.contains('is-open')) {
            closeSidebar();
        }
    });

    sidebar.querySelectorAll('.admin-nav-link').forEach(function (link) {
        link.addEventListener('click', function () {
            if (window.innerWidth < 992) {
                closeSidebar();
            }
        });
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth >= 992) {
            sidebar.classList.remove('is-open');
            if (backdrop) {
                backdrop.classList.remove('is-open');
            }
            document.body.style.overflow = '';
        }
    });
});