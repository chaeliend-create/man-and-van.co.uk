<!doctype html>
<html lang="en-GB">
<head>
<base href="<?= rtrim(SITE_URL, '/') ?>/">
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <style>
    img[src="/logo.png"], img[src$="logo.png"], img[src="/logo-v2.png"], img[src$="logo-v2.png"] {
      display: none !important;
    }
    .logo-text-bold * {
      font-weight: 900 !important;
    }
  </style>
  <style>
  :root{--navy:#0f172a;--gold:#f59e0b;--white:#fff;--light:#f8fafc;--text:#1e293b;--muted:#64748b;--border:#e2e8f0}
  *{box-sizing:border-box;margin:0;padding:0}
  body{font-family:'Segoe UI',system-ui,sans-serif;color:var(--text);background:var(--white);line-height:1.7}
  a{color:var(--navy);text-decoration:none}
  a:hover{color:var(--gold)}
  img{max-width:100%;display:block}
  .container{max-width:1140px;margin:0 auto;padding:0 20px}
  /* NAV */
  .site-nav{background:var(--navy);color:var(--white);padding:0}
  .nav-inner{display:flex;align-items:center;justify-content:space-between;max-width:1140px;margin:0 auto;padding:0 20px;flex-wrap:wrap;gap:10px}
  .nav-logo{display:flex;align-items:center;gap:10px;padding:14px 0;font-size:1.1rem;font-weight:700;color:var(--white)}
  .nav-logo img{height:38px;width:auto}
  .nav-links{display:flex;gap:4px;flex-wrap:wrap}
  .nav-links a{color:rgba(255,255,255,.85);padding:8px 12px;border-radius:4px;font-size:.875rem;white-space:nowrap}
  .nav-links a:hover{background:rgba(255,255,255,.12);color:var(--white)}
  .nav-cta{background:var(--gold);color:var(--navy)!important;font-weight:700;border-radius:6px!important}
  /* HERO */
  .hero{background:linear-gradient(135deg,var(--navy) 0%,#1e3a5f 100%);color:var(--white);padding:60px 20px;text-align:center}
  .hero h1{font-size:clamp(1.8rem,4vw,2.8rem);font-weight:800;line-height:1.2;margin-bottom:16px}
  .hero p{font-size:1.1rem;opacity:.85;max-width:680px;margin:0 auto 28px}
  /* CONTENT */
  .content-section{padding:60px 20px}
  .content-section.alt{background:var(--light)}
  .content-section h2{font-size:1.75rem;font-weight:700;color:var(--navy);margin-bottom:12px;margin-top:40px}
  .content-section h2:first-child{margin-top:0}
  .content-section h3{font-size:1.25rem;font-weight:600;color:var(--navy);margin:28px 0 8px}
  .content-section p{margin-bottom:16px;color:var(--text)}
  /* CARDS */
  .card-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:20px;margin-top:24px}
  .card{background:var(--white);border:1px solid var(--border);border-radius:12px;padding:24px;transition:box-shadow .2s}
  .card:hover{box-shadow:0 8px 30px rgba(0,0,0,.1)}
  .card h3{font-size:1rem;font-weight:700;color:var(--navy);margin-bottom:8px}
  .card p{font-size:.875rem;color:var(--muted);margin-bottom:12px}
  .card a{font-size:.875rem;font-weight:600;color:var(--gold)}
  /* LINKS CLOUD */
  .link-cloud{display:flex;flex-wrap:wrap;gap:8px;margin-top:16px}
  .link-chip{background:var(--light);border:1px solid var(--border);padding:6px 14px;border-radius:20px;font-size:.85rem;color:var(--navy);white-space:nowrap;transition:background .15s,border-color .15s}
  .link-chip:hover{background:var(--navy);color:var(--white);border-color:var(--navy)}
  /* BREADCRUMB */
  .breadcrumb{background:var(--light);border-bottom:1px solid var(--border);padding:12px 20px}
  .breadcrumb-inner{max-width:1140px;margin:0 auto;font-size:.85rem;color:var(--muted)}
  .breadcrumb-inner a{color:var(--navy)}
  .breadcrumb-inner span{margin:0 8px}
  /* FOOTER */
  .site-footer{background:var(--navy);color:rgba(255,255,255,.75);padding:48px 20px 24px}
  .footer-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:32px;max-width:1140px;margin:0 auto 40px}
  .footer-col h4{color:var(--white);font-size:.95rem;font-weight:700;margin-bottom:14px}
  .footer-col a{display:block;color:rgba(255,255,255,.65);font-size:.875rem;margin-bottom:8px;transition:color .15s}
  .footer-col a:hover{color:var(--white)}
  .footer-bottom{text-align:center;font-size:.8rem;color:rgba(255,255,255,.4);max-width:1140px;margin:0 auto;border-top:1px solid rgba(255,255,255,.1);padding-top:24px}
  @media(max-width:600px){.hero h1{font-size:1.6rem}}
  </style>
  <title><?= $hh($page_title) ?> — Man and Van Hire</title>
  <meta name="description" content="<?= $hh($meta_desc) ?>">
  <link rel="canonical" href="<?= $hh($canonical) ?>">
  <?= $seo_extra ?>
</head>
<body>
<nav class="site-nav">
  <div class="nav-inner">
    <a class="nav-logo" href="https://man-and-van-hire.co.uk"><img src="https://man-and-van-hire.co.uk/logo-v2.png" alt="Man and Van Hire UK logo" loading="lazy"> Man and Van Hire UK</a>
    <div class="nav-links">
      <a href="https://man-and-van-hire.co.uk/house-removals">House Removals</a>
      <a href="https://man-and-van-hire.co.uk/office-removals">Office Removals</a>
      <a href="https://man-and-van-hire.co.uk/packing-service">Packing</a>
      <a href="https://man-and-van-hire.co.uk/storage">Storage</a>
      <a href="https://man-and-van-hire.co.uk/piano-moving">Piano Moving</a>
      <a href="https://man-and-van-hire.co.uk/areas-covered">Areas</a>
      <a href="https://man-and-van-hire.co.uk/blog">Blog</a>
      <a href="https://man-and-van-hire.co.uk/get-quote" class="nav-cta">Get a Quote</a>
    </div>
  </div>
</nav>
<div class="breadcrumb"><div class="breadcrumb-inner"><a href="https://man-and-van-hire.co.uk">Home</a> <span>›</span><a href="https://man-and-van-hire.co.uk/blog">Blog</a></div></div>
