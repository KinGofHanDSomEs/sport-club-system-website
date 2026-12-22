import {analyzeSessionMessages, insertPageContent, OK, UNAUTHORIZED, FORBIDDEN} from './helpers.js'
import {loadPageData, meAPI} from "./api.js";

(async function loadPageContent() {
    if (!localStorage.getItem('auth_token')) {
        location.replace('/login');
        return;
    }

    const [respMe, userData] = await meAPI(); // User Data for Header and Footer

    switch (respMe.status) {
        case OK:
            break;
        case UNAUTHORIZED:
        case FORBIDDEN:
            localStorage.removeItem('auth_token');
            location.replace('/login');
            return;
        default:
            location.replace('/internal');
            return;
    }

    const respLoadPage = await loadPageData(document.getElementById('content-area').dataset.contentUrl);

    switch (respLoadPage.status) {
        case OK:
            break;
        case FORBIDDEN:
            location.replace('/');
            return;
        case UNAUTHORIZED:
            localStorage.removeItem('auth_token');
            location.replace('/login');
            return;
        default:
            location.replace('/internal');
            return;
    }

    const contentPageData = await respLoadPage.json(); // Page Content

    insertPageContent(userData, contentPageData.html)

    analyzeSessionMessages();
})();
