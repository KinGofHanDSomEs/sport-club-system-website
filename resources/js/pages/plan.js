import {
    logoutAPI, userBuyPlanAPI,
    userChangeAccountInfoAPI,
    userChangeAccountPasswordAPI,
    userDepositMoneyAPI
} from "../additions/api.js";
import {collectFormFields, distributeByModal} from "../additions/helpers.js";

function initProgressBars(container = document) {
    const widgets = container.querySelectorAll('.progress-widget');

    widgets.forEach(widget => {
        const current = parseFloat(widget.dataset.current) || 0;
        const max = parseFloat(widget.dataset.max) || 0;
        const fill = widget.querySelector('.progress-fill');

        if (fill) {
            const safeCurrent = Math.max(0, Math.min(current, max));
            const percentage = max > 0 ? (safeCurrent / max) * 100 : 0;

            requestAnimationFrame(() => {
                fill.style.width = `${percentage}%`;
            });
        }
    });
}

function showPlanActivities() {
    document.addEventListener('mouseover', (e) => {
        const row = e.target.closest('[data-description]');

        tooltip.textContent = row.dataset.description;
        tooltip.style.display = 'block';
    });

    // Двигаем подсказку вслед за курсором
    document.addEventListener('mousemove', (e) => {
        if (tooltip.style.display === 'block') {
            tooltip.style.left = `${e.clientX + 12}px`;
            tooltip.style.top = `${e.clientY + 12}px`;
        }
    });

    // Скрываем при уходе курсора со строки
    document.addEventListener('mouseout', (e) => {
        const row = e.target.closest('[data-description]');
        if (!row) return;

        // Проверяем, не перешел ли курсор на дочерний элемент внутри той же строки
        if (!row.contains(e.relatedTarget)) {
            tooltip.style.display = 'none';
        }
    });
}

const contentContainer = document.getElementById('content-area');
if (contentContainer) {
    const observer = new MutationObserver(() => {
        initProgressBars(contentContainer);
    });

    observer.observe(contentContainer, {
        childList: true,
        subtree: true
    });
}

document.addEventListener('DOMContentLoaded', () => initProgressBars());

document.addEventListener('submit', async (e) => {
    e.preventDefault();

    if (e.target.matches('#buy-plan-form')) {
        const [res, data] = await userBuyPlanAPI(JSON.stringify(Object.fromEntries(new FormData(e.target))));

        if (res.ok) {
            sessionStorage.setItem('success', data.message);

            location.reload();
            return;
        }


        distributeByModal(res.status, data, collectFormFields(e.target));
    }

});
