(function () {
    'use strict';

    var userAgent = navigator.userAgent || '';

    if (!/Instagram/i.test(userAgent)) {
        return;
    }

    var externalUrl = window.location.href;
    var isPortuguese = /^pt(?:-|$)/i.test(document.documentElement.lang);
    var isAndroid = /Android/i.test(userAgent);
    var isAppleMobile = /iPhone|iPad|iPod/i.test(userAgent);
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
        'user-select: text;' +
        'overflow-y: auto;' +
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
        '#instagram-browser-redirect .instagram-browser-redirect__button {' +
        'display: block;' +
        'box-sizing: border-box;' +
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
        'line-height: 26px;' +
        'text-decoration: none;' +
        '}' +
        '#instagram-browser-redirect .instagram-browser-redirect__button:focus-visible {' +
        'outline: 3px solid rgba(23, 35, 49, .35);' +
        'outline-offset: 3px;' +
        '}' +
        '#instagram-browser-redirect .instagram-browser-redirect__button:hover {' +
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
    modal.setAttribute('tabindex', '-1');
    modal.innerHTML =
        '<div class="instagram-browser-redirect__dialog">' +
        '<h1 id="instagram-browser-redirect-title">' +
        (isPortuguese ? 'Abrir no seu navegador' : 'Open in your browser') +
        '</h1>' +
        '<p>' +
        (isAppleMobile ?
            (isPortuguese ? 'O bot\u00e3o tenta abrir o Chrome, se estiver instalado. Se n\u00e3o funcionar, toque no menu \u2026 do Instagram e escolha \u201cAbrir no navegador\u201d.' : 'The button tries to open Chrome if it is installed. If it does not work, tap Instagram\u2019s \u2026 menu and choose \u201cOpen in browser\u201d.') :
            (isPortuguese ? 'Se o bot\u00e3o n\u00e3o funcionar, toque no menu \u2026 do Instagram e escolha \u201cAbrir no navegador\u201d.' : 'If the button does not work, tap Instagram\u2019s \u2026 menu and choose \u201cOpen in browser\u201d.')) +
        '</p>' +
        ((isAndroid || isAppleMobile) && /^https?:\/\//i.test(externalUrl) ?
            '<a class="instagram-browser-redirect__button" id="instagram-browser-redirect-button">' +
            (isAppleMobile ?
                (isPortuguese ? 'Tentar abrir no Chrome' : 'Try opening in Chrome') :
                (isPortuguese ? 'Tentar abrir no navegador' : 'Try opening in browser')) +
            '</a>' : '') +
        '</div>';

    var button = modal.querySelector('#instagram-browser-redirect-button');

    if (button && isAndroid) {
        var destination = new URL(externalUrl);
        button.href = 'intent://' + destination.host + destination.pathname + destination.search + destination.hash +
            '#Intent;scheme=' + destination.protocol.replace(':', '') + ';end';
    } else if (button && isAppleMobile) {
        button.href = externalUrl.replace(/^https:/i, 'googlechromes:').replace(/^http:/i, 'googlechrome:');
    }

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
            (button || modal).focus();
        }
    }, true);

    var showModal = function () {
        Array.prototype.forEach.call(document.body.children, function (child) {
            child.inert = true;
        });
        document.body.appendChild(modal);
        (button || modal).focus();
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', showModal, { once: true });
    } else {
        showModal();
    }
}());