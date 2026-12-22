import {userCancelBookingAPI, userSubmitBookingAPI} from "../additions/api.js";
import {collectFormFields, distributeByModal} from "../additions/helpers.js";

const contentContainer = document.getElementById('content-area');
const dateInput = '#schedule-calendar-form input[type="date"]';

contentContainer.dataset.contentUrl += location.search;

document.addEventListener('click', (e) => {
    if (e.target.matches(dateInput)) {
        e.target.showPicker?.();
    }
});

document.addEventListener('change', (e) => {
    if (e.target.matches(dateInput)) {
        e.target.form.requestSubmit();
    }
});

async function sendBookingForm(form, bookingAPI) {
    const [res, data] = await bookingAPI(JSON.stringify(Object.fromEntries(new FormData(form))));

    if (res.ok) {
        sessionStorage.setItem('success', data.message);

        location.reload();
        return;
    }

    distributeByModal(res.status, data, collectFormFields(form));
}

document.addEventListener('submit', async (e) => {
    if (!e.target.matches('#schedule-calendar-form, .submit-booking-form, .cancel-booking-form')) return;

    e.preventDefault();
    if (contentContainer.inert) return;

    if (e.target.matches('#schedule-calendar-form')) {
        const params = new URLSearchParams(new FormData(e.target));

        if (e.submitter?.name) {
            params.set(e.submitter.name, e.submitter.value);
        }

        location.search = params.toString();
        return;
    }

    const cancel = e.target.matches('.cancel-booking-form');
    if (cancel && !confirm('Отменить запись на занятие?')) return;

    contentContainer.inert = true;
    await sendBookingForm(e.target, cancel ? userCancelBookingAPI : userSubmitBookingAPI)
        .finally(() => contentContainer.inert = false);
});
