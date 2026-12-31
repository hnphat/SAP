/**
 * Giao diện 2 (Dark Navy Premium) - Interactive Enhancement
 * Chỉ chạy khi body có class .theme-modern; không thay đổi routing hay phân quyền.
 */
(function () {
    if (!document.body.classList.contains('theme-modern')) return;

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

    function initModernSidebar() {
        var sidebarNav = document.querySelector('.main-sidebar .sidebar > nav');
        if (!sidebarNav) return;

        // 1. Ẩn các <li> rỗng (không có thẻ <a> do phân quyền) để giữ khoảng cách đều
        var topItems = sidebarNav.querySelectorAll('.nav-sidebar > .nav-item');
        topItems.forEach(function (li) {
            var directLink = li.querySelector(':scope > a.nav-link');
            if (!directLink) {
                li.style.display = 'none';
                return;
            }

            // Thay icon FontAwesome bằng Lucide 20px
            var oldIcon = directLink.querySelector(':scope > i.nav-icon');
            if (oldIcon) {
                var lucideName = getLucideName(oldIcon);
                var wrap = document.createElement('span');
                wrap.className = 'lucide-icon-wrap';
                wrap.innerHTML = '<i data-lucide="' + lucideName + '"></i>';
                oldIcon.parentNode.replaceChild(wrap, oldIcon);
            }

            // Gán tooltip cho chế độ thu gọn
            var labelEl = directLink.querySelector(':scope > p');
            if (labelEl) {
                var labelText = labelEl.textContent.replace(/\s+/g, ' ').trim();
                if (labelText) {
                    directLink.setAttribute('data-tooltip', labelText);
                }
            }
        });

        // 2. Thay tất cả mũi tên fa-angle-left bằng Lucide chevron-right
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
                    // Mở và active toàn bộ menu cha chứa nó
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

        // 4. Render Lucide SVG
        if (window.lucide && typeof window.lucide.createIcons === 'function') {
            window.lucide.createIcons();
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initModernSidebar);
    } else {
        initModernSidebar();
    }
})();
