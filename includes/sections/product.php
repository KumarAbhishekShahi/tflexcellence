<?php
$TOUR = [
 'home' => ['label'=>'Home','role'=>'Developer','who'=>'Ajit','f'=>'dora',
  'body'=>'<div class="app-block"><b>Why DORA?</b><p>Turns delivery into measurable outcomes: speed, lead time, stability and recovery.</p></div><div class="app-block"><b>Why DORA is not enough</b><p>Adds flow, quality, people, investment and AI-era signals to explain why.</p></div><div class="app-metrics"><div class="app-m"><small>01</small><b>Observe</b></div><div class="app-m"><small>02</small><b>Diagnose</b></div><div class="app-m"><small>03</small><b>Improve</b></div></div>',
  'title'=>'Orientation and data status at a glance',
  'lede'=>'The landing page explains what DORA is, where it came from, why it is not enough on its own, and how to use the workspace: observe, diagnose, improve.',
  'items'=>['<b>Connected systems strip</b> shows each source as Synthetic, Proxy or Live, so nobody mistakes demo numbers for production.','<b>The DORA model</b>: Deployment Frequency, Lead Time for Changes, Change Failure Rate, Time to Restore.','<b>Guardrail message</b>: metrics are team and system measures, never an individual productivity score.']],
 'dora' => ['label'=>'DORA Dashboard','role'=>'Executive','who'=>'Kumar','f'=>'devex',
  'body'=>'<div class="app-metrics"><div class="app-m"><small>Deploy Freq</small><b>0.27/day</b></div><div class="app-m"><small>Reliability</small><b>83.3%</b></div><div class="app-m"><small>Lead Time</small><b>30.00 h</b></div><div class="app-m"><small>CFR</small><b>33.3%</b></div><div class="app-m"><small>MTTR</small><b>9.0h</b></div><div class="app-m"><small>PR Cycle</small><b>30.00 h</b></div><div class="app-m"><small>CI Success</small><b>66.7%</b></div><div class="app-m"><small>Flaky Tests</small><b>28.6%</b></div><div class="app-m"><small>KTLO</small><b>29.6%</b></div><div class="app-m"><small>Onboarding</small><b>7.0 days</b></div></div><div class="app-block"><b>Step-by-step Action Plan</b><p>1. Find the systemic pattern · 2. Prioritize one investment · 3. Fund a controlled rollout · 4. Scale or stop</p></div>',
  'title'=>'One dashboard that adapts to the role',
  'lede'=>'The same page renders a Developer, Manager or CTO view, each scoped by authorization and each ending with a four-step action plan built from the live numbers.',
  'items'=>['<b>DORA outcomes</b>: 5 delivery and reliability metrics.','<b>Developer experience</b>: PR cycle time, review latency, CI success, rework.','<b>Flow &amp; quality</b>: 8 leading diagnostics such as flow efficiency, batch size and flaky tests.','<b>Investment &amp; people</b> (manager, CTO): KTLO, cost, learning, onboarding, satisfaction.','<b>CTO extras</b>: performance bands, strategic insights and a team drilldown.']],
 'ai' => ['label'=>'AI Dashboard','role'=>'Manager','who'=>'Praveen','f'=>'ai',
  'body'=>'<div class="app-block"><b>AI Engineering Excellence</b><p>Team scope: Infrastructure · Synthetic scenario: healthy · Confidence: illustrative</p></div><div class="app-metrics"><div class="app-m"><small>Time to Value</small><b>3.7 d</b></div><div class="app-m"><small>Review Cov.</small><b>93.8%</b></div><div class="app-m"><small>Cycle Gain</small><b>20.0%</b></div><div class="app-m"><small>AI CFR</small><b>6.2%</b></div><div class="app-m"><small>$/Validated</small><b>4.8</b></div><div class="app-m"><small>Trust</small><b>85.7%</b></div></div><div class="app-block"><b>AI Action Plan</b><p>Confirm value · Check controls · Protect quality · Scale responsibly</p></div>',
  'title'=>'Validated value, safety, economics and sustainability of AI-assisted delivery',
  'lede'=>'Every AI view states its team scope, source mode and confidence level, then pairs speed with guardrails.',
  'items'=>['<b>Executive summary</b>: 8 headline metrics from time to validated value to developer trust.','<b>Agentic diagnostics</b>: 7 signals including agent task success, intervention and handoff latency.','<b>AI action plan</b> with an explicit rule: pair every speed signal with failure, rework, evaluation, cost and trust.']],
 'ug' => ['label'=>'User Guide','role'=>'Manager','who'=>'Praveen','f'=>'flow',
  'body'=>'<div class="app-block"><b>Dashboard metric map</b><p>1. Read outcomes · 2. Find the lever · 3. Take a focused action · 4. Compare responsibly</p></div><div class="app-block"><b>Persona playbooks</b><p>Ajit · Developer — Praveen · Manager — Kumar · CTO</p></div><div class="app-block"><b>A simple example review</b><p>CFR = 25% → batch size large → ship smaller changes, not more approval</p></div>',
  'title'=>'Built-in enablement for every audience',
  'lede'=>'The guide teaches people to turn evidence into decisions, so adoption does not depend on a consultant.',
  'items'=>['<b>Metric map</b>: read outcomes, find the lever, act, compare responsibly.','<b>Three persona playbooks</b> with 30 worked metric-to-action examples.','<b>Business value tables</b> for every DORA, DevEx and leading metric.','<b>Connection and data maturity</b>, including privacy rules for L&amp;D and eNPS.']],
 'dg' => ['label'=>'Developer Guide','role'=>'Executive','who'=>'Kumar','f'=>'invest',
  'body'=>'<div class="app-block"><b>Architecture</b><p>Sources → Normalize → Authorize → Compute → Present</p></div><div class="app-block"><b>Complete metric formula reference</b><p>Displayed metric · Source attributes · Filter and join · Operators · Example</p></div><div class="app-block"><b>Synthetic and live modes</b><p>USE_SYNTHETIC_DATA=false · live mode must fail visibly</p></div>',
  'title'=>'An auditable implementation contract',
  'lede'=>'The part that wins over sceptical engineering leaders: everything is documented down to the field.',
  'items'=>['<b>Data contract</b> for source events and metric results.','<b>Source attributes</b> for GitHub, Actions, Jira, ServiceNow and the AI gateway.','<b>Formula reference</b> for every displayed metric, with demo approximations flagged.','<b>Engineering rules</b> for authorization, fair comparison and privacy.']],
];
?>
<section class="ch alt" id="product">
  <div class="wrap">
    <?php chapter_head(2, 'The product', 'Five workspaces, one decision view.', 'Every user signs in with a role and a period (7 to 90 days, default 30). The workspace then scopes data to what that role is allowed to see and the decisions that role actually makes. Click through the tour.'); ?>
    <div class="tabs" role="tablist" id="tourTabs" aria-label="Product tour">
      <?php $first = true; foreach ($TOUR as $k => $t): ?>
        <button class="tab" role="tab" type="button" id="t-<?= e($k) ?>" aria-controls="tp-<?= e($k) ?>" aria-selected="<?= $first ? 'true' : 'false' ?>" data-tour="<?= e($k) ?>"><?= e($t['label']) ?></button>
      <?php $first = false; endforeach; ?>
    </div>
    <?php $first = true; foreach ($TOUR as $k => $t): ?>
    <div class="tour" role="tabpanel" id="tp-<?= e($k) ?>" aria-labelledby="t-<?= e($k) ?>"<?= $first ? '' : ' hidden' ?>>
      <div class="app" aria-hidden="true">
        <div class="app-bar"><i></i><i></i><i></i><span>engg-excellence.onrender.com</span></div>
        <div class="app-body">
          <div class="app-side">
            <b>Login</b>
            <small>Role</small><div class="app-field"><span><?= e($t['role']) ?></span><span>▾</span></div>
            <small>Individual</small><div class="app-field"><span><?= e($t['who']) ?></span><span>▾</span></div>
            <b style="margin-top:10px">Period</b>
            <small>Days back · 30</small><div class="app-slider"></div>
            <small style="margin-top:6px">2026-09-25 to 2026-10-25</small>
          </div>
          <div class="app-main">
            <h5>Engineering Excellence</h5>
            <div class="app-tabs"><?php foreach ($TOUR as $k2 => $t2): ?><span class="<?= $k2 === $k ? 'on' : '' ?>"><?= e($t2['label']) ?></span><?php endforeach; ?></div>
            <div class="app-conn">
              <span>GitHub <em>● Synthetic</em></span><span>GitHub Actions <em>● Synthetic</em></span><span>Jira <em>● Synthetic</em></span><span>ServiceNow <em>● Synthetic</em></span><span class="px">L&amp;D / LMS <em>○ Proxy</em></span><span class="px">eNPS / Pulse <em>○ Proxy</em></span>
            </div>
            <?= $t['body'] ?>
          </div>
        </div>
      </div>
      <div class="tour-copy">
        <span class="kicker f-<?= e($t['f']) ?>"><?= e($t['label']) ?></span>
        <h3><?= e($t['title']) ?></h3>
        <p class="muted"><?= e($t['lede']) ?></p>
        <ul class="ticks"><?php foreach ($t['items'] as $it): ?><li><?= $it ?></li><?php endforeach; ?></ul>
      </div>
    </div>
    <?php $first = false; endforeach; ?>
  </div>
</section>
