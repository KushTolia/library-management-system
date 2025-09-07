function initSidebarToggle() {
    const sidebarCollapseBtn = document.getElementById('sidebarCollapseBtn');
    const appWrapper = document.getElementById('app-wrapper');

    if (!sidebarCollapseBtn || !appWrapper) {
        return; // Do nothing if the elements aren't on the page
    }

    function toggleSidebar() {
        appWrapper.classList.toggle('sidebar-collapsed');
        const isCollapsed = appWrapper.classList.contains('sidebar-collapsed');
        localStorage.setItem('sidebarState', isCollapsed ? 'collapsed' : 'expanded');
    }

    if (window.innerWidth >= 992 && localStorage.getItem('sidebarState') === 'collapsed') {
        appWrapper.classList.add('sidebar-collapsed');
    }

    sidebarCollapseBtn.addEventListener('click', toggleSidebar);
}

document.addEventListener('DOMContentLoaded', initSidebarToggle);