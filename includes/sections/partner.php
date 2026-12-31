<?php $main = rtrim(cfg('main_url'), '/'); ?>
<section class="ch partner" id="partner">
  <div class="wrap">
    <?php chapter_head(12, 'Why The Final Leap', 'A product, plus the practitioners who make it stick.', 'The Final Leap helps engineering organizations turn AI adoption into measurable delivery through consulting, training and engineering excellence programs. Engineering Excellence is the measurement layer behind that work, and our engineers help your teams act on it.', false, true); ?>

    <div class="partner-split">
      <figure class="photo tall dark">
        <img src="<?= e(img('consulting-team-meeting-pixabay.jpg')) ?>" alt="Consultants working with an engineering leadership team" loading="lazy" decoding="async" onerror="this.closest('figure').hidden=true">
        <figcaption>DORA-aligned telemetry is our only definition of success.</figcaption>
      </figure>
      <div class="tenets">
        <div class="tenet"><span class="ic">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 17l6-6-6-6M12 19h8"/></svg></span>
          <div><b>Practitioner-Led</b><p>Senior engineers who write production code work inside your repositories.</p></div></div>
        <div class="tenet"><span class="ic">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 3v18h18"/><path d="M7 15l4-4 3 3 5-6"/></svg></span>
          <div><b>Measured Outcomes</b><p>DORA-aligned telemetry is our only definition of success.</p></div></div>
        <div class="tenet"><span class="ic">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/></svg></span>
          <div><b>Regulated-Industry Rigor</b><p>Audit-ready practices for banking, insurance and critical infrastructure.</p></div></div>
        <div class="tenet"><span class="ic">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M7 11l3 3 7-7"/><path d="M20 12v7a2 2 0 01-2 2H6a2 2 0 01-2-2V5a2 2 0 012-2h9"/></svg></span>
          <div><b>Built to Transfer</b><p>We leave your teams able to run, extend and measure what we build.</p></div></div>
      </div>
    </div>

    <h3 class="sub-h on-dark">How an engagement runs</h3>
    <div class="engage">
      <div class="eg"><span class="eg-n">1</span><b>Discovery call</b><p>Agree the business question, the teams in scope and the decisions the data must support.</p></div>
      <div class="eg"><span class="eg-n">2</span><b>Baseline &amp; benchmark</b><p>Connect source systems, capture a 30-day baseline and place each team on the DORA bands.</p></div>
      <div class="eg"><span class="eg-n">3</span><b>Experiments &amp; enablement</b><p>Run owned experiments with managers, backed by role-based training for developers and leaders.</p></div>
      <div class="eg"><span class="eg-n">4</span><b>Scale &amp; transfer</b><p>Publish scale-or-stop decisions, hand over the operating rhythm and keep measuring.</p></div>
    </div>

    <div class="offer-grid">
      <a class="offer" href="<?= e($main) ?>/consulting/engineering-excellence-consulting/"><span class="kicker">Consulting</span><b>Engineering Excellence Consulting</b><span>DORA benchmarking and delivery-bottleneck elimination so AI tooling multiplies throughput without hurting reliability.</span><em>Explore the track →</em></a>
      <a class="offer" href="<?= e($main) ?>/consulting/ai-adoption-value-consulting/"><span class="kicker">Consulting</span><b>AI Adoption &amp; Value Consulting</b><span>Assessments, measurement frameworks and adoption playbooks that turn speculative pilots into production value.</span><em>Explore the track →</em></a>
      <a class="offer" href="<?= e($main) ?>/training/"><span class="kicker">Training</span><b>Training Programs</b><span>FDE Launchpad, AI Specialist, 10x Engineer and Leadership Track, tied to measurable delivery outcomes.</span><em>View all courses →</em></a>
    </div>

    <div class="offices">
      <div><span class="kicker">India · HQ</span><p>RH 25, Phase 3, Manjri Greens, Manjri BK, Pune, MH 412307</p></div>
      <div><span class="kicker">United States · AMER</span><p>100 Montgomery St, Suite 1800, San Francisco, CA 94104</p></div>
      <div><span class="kicker">Germany · EMEA</span><p>Taunusanlage 8, 60329 Frankfurt am Main</p></div>
      <div><span class="kicker">New Zealand · APAC</span><p>188 Quay Street, Auckland CBD, Auckland 1010</p></div>
    </div>
  </div>
</section>
