// methods

import {authHeader} from "./helpers.js";

const GET = 'GET';
const POST = 'POST';
const PUT = 'PUT';
const PATCH = 'PATCH';
const DELETE = 'DELETE';


// api url

const API_BASE = '/api';
const MANAGER_API_BASE = '/manager';
const ADMIN_API_BASE = '/admin';


const ME_URL = API_BASE + '/me';
const LOGOUT_URL = API_BASE + '/logout';

// user api url

const USER_CHANGE_ACCOUNT_INFO_URL = API_BASE + '/account';
const USER_CHANGE_ACCOUNT_PASSWORD_URL = API_BASE + '/account/password';
const USER_DEPOSIT_MONEY_URL = API_BASE + '/account/deposit';

const USER_BUY_PLAN_URL = API_BASE + '/plan/buy';
const USER_SUBMIT_BOOKING_URL = API_BASE + '/booking/submit';
const USER_CANCEL_BOOKING_URL = API_BASE + '/booking/cancel';

// manager api url

const MANAGER_ADD_ACTIVITY_TO_PLAN_URL = API_BASE + MANAGER_API_BASE + '/plan/activity';
const MANAGER_REMOVE_ACTIVITY_FROM_PLAN_URL = API_BASE + MANAGER_API_BASE + '/plan/activity';

const MANAGER_CREATE_SCHEDULE_URL = API_BASE + MANAGER_API_BASE + '/schedule';
const MANAGER_COMPLETE_SCHEDULE_URL = API_BASE + MANAGER_API_BASE + '/schedule/complete';
const MANAGER_CANCEL_SCHEDULE_URL = API_BASE + MANAGER_API_BASE + '/schedule/cancel';

const MANAGER_CANCEL_BOOKING_URL = API_BASE + MANAGER_API_BASE + '/booking/cancel';

// admin api url

const ADMIN_CREATE_COACH_URL = API_BASE + ADMIN_API_BASE + '/coach';
const ADMIN_UPDATE_COACH_URL = API_BASE + ADMIN_API_BASE + '/coach';
const ADMIN_DELETE_COACH_URL = API_BASE + ADMIN_API_BASE + '/coach';

const ADMIN_CREATE_ROOM_URL = API_BASE + ADMIN_API_BASE + '/room';
const ADMIN_UPDATE_ROOM_URL = API_BASE + ADMIN_API_BASE + '/room';
const ADMIN_DELETE_ROOM_URL = API_BASE + ADMIN_API_BASE + '/room';

const ADMIN_CREATE_ACTIVITY_URL = API_BASE + ADMIN_API_BASE + '/activity';
const ADMIN_UPDATE_ACTIVITY_URL = API_BASE + ADMIN_API_BASE + '/activity';
const ADMIN_DELETE_ACTIVITY_URL = API_BASE + ADMIN_API_BASE + '/activity';

const ADMIN_CREATE_PLAN_URL = API_BASE + ADMIN_API_BASE + '/plan';
const ADMIN_UPDATE_PLAN_URL = API_BASE + ADMIN_API_BASE + '/plan';
const ADMIN_DELETE_PLAN_URL = API_BASE + ADMIN_API_BASE + '/plan';

const ADMIN_CHANGE_USER_DATA_URL = API_BASE + ADMIN_API_BASE + '/user/data';
const ADMIN_BLOCK_USER_URL = API_BASE + ADMIN_API_BASE + '/user/block';
const ADMIN_UNBLOCK_USER_URL = API_BASE + ADMIN_API_BASE + '/user/unblock';

export async function loadPageData(url) {
    return await fetch(url, {
        headers: {
            'Authorization': authHeader(),
            'Accept': 'text/html'
        }
    });
}

export async function meAPI() {
    return await fetchQuery(
        ME_URL,
        GET
    )
}

export async function logoutAPI() {
    return await fetchQuery(
        LOGOUT_URL,
        POST
    )
}


// user requests

export async function userChangeAccountInfoAPI(json) {
    return await fetchQuery(
        USER_CHANGE_ACCOUNT_INFO_URL,
        PUT,
        json
    );
}

export async function userChangeAccountPasswordAPI(json) {
    return await fetchQuery(
        USER_CHANGE_ACCOUNT_PASSWORD_URL,
        PATCH,
        json
    );
}

export async function userDepositMoneyAPI(json) {
    return await fetchQuery(
        USER_DEPOSIT_MONEY_URL,
        PATCH,
        json
    );
}

