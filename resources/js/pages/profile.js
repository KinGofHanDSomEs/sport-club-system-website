import { collectFormFields, distributeByModal } from "../additions/helpers.js";
import {logoutAPI, userChangeAccountInfoAPI, userChangeAccountPasswordAPI, userDepositMoneyAPI} from '../additions/api.js';

document.addEventListener('click', async (e) => {
    const openDepositMoneyBtn = e.target.closest('#open-deposit-money-form-btn');

    if (openDepositMoneyBtn) {
        document.querySelector('#deposit-money-form').classList.remove('hidden');
        openDepositMoneyBtn.classList.add('hidden');
    }
});

document.addEventListener('submit', async (e) => {
    e.preventDefault();

    if (e.target.matches('#logout-form')) {
        const [res, data] = await logoutAPI();

        if (res.ok) {
            localStorage.removeItem('auth_token');
            location.replace('/login');
            return;
        }

        distributeByModal(res.status, data, collectFormFields(e.target));
        return;
    }

    if (e.target.matches('#deposit-money-form')) {
        const [res, data] = await userDepositMoneyAPI(JSON.stringify(Object.fromEntries(new FormData(e.target))));

        if (res.ok) {
            sessionStorage.setItem('success', data.message);

            location.reload();
            return;
        }

        distributeByModal(res.status, data, collectFormFields(e.target));
        return;
    }

    if (e.target.matches('#change-info-form')) {
        const [res, data] = await userChangeAccountInfoAPI(JSON.stringify(Object.fromEntries(new FormData(e.target))));

        if (res.ok) {
            sessionStorage.setItem('success', data.message);

            location.reload();
            return;
        }

        distributeByModal(res.status, data, collectFormFields(e.target));
        return;
    }

    if (e.target.matches('#change-password-form')) {
        const [res, data] = await userChangeAccountPasswordAPI(JSON.stringify(Object.fromEntries(new FormData(e.target))));

        distributeByModal(res.status, data, collectFormFields(e.target));
    }
});
