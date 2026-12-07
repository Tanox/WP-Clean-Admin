/* ============================================================
   WP Clean Admin 原型 · 前端交互（纯演示，无后端）
   - 选项卡切换
   - 选项卡切换（Menu Tab 隐藏全局保存栏）
   - 菜单管理：拖拽排序、上移下移、保存与重置演示
   - 保存按钮：演示保存反馈
   ============================================================ */
(function () {
    'use strict';

    // ---------- 选项卡切换 ----------
    var tabButtons = document.querySelectorAll('.wpca-tab-button');
    var tabContents = document.querySelectorAll('.wpca-tab-content');

    tabButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var tab = btn.getAttribute('data-tab');
            tabButtons.forEach(function (b) {
                var on = b === btn;
                b.classList.toggle('is-active', on);
                b.setAttribute('aria-selected', on ? 'true' : 'false');
            });
            tabContents.forEach(function (c) {
                var on = c.id === 'wpca-tab-' + tab;
                c.classList.toggle('is-active', on);
                c.hidden = !on;
            });
            var submitBar = document.getElementById('wpca-settings-submit');
            if (submitBar) { submitBar.hidden = tab === 'menu'; }
        });
    });

    // ---------- 菜单管理演示 ----------
    var menuList = document.getElementById('wpca-menu-list');
    var menuMessage = document.getElementById('wpca-menu-message');
    if (menuList) {
        var initialOrder = Array.prototype.slice.call(menuList.children);
        var dragged = null;

        Array.prototype.forEach.call(menuList.children, function (row) {
            row.draggable = true;
            row.addEventListener('dragstart', function () { dragged = row; });
            row.addEventListener('dragover', function (e) {
                e.preventDefault();
                if (!dragged || dragged === row) { return; }
                var rect = row.getBoundingClientRect();
                var after = (e.clientY - rect.top) > rect.height / 2;
                menuList.insertBefore(dragged, after ? row.nextSibling : row);
            });
            row.addEventListener('dragend', function () { dragged = null; });
        });

        Array.prototype.forEach.call(menuList.querySelectorAll('.wpca-menu-item'), function (row) {
            var buttons = row.querySelectorAll('.button-link');
            if (buttons[0]) {
                buttons[0].addEventListener('click', function () {
                    if (row.previousElementSibling) { menuList.insertBefore(row, row.previousElementSibling); }
                });
            }
            if (buttons[1]) {
                buttons[1].addEventListener('click', function () {
                    if (row.nextElementSibling) { menuList.insertBefore(row.nextElementSibling, row); }
                });
            }
        });

        var saveButton = document.getElementById('wpca-menu-save');
        if (saveButton) {
            saveButton.addEventListener('click', function () {
                menuMessage.textContent = '✓ 菜单顺序与显示状态已保存（演示）';
            });
        }
        var resetButton = document.getElementById('wpca-menu-reset');
        if (resetButton) {
            resetButton.addEventListener('click', function () {
                initialOrder.forEach(function (row) {
                    menuList.appendChild(row);
                    var check = row.querySelector('input[type="checkbox"]');
                    if (check && !check.disabled) { check.checked = true; }
                });
                menuMessage.textContent = '菜单设置已重置（演示）';
            });
        }
    }

    // ---------- 保存演示 ----------
    var form = document.getElementById('wpca-settings-form');
    var msg = document.getElementById('wpca-save-message');
    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            msg.textContent = '保存中…';
            msg.className = 'wpca-save-message wpca-saving';
            setTimeout(function () {
                msg.textContent = '✓ 设置已保存';
                msg.className = 'wpca-save-message wpca-saved';
                var notice = document.querySelector('.notice-info');
                if (notice) {
                    notice.className = 'notice notice-success';
                    notice.querySelector('p').textContent = '设置已保存。';
                }
            }, 700);
        });
    }
})();
