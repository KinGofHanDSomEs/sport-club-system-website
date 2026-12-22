import {collectFormFields, distributeByModal} from "../additions/helpers.js";

(async function checkAlreadyLoggedIn() {
    const token = localStorage.getItem('auth_token');

    if (token) {
        const res = await fetch('/api/me', {
            headers: {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json'
            }
        });

        if (res.ok) {
            window.location.replace('/');
            return;
        }

        localStorage.removeItem('auth_token');
    }

    document.getElementById('login-wrapper').style = '';
})();

document.getElementById('login-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData(e.target);

    const res = await fetch('/api/login', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify(Object.fromEntries(formData))
    });


    const data = await res.json();

    if (res.ok) {
        localStorage.setItem('auth_token', data.token);
        window.location.replace('/');
        return;
    }

    document.getElementById('password').value = '';

    distributeByModal(res.status, data, collectFormFields(e.target))
});
