(function () {
  "use strict";

  var defaults = {
    gaId: "G-DXHVS5L4ZQ",
    consentVersion: "1.0",
    privacyPolicyUrl: "/politica-privacidade.html",
    cookiePolicyUrl: "/politica-de-cookies.html"
  };
  var config = Object.assign({}, defaults, window.MS_COOKIE_CONFIG || {});
  var CONSENT_VERSION = config.consentVersion || "1.0";
  var CONSENT_KEY = "cookieConsent";
  var VERSION_KEY = "cookieConsentVersion";
  var YEAR_MS = 365 * 24 * 60 * 60 * 1000;
  var analyticsLoaded = false;
  var analyticsAllowed = false;
  var lastFocusedElement = null;

  window.dataLayer = window.dataLayer || [];
  window.gtag =
    window.gtag ||
    function () {
      window.dataLayer.push(arguments);
    };

  window.gtag("consent", "default", {
    analytics_storage: "denied",
    ad_storage: "denied",
    ad_user_data: "denied",
    ad_personalization: "denied"
  });

  function byId(id) {
    return document.getElementById(id);
  }

  function nowIso() {
    return new Date().toISOString();
  }

  function expiresIso() {
    return new Date(Date.now() + YEAR_MS).toISOString();
  }

  function defaultConsent(overrides) {
    return Object.assign(
      {
        version: CONSENT_VERSION,
        date: nowIso(),
        expiresAt: expiresIso(),
        necessary: true,
        analytics: false,
        marketing: false,
        preferences: false
      },
      overrides || {}
    );
  }

  function readConsent() {
    try {
      var raw = window.localStorage.getItem(CONSENT_KEY);
      return raw ? JSON.parse(raw) : null;
    } catch (error) {
      return null;
    }
  }

  function isValidConsent(consent) {
    if (!consent || consent.version !== CONSENT_VERSION) return false;
    if (window.localStorage.getItem(VERSION_KEY) !== CONSENT_VERSION) return false;
    if (!consent.expiresAt) return false;
    return new Date(consent.expiresAt).getTime() > Date.now();
  }

  function saveConsent(consent) {
    var normalized = defaultConsent(consent);
    normalized.necessary = true;
    normalized.date = nowIso();
    normalized.expiresAt = expiresIso();
    window.localStorage.setItem(CONSENT_KEY, JSON.stringify(normalized));
    window.localStorage.setItem(VERSION_KEY, CONSENT_VERSION);
    return normalized;
  }

  function consentState(consent) {
    return {
      analytics_storage: consent.analytics ? "granted" : "denied",
      ad_storage: consent.marketing ? "granted" : "denied",
      ad_user_data: consent.marketing ? "granted" : "denied",
      ad_personalization: consent.marketing ? "granted" : "denied"
    };
  }

  function updateConsentMode(consent) {
    window.gtag("consent", "update", consentState(consent));
  }

  function loadGoogleAnalytics() {
    if (analyticsLoaded || !analyticsAllowed || !config.gaId) return;
    if (document.querySelector('script[data-ms-ga="true"]')) {
      analyticsLoaded = true;
      return;
    }

    var script = document.createElement("script");
    script.async = true;
    script.src = "https://www.googletagmanager.com/gtag/js?id=" + encodeURIComponent(config.gaId);
    script.setAttribute("data-ms-ga", "true");
    document.head.appendChild(script);

    window.gtag("js", new Date());
    window.gtag("config", config.gaId, {
      anonymize_ip: true
    });
    analyticsLoaded = true;
  }

  function removeCookie(name, domain) {
    var expires = "Thu, 01 Jan 1970 00:00:00 GMT";
    document.cookie = name + "=; expires=" + expires + "; path=/; SameSite=Lax";
    if (domain) {
      document.cookie = name + "=; expires=" + expires + "; path=/; domain=" + domain + "; SameSite=Lax";
    }
  }

  function removeAnalyticsCookies() {
    var host = window.location.hostname;
    var parts = host.split(".");
    var domains = [host];
    if (parts.length > 2) domains.push("." + parts.slice(-2).join("."));
    domains.push("." + host);

    document.cookie.split(";").forEach(function (cookie) {
      var name = cookie.split("=")[0].trim();
      if (name === "_ga" || name.indexOf("_ga") === 0 || name === "_gid" || name === "_gat" || name.indexOf("_gat") === 0) {
        removeCookie(name);
        domains.forEach(function (domain) {
          removeCookie(name, domain);
        });
      }
    });
  }

  function hideBanner() {
    var banner = byId("ms-cookie-banner");
    if (banner) banner.classList.remove("is-visible");
  }

  function showBanner() {
    var banner = byId("ms-cookie-banner");
    if (banner) banner.classList.add("is-visible");
  }

  function closeModal() {
    var overlay = byId("ms-cookie-modal-overlay");
    if (overlay) overlay.classList.remove("is-visible");
    if (lastFocusedElement && lastFocusedElement.focus) lastFocusedElement.focus();
  }

  function fillModal(consent) {
    var current = consent || defaultConsent();
    ["analytics", "marketing", "preferences"].forEach(function (key) {
      var input = byId("ms-cookie-" + key);
      if (input) input.checked = Boolean(current[key]);
    });
  }

  function openPreferences() {
    lastFocusedElement = document.activeElement;
    fillModal(readConsent());
    var overlay = byId("ms-cookie-modal-overlay");
    if (overlay) overlay.classList.add("is-visible");
    var modal = byId("ms-cookie-modal");
    if (modal) modal.focus();
  }

  function applyConsent(consent) {
    var normalized = defaultConsent(consent);
    analyticsAllowed = Boolean(normalized.analytics);
    updateConsentMode(normalized);
    window.dispatchEvent(new CustomEvent("ms:consent-changed"));

    if (normalized.analytics) {
      loadGoogleAnalytics();
    } else {
      removeAnalyticsCookies();
    }

    hideBanner();
    closeModal();
  }

  function acceptAll() {
    applyConsent(
      saveConsent({
        analytics: true,
        marketing: true,
        preferences: true
      })
    );
  }

  function rejectOptional() {
    applyConsent(
      saveConsent({
        analytics: false,
        marketing: false,
        preferences: false
      })
    );
  }

  function savePreferences() {
    applyConsent(
      saveConsent({
        analytics: Boolean(byId("ms-cookie-analytics") && byId("ms-cookie-analytics").checked),
        marketing: Boolean(byId("ms-cookie-marketing") && byId("ms-cookie-marketing").checked),
        preferences: Boolean(byId("ms-cookie-preferences") && byId("ms-cookie-preferences").checked)
      })
    );
  }

  function buildUi() {
    if (byId("ms-cookie-banner")) return;

    var banner = document.createElement("section");
    banner.id = "ms-cookie-banner";
    banner.className = "ms-cookie-banner";
    banner.setAttribute("aria-label", "Consentimento de cookies");
    banner.innerHTML =
      '<div class="ms-cookie-banner__inner">' +
      "<div>" +
      '<h2 class="ms-cookie-banner__title">Preferências de cookies</h2>' +
      '<p class="ms-cookie-banner__text">Utilizamos cookies para melhorar sua experiência, manter sessões seguras, analisar o uso do site e personalizar conteúdos. Você pode aceitar todos, recusar cookies opcionais ou gerenciar suas preferências.</p>' +
      "</div>" +
      '<div class="ms-cookie-actions">' +
      '<button class="ms-cookie-btn ms-cookie-btn--primary" type="button" data-cookie-action="accept-all">Aceitar todos</button>' +
      '<button class="ms-cookie-btn ms-cookie-btn--muted" type="button" data-cookie-action="reject">Recusar opcionais</button>' +
      '<button class="ms-cookie-btn" type="button" data-cookie-action="preferences">Gerenciar preferências</button>' +
      "</div>" +
      "</div>";

    var overlay = document.createElement("div");
    overlay.id = "ms-cookie-modal-overlay";
    overlay.className = "ms-cookie-modal-overlay";
    overlay.innerHTML =
      '<div id="ms-cookie-modal" class="ms-cookie-modal" role="dialog" aria-modal="true" aria-labelledby="ms-cookie-modal-title" tabindex="-1">' +
      '<div class="ms-cookie-modal__header">' +
      '<h2 id="ms-cookie-modal-title" class="ms-cookie-modal__title">Gerenciar preferências de cookies</h2>' +
      '<p class="ms-cookie-modal__description">Escolha quais categorias opcionais podem ser utilizadas. Cookies necessários permanecem sempre ativos para segurança e funcionamento básico.</p>' +
      "</div>" +
      '<div class="ms-cookie-modal__body">' +
      categoryHtml("necessary", "Cookies necessários", "Sempre ativos. Usados para segurança, login, sessão e funcionamento básico do site.", true, true) +
      categoryHtml("analytics", "Cookies analíticos", "Opcionais. Usados para Google Analytics, permitindo entender visitas, páginas acessadas, origem do tráfego e desempenho do site.") +
      categoryHtml("marketing", "Cookies de marketing", "Opcionais. Estrutura preparada para Meta Pixel, Google Ads ou outros pixels futuros.") +
      categoryHtml("preferences", "Cookies de preferências", "Opcionais. Usados para lembrar escolhas de interface, idioma, tema ou configurações do usuário.") +
      '<p class="ms-cookie-modal__description">Leia também nossa <a href="' +
      config.privacyPolicyUrl +
      '">Política de Privacidade</a> e nossa <a href="' +
      config.cookiePolicyUrl +
      '">Política de Cookies</a>.</p>' +
      "</div>" +
      '<div class="ms-cookie-modal__footer">' +
      '<div class="ms-cookie-actions">' +
      '<button class="ms-cookie-btn ms-cookie-btn--primary" type="button" data-cookie-action="save">Salvar preferências</button>' +
      '<button class="ms-cookie-btn" type="button" data-cookie-action="accept-all">Aceitar todos</button>' +
      '<button class="ms-cookie-btn ms-cookie-btn--muted" type="button" data-cookie-action="reject">Recusar opcionais</button>' +
      "</div>" +
      "</div>" +
      "</div>";

    document.body.appendChild(banner);
    document.body.appendChild(overlay);
  }

  function categoryHtml(key, title, text, checked, disabled) {
    return (
      '<div class="ms-cookie-category">' +
      "<div>" +
      "<h3>" +
      title +
      "</h3>" +
      "<p>" +
      text +
      "</p>" +
      "</div>" +
      '<label class="ms-cookie-switch" aria-label="' +
      title +
      '">' +
      '<input id="ms-cookie-' +
      key +
      '" type="checkbox" ' +
      (checked ? "checked " : "") +
      (disabled ? "disabled " : "") +
      "/>" +
      '<span class="ms-cookie-slider"></span>' +
      "</label>" +
      "</div>"
    );
  }

  function bindEvents() {
    document.addEventListener("click", function (event) {
      var actionButton = event.target.closest("[data-cookie-action]");
      if (actionButton) {
        var action = actionButton.getAttribute("data-cookie-action");
        if (action === "accept-all") acceptAll();
        if (action === "reject") rejectOptional();
        if (action === "preferences") openPreferences();
        if (action === "save") savePreferences();
      }

      var manager = event.target.closest("[data-cookie-manage]");
      if (manager) {
        event.preventDefault();
        openPreferences();
      }

      var track = event.target.closest("[data-track]");
      if (track) handleTrackedClick(track);
    });

    document.addEventListener("submit", function (event) {
      if (event.target && event.target.matches(".public-api-form")) {
        trackFormSubmit(event.target.getAttribute("data-endpoint") || "public_form");
      }
    });

    document.addEventListener("keydown", function (event) {
      if (event.key === "Escape") closeModal();
    });
  }

  function handleTrackedClick(element) {
    var type = element.getAttribute("data-track");
    if (type === "whatsapp") trackWhatsApp();
    if (type === "login") trackLogin();
    if (type === "orcamento") trackBudgetClick();
    if (type === "download") trackDownload(element.getAttribute("data-file-name") || element.textContent.trim());
  }

  function trackEvent(eventName, params) {
    if (!analyticsAllowed || typeof window.gtag !== "function") return;
    window.gtag("event", eventName, params || {});
  }

  function trackWhatsApp() {
    trackEvent("click_whatsapp", { event_category: "Contato" });
  }

  function trackLogin() {
    trackEvent("click_login", { event_category: "Acesso" });
  }

  function trackFormSubmit(formName) {
    trackEvent("form_submit", { event_category: "Lead", form_name: formName });
  }

  function trackBudgetClick() {
    trackEvent("click_orcamento", { event_category: "Comercial" });
  }

  function trackDownload(fileName) {
    trackEvent("download_file", { event_category: "Downloads", file_name: fileName || "arquivo" });
  }

  function prepareExternalIframes() {
    document.querySelectorAll("iframe[data-cookie-src]").forEach(function (iframe) {
      var required = iframe.getAttribute("data-cookie-required") || "preferences";
      var consent = readConsent();
      if (consent && (consent[required] || consent.marketing)) {
        iframe.src = iframe.getAttribute("data-cookie-src");
        return;
      }

      var placeholder = document.createElement("div");
      placeholder.className = "ms-external-placeholder";
      placeholder.innerHTML =
        '<p>Este conteúdo externo utiliza cookies. Para visualizar, permita cookies de preferências/marketing.</p><button class="ms-cookie-btn ms-cookie-btn--primary" type="button" data-cookie-action="preferences">Gerenciar preferências</button>';
      iframe.replaceWith(placeholder);
    });
  }

  function init() {
    buildUi();
    bindEvents();
    prepareExternalIframes();

    var consent = readConsent();
    if (isValidConsent(consent)) {
      applyConsent(consent);
    } else {
      showBanner();
    }
  }

  window.MSCookies = {
    analyticsAllowed: function () { var current = readConsent(); return isValidConsent(current) && current.analytics === true; },
    openPreferences: openPreferences,
    applyConsent: applyConsent,
    trackEvent: trackEvent,
    trackWhatsApp: trackWhatsApp,
    trackLogin: trackLogin,
    trackFormSubmit: trackFormSubmit,
    trackBudgetClick: trackBudgetClick,
    trackDownload: trackDownload,
    loadGoogleAnalytics: loadGoogleAnalytics
  };

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", init);
  } else {
    init();
  }
})();
