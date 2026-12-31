<section class="ch" id="how">
  <div class="wrap">
    <?php chapter_head(3, 'How it works', 'Outcomes tell you <em>what</em>. Leading signals tell you <em>why</em>. Owners decide <em>what next</em>.', 'DORA measures speed, lead time, stability and recovery. Engineering Excellence adds flow, quality, people, investment and AI signals so a poor outcome always points to a specific, ownable lever.', true); ?>

    <div class="steps3">
      <div class="stepcard f-dora"><span class="bign">01</span><span class="kicker">Observe</span><h3>Read outcomes</h3><p class="muted">Open the DORA Dashboard. Start with DORA and Reliability to understand delivery speed and production impact.</p></div>
      <div class="stepcard f-flow"><span class="bign">02</span><span class="kicker">Diagnose</span><h3>Find the lever</h3><p class="muted">Use leading indicators and the AI Dashboard to see whether queues, batch size, tests, reviews or operational load is driving the outcome.</p></div>
      <div class="stepcard f-devex"><span class="bign">03</span><span class="kicker">Improve</span><h3>Run one owned experiment</h3><p class="muted">Choose one change, name an owner, measure it over the next period and keep it only if delivery is faster without more failure or rework.</p></div>
    </div>

    <h3 class="sub-h">How the signals connect</h3>
    <div class="diagram">
      <svg viewBox="0 0 900 380" role="img" aria-labelledby="sigT">
        <title id="sigT">Flow, quality and people signals explain DORA outcomes, which drive a small owned engineering action, measured again next period</title>
        <defs>
          <marker id="ah" viewBox="0 0 10 10" refX="9" refY="5" markerWidth="7" markerHeight="7" orient="auto-start-reverse"><path d="M0,0 L10,5 L0,10 z" fill="var(--ink-2)"/></marker>
        </defs>
        <rect x="20" y="30" width="230" height="84" rx="14" fill="var(--flow-soft)" stroke="var(--flow)" stroke-width="2"/>
        <text x="40" y="62" font-size="19" font-weight="800" fill="var(--flow)">Flow</text>
        <text x="40" y="88" font-size="14" fill="var(--ink)">WIP + batch size + queues</text>
        <rect x="20" y="148" width="230" height="84" rx="14" fill="var(--devex-soft)" stroke="var(--devex)" stroke-width="2"/>
        <text x="40" y="180" font-size="19" font-weight="800" fill="var(--devex)">Quality</text>
        <text x="40" y="206" font-size="14" fill="var(--ink)">Tests + reviews + detection</text>
        <rect x="20" y="266" width="230" height="84" rx="14" fill="var(--invest-soft)" stroke="var(--invest)" stroke-width="2"/>
        <text x="40" y="298" font-size="19" font-weight="800" fill="var(--invest)">People</text>
        <text x="40" y="324" font-size="14" fill="var(--ink)">Learning + onboarding + satisfaction</text>
        <rect x="350" y="120" width="210" height="140" rx="18" fill="#1E4EC4"/>
        <text x="455" y="176" text-anchor="middle" font-size="21" font-weight="800" fill="#fff">DORA outcomes</text>
        <text x="455" y="204" text-anchor="middle" font-size="14" fill="#fff">Speed + stability</text>
        <text x="455" y="228" text-anchor="middle" font-size="11" fill="#fff" opacity=".85">DF · LT · CFR · MTTR · Reliability</text>
        <rect x="650" y="130" width="230" height="120" rx="18" fill="var(--surface)" stroke="var(--ink)" stroke-width="2"/>
        <text x="765" y="178" text-anchor="middle" font-size="19" font-weight="800" fill="var(--ink)">Engineering action</text>
        <text x="765" y="204" text-anchor="middle" font-size="14" fill="var(--ink-2)">small · owned · measurable</text>
        <path class="flowline" d="M250,72 C300,72 310,160 348,170" fill="none" stroke="var(--ink-2)" stroke-width="2" marker-end="url(#ah)"/>
        <path class="flowline" d="M250,190 L348,190" fill="none" stroke="var(--ink-2)" stroke-width="2" marker-end="url(#ah)"/>
        <path class="flowline" d="M250,308 C300,308 310,220 348,210" fill="none" stroke="var(--ink-2)" stroke-width="2" marker-end="url(#ah)"/>
        <path class="flowline" d="M560,190 L648,190" fill="none" stroke="var(--ink-2)" stroke-width="2.5" marker-end="url(#ah)"/>
        <text x="604" y="180" text-anchor="middle" font-size="11" fill="var(--ink-2)">explains</text>
        <path d="M765,250 C765,372 500,372 260,348" fill="none" stroke="#ED9010" stroke-width="2" stroke-dasharray="6 6" marker-end="url(#ah)"/>
        <text x="560" y="364" text-anchor="middle" font-size="12" fill="var(--ink-2)">measure again next period</text>
        <text x="300" y="132" font-size="11" fill="var(--ink-2)">leading signals</text>
      </svg>
    </div>

    <h3 class="sub-h">A worked example from the product</h3>
    <p class="muted sub-p">A poor DORA outcome becomes useful only when the leading signal identifies a specific lever and someone owns the experiment. Here is the reasoning the User Guide teaches managers.</p>
    <div class="chain">
      <div class="link f-invest"><small>Outcome signal</small><b>CFR = 25%</b><span class="muted">One in four releases fails or needs remediation.</span></div>
      <div class="link f-flow"><small>Leading lever</small><b>Batch size = large</b><span class="muted">Big changes are hard to review and recover.</span></div>
      <div class="link f-devex"><small>Ruled out</small><b>CI confidence = high</b><span class="muted">The test pipeline is not the cause.</span></div>
      <div class="link f-dora"><small>Decision</small><b>Ship smaller changes, not more approval</b><span class="muted">Avoid heavyweight gates.</span></div>
      <div class="link f-ai"><small>Ownership</small><b>Praveen owns the next-sprint experiment</b><span class="muted">Reviewed at sprint review.</span></div>
    </div>

    <h3 class="sub-h">Architecture: from raw events to role-scoped decisions</h3>
    <div class="pipeline">
      <div class="stage f-dora"><span class="n">STAGE 1</span><h4>Source systems</h4><div class="chips"><span class="chip">GitHub</span><span class="chip">Actions</span><span class="chip">Jira</span><span class="chip">ServiceNow</span><span class="chip">AI telemetry</span><span class="chip">LMS</span><span class="chip">eNPS</span><span class="chip">Support</span></div></div>
      <div class="stage f-devex"><span class="n">STAGE 2</span><h4>Normalize</h4><p>Stable source IDs and UTC timestamps. Deduplicate by source ID; preserve source timestamps.</p></div>
      <div class="stage f-flow"><span class="n">STAGE 3</span><h4>Authorize</h4><p>Apply role and team scope <em>before</em> aggregation. Scope is part of every cache key.</p></div>
      <div class="stage f-invest"><span class="n">STAGE 4</span><h4>Compute</h4><p>DORA, DevEx, flow, people and AI metrics using the published formula reference.</p></div>
      <div class="stage f-ai"><span class="n">STAGE 5</span><h4>Present</h4><p>Role dashboards, team drilldowns and step-by-step action plans.</p></div>
    </div>

    <div class="callout f-dora">
      <span class="ic">i</span>
      <div><b>Every metric result is self-describing.</b> <span class="muted">It carries its value, unit, sample size, period, source mode, last update, confidence and data-quality warnings, so a number never travels without its context.</span></div>
    </div>

    <h3 class="sub-h">What each source contributes</h3>
    <div class="attr">
      <div class="card f-dora"><span class="kicker">GitHub</span><h4>PRs and reviews</h4><p>PR ID, repository, author, created / ready / first-review / merged timestamps, reviewers, code-owner approval, linked requirement, commits, files changed, lines added and deleted, labels, reopen and revert events, defects found in review.</p></div>
      <div class="card f-devex"><span class="kicker">GitHub Actions</span><h4>Deployments and CI</h4><p>Workflow run ID, commit SHA, start / end timestamps, conclusion, environment, deployment ID, version, test results, coverage, security scan and rollback. Completed runs are normalized as TestRun records.</p></div>
      <div class="card f-flow"><span class="kicker">Jira</span><h4>Change and feature flow</h4><p>Issue ID and type, project, team, created / approved / completed timestamps, full status history, blocked intervals, parent epic, linked PRs and deployments, risk, story points and time spent.</p></div>
      <div class="card f-invest"><span class="kicker">ServiceNow</span><h4>Incidents and recovery</h4><p>Incident / change ID, service and repo mapping, severity, occurrence / detection / acknowledgment / resolution timestamps, root-cause commit, affected deployment, customer impact, rollback, reopen and escalation.</p></div>
      <div class="card f-ai"><span class="kicker">AI telemetry gateway</span><h4>AI-assisted work</h4><p><span class="mono">GET /v1/engineering-events</span>: requirement, created / validated / deployed timestamps, AI attribution, risk, qualified review, evaluation result, failure, rework, task success, intervention, handoff and verification hours, AI cost. No raw prompts or source code by default.</p></div>
      <div class="card f-agent"><span class="kicker">LMS · eNPS · Finance</span><h4>People and investment</h4><p>Team-level aggregates only: training hours and budget, anonymous pulse scores with minimum cohort size, fully loaded team cost. Never individual survey responses or sensitive HR records.</p></div>
    </div>
  </div>
</section>
