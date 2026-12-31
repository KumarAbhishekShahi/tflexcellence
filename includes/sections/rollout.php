<section class="ch" id="rollout">
  <div class="wrap">
    <?php chapter_head(11, 'Rollout', 'From demo to decisions in 90 days.', 'Start in synthetic mode to align leaders on the model, connect the four core systems, then run owned experiments. The plan follows the product\'s own CTO playbook: expected metric movement, an owner, a budget and 30/60/90-day milestones.'); ?>
    <div class="road">
      <div class="ms f-dora"><span class="pin">0</span><span class="when">Weeks 0–2</span><h4>Align and connect</h4><ul><li>Walk leaders through the four synthetic scenarios</li><li>Connect GitHub, Actions, Jira, ServiceNow</li><li>Map orgs, teams and repos; set role scopes</li></ul></div>
      <div class="ms f-devex"><span class="pin">30</span><span class="when">By day 30</span><h4>Baseline</h4><ul><li>Switch to live mode for core metrics</li><li>Capture a 30-day baseline with sample sizes</li><li>Each team picks its one constraint</li></ul></div>
      <div class="ms f-flow"><span class="pin">60</span><span class="when">By day 60</span><h4>Experiment</h4><ul><li>One owned experiment per team per sprint</li><li>Connect AI telemetry, LMS and eNPS aggregates</li><li>Replace proxy metrics with real feeds</li></ul></div>
      <div class="ms f-invest"><span class="pin">90</span><span class="when">By day 90</span><h4>Scale or stop</h4><ul><li>Publish decisions with their evidence</li><li>Fund the platform constraint shared across teams</li><li>Set the standing review cadence</li></ul></div>
    </div>

    <h3 class="sub-h">Connectors and data maturity</h3>
    <div class="conn">
      <div class="cn"><b>GitHub</b><small>PRs and reviews</small><span class="status st-ready">Connector ready</span></div>
      <div class="cn"><b>GitHub Actions</b><small>Deployments and CI</small><span class="status st-ready">Connector ready</span></div>
      <div class="cn"><b>Jira</b><small>Change and feature flow</small><span class="status st-ready">Connector ready</span></div>
      <div class="cn"><b>ServiceNow</b><small>Incidents and recovery</small><span class="status st-ready">Connector ready</span></div>
      <div class="cn"><b>AI telemetry</b><small>Gateway endpoint</small><span class="status st-ready">Connector boundary</span></div>
      <div class="cn"><b>L&amp;D / LMS / HRIS</b><small>Training hours and budget</small><span class="status st-proxy">Proxy until connected</span></div>
      <div class="cn"><b>eNPS / Pulse</b><small>Satisfaction and trust</small><span class="status st-proxy">Proxy until connected</span></div>
      <div class="cn"><b>Finance, IDE, Support, Evals</b><small>Cost and AI diagnostics</small><span class="status st-proxy">Production adapter needed</span></div>
    </div>
    <div class="grid2" style="margin-top:18px">
      <div class="card"><h4 style="margin-bottom:10px">Switching to live data</h4><p class="muted small" style="margin-bottom:12px">Set synthetic mode off only after live credentials are configured.</p>
<pre class="code">USE_SYNTHETIC_DATA=false
AI_TELEMETRY_URL=https://your-ai-telemetry-gateway.example.com
AI_TELEMETRY_TOKEN=your_token</pre></div>
      <div class="card"><h4 style="margin-bottom:10px">People-data integration contract</h4><p class="muted small">Export team-level aggregates with the reporting period, source timestamp and metric definition. Do not send individual survey responses or sensitive HR records. L&amp;D feeds replace the Learning Investment proxy; eNPS feeds replace the Developer Satisfaction proxy and flag burnout before attrition.</p></div>
    </div>

    <div class="cadence-split">
      <div>
        <h3 class="sub-h">Recommended review cadence</h3>
        <div class="cadence">
          <div class="cad f-devex"><span class="kicker">Developers</span><b>Weekly</b><p class="muted small">Personal feedback loop on friction they can remove this sprint.</p></div>
          <div class="cad f-flow"><span class="kicker">Managers</span><b>Every sprint</b><p class="muted small">Pick, run and judge one or two team experiments.</p></div>
          <div class="cad f-dora"><span class="kicker">Leadership</span><b>Monthly / quarterly</b><p class="muted small">Portfolio and investment decisions with trend context.</p></div>
        </div>
      </div>
      <figure class="photo">
        <img src="<?= e(img('teamwork-pixabay.jpg')) ?>" alt="An engineering team reviewing work together" loading="lazy" decoding="async" onerror="this.closest('figure').hidden=true">
      </figure>
    </div>
  </div>
</section>
