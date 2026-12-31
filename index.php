<?php
/**
 * Engineering Excellence by The Final Leap
 * Single-page buyer's guide. Content lives in includes/sections and data/.
 */
require __DIR__ . '/includes/functions.php';
ee_session();

$METRICS  = require EE_ROOT . '/data/metrics.php';
$PERSONAS = require EE_ROOT . '/data/personas.php';
$REFS     = require EE_ROOT . '/data/references.php';

/* Live product demo ("See it live") */
$liveUrl = 'https://engg-excellence.onrender.com/';

header('Content-Type: text/html; charset=utf-8');

require EE_ROOT . '/includes/head.php';

/* Header: add a "See it live" button beside "Book a Discovery Call". */
ob_start();
require EE_ROOT . '/includes/header.php';
$headerHtml = ob_get_clean();
$liveBtn = '<a class="btn live-btn sm" href="' . e($liveUrl) . '" target="_blank" rel="noopener" title="Open the live product demo in a new tab">'
         . '<span class="live-dot" aria-hidden="true"></span>See it live</a>';
$ctaNeedle = '<a class="btn brand sm" href="#contact">';
echo strpos($headerHtml, $ctaNeedle) !== false
    ? str_replace($ctaNeedle, $liveBtn . $ctaNeedle, $headerHtml)
    : $headerHtml;
?>
<style>
/* let grid cards shrink on narrow screens (keeps the Rollout code box from widening the page) */
.grid2 > *{min-width:0}

