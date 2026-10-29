(function () {
  'use strict';
  const endpoint = '/errors/client';
  const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
  const sent = new Set();
  let sentCount = 0;

  function text(value, max) {
    let result = '';
    try {
      result = typeof value === 'string' ? value : JSON.stringify(value);
    } catch (_) {
      result = String(value);
    }
    if (typeof result !== 'string') result = String(value ?? '');
    return result.slice(0, max || 8000);
  }

  function report(type, message, data) {
    if (!token || sentCount >= 20 || location.pathname === endpoint) return;
    const payload = Object.assign({
      _csrf: token,
      type: type,
      message: text(message, 8000),
      page_url: location.href
    }, data || {});
    const key = [payload.type, payload.message, payload.file || '', payload.line || 0].join('|');
    if (sent.has(key)) return;
    sent.add(key);
    sentCount++;
    try {
      let body = new URLSearchParams();
      Object.keys(payload).forEach(k => body.set(k, text(payload[k], 16000)));
      // keepalive bodies are limited by the browser; keep UTF-8 URL encoding within the shared budget.
      if (body.toString().length > 60000) {
        body = new URLSearchParams();
        Object.keys(payload).forEach(k => body.set(k, text(payload[k], k === '_csrf' ? 64 : 1000)));
      }
      fetch(endpoint, {
        method: 'POST',
        credentials: 'same-origin',
        headers: {'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8'},
        body: body.toString(),
        keepalive: true
      }).catch(function () {});
    } catch (_) {}
  }

  window.addEventListener('error', function (event) {
    if (event.error || event.message) {
      report('JS_ERROR', event.message || 'JavaScript error', {
        file: event.filename || '', line: event.lineno || 0, column: event.colno || 0,
        stack: text(event.error && event.error.stack, 16000)
      });
      return;
    }
    const target = event.target;
    if (target && target !== window) {
      report('RESOURCE_ERROR', 'Не удалось загрузить ресурс', {
        file: target.src || target.href || target.currentSrc || ''
      });
    }
  }, true);

  window.addEventListener('unhandledrejection', function (event) {
    const reason = event.reason;
    report('UNHANDLED_REJECTION', reason && reason.message ? reason.message : text(reason, 8000), {
      stack: text(reason && reason.stack, 16000)
    });
  });

  const originalError = console.error.bind(console);
  console.error = function () {
    const args = Array.prototype.slice.call(arguments);
    report('CONSOLE_ERROR', args.map(v => text(v, 3000)).join(' '), {
      stack: text(new Error().stack, 16000)
    });
    originalError.apply(console, args);
  };
})();
