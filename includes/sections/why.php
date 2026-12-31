<section class="ch" id="why">
  <div class="wrap">
    <?php chapter_head(1, 'Why now', 'Engineering is your biggest cost line. Most enterprises still run it on intuition.', 'Leaders can see tickets closed and dashboards full of activity. What they cannot see is where time is lost, why releases fail, which investment would fix it, and whether AI tools are paying off. Engineering Excellence closes those four gaps.'); ?>
    <div class="problem">
      <div class="prob f-invest">
        <span class="kicker">Hidden capacity loss</span>
        <div class="big num">42%</div>
        <p>In Stripe's Developer Coefficient survey, developers reported a 41.1-hour week with 13.5 hours on technical debt and 3.8 hours on bad code. That is roughly two days a week not spent on new value.</p>
      </div>
      <div class="prob f-ai">
        <span class="kicker">AI without guardrails</span>
        <div class="big num">−7.2%</div>
        <p>DORA's 2024 research estimated that a 25% rise in AI adoption was associated with a 7.2% drop in delivery stability and a 1.5% drop in throughput. Adoption alone does not create value; measured adoption does.</p>
      </div>
      <div class="prob f-dora">
        <span class="kicker">Outcomes without causes</span>
        <div class="big">What ≠ why</div>
        <p>Classic DORA dashboards show four outcome numbers. They do not tell a manager whether the cause is a review queue, oversized batches, flaky tests or a staffing gap. This product pairs every outcome with its nearest lever.</p>
      </div>
    </div>
    <div class="why-split">
      <div class="card">
        <div class="chartcard">
          <svg class="donut" viewBox="0 0 160 160" width="190" height="190" role="img" aria-labelledby="donutT">
            <title id="donutT">Average developer week of 41.1 hours: 13.5 hours technical debt, 3.8 hours bad code, 23.8 hours everything else</title>
            <g transform="rotate(-90 80 80)">
              <circle cx="80" cy="80" r="60" fill="none" stroke="var(--surface-2)" stroke-width="22"/>
              <circle class="donut-seg" cx="80" cy="80" r="60" fill="none" stroke="var(--invest)" stroke-width="22" stroke-dasharray="123.8 377" stroke-dashoffset="0"/>
              <circle class="donut-seg" cx="80" cy="80" r="60" fill="none" stroke="var(--flow)" stroke-width="22" stroke-dasharray="34.9 377" stroke-dashoffset="-123.8"/>
              <circle class="donut-seg" cx="80" cy="80" r="60" fill="none" stroke="var(--devex)" stroke-width="22" stroke-dasharray="218.3 377" stroke-dashoffset="-158.7"/>
            </g>
            <text x="80" y="78" text-anchor="middle" font-size="22" font-weight="800" fill="var(--ink)">41.1h</text>
            <text x="80" y="96" text-anchor="middle" font-size="9" fill="var(--ink-2)">developer week</text>
          </svg>
          <div class="stack">
            <h3>Where a developer week goes</h3>
            <div class="legend">
              <div><span class="sw" style="background:var(--invest)"></span><span><b class="num">13.5 h</b> technical debt (33%)</span></div>
              <div><span class="sw" style="background:var(--flow)"></span><span><b class="num">3.8 h</b> fixing bad code (9%)</span></div>
              <div><span class="sw" style="background:var(--devex)"></span><span><b class="num">23.8 h</b> everything else, including new work (58%)</span></div>
            </div>
            <p class="muted small">Source: Stripe, The Developer Coefficient (2018). Engineering Excellence makes this loss visible in your own data through Rework Rate, KTLO Ratio, Flaky Test Rate, Flow Efficiency and Cost per Deployment.</p>
          </div>
        </div>
      </div>
      <figure class="photo">
        <img src="<?= e(img('software-development-pixabay.jpg')) ?>" alt="Software engineers working on code" loading="lazy" decoding="async" onerror="this.closest('figure').hidden=true">
        <figcaption><b>69%</b> of developers lose 8+ hours a week to inefficiencies. <a href="#evidence">See the industry evidence ↓</a></figcaption>
      </figure>
    </div>
  </div>
</section>
