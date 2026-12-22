export { authHeader, collectFormFields, distributeByModal, showModal, analyzeSessionMessages, insertPageContent }

// status codes

export const OK = 200;
export const UNAUTHORIZED  = 401;
export const FORBIDDEN = 403;
export const NOT_FOUND_ERROR = 404;
export const LOGICAL_ERROR = 409;
export const VALIDATION_ERROR = 422;

//

function insertPageContent(user, html) {
    const menuButton = document.getElementById('menu-button');
    menuButton.addEventListener('click', () => {
        menuButton.setAttribute('aria-expanded', menuButton.getAttribute('aria-expanded') !== 'true');
    });

    document.getElementById('header-user-name').textContent = user.name[0]; // Add to Header and Footer addition data

    if (user.role === 'admin' || user.role === 'manager') {
        const url = user.role === 'admin' ? '/admin' : '/manager';
        const a = `<a href="${url}">Панель</a>`;

        document.getElementById('header-navigation').insertAdjacentHTML('beforeend', a);
        document.getElementById('footer-navigation').insertAdjacentHTML('beforeend', a);
    }

    document.querySelector('header').style = '';
    document.querySelector('footer').style = '';

    document.getElementById('content-area').innerHTML = html;
}

// Check Session Storage on Success and Error message

function analyzeSessionMessages() {
    const successMessage = sessionStorage.getItem('success');
    if (successMessage) {
        showModal(successMessage);
        sessionStorage.removeItem('success');
    }

    const errorMessage = sessionStorage.getItem('error');
    if (errorMessage) {
        showModal(errorMessage, false);
        sessionStorage.removeItem('error');
    }
}

// get auth token for authorization header

function authHeader() {
    return `Bearer ${localStorage.getItem('auth_token')}`;
}


// collect fields from form for output 422 errors

function collectFormFields(form) {
    const fields = {};

    form.querySelectorAll('input, select, textarea').forEach(formElement => {
        const field = document.getElementById(`${formElement.name}-error`);
        field.textContent = "";

        fields[formElement.name] = field;
    });

    return fields;
}


// show modal by response

function distributeByModal(status, data, fields) {
    let text;

    switch (status) {
        case OK:
        case UNAUTHORIZED:
        case FORBIDDEN:
        case NOT_FOUND_ERROR:
        case LOGICAL_ERROR:
            text = data.message;
            break;
        case VALIDATION_ERROR:
            for (const [key, value] of Object.entries(data.errors)) {
                fields[key].textContent = value[0];
            }
            return;
        default:
            text = "Ошибка внутри сервера!";
    }

    showModal(text, status === OK);
}

function showModal(text, isSuccess = true) {
    let modal = document.getElementById('modal-error');

    if (isSuccess) {
        modal = document.getElementById('modal-success');
    }

    modal.textContent = text;
    modal.classList.remove('hidden');
    setTimeout(() => modal.classList.add('hidden'), 5000);
}
