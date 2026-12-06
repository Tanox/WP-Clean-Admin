/* ============================================================
   WP Clean Admin 原型 · 前端交互（纯演示，无后端）
   - 选项卡切换
   - 菜单定制树：展开/折叠、全选、取消全选、拖拽排序、恢复默认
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
        });
    });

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