/* ---- See it live ---- */
.live-dot{width:8px; height:8px; border-radius:50%; background:#22C55E; flex:none; box-shadow:0 0 0 0 rgba(34,197,94,.6); animation:livePulse 2s infinite}
@keyframes livePulse{70%{box-shadow:0 0 0 7px rgba(34,197,94,0)}100%{box-shadow:0 0 0 0 rgba(34,197,94,0)}}
.btn.live-btn{border-color:var(--line); color:var(--ink); background:var(--surface)}
.btn.live-btn:hover{border-color:#22C55E}

section.live-sec{padding-block:8px 0; background:linear-gradient(var(--surface) 50%, var(--bg) 50%)}
.live-card{position:relative; overflow:hidden; display:grid; grid-template-columns:minmax(0,1.05fr) minmax(0,.95fr); gap:32px; align-items:center;
  border-radius:24px; padding:36px 40px; color:#fff; box-shadow:var(--shadow-lg);
  background:linear-gradient(135deg, var(--navy) 0%, #17144A 55%, var(--navy-3) 100%)}
.live-card::before{content:""; position:absolute; inset:0; pointer-events:none;
  background:radial-gradient(420px 260px at 0% 0%, rgba(30,78,196,.55), transparent 70%),
             radial-gradient(380px 260px at 100% 100%, rgba(237,144,16,.30), transparent 70%)}
.live-copy{position:relative; display:grid; gap:14px; align-content:start; min-width:0}
.live-tag{display:inline-flex; align-items:center; gap:8px; justify-self:start; font-family:var(--label); font-size:.72rem; font-weight:700;
  letter-spacing:.14em; text-transform:uppercase; color:#BBF7D0; background:rgba(34,197,94,.14); border:1px solid rgba(34,197,94,.35); padding:5px 12px; border-radius:999px}
.live-copy h2{color:#fff; font-size:clamp(2rem, 4vw, 2.9rem)}
.live-copy p{color:#D6D7E8; max-width:56ch}
.live-try{list-style:none; margin:2px 0 0; padding:0; display:grid; gap:6px; font-size:.92rem; color:#D6D7E8}
.live-try li{display:flex; gap:10px; align-items:flex-start}
.live-try li::before{content:"→"; color:var(--orange); font-weight:800}
.live-actions{display:flex; flex-wrap:wrap; gap:12px; align-items:center; margin-top:6px}
.btn.live-cta{background:var(--orange); border-color:var(--orange); color:var(--navy); font-size:1rem; padding:13px 24px; box-shadow:0 14px 30px -14px rgba(237,144,16,.9)}
.btn.live-cta:hover{background:#FFA62B; border-color:#FFA62B}
.live-note{font-size:.8rem; color:var(--mist)}
.live-shot{position:relative; display:block; min-width:0; text-decoration:none; color:#FAFAFA; border-radius:16px; overflow:hidden; background:#0F1117;
  border:1px solid rgba(255,255,255,.14); box-shadow:0 30px 60px -28px rgba(0,0,0,.8); transform:rotate(1.2deg); transition:transform .3s, box-shadow .3s}
.live-shot:hover{transform:rotate(0) translateY(-4px); box-shadow:0 36px 70px -28px rgba(0,0,0,.9)}
.live-shot:focus-visible{outline:3px solid var(--orange); outline-offset:4px}
.ls-bar{display:flex; gap:6px; align-items:center; padding:10px 12px; background:#16181F; border-bottom:1px solid #2B2E3A}
.ls-bar i{width:10px; height:10px; border-radius:50%}
.ls-bar i:nth-child(1){background:#FF5F57} .ls-bar i:nth-child(2){background:#FEBC2E} .ls-bar i:nth-child(3){background:#28C840}
.ls-url{margin-left:8px; flex:1; min-width:0; display:flex; align-items:center; gap:6px; background:#0F1117; border-radius:6px; padding:4px 10px;
  font-family:var(--mono); font-size:11px; color:#A3A8B8; overflow:hidden; white-space:nowrap; text-overflow:ellipsis}
.ls-url svg{flex:none; color:#22C55E}
.ls-body{padding:16px; display:grid; gap:12px}
.ls-roles{display:flex; flex-wrap:wrap; gap:6px}
.ls-roles span{font-size:11px; padding:4px 10px; border-radius:999px; background:#1A1C24; border:1px solid #2B2E3A; color:#A3A8B8}
.ls-roles span.on{background:#1E4EC4; border-color:#1E4EC4; color:#fff}
.ls-tiles{display:grid; grid-template-columns:repeat(3, minmax(0,1fr)); gap:8px}
.ls-tile{background:#1A1C24; border:1px solid #2B2E3A; border-radius:10px; padding:10px}
.ls-tile small{display:block; font-size:10px; color:#A3A8B8}
.ls-tile b{font-family:var(--display); font-size:17px}
.ls-chart{background:#1A1C24; border:1px solid #2B2E3A; border-radius:10px; padding:10px 12px}
.ls-chart small{font-size:10px; color:#A3A8B8}
.ls-chart svg{display:block; width:100%; height:64px; margin-top:4px}
.ls-open{position:absolute; right:14px; bottom:14px; display:inline-flex; align-items:center; gap:6px; font-size:12px; font-weight:700;
  padding:7px 12px; border-radius:999px; background:var(--orange); color:var(--navy); box-shadow:0 8px 18px -8px rgba(0,0,0,.6)}
@media (max-width:1000px){
  .live-card{grid-template-columns:minmax(0,1fr); padding:30px}
  .live-shot{transform:none}
}
@media (max-width:640px){
  .live-card{padding:22px; border-radius:20px}
  .ls-tiles{grid-template-columns:repeat(2, minmax(0,1fr))}
  .ls-open{position:static; margin:0 16px 16px; justify-self:start}
}
</style>
<main id="main">
<?php
$sections = ['hero', 'why', 'product', 'how', 'metrics', 'roles', 'bands', 'ai', 'value', 'trust', 'evidence', 'rollout', 'partner', 'faq', 'contact'];
foreach ($sections as $s) {
    require EE_ROOT . '/includes/sections/' . $s . '.php';

    /* "See it live" band: right after the product tour of the five workspaces. */
    if ($s === 'product'): ?>
<section class="live-sec" id="see-it-live" aria-labelledby="liveTitle">
  <div class="wrap">
    <div class="live-card">
      <div class="live-copy">
        <span class="live-tag"><span class="live-dot" aria-hidden="true"></span>Live demo</span>
        <h2 id="liveTitle">See it live</h2>
        <p>Open the working Engineering Excellence workspace and explore it yourself. Every demo value in this guide comes from it.</p>
        <ul class="live-try">
          <li>Switch roles between Developer, Manager and CTO in the sidebar</li>
          <li>Change the period from 7 to 90 days and watch the action plans update</li>
          <li>Compare the DORA Dashboard with the AI Dashboard</li>
        </ul>
        <div class="live-actions">
          <a class="btn live-cta" href="<?= e($liveUrl) ?>" target="_blank" rel="noopener">See it live
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M7 17L17 7M9 7h8v8"/></svg>
          </a>
          <span class="live-note">Opens in a new tab · synthetic demo data · may take a few seconds to wake up</span>
        </div>
      </div>
      <a class="live-shot" href="<?= e($liveUrl) ?>" target="_blank" rel="noopener" aria-label="Open the live Engineering Excellence demo in a new tab">
        <div class="ls-bar" aria-hidden="true"><i></i><i></i><i></i>
          <span class="ls-url"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 018 0v4"/></svg><?= e(preg_replace('#^https?://|/$#', '', $liveUrl)) ?></span>
        </div>
        <div class="ls-body" aria-hidden="true">
          <div class="ls-roles"><span>Developer</span><span>Manager</span><span class="on">CTO</span><span>Days back · 30</span></div>
          <div class="ls-tiles">
            <div class="ls-tile"><small>Deploy Freq</small><b>0.27/day</b></div>
            <div class="ls-tile"><small>Change Failure</small><b>33.3%</b></div>
            <div class="ls-tile"><small>AI Trust</small><b>85.7%</b></div>
          </div>
          <div class="ls-chart"><small>Delivery trend · illustrative</small>
            <svg viewBox="0 0 300 64" preserveAspectRatio="none">
              <defs><linearGradient id="lsFill" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#ED9010" stop-opacity=".45"/><stop offset="1" stop-color="#ED9010" stop-opacity="0"/></linearGradient></defs>
              <path d="M0,50 L30,46 L60,48 L90,38 L120,40 L150,30 L180,32 L210,22 L240,24 L270,14 L300,10 L300,64 L0,64 Z" fill="url(#lsFill)"/>
              <path d="M0,50 L30,46 L60,48 L90,38 L120,40 L150,30 L180,32 L210,22 L240,24 L270,14 L300,10" fill="none" stroke="#ED9010" stroke-width="2.5" stroke-linejoin="round"/>
              <circle cx="300" cy="10" r="4" fill="#ED9010"/>
            </svg>
          </div>
        </div>
        <span class="ls-open">Open live demo ↗</span>
      </a>
    </div>
  </div>
</section>
<?php endif;
}
?>
</main>
<?php require EE_ROOT . '/includes/footer.php'; ?>
