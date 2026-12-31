/* Einwilligung für GA4, Videos auf Klick. Konfiguration: window.sbConsent (inc/consent.php) */
(function () {
  var c = window.sbConsent, KEY = 'sb-consent', MAX = 180 * 864e5, box;
  if (!c) return;

  function read() {
    try {
      var v = JSON.parse(localStorage.getItem(KEY));
      return v && v.version === c.version && Date.now() - Date.parse(v.time) < MAX ? v : null;
    } catch (e) { return null; }
  }
  function save(ok) {
    try { localStorage.setItem(KEY, JSON.stringify({ analytics: ok, version: c.version, time: new Date().toISOString() })); } catch (e) {}
  }
  function loadGa() {
    if (window.sbGaLoaded) return;
    window.sbGaLoaded = true;
    window.dataLayer = window.dataLayer || [];
    window.gtag = function () { window.dataLayer.push(arguments); };
    gtag('consent', 'default', { analytics_storage: 'granted', ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied' });
    gtag('js', new Date());
    gtag('config', c.ga);
    var s = document.createElement('script');
    s.async = true;
    s.src = 'https://www.googletagmanager.com/gtag/js?id=' + c.ga;
    document.head.appendChild(s);
  }
  function clearGa() {
    var parts = location.hostname.split('.');
    document.cookie.split(';').forEach(function (p) {
      var n = p.split('=')[0].trim();
      if (!/^_(ga|gid|gat)/.test(n)) return;
      var end = n + '=;expires=Thu, 01 Jan 1970 00:00:00 GMT;path=/';
      document.cookie = end;
      for (var i = 0; i < parts.length - 1; i++) document.cookie = end + ';domain=.' + parts.slice(i).join('.');
    });
  }
  function choose(ok) {
    save(ok);
    box.hidden = true;
    if (ok) return loadGa();
    if (window.sbGaLoaded) window['ga-disable-' + c.ga] = true;
    clearGa();
    if (window.sbGaLoaded) location.reload();
  }
  function el(tag, cls, text) {
    var e = document.createElement(tag);
    if (cls) e.className = cls;
    if (text) e.textContent = text;
    return e;
  }
  function open(focus) {
    if (!box) {
      box = el('section', 'sb-consent');
      box.setAttribute('aria-label', c.t.settings);
      var p = el('p', '', c.t.text + ' '), a = el('a', '', c.t.privacy);
      a.href = c.privacy;
      p.appendChild(a);
      var row = el('div', 'sb-consent-row');
      [[c.t.no, false], [c.t.yes, true]].forEach(function (b) {
        var btn = el('button', '', b[0]);
        btn.type = 'button';
        btn.addEventListener('click', function () { choose(b[1]); });
        row.appendChild(btn);
      });
      box.append(p, row);
      document.body.appendChild(box);
    }
    box.hidden = false;
    if (focus) box.querySelector('button').focus();
  }

  var link = el('button', 'sb-consent-link', c.t.settings);
  link.type = 'button';
  link.addEventListener('click', function () { open(true); });
  (document.querySelector('#footer-outer #copyright p') || document.querySelector('#footer-outer') || document.body).append(' ', link);

  document.addEventListener('click', function (e) {
    // Mit Titelbild startet ein Klick irgendwo auf das Bild, sonst nur der Knopf.
    var b = e.target.closest('.sb-load button, .sb-load.sb-has-poster');
    if (!b || e.target.closest('a, .sb-pp')) return; // .sb-pp hält nur den stummen Kurzfilm an
    var w = b.closest('.sb-load'), f = document.createElement('iframe'), src = w.dataset.src;
    // Der Klick gilt gleich als Start, sonst müsste man im Player noch einmal drücken.
    if (/^https:\/\/(player\.vimeo\.com|www\.youtube-nocookie\.com)\//.test(src)) src += (src.indexOf('?') < 0 ? '?' : '&') + 'autoplay=1';
    f.src = src;
    f.title = w.dataset.title;
    f.allow = 'autoplay; fullscreen; picture-in-picture; xr-spatial-tracking';
    f.allowFullscreen = true;
    w.replaceWith(f);
    f.focus();
  });

  var v = read();
  if (!v) open(false);
  else if (v.analytics) loadGa();
})();
