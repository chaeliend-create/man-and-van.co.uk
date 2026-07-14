(function () {
  var STORAGE_KEY = 'mv_cookie_consent';
  if (localStorage.getItem(STORAGE_KEY)) return; // already decided

  var GREEN = '#6abf30';
  var DARK_GREEN = '#57a022';

  var styles = [
    '#mv-cookie-banner{position:fixed;bottom:0;left:0;right:0;z-index:99999;',
    'background:#fff;color:#111;font-family:Inter,system-ui,sans-serif;',
    'box-shadow:0 -4px 24px rgba(0,0,0,.18);border-radius:16px 16px 0 0;',
    'padding:28px 24px 24px;max-width:560px;margin:0 auto;right:0;left:0;}',

    '#mv-cookie-banner h2{margin:0 0 12px;font-size:1.15rem;font-weight:700;color:#111;}',
    '#mv-cookie-banner p{margin:0 0 20px;font-size:.9rem;line-height:1.55;color:#444;}',

    '#mv-cookie-banner .mv-btn{display:block;width:100%;padding:13px 16px;',
    'border-radius:8px;font-size:.95rem;font-weight:600;cursor:pointer;',
    'text-align:center;transition:background .18s,color .18s;border:2px solid ' + GREEN + ';',
    'margin-bottom:10px;}',

    '#mv-cookie-banner .mv-btn-primary{background:' + GREEN + ';color:#fff;border-color:' + GREEN + ';}',
    '#mv-cookie-banner .mv-btn-primary:hover{background:' + DARK_GREEN + ';border-color:' + DARK_GREEN + ';}',
    '#mv-cookie-banner .mv-btn-outline{background:#fff;color:#111;}',
    '#mv-cookie-banner .mv-btn-outline:hover{background:#f4fce8;}',

    '#mv-cookie-banner .mv-policy{font-size:.78rem;color:#888;text-align:center;margin-top:8px;}',
    '#mv-cookie-banner .mv-policy a{color:' + GREEN + ';text-decoration:underline;}',

    '#mv-cookie-overlay{position:fixed;inset:0;z-index:99998;background:rgba(0,0,0,.45);}',

    // Customise panel
    '#mv-cookie-custom{display:none;margin-top:12px;border-top:1px solid #e5e7eb;padding-top:16px;}',
    '#mv-cookie-custom label{display:flex;align-items:center;gap:10px;font-size:.88rem;',
    'color:#333;margin-bottom:8px;cursor:pointer;}',
    '#mv-cookie-custom input[type=checkbox]{accent-color:' + GREEN + ';width:16px;height:16px;}',
    '#mv-cookie-custom .mv-save{margin-top:14px;}'
  ].join('');

  var styleEl = document.createElement('style');
  styleEl.textContent = styles;
  document.head.appendChild(styleEl);

  var overlay = document.createElement('div');
  overlay.id = 'mv-cookie-overlay';
  document.body.appendChild(overlay);

  var banner = document.createElement('div');
  banner.id = 'mv-cookie-banner';
  banner.setAttribute('role', 'dialog');
  banner.setAttribute('aria-label', 'Cookie consent');
  banner.innerHTML = [
    '<h2>We value your privacy</h2>',
    '<p>We use cookies to enhance your browsing experience, serve personalised ads or content, ',
    'and analyse our traffic. By clicking \u201cAccept All\u201d, you consent to our use of cookies.</p>',

    '<button class="mv-btn mv-btn-primary" id="mv-accept-all">Accept All</button>',
    '<button class="mv-btn mv-btn-outline" id="mv-customise">Customise</button>',
    '<button class="mv-btn mv-btn-outline" id="mv-reject-all">Reject All</button>',

    '<div id="mv-cookie-custom">',
      '<label><input type="checkbox" checked disabled> Strictly Necessary (always on)</label>',
      '<label><input type="checkbox" id="mv-chk-analytics"> Analytics &amp; Performance</label>',
      '<label><input type="checkbox" id="mv-chk-marketing"> Marketing &amp; Advertising</label>',
      '<button class="mv-btn mv-btn-primary mv-save" id="mv-save-prefs">Save Preferences</button>',
    '</div>',

    '<p class="mv-policy">Read our <a href="/privacy-policy">Privacy Policy</a> to learn more.</p>'
  ].join('');

  document.body.appendChild(banner);

  function dismiss(prefs) {
    localStorage.setItem(STORAGE_KEY, JSON.stringify(prefs));
    banner.style.display = 'none';
    overlay.style.display = 'none';
  }

  document.getElementById('mv-accept-all').addEventListener('click', function () {
    dismiss({ necessary: true, analytics: true, marketing: true });
  });

  document.getElementById('mv-reject-all').addEventListener('click', function () {
    dismiss({ necessary: true, analytics: false, marketing: false });
  });

  document.getElementById('mv-customise').addEventListener('click', function () {
    var panel = document.getElementById('mv-cookie-custom');
    panel.style.display = panel.style.display === 'block' ? 'none' : 'block';
  });

  document.getElementById('mv-save-prefs').addEventListener('click', function () {
    dismiss({
      necessary: true,
      analytics: document.getElementById('mv-chk-analytics').checked,
      marketing: document.getElementById('mv-chk-marketing').checked
    });
  });
})();
