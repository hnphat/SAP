/**
 * Enhanced Sidebar & Theme Controller (Giao diện 2 & Giao diện 3)
 * - Chuyển icon menu cha sang Lucide đồng nhất (20px) & Chevron xoay
 * - Tự động nhận diện Active cho Submenu & giữ Active Menu cha
 * - Quản lý chế độ Sáng/Tối & Bật/Tắt hiệu ứng mùa xuân (cho Giao diện 3)
 */
(function () {
    var body = document.body;
    var isModern = body.classList.contains('theme-modern');
    var isSpring = body.classList.contains('theme-spring');
    if (!isModern && !isSpring) return;

    var ICON_MAP = {
        'fa-cog': 'settings',
        'fa-dollar-sign': 'briefcase',
        'fa-servicestack': 'wrench',
        'fa-shield-alt': 'shield-check',
        'fa-car': 'warehouse',
        'fa-car-side': 'car',
        'fa-money-check-alt': 'wallet',
        'fa-person-booth': 'users',
        'fa-address-book': 'building-2',
        'fa-binoculars': 'bar-chart-3',
        'fa-cannabis': 'check-square',
        'fa-mail-bulk': 'mail',
        'fa-history': 'history',
        'fa-th': 'scan-face'
    };

    function getLucideName(iconEl) {
        if (!iconEl) return 'circle-dot';
        var classes = iconEl.className.split(/\s+/);
        for (var i = 0; i < classes.length; i++) {
            if (ICON_MAP[classes[i]]) {
                return ICON_MAP[classes[i]];
            }
        }
        return 'folder';
    }

    function applySpringPreferences() {
        if (!isSpring) return;

        var springMode = localStorage.getItem('hag_spring_mode') || 'light';
        var springFx = localStorage.getItem('hag_spring_fx');
        if (springFx === null) springFx = 'on';

        if (springMode === 'dark') {
            body.classList.add('spring-dark');
        } else {
            body.classList.remove('spring-dark');
        }

        if (springFx === 'off') {
            body.classList.add('spring-fx-off');
        } else {
            body.classList.remove('spring-fx-off');
        }

        var btnMode = document.getElementById('btnSpringModeToggle');
        var btnFx = document.getElementById('btnSpringFxToggle');

        if (btnMode) {
            btnMode.innerHTML = springMode === 'dark'
                ? '<i data-lucide="sun" style="width:17px;height:17px;"></i>'
                : '<i data-lucide="moon" style="width:17px;height:17px;"></i>';
            btnMode.setAttribute('title', springMode === 'dark' ? 'Chuyển sang nền Sáng ấm' : 'Chuyển sang nền Tối sang trọng');
        }
        if (btnFx) {
            btnFx.style.opacity = springFx === 'off' ? '0.45' : '1';
            btnFx.setAttribute('title', springFx === 'off' ? 'Bật hiệu ứng hoa xuân' : 'Tắt hiệu ứng hoa xuân');
        }
    }

    function initEnhancedTheme() {
        var sidebarNav = document.querySelector('.main-sidebar .sidebar > nav');
        if (sidebarNav) {
            // 1. Ẩn các <li> rỗng (do phân quyền) để giữ khoảng cách đều
            var topItems = sidebarNav.querySelectorAll('.nav-sidebar > .nav-item');
            topItems.forEach(function (li) {
                var directLink = li.querySelector(':scope > a.nav-link');
                if (!directLink) {
                    li.style.display = 'none';
                    return;
                }

                var oldIcon = directLink.querySelector(':scope > i.nav-icon');
                if (oldIcon) {
                    var lucideName = getLucideName(oldIcon);
                    var wrap = document.createElement('span');
                    wrap.className = 'lucide-icon-wrap';
                    wrap.innerHTML = '<i data-lucide="' + lucideName + '"></i>';
                    oldIcon.parentNode.replaceChild(wrap, oldIcon);
                }
            });

            // 2. Thay mũi tên đóng/mở bằng Lucide chevron-right
            var arrows = sidebarNav.querySelectorAll('i.right.fa-angle-left');
            arrows.forEach(function (arrow) {
                var chev = document.createElement('span');
                chev.className = 'lucide-chevron';
                chev.innerHTML = '<i data-lucide="chevron-right"></i>';
                arrow.parentNode.replaceChild(chev, arrow);
            });

            // 3. Tự động đánh dấu Active cho Submenu & giữ Active cho Menu cha
            var currentUrl = window.location.origin + window.location.pathname.replace(/\/+$/, '');
            var allLinks = sidebarNav.querySelectorAll('a.nav-link[href]');
            allLinks.forEach(function (link) {
                var href = link.getAttribute('href');
                if (!href || href === '#') return;
                try {
                    var linkUrl = new URL(href, window.location.origin);
                    var normalizedLink = linkUrl.origin + linkUrl.pathname.replace(/\/+$/, '');
                    if (normalizedLink === currentUrl) {
                        link.classList.add('active');
                        var parentLi = link.closest('li.nav-item');
                        while (parentLi) {
                            var parentTree = parentLi.parentElement;
                            if (parentTree && parentTree.classList.contains('nav-treeview')) {
                                var ownerLi = parentTree.closest('li.nav-item');
                                if (ownerLi) {
                                    ownerLi.classList.add('menu-open');
                                    var ownerLink = ownerLi.querySelector(':scope > a.nav-link');
                                    if (ownerLink) {
                                        ownerLink.classList.add('active');
                                    }
                                    parentTree.style.display = 'block';
                                    parentLi = ownerLi;
                                    continue;
                                }
                            }
                            break;
                        }
                    }
                } catch (e) {
                    // Bỏ qua URL không hợp lệ
                }
            });
        }

        // 4. Khởi tạo tùy chọn Spring Luxury (nếu đang ở Theme 3)
        if (isSpring) {
            applySpringPreferences();

            var btnMode = document.getElementById('btnSpringModeToggle');
            if (btnMode) {
                btnMode.addEventListener('click', function (e) {
                    e.preventDefault();
                    var nextMode = body.classList.contains('spring-dark') ? 'light' : 'dark';
                    localStorage.setItem('hag_spring_mode', nextMode);
                    applySpringPreferences();
                    if (window.lucide && typeof window.lucide.createIcons === 'function') {
                        window.lucide.createIcons();
                    }
                });
            }

            var btnFx = document.getElementById('btnSpringFxToggle');
            if (btnFx) {
                btnFx.addEventListener('click', function (e) {
                    e.preventDefault();
                    var nextFx = body.classList.contains('spring-fx-off') ? 'on' : 'off';
                    localStorage.setItem('hag_spring_fx', nextFx);
                    applySpringPreferences();
                });
            }
        }

        // 5. Render Lucide SVG
        if (window.lucide && typeof window.lucide.createIcons === 'function') {
            window.lucide.createIcons();
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initEnhancedTheme);
    } else {
        initEnhancedTheme();
    }
})();
