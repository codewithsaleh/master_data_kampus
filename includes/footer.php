<?php if (!defined('BASE_URL')) die('Akses langsung tidak diizinkan!'); ?>
</main>
        <footer class="mt-auto py-6 px-8 border-t border-gray-800 text-center text-gray-500 text-sm">
            &copy; 2026 Sistem Informasi Kampus Terintegrasi. All rights reserved.
        </footer>
    </div>

    <script>
        function toggleMenu(menuId) {
            const menu = document.getElementById(menuId);
            const arrow = document.getElementById('arrow-' + menuId);
            
            // Close other open menus (excluding parents of the current menu)
            document.querySelectorAll('[id^="menu-"]').forEach(el => {
                if (el.id !== menuId && !el.classList.contains('hidden') && !el.contains(menu)) {
                    el.classList.add('hidden');
                    const otherArrow = document.getElementById('arrow-' + el.id);
                    if (otherArrow) otherArrow.classList.remove('rotate-180');
                }
            });

            // Toggle current menu
            if (menu.classList.contains('hidden')) {
                menu.classList.remove('hidden');
                arrow.classList.add('rotate-180');
            } else {
                menu.classList.add('hidden');
                arrow.classList.remove('rotate-180');
            }
        }
        
        // Open the menu that contains the current page (simple active state logic)
        document.addEventListener("DOMContentLoaded", function() {
            const currentUrl = window.location.href;
            
            document.querySelectorAll('[id^="menu-"] a').forEach(link => {
                if (currentUrl.includes(link.href)) {
                    // This link is active
                    link.classList.add('text-blue-400', 'border-blue-500');
                    link.classList.remove('border-transparent');
                    
                    // Open parent menu
                    const parentMenu = link.closest('[id^="menu-"]');
                    if (parentMenu) {
                        parentMenu.classList.remove('hidden');
                        const arrow = document.getElementById('arrow-' + parentMenu.id);
                        if (arrow) arrow.classList.add('rotate-180');
                    }
                }
            });
        });
    </script>
</body>
</html>