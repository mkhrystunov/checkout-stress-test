import http from 'k6/http';
import {check, sleep} from 'k6';

export let options = {
    stages: [
        { duration: '30s', target: 50 },
        { duration: '1m', target: 100 },
        { duration: '30s', target: 200 },
        { duration: '30s', target: 0 },
    ],
    thresholds: {
        http_req_duration: ['p(95)<1000'],
        checks: ['rate>0.99'],
    },
};

export default function () {
    const BASE_URL = 'http://nginx';

    let res = http.get(`${BASE_URL}/login`);
    const csrfToken = res.html().find('input[name="_csrf_token"]').attr('value');

    let loginRes = http.post(`${BASE_URL}/login`, {
        'email': 'user@example.com',
        'password': 'password',
        '_csrf_token': csrfToken,
    }, {
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        redirects: 0,
    });

    check(loginRes, {
        'login successful (302)': (r) => r.status === 302,
    });

    let checkoutRes = http.post(`${BASE_URL}/checkout/1`, {
        'quantity': 1
    }, {
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        redirects: 0,
    });

    if (checkoutRes.status === 200 && checkoutRes.body.includes('login')) {
        console.log(`[VU ${__VU}] Session lost! Redirected to login again.`);
    }

    check(checkoutRes, {
        'checkout accepted (302)': (r) => r.status === 302,
    });

    if (checkoutRes.status !== 302) {
        console.log(`Checkout failed with status ${checkoutRes.status}. Body: ${checkoutRes.body}`);
    }

    sleep(1);
}
