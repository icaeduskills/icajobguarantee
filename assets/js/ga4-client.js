
(function () {
    const GA_MEASUREMENT_ID = 'G-9DXV4KY1T1';
    const COOKIE_NAME = 'ga4_client_id';

    // Store cookie for 90 days
    function setCookie(name, value, days) {
        const date = new Date();
        date.setTime(date.getTime() + days * 864e5);

        document.cookie =
            name + '=' + encodeURIComponent(value) +
            '; expires=' + date.toUTCString() +
            '; path=/; SameSite=Lax';
    }

    // Read cookie
    function getCookie(name) {
        const match = document.cookie.match(
            new RegExp('(?:^|; )' + name + '=([^;]*)')
        );

        return match ? decodeURIComponent(match[1]) : '';
    }

    // Fill all client_id inputs
    function fillClientId(clientId) {
        if (!clientId) return;

        document.querySelectorAll(
            'input[name="client_id"]'
        ).forEach(function (input) {
            input.value = clientId;
        });
    }

    // First use existing cookie
    const savedClientId = getCookie(COOKIE_NAME);

    if (savedClientId) {
        fillClientId(savedClientId);
    }

    // Get actual GA4 client ID
    function fetchClientId() {
        if (typeof gtag !== 'function') return;

        gtag('get', GA_MEASUREMENT_ID, 'client_id', function (clientId) {
            if (!clientId) return;

            setCookie(COOKIE_NAME, clientId, 90);
            fillClientId(clientId);
        });
    }

    // Wait for GA4 to become available
    let attempts = 0;

    const interval = setInterval(function () {
        attempts++;

        if (typeof gtag === 'function') {
            clearInterval(interval);
            fetchClientId();
        }

        if (attempts >= 30) {
            clearInterval(interval);
        }
    }, 500);

    // Refresh hidden fields immediately before form submission
    document.addEventListener('submit', function () {
        const clientId = getCookie(COOKIE_NAME);

        if (clientId) {
            fillClientId(clientId);
        }
    }, true);

})();
