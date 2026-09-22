/* First-party, consent-gated analytics. No form values, auth cookies or raw URLs. */
(function () {
  'use strict';
  var api = (window.MS_API_BASE_URL || location.origin + '/api').replace(/\/$/, '');
  var config = null, starting = null, pageSent = false, serviceSeen = new Set(), serviceObserver = null;
  var types = ['page_view', 'service_view', 'cta_click', 'search', 'contact_start', 'quote_start', 'support_start'];
  var visitorKey = 'ms_analytics_visitor', sessionKey = 'ms_analytics_session';
  function allowed() {
    return Boolean(window.MSCookies && window.MSCookies.analyticsAllowed()) && navigator.globalPrivacyControl !== true && navigator.doNotTrack !== '1';
  }
  function clear() {
    try { localStorage.removeItem(visitorKey); localStorage.removeItem(sessionKey); } catch (_) { /* unavailable storage */ }
    pageSent = false; serviceSeen.clear();
    if (serviceObserver) serviceObserver.disconnect();
  }
  function uuid() { return crypto.randomUUID(); }
  function safeText(value, max) {
    if (!value || /@|\d[\d\s.()/-]{6,}\d|(?:token|password|senha|cpf|cnpj|secret|authorization|bearer|session|email|document|code)\s*[:=]|[a-z0-9_-]{32,}/i.test(value)) return undefined;
    return value.replace(/<[^>]*>/g, '').trim().slice(0, max || 80);
  }
  function path() { return location.pathname; }
  function identity() {
    if (!allowed() || !config || !config.enabled) return null;
    try {
      var visitor = JSON.parse(localStorage.getItem(visitorKey) || 'null');
      if (!visitor || Date.now() > visitor.expires) {
        visitor = { id: uuid(), expires: Date.now() + config.visitor_ttl_days * 86400000 };
        localStorage.setItem(visitorKey, JSON.stringify(visitor));
        localStorage.removeItem(sessionKey);
      }
      var session = JSON.parse(localStorage.getItem(sessionKey) || 'null');
      if (!session || Date.now() - session.last >= config.session_timeout * 60000) session = { id: uuid(), last: Date.now() };
      session.last = Date.now();
      localStorage.setItem(sessionKey, JSON.stringify(session));
      return { visitor_id: visitor.id, session_id: session.id };
    } catch (_) { return null; }
  }
  function context() {
    var id = identity();
    return id ? Object.assign(id, { consent: true, path: path() }) : null;
  }
  function track(name, extra) {
    try {
      if (!types.includes(name)) return;
      var id = identity();
      if (!id) return;
      extra = extra || {};
      var payload = Object.assign(id, {
        consent: true, event_uuid: uuid(), event_type: name, path: path(), occurred_at: new Date().toISOString(),
        device_type: /iPad|Tablet|Android(?!.*Mobile)/i.test(navigator.userAgent) ? 'tablet' : /Mobile|iPhone|Android/i.test(navigator.userAgent) ? 'mobile' : 'desktop'
      });
      // Only known metadata fields, never pass arbitrary payloads or the form DOM.
      ['service_slug', 'cta_id'].forEach(function (key) { if (extra[key]) payload[key] = safeText(extra[key]); });
      if (name === 'search') {
        payload.search_term = safeText(extra.search_term);
        if (!payload.search_term) return;
        payload.results_count = extra.results_count;
      }
      var params = new URLSearchParams(location.search);
      ['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term'].forEach(function (key) {
        var value = safeText(params.get(key), 100); if (value) payload[key] = value;
      });
      try {
        var ref = new URL(document.referrer);
        if (ref.origin !== location.origin) payload.referrer = ref.origin;
      } catch (_) { /* direct / unavailable */ }
      fetch(api + '/public/analytics/events', { method: 'POST', credentials: 'omit', keepalive: true,
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' }, body: JSON.stringify(payload)
      }).catch(function () {});
    } catch (_) { /* Analytics never blocks the website. */ }
  }
  function observeServices() {
    if (!window.IntersectionObserver) return;
    if (serviceObserver) serviceObserver.disconnect();
    serviceObserver = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        var slug = entry.target.dataset.analyticsService;
        if (entry.isIntersecting && entry.intersectionRatio >= 0.5 && allowed() && !serviceSeen.has(slug)) {
          serviceSeen.add(slug);
          track('service_view', { service_slug: slug });
        }
      });
    }, { threshold: 0.5 });
    document.querySelectorAll('[data-analytics-service]').forEach(function (el) { serviceObserver.observe(el); });
  }
  function start() {
    if (!allowed()) { clear(); return; }
    if (starting) return starting;
    starting = fetch(api + '/public/analytics/config', { credentials: 'omit', headers: { Accept: 'application/json' } })
      .then(function (r) { if (!r.ok) throw new Error(); return r.json(); })
      .then(function (r) {
        config = r.data;
        if (!allowed() || !config.enabled) { clear(); return; }
        if (!pageSent) { track('page_view'); pageSent = true; observeServices(); }
      }).catch(function () {}).finally(function () { starting = null; });
    return starting;
  }
  window.MSAnalytics = { track: track, context: context };
  window.addEventListener('ms:consent-changed', start);
  window.addEventListener('storage', function (e) { if (e.key === 'cookieConsent') start(); });
  document.addEventListener('click', function (e) {
    var el = e.target.closest('[data-analytics-cta]');
    if (el) track('cta_click', { cta_id: el.dataset.analyticsCta, service_slug: el.closest('[data-analytics-service]')?.dataset.analyticsService });
  });
  var startedForms = new WeakSet();
  document.addEventListener('focusin', function (e) {
    var form = e.target.closest('form');
    if (!form || !allowed() || startedForms.has(form)) return;
    var type = ({ contact: 'contact_start', 'quote-request': 'quote_start', 'support-request': 'support_start' })[form.dataset.endpoint];
    if (!type && (form.getAttribute('action') || '').includes('forms/contact.php')) type = 'contact_start';
    if (type) { track(type); startedForms.add(form); }
  });
  // Legacy contact bridge consumes the same optional attribution context.
  document.addEventListener('submit', function (e) {
    var form = e.target;
    if (!(form.getAttribute('action') || '').includes('forms/contact.php')) return;
    var input = form.querySelector('input[name="analytics"]');
    if (input) input.remove();
    var value = context();
    if (value) {
      input = document.createElement('input'); input.type = 'hidden'; input.name = 'analytics'; input.value = JSON.stringify(value); form.appendChild(input);
    }
  }, true);
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', start); else start();
})();