export async function userBuyPlanAPI(json) {
    return await fetchQuery(
        USER_BUY_PLAN_URL,
        POST,
        json
    );
}

export async function userSubmitBookingAPI(json) {
    return await fetchQuery(
        USER_SUBMIT_BOOKING_URL,
        POST,
        json
    );
}

export async function userCancelBookingAPI(json) {
    return await fetchQuery(
        USER_CANCEL_BOOKING_URL,
        PATCH,
        json
    );
}

// manager requests

export async function managerAddActivityToPlanAPI(json) {
    return await fetchQuery(
        MANAGER_ADD_ACTIVITY_TO_PLAN_URL,
        POST,
        json
    );
}

export async function managerRemoveActivityFromPlanAPI(json) {
    return await fetchQuery(
        MANAGER_REMOVE_ACTIVITY_FROM_PLAN_URL,
        DELETE,
        json
    );
}

export async function managerCreateScheduleAPI(json) {
    return await fetchQuery(
        MANAGER_CREATE_SCHEDULE_URL,
        POST,
        json
    );
}

export async function managerCompleteScheduleAPI(json) {
    return await fetchQuery(
        MANAGER_COMPLETE_SCHEDULE_URL,
        PATCH,
        json
    );
}

export async function managerCancelScheduleAPI(json) {
    return await fetchQuery(
        MANAGER_CANCEL_SCHEDULE_URL,
        PATCH,
        json
    );
}

export async function managerCancelBookingAPI(json) {
    return await fetchQuery(
        MANAGER_CANCEL_BOOKING_URL,
        PATCH,
        json
    );
}

// admin requests

export async function adminCreateCoachAPI(json) {
    return await fetchQuery(
        ADMIN_CREATE_COACH_URL,
        POST,
        json
    );
}

export async function adminUpdateCoachAPI(json) {
    return await fetchQuery(
        ADMIN_UPDATE_COACH_URL,
        PUT,
        json
    );
}

export async function adminDeleteCoachAPI(json) {
    return await fetchQuery(
        ADMIN_DELETE_COACH_URL,
        DELETE,
        json
    );
}

export async function adminCreateRoomAPI(json) {
    return await fetchQuery(
        ADMIN_CREATE_ROOM_URL,
        POST,
        json
    );
}

export async function adminUpdateRoomAPI(json) {
    return await fetchQuery(
        ADMIN_UPDATE_ROOM_URL,
        PUT,
        json
    );
}

export async function adminDeleteRoomAPI(json) {
    return await fetchQuery(
        ADMIN_DELETE_ROOM_URL,
        DELETE,
        json
    );
}

export async function adminCreateActivityAPI(json) {
    return await fetchQuery(
        ADMIN_CREATE_ACTIVITY_URL,
        POST,
        json
    );
}

export async function adminUpdateActivityAPI(json) {
    return await fetchQuery(
        ADMIN_UPDATE_ACTIVITY_URL,
        PUT,
        json
    );
}

export async function adminDeleteActivityAPI(json) {
    return await fetchQuery(
        ADMIN_DELETE_ACTIVITY_URL,
        DELETE,
        json
    );
}

export async function adminCreatePlanAPI(json) {
    return await fetchQuery(
        ADMIN_CREATE_PLAN_URL,
        POST,
        json
    );
}

export async function adminUpdatePlanAPI(json) {
    return await fetchQuery(
        ADMIN_UPDATE_PLAN_URL,
        PUT,
        json
    );
}

export async function adminDeletePlanAPI(json) {
    return await fetchQuery(
        ADMIN_DELETE_PLAN_URL,
        DELETE,
        json
    );
}

export async function adminChangeUserDataAPI(json) {
    return await fetchQuery(
        ADMIN_CHANGE_USER_DATA_URL,
        PUT,
        json
    );
}

export async function adminBlockUserAPI(json) {
    return await fetchQuery(
        ADMIN_BLOCK_USER_URL,
        PATCH,
        json
    );
}

export async function adminUnblockUserAPI(json) {
    return await fetchQuery(
        ADMIN_UNBLOCK_USER_URL,
        PATCH,
        json
    );
}


async function fetchQuery(url, method = 'GET', json = null) {
    let headers = {
        'Authorization': authHeader(),
    }

    if (method !== 'GET') {
        headers['Content-Type'] = 'application/json';
        headers['Accept'] = 'application/json';
    }

    const res =  await fetch(url, {
        method: method,
        headers: headers,
        body: json
    });

    return [res, await res.json()];
}
