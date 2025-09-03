document.addEventListener('DOMContentLoaded', () => {
    // Mobile menu toggle
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const mobileMenu = document.getElementById('mobile-menu');
    
    if (mobileMenuButton && mobileMenu) {
        mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    }
    
    // Mobile dropdown toggles
    const mobileDropdownToggles = document.querySelectorAll('.mobile-dropdown-toggle');
    const mobileDropdownSubToggles = document.querySelectorAll('.mobile-dropdown-sub-toggle');
    
    // Toggle mobile dropdown menus
    if (mobileDropdownToggles.length > 0) {
        mobileDropdownToggles.forEach(toggle => {
            toggle.addEventListener('click', function(e) {
                e.stopPropagation();
                const menu = this.nextElementSibling;
                if (menu) {
                    menu.classList.toggle('hidden');
                    
                    // Close all other dropdowns at this level
                    document.querySelectorAll('.mobile-dropdown-menu').forEach(otherMenu => {
                        if (otherMenu !== menu) {
                            otherMenu.classList.add('hidden');
                        }
                    });
                }
            });
        });
    }
    
    // Toggle mobile sub-dropdown menus
    if (mobileDropdownSubToggles.length > 0) {
        mobileDropdownSubToggles.forEach(toggle => {
            toggle.addEventListener('click', function(e) {
                e.stopPropagation();
                const submenu = this.nextElementSibling;
                if (submenu) {
                    submenu.classList.toggle('hidden');
                    const parentMenu = this.closest('.mobile-dropdown-menu');
                    if (parentMenu) {
                        parentMenu.querySelectorAll('.mobile-dropdown-submenu').forEach(otherSubmenu => {
                            if (otherSubmenu !== submenu) {
                                otherSubmenu.classList.add('hidden');
                            }
                        });
                    }
                }
            });
        });
    }
    
    // Close all menus when clicking outside
    if (mobileMenuButton && mobileMenu) {
        document.addEventListener('click', (e) => {
            if (!mobileMenuButton.contains(e.target) && !mobileMenu.contains(e.target)) {
                mobileMenu.classList.add('hidden');
                document.querySelectorAll('.mobile-dropdown-menu, .mobile-dropdown-submenu').forEach(menu => {
                    menu.classList.add('hidden');
                });
            }
        });
    }

    // Desktop dropdown functionality
    const desktopDropdowns = document.querySelectorAll('.desktop-dropdown');
    const desktopSubDropdowns = document.querySelectorAll('.desktop-dropdown-sub');
    
    if (desktopDropdowns.length > 0) {
        desktopDropdowns.forEach(dropdown => {
            const button = dropdown.querySelector('button');
            const menu = dropdown.querySelector('.desktop-dropdown-menu');
            
            if (button && menu) {
                button.addEventListener('click', (e) => {
                    e.stopPropagation();
                    menu.classList.toggle('hidden');
                    
                    // Close other dropdowns
                    document.querySelectorAll('.desktop-dropdown-menu').forEach(otherMenu => {
                        if (otherMenu !== menu) {
                            otherMenu.classList.add('hidden');
                        }
                    });
                });
            }
        });
    }
    
    if (desktopSubDropdowns.length > 0) {
        desktopSubDropdowns.forEach(subDropdown => {
            const button = subDropdown.querySelector('button');
            const submenu = subDropdown.querySelector('.desktop-dropdown-submenu');
            
            if (button && submenu) {
                button.addEventListener('mouseenter', () => {
                    submenu.classList.remove('hidden');
                });
                
                subDropdown.addEventListener('mouseleave', () => {
                    submenu.classList.add('hidden');
                });
            }
        });
    }
    
    // Close all dropdowns when clicking outside
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.desktop-dropdown')) {
            document.querySelectorAll('.desktop-dropdown-menu').forEach(menu => {
                menu.classList.add('hidden');
            });
        }
    });

    // User menu toggle (if exists)
    const userMenuButton = document.getElementById('userMenuButton');
    const userMenu = document.getElementById('userMenu');
    
    if (userMenuButton && userMenu) {
        userMenuButton.addEventListener('click', function() {
            userMenu.classList.toggle('hidden');
        });
        document.addEventListener('click', function(event) {
            if (!userMenuButton.contains(event.target) && !userMenu.contains(event.target)) {
                userMenu.classList.add('hidden');
            }
        });
    }

    // Tab switching functionality
    const tabs = document.querySelectorAll('nav a');
    if (tabs.length > 0) {
        tabs.forEach(tab => {
            tab.addEventListener('click', function(e) {
                if (this.getAttribute('href') !== '#') {
                    tabs.forEach(t => t.classList.remove('tab-active', 'text-blue-600', 'font-medium'));
                    this.classList.add('tab-active', 'text-blue-600', 'font-medium');
                }
            });
        });
    }
});