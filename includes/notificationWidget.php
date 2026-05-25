<?php
// This file renders the user notification bell and dropdown, plus the client-side script.
?>
<li class="notification-item">
    <a href="#" id="notificationToggle" class="notification-toggle" aria-expanded="false" title="Notifications">
        🔔
        <span id="notificationCount" class="notification-badge" aria-label="Unread notifications"></span>
    </a>

    <div id="notificationMenu" class="notification-menu" role="dialog" aria-label="Notifications" aria-hidden="true">
        <div class="notification-menu__header">
            <span>Notifications</span>
            <button id="markAllReadBtn" class="notification-menu__mark-read" type="button">Mark all read</button>
        </div>
        <div id="notificationList" class="notification-menu__list" aria-live="polite"></div>
        <div id="notificationEmpty" class="notification-menu__empty">No notifications.</div>
    </div>
</li>
<script>
(function() {
    const toggle = document.getElementById('notificationToggle');
    const menu = document.getElementById('notificationMenu');
    const list = document.getElementById('notificationList');
    const emptyEl = document.getElementById('notificationEmpty');
    const markAllBtn = document.getElementById('markAllReadBtn');
    const body = document.body;
    const maxMenuWidth = 360;
    const menuMargin = 12;
    const maxMenuHeight = 320;
    let savedBodyPaddingRight = '';

    function typeToEmoji(type) {
        if (!type) return '🔔';
        type = type.toString().toLowerCase();
        if (type.includes('warning') || type.includes('alert') || type.includes('danger')) return '⚠️';
        if (type.includes('success') || type.includes('completed') || type.includes('done')) return '✅';
        if (type.includes('info') || type.includes('notice')) return 'ℹ️';
        if (type.includes('message') || type.includes('chat')) return '💬';
        if (type.includes('reminder') || type.includes('schedule')) return '⏰';
        if (type.includes('points') || type.includes('reward')) return '⭐';
        return '🔔';
    }

    function updateCount(n) {
        if (!n || n <= 0) {
            toggle.querySelector('.notification-badge').style.display = 'none';
            toggle.querySelector('.notification-badge').textContent = '';
        } else {
            const badge = toggle.querySelector('.notification-badge');
            badge.style.display = 'inline-block';
            badge.textContent = n > 99 ? '99+' : n;
        }
    }

    function renderNotifications(items) {
        list.innerHTML = '';
        if (!items || items.length === 0) {
            emptyEl.style.display = 'block';
            updateCount(0);
            return;
        }

        emptyEl.style.display = 'none';
        updateCount(items.length);

        items.forEach(notification => {
            const item = document.createElement('div');
            item.className = 'notification-menu__item';
            const emoji = typeToEmoji(notification.type);
            item.innerHTML = `
                <div style="display:flex; gap:10px; align-items:flex-start;">
                    <div style="font-size:20px; line-height:1; width:28px; text-align:center;">${emoji}</div>
                    <div style="flex:1;">
                        <div class="notification-menu__item-type">${notification.type || 'Notice'}</div>
                        <div style="font-size:13px; color:#d9d9db; white-space:normal;">${notification.message}</div>
                        <div style="font-size:11px; color:#9a9ba1; margin-top:8px;">${new Date(notification.created_at).toLocaleString()}</div>
                    </div>
                </div>
            `;
            list.appendChild(item);
        });
    }

    function loadNotifications() {
        fetch('includes/notificationHandler.inc.php?action=get_notifications')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    renderNotifications(data.notifications);
                } else {
                    renderNotifications([]);
                }
            })
            .catch(() => renderNotifications([]));
    }

    function markAllRead() {
        fetch('includes/notificationHandler.inc.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'action=mark_all_read'
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                loadNotifications();
            }
        });
    }

    function setMenuPosition() {
        const rect = toggle.getBoundingClientRect();
        const viewportWidth = window.innerWidth;
        const viewportHeight = window.innerHeight;
        const menuWidth = Math.min(maxMenuWidth, viewportWidth - menuMargin * 2);
        const left = Math.min(Math.max(menuMargin, rect.left), viewportWidth - menuWidth - menuMargin);
        let top = rect.bottom + 8;

        if (top + maxMenuHeight + menuMargin > viewportHeight && rect.top - maxMenuHeight - 8 >= menuMargin) {
            top = rect.top - maxMenuHeight - 8;
        }

        menu.style.width = `${menuWidth}px`;
        menu.style.left = `${left}px`;
        menu.style.top = `${top}px`;
    }

    function lockBodyScroll() {
        const scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;
        savedBodyPaddingRight = body.style.paddingRight || '';
        if (scrollbarWidth > 0) {
            body.style.paddingRight = `${scrollbarWidth}px`;
        }
        body.style.overflow = 'hidden';
    }

    function unlockBodyScroll() {
        body.style.overflow = '';
        body.style.paddingRight = savedBodyPaddingRight;
    }

    function openMenu() {
        menu.classList.add('notification-menu--open');
        menu.setAttribute('aria-hidden', 'false');
        toggle.setAttribute('aria-expanded', 'true');
        lockBodyScroll();
        setMenuPosition();
    }

    function closeMenu() {
        menu.classList.remove('notification-menu--open');
        menu.setAttribute('aria-hidden', 'true');
        toggle.setAttribute('aria-expanded', 'false');
        unlockBodyScroll();
    }

    toggle.addEventListener('click', function(event) {
        event.preventDefault();
        if (menu.classList.contains('notification-menu--open')) {
            closeMenu();
            return;
        }
        loadNotifications();
        openMenu();
    });

    markAllBtn.addEventListener('click', function(event) {
        event.preventDefault();
        markAllRead();
    });

    function handleOutsideInteraction(event) {
        if (!menu.classList.contains('notification-menu--open')) return;
        if (event.target.closest('#notificationMenu')) return;
        if (event.target.closest('#notificationToggle')) return;
        closeMenu();
    }

    document.addEventListener('pointerdown', handleOutsideInteraction);
    window.addEventListener('resize', function() {
        if (menu.classList.contains('notification-menu--open')) {
            setMenuPosition();
        }
    }, {passive: true});
    window.addEventListener('scroll', function() {
        if (menu.classList.contains('notification-menu--open')) {
            setMenuPosition();
        }
    }, {passive: true});
})();
</script>
