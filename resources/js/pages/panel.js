import * as api from "../additions/api.js";
import {collectFormFields, distributeByModal, showModal, VALIDATION_ERROR} from "../additions/helpers.js";

const contentContainer = document.getElementById('content-area');

contentContainer.dataset.contentUrl += location.search;

document.addEventListener('click', (e) => {
    const edit = e.target.closest('[data-record]');
    if (!edit && !e.target.matches('#cancel-edit')) return;

    const form = document.getElementById('record-form');
    const title = document.getElementById('editor-title');
    const hint = document.getElementById('editor-hint');

    form.reset();
    collectFormFields(form);
    form.elements.id.disabled = !edit;
    form.hidden = !edit && !!hint;
    if (hint) hint.hidden = !!edit;

    document.getElementById('cancel-edit').hidden = !edit;
    form.querySelector('button').textContent = edit ? 'Сохранить' : 'Добавить';
    title.dataset.original ??= title.textContent;
    title.textContent = edit ? 'Изменить данные' : title.dataset.original;

    if (edit) {
        const record = JSON.parse(edit.dataset.record);

        form.querySelectorAll('input').forEach(input => {
            input.value = record[input.name] ?? '';
        });

        form.querySelector('input:not([type="hidden"])').focus();
    }
});

async function sendPanelForm(form) {
    const fields = form.matches('#record-form, #schedule-form') ? collectFormFields(form) : null;
    const values = Object.fromEntries(new FormData(form));
    const action = form.dataset.update && values.id ? form.dataset.update : form.dataset.action;

    if (form.matches('#schedule-form')) {
        values.starts_at = values.starts_at.replace('T', ' ');
        values.ends_at = values.ends_at.replace('T', ' ');
    }

    const [res, data] = await api[action + 'API'](JSON.stringify(values));

    if (res.ok) {
        sessionStorage.setItem('success', data.message);

        if (form.matches('#schedule-form')) {
            location.search = new URLSearchParams({date: values.starts_at.slice(0, 10)}).toString();
            return;
        }

        location.reload();
        return;
    }

    if (res.status === VALIDATION_ERROR && !fields) {
        showModal(Object.values(data.errors)[0][0], false);
        return;
    }

    distributeByModal(res.status, data, fields);
}

document.addEventListener('submit', async (e) => {
    if (!e.target.matches('form[data-action]')) return;

    e.preventDefault();
    if (contentContainer.inert) return;
    if (e.target.dataset.confirm && !confirm(e.target.dataset.confirm)) return;

    contentContainer.inert = true;
    await sendPanelForm(e.target)
        .catch(() => showModal('Не удалось отправить запрос. Попробуйте ещё раз.', false))
        .finally(() => contentContainer.inert = false);
});
