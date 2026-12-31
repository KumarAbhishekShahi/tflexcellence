<section class="ch" id="trust">
  <div class="wrap">
    <?php chapter_head(9, 'Why you should believe it', 'Built on a decade of research, and transparent enough to audit.', 'Two reasons to trust the numbers. The core model comes from the DORA research program, the most widely cited study of software delivery performance. And every metric in this product has a published formula, source fields and data-quality context, so your own engineers can check it.'); ?>
    <div class="evid">
      <div class="card logbars">
        <h3>The gap between elite and low performers is not small</h3>
        <p class="muted small" style="margin:6px 0 14px">How many times better elite teams performed than low performers in DORA's 2019 report. Log scale.</p>
        <svg viewBox="0 0 640 250" role="img" aria-labelledby="lbT">
          <title id="lbT">Elite versus low performers, DORA 2019: 2,604 times faster recovery, 208 times more frequent deploys, 106 times faster lead time, 7 times lower change failure rate</title>
          <g stroke="var(--line)" stroke-width="1">
            <line x1="170" y1="16" x2="170" y2="212"/><line x1="280" y1="16" x2="280" y2="212"/><line x1="390" y1="16" x2="390" y2="212"/><line x1="500" y1="16" x2="500" y2="212"/><line x1="610" y1="16" x2="610" y2="212"/>
          </g>
          <g font-size="12" fill="var(--ink-2)" text-anchor="middle">
            <text x="170" y="234">1×</text><text x="280" y="234">10×</text><text x="390" y="234">100×</text><text x="500" y="234">1,000×</text><text x="610" y="234">10,000×</text>
          </g>
          <g font-size="13" fill="var(--ink)" font-weight="600" text-anchor="end">
            <text x="160" y="45">Time to restore</text><text x="160" y="93">Deploy frequency</text><text x="160" y="141">Lead time</text><text x="160" y="189">Change failure rate</text>
          </g>
          <rect class="lbar" x="170" y="26" width="375.8" height="28" rx="6" fill="var(--flow)"/>
          <rect class="lbar" x="170" y="74" width="255" height="28" rx="6" fill="var(--dora)"/>
          <rect class="lbar" x="170" y="122" width="222.8" height="28" rx="6" fill="var(--devex)"/>
          <rect class="lbar" x="170" y="170" width="93" height="28" rx="6" fill="var(--invest)"/>
          <g font-size="14" font-weight="800" fill="var(--ink)">
            <text x="553" y="45">2,604×</text><text x="433" y="93">208×</text><text x="401" y="141">106×</text><text x="271" y="189">7×</text>
          </g>
        </svg>
        <p class="muted small">Source: <a href="https://www.devclass.com/devops/2019/08/27/number-of-elite-devops-organisations-triples-in-a-year-says-dora/1631027" target="_blank" rel="noopener">DevClass on DORA 2019 ↗</a></p>
      </div>
      <div class="facts">
        <div class="fact f-dora"><span class="fv">2×</span><div><p>Elite performers were twice as likely to exceed profitability, productivity and customer satisfaction targets, according to DORA research.</p><a href="https://scrums.com/blog/deployment-frequency-benchmarks" target="_blank" rel="noopener">Scrums.com summary of DORA ↗</a></div></div>
        <div class="fact f-devex"><span class="fv">39k+</span><div><p>Professionals whose responses informed DORA's 2024 State of DevOps analysis, its tenth annual report.</p><a href="https://dlsthoughts.substack.com/p/doras-state-of-devops-in-2024" target="_blank" rel="noopener">DORA 2024 overview ↗</a></div></div>
        <div class="fact f-ai"><span class="fv">90%</span><div><p>Share of technology professionals using AI at work in DORA's 2025 report, which describes AI as an amplifier of existing strengths and weaknesses.</p><a href="https://cloud.google.com/blog/products/ai-machine-learning/announcing-the-2025-dora-report" target="_blank" rel="noopener">Google Cloud, 2025 DORA report ↗</a></div></div>
        <div class="fact f-flow"><span class="fv">Rework</span><div><p>DORA's 2024 report added rework rate as a stability measure alongside change failure rate. This product tracks both, for all work and for AI-assisted work.</p><a href="https://dlsthoughts.substack.com/p/doras-state-of-devops-in-2024" target="_blank" rel="noopener">DORA 2024 overview ↗</a></div></div>
        <div class="fact f-invest"><span class="fv">Lighter</span><div><p>DORA's lead researcher found that lighter-weight change processes beat heavyweight approval gates, the same principle behind this product's "smaller changes, not more approval" guidance.</p><a href="https://devops.com/dora-report-devops-maturity-levels-rise/" target="_blank" rel="noopener">DevOps.com on DORA 2019 ↗</a></div></div>
      </div>
    </div>

    <h3 class="sub-h">Trustworthy by design</h3>
    <div class="design">
      <div class="dz f-dora"><span class="ic"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h12v12H4z"/><path d="M7 8h6M7 12h4"/></svg></span><h4>Published formulas</h4><p>Every displayed metric documents source attributes, filter and join rules, operators and a worked example. AND and OR are spelled out; time math is UTC.</p></div>
      <div class="dz f-flow"><span class="ic"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 3l7 13H3z"/><path d="M10 8v4M10 14v.5"/></svg></span><h4>Honest approximations</h4><p>Where the demo approximates a metric, the formula reference says so and names the production calculation that replaces it.</p></div>
      <div class="dz f-invest"><span class="ic"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2"><circle cx="10" cy="7" r="3"/><path d="M4 17c1-3 3.5-4.5 6-4.5s5 1.5 6 4.5"/></svg></span><h4>No individual ranking</h4><p>DORA is a team and system measure. Prompts, tokens, generated lines, commits and personal AI acceptance rates are never productivity scores.</p></div>
      <div class="dz f-agent"><span class="ic"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="9" width="12" height="8" rx="2"/><path d="M7 9V6a3 3 0 016 0v3"/></svg></span><h4>Privacy first</h4><p>People data arrives as team aggregates with minimum cohort sizes. Authorization is applied before aggregation, and scope is in every cache key.</p></div>
      <div class="dz f-devex"><span class="ic"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 10h4l2-5 2 10 2-5h4"/></svg></span><h4>Live mode fails visibly</h4><p>If a required connector is down, live mode shows the failure. It never silently swaps production data for demo values.</p></div>
      <div class="dz f-ai"><span class="ic"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 15l4-4 3 3 5-6"/></svg></span><h4>Fair AI comparisons</h4><p>AI and non-AI work is compared only when work type, risk, complexity, repository and period match.</p></div>
      <div class="dz f-dora"><span class="ic"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2"><circle cx="10" cy="10" r="7"/><path d="M10 6v4l3 2"/></svg></span><h4>Labelled data modes</h4><p>Each connector shows whether it is synthetic, proxy or live, and each result carries its confidence and data-quality warnings.</p></div>
      <div class="dz f-flow"><span class="ic"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 10l4 4 8-8"/></svg></span><h4>Experiment discipline</h4><p>Every improvement cycle records a name, hypothesis, baseline, treatment period, success criteria, owner and decision.</p></div>
    </div>

    <div class="grid2" style="margin-top:28px">
      <div class="card">
        <h4 style="margin-bottom:12px">Every metric result exposes</h4>
        <div class="contract"><span>value</span><span>unit</span><span>sample size</span><span>period</span><span>source mode</span><span>last update</span><span>confidence</span><span>data-quality warnings</span></div>
        <h4 style="margin:20px 0 12px">Every source event provides</h4>
        <div class="contract"><span>stable source ID</span><span>org / team / repo mapping</span><span>UTC timestamp</span><span>relationship IDs</span></div>
      </div>
      <div class="card">
        <h4 style="margin-bottom:12px">Engineering rules the product enforces</h4>
        <ul class="rules">
          <li>Apply authorization before aggregation and include scope in cache keys.</li>
          <li>Compare AI-assisted and non-AI work only when the cohorts are comparable.</li>
          <li>Pair adoption or speed with failure, rework, evaluation, cost and trust.</li>
          <li>Never use prompts, tokens, generated lines or commits as productivity scores.</li>
          <li>Aggregate L&amp;D, eNPS and satisfaction at team level with minimum cohort sizes.</li>
          <li>Treat autonomy as safe only when required human controls and evaluations pass.</li>
        </ul>
      </div>
    </div>
  </div>
</section>
