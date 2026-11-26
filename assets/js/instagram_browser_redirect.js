(function () {
    'use strict';

    var userAgent = navigator.userAgent || '';

    if (!/Instagram/i.test(userAgent)) {
        return;
    }

    var externalUrl = window.location.href;
    var isPortuguese = /^pt(?:-|$)/i.test(document.documentElement.lang);
    var modal = document.createElement('div');
    var style = document.createElement('style');

    style.textContent =
        'html.instagram-browser-blocked, html.instagram-browser-blocked body {' +
        'overflow: hidden !important;' +
        '}' +
        'html.instagram-browser-blocked body {' +
        'pointer-events: none !important;' +
        'user-select: none !important;' +
        '}' +
        '#instagram-browser-redirect {' +
        'position: fixed;' +
        'inset: 0;' +
        'z-index: 2147483647;' +
        'display: grid;' +
        'place-items: center;' +
        'padding: 24px;' +
        'background: rgba(15, 23, 42, .82);' +
        'font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;' +
        'pointer-events: auto;' +
        '}' +
        '#instagram-browser-redirect .instagram-browser-redirect__dialog {' +
        'width: min(100%, 420px);' +
        'padding: 28px;' +
        'border: 1px solid rgba(255, 255, 255, .18);' +
        'border-radius: 14px;' +
        'background: #ffffff;' +
        'box-shadow: 0 24px 80px rgba(0, 0, 0, .35);' +
        'color: #172331;' +
        'text-align: center;' +
        '}' +
        '#instagram-browser-redirect h1 {' +
        'margin: 0 0 12px;' +
        'font-size: 24px;' +
        'line-height: 1.2;' +
        '}' +
        '#instagram-browser-redirect p {' +
        'margin: 0 0 22px;' +
        'color: #536271;' +
        'font-size: 15px;' +
        'line-height: 1.55;' +
        '}' +
        '#instagram-browser-redirect button {' +
        'width: 100%;' +
        'min-height: 46px;' +
        'padding: 10px 18px;' +
        'border: 0;' +
        'border-radius: 8px;' +
        'color: #ffffff;' +
        'background: #172331;' +
        'cursor: pointer;' +
        'font: inherit;' +
        'font-size: 15px;' +
        'font-weight: 700;' +
        '}' +
        '#instagram-browser-redirect button:focus-visible {' +
        'outline: 3px solid rgba(23, 35, 49, .35);' +
        'outline-offset: 3px;' +
        '}' +
        '#instagram-browser-redirect button:hover {' +
        'background: #304558;' +
        '}' +
        '@media (max-width: 480px) {' +
        '#instagram-browser-redirect {' +
        'padding: 16px;' +
        '}' +
        '#instagram-browser-redirect .instagram-browser-redirect__dialog {' +
        'padding: 24px 20px;' +
        '}' +
        '}';

    document.documentElement.classList.add('instagram-browser-blocked');
    document.head.appendChild(style);

    modal.id = 'instagram-browser-redirect';
    modal.setAttribute('role', 'dialog');
    modal.setAttribute('aria-modal', 'true');
    modal.setAttribute('aria-labelledby', 'instagram-browser-redirect-title');
    modal.innerHTML =
        '<div class="instagram-browser-redirect__dialog">' +
        '<h1 id="instagram-browser-redirect-title">' +
        (isPortuguese ? 'Abrir no seu navegador' : 'Open in your browser') +
        '</h1>' +
        '<p>' +
        (isPortuguese ? 'Esta p\u00e1gina funciona melhor no navegador do seu dispositivo. Abra-a l\u00e1 para continuar.' : 'This page works best in your device browser. Open it there to continue.') +
        '</p>' +
        '<button type="button" id="instagram-browser-redirect-button">' +
        (isPortuguese ? 'Abrir navegador do dispositivo' : 'Open device browser') +
        '</button>' +
        '</div>';

    document.documentElement.appendChild(modal);

    var button = document.getElementById('instagram-browser-redirect-button');

    var blockBackgroundInteraction = function (event) {
        if (!modal.contains(event.target)) {
            event.preventDefault();
            event.stopPropagation();
        }
    };

    ['click', 'dblclick', 'mousedown', 'mouseup', 'pointerdown', 'pointerup', 'touchstart', 'touchend', 'wheel', 'contextmenu'].forEach(function (eventName) {
        document.addEventListener(eventName, blockBackgroundInteraction, true);
    });

    document.addEventListener('keydown', function (event) {
        if (!modal.contains(event.target)) {
            event.preventDefault();
            event.stopPropagation();
        }
    }, true);

    document.addEventListener('focusin', function (event) {
        if (!modal.contains(event.target)) {
            event.preventDefault();
            button.focus();
        }
    }, true);

    button.addEventListener('click', function () {
        var isAndroid = /Android/i.test(userAgent);
        var isAppleMobile = /iPhone|iPad|iPod/i.test(userAgent);

        if (isAndroid) {
            var destination = new URL(externalUrl);
            var intentUrl = 'intent://' + destination.host + destination.pathname + destination.search + destination.hash;
            window.location.href = intentUrl + '#Intent;scheme=' + destination.protocol.replace(':', '') + ';package=com.android.chrome;end';
            return;
        }

        if (isAppleMobile && /^https:/i.test(externalUrl)) {
            window.location.href = externalUrl.replace(/^https:\/\//i, 'x-safari-https://');
            return;
        }

        var browserWindow = window.open(externalUrl, '_blank', 'noopener,noreferrer');

        if (!browserWindow) {
            window.location.href = externalUrl;
        }
    });

    var disableBackground = function () {
        if (document.body) {
            document.body.inert = true;
        }
    };

    disableBackground();
    document.addEventListener('DOMContentLoaded', disableBackground, { once: true });
    button.focus();
}());