</div> <!-- tutup Right Content (flex-col) -->
</div> <!-- tutup Wrapper Utama (flex min-h-screen w-full) -->

<script>
    // Dark / Light Mode
    document.getElementById('theme-toggle').addEventListener('click', () => {
        const isDark = document.documentElement.classList.toggle('dark');
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
    });

    // Sidebar Toggle (Desktop & Mobile)
    const sidebar = document.getElementById('app-sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');
    const toggleBtn = document.getElementById('sidebar-toggle-btn');

    function isDesktop() {
        return window.innerWidth >= 1024; // lg
    }

    function toggleSidebar() {
        if (isDesktop()) {
            const willHide = !sidebar.classList.contains('hidden');
            sidebar.classList.toggle('hidden', willHide);
            sidebar.classList.toggle('lg:flex', !willHide);
            if (willHide) {
                sidebar.dataset.manualHidden = '1';
            } else {
                delete sidebar.dataset.manualHidden;
            }
        } else {
            const isOpen = !sidebar.classList.contains('hidden');
            sidebar.classList.toggle('hidden', isOpen);
            backdrop.classList.toggle('hidden', isOpen);
        }
    }

    toggleBtn.addEventListener('click', toggleSidebar);
    backdrop.addEventListener('click', toggleSidebar);

    // Sinkronkan saat ukuran layar di-resize
    window.addEventListener('resize', () => {
        if (isDesktop()) {
            backdrop.classList.add('hidden');
            if (!sidebar.dataset.manualHidden) {
                sidebar.classList.remove('hidden');
                sidebar.classList.add('lg:flex');
            }
        } else {
            sidebar.classList.remove('lg:flex');
            sidebar.classList.add('hidden');
            backdrop.classList.add('hidden');
        }
    });
</script>
</body>

</html>