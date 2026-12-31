<section class="ch alt" id="value">
  <div class="wrap">
    <?php chapter_head(8, 'Business value', 'What the enterprise gets: speed, stability, lower cost, healthier teams and governed AI.', ''); ?>
    <div class="benefits">
      <div class="ben f-dora"><span class="kicker">Speed to market</span><h3>Ship value sooner</h3><ul><li>Deployment Frequency and Lead Time expose release cadence</li><li>Feature Lead Time splits planning delay from coding delay</li><li>Flow Efficiency finds the waiting time to remove</li></ul></div>
      <div class="ben f-invest"><span class="kicker">Stability</span><h3>Fewer, shorter outages</h3><ul><li>Change Failure Rate and Reliability track customer impact</li><li>MTTR and MTTD show whether detection or response is the gap</li><li>Batch Size and Review Effectiveness prevent failures upstream</li></ul></div>
      <div class="ben f-flow"><span class="kicker">Cost</span><h3>Spend where it moves the needle</h3><ul><li>Cost per Deployment as an investigation signal, never a ranking</li><li>KTLO Ratio makes operational load a visible portfolio choice</li><li>CI Success and Flaky Test Rate expose wasted compute and time</li></ul></div>
      <div class="ben f-devex"><span class="kicker">Productivity</span><h3>Remove the organization-wide tax</h3><ul><li>Review Latency and PR Cycle Time surface hidden queues</li><li>Rework Rate shows capacity lost to corrections</li><li>WIP shows context switching before it shows up in delivery</li></ul></div>
      <div class="ben f-agent"><span class="kicker">People</span><h3>Catch burnout before attrition</h3><ul><li>Developer Satisfaction alongside on-call load and DORA</li><li>Onboarding Time to first production change</li><li>Learning Investment linked to quality and rework</li></ul></div>
      <div class="ben f-ai"><span class="kicker">AI governance</span><h3>Turn AI spend into evidence</h3><ul><li>Validated value, not code volume</li><li>Review, evaluation and traceability coverage by risk tier</li><li>Fully loaded cost per validated change</li></ul></div>
    </div>

    <h3 class="sub-h">Estimate the value for your organization</h3>
    <p class="muted sub-p">An illustrative model with your own assumptions. It values two things the product makes measurable: engineering capacity recovered from friction and rework, and downtime avoided through faster recovery. Replace the defaults with your 30-day baseline once data is connected.</p>
    <div class="roi">
      <form class="card" id="roiForm" onsubmit="return false">
        <div class="grid2 tight">
          <div class="field"><label for="rCur">Currency</label><select id="rCur"><option value="USD">US dollar ($)</option><option value="INR">Indian rupee (₹)</option><option value="EUR">Euro (€)</option><option value="GBP">Pound (£)</option></select></div>
          <div class="field"><label for="rEng">Engineers</label><input id="rEng" type="number" min="1" step="1" value="200" inputmode="numeric"></div>
        </div>
        <div class="field"><label for="rCost">Fully loaded cost per engineer, per year</label><input id="rCost" type="number" min="0" step="1000" value="120000" inputmode="numeric"></div>
        <div class="field f-invest"><label for="rLost">Capacity lost to friction, rework and waiting <output id="oLost" for="rLost"></output></label><input id="rLost" type="range" min="5" max="45" step="1" value="20"><small class="muted">Stripe's survey average was 42% for tech debt and bad code combined; Atlassian found 69% of developers lose 8+ hours a week. 20% is a conservative default.</small></div>
        <div class="field f-devex"><label for="rRec">Share of that loss you recover <output id="oRec" for="rRec"></output></label><input id="rRec" type="range" min="5" max="50" step="1" value="20"></div>
        <hr class="dash">
        <div class="grid2 tight">
          <div class="field"><label for="rInc">Production incidents / month</label><input id="rInc" type="number" min="0" step="1" value="8" inputmode="numeric"></div>
          <div class="field"><label for="rHrs">Average hours to restore</label><input id="rHrs" type="number" min="0" step="0.5" value="9" inputmode="decimal"></div>
          <div class="field"><label for="rDown">Cost of one downtime hour</label><input id="rDown" type="number" min="0" step="500" value="5000" inputmode="numeric"></div>
          <div class="field f-flow"><label for="rMttr">MTTR reduction <output id="oMttr" for="rMttr"></output></label><input id="rMttr" type="range" min="0" max="60" step="1" value="25"></div>
        </div>
        <small class="muted">For scale: Uptime Institute found 54% of significant outages cost more than $100,000.</small>
      </form>
      <div class="roi-out" aria-live="polite">
        <div><small>Estimated annual value</small><div class="big num" id="roiTotal">—</div></div>
        <div class="sub">
          <div><small>Capacity recovered</small><b class="num" id="roiCap">—</b><small id="roiFte"></small></div>
          <div><small>Downtime cost avoided</small><b class="num" id="roiDown">—</b><small id="roiHrs"></small></div>
        </div>
        <div class="roi-bar" aria-hidden="true"><span id="roiBarCap"></span><span id="roiBarDown"></span></div>
        <small>Formula: engineers × cost × capacity lost × share recovered, plus incidents × 12 × restore hours × hourly cost × MTTR reduction. Illustrative only; it is not a guarantee of results.</small>
        <a class="btn brand" href="#contact">Validate these numbers with us →</a>
      </div>
    </div>

    <h3 class="sub-h">Who benefits, and how</h3>
    <div class="stakeholders">
      <div class="sh f-dora"><b>CTO / VP Engineering</b><p>Portfolio view across teams, platform investment cases with expected metric movement, and published scale-or-stop decisions.</p></div>
      <div class="sh f-flow"><b>Engineering managers</b><p>One or two evidence-based experiments per sprint instead of process mandates; WIP limits, review agreements and smaller batches.</p></div>
      <div class="sh f-devex"><b>Developers</b><p>A personal feedback loop on friction they can remove this sprint, with an explicit rule that metrics are never a personal score.</p></div>
      <div class="sh f-invest"><b>CFO and finance</b><p>Cost per deployment, KTLO share and cost per validated AI change put engineering spend in investment terms.</p></div>
      <div class="sh f-agent"><b>HR and people leaders</b><p>Onboarding time, learning investment and satisfaction as privacy-safe team aggregates, read next to workload.</p></div>
      <div class="sh f-ai"><b>Risk and compliance</b><p>Human review and evaluation coverage by risk tier, requirement traceability and incident linkage for AI-assisted change.</p></div>
      <div class="sh f-dora"><b>Product leaders</b><p>Feature lead time shows where the idea-to-production delay sits outside engineering, so fixes target refinement and dependencies.</p></div>
    </div>
  </div>
</section>
