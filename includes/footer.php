<?php $main = rtrim(cfg('main_url'), '/'); ?>
<footer class="site-footer">
  <div class="wrap">
    <div class="foot-grid">
      <div class="foot-brand">
        <a class="logo logo-light" href="<?= e($main) ?>/" aria-label="The Final Leap home"><?= brand_logo(false) ?></a>
        <p>Precision enterprise consulting, forward-deployed engineering, and verifiable outcome delivery for global software teams.</p>
        <p class="foot-contact">
          <span class="copyable" data-copy="<?= e(cfg('email')) ?>"><?= e(cfg('email')) ?></span><br>
          <span class="copyable" data-copy="<?= e(cfg('phone')) ?>"><?= e(cfg('phone')) ?></span> · <?= e(cfg('hours')) ?>
        </p>
      </div>
      <div>
        <h4>Consulting</h4>
        <ul>
          <li><a href="<?= e($main) ?>/consulting/engineering-excellence-consulting/">Engineering Excellence Consulting</a></li>
          <li><a href="<?= e($main) ?>/consulting/ai-adoption-value-consulting/">AI Adoption &amp; Value Consulting</a></li>
          <li><a href="<?= e($main) ?>/methodology/">Our Methodology</a></li>
          <li><a href="<?= e($main) ?>/case-studies/">Case Studies</a></li>
        </ul>
      </div>
      <div>
        <h4>Training</h4>
        <ul>
          <li><a href="<?= e($main) ?>/training/fde-launchpad/">FDE Launchpad</a></li>
          <li><a href="<?= e($main) ?>/training/ai-specialist/">AI Specialist</a></li>
          <li><a href="<?= e($main) ?>/training/10x-engineer/">10x Engineer</a></li>
          <li><a href="<?= e($main) ?>/training/leadership-track/">Leadership Track</a></li>
        </ul>
      </div>
      <div>
        <h4>Company</h4>
        <ul>
          <li><a href="<?= e($main) ?>/about-us/">About Us</a></li>
          <li><a href="<?= e($main) ?>/insights/">Insights</a></li>
          <li><a href="<?= e($main) ?>/careers/#open-roles">Open Roles</a></li>
          <li><a href="<?= e($main) ?>/contact/">Contact</a></li>
        </ul>
      </div>
    </div>

    <details class="sources-box">
      <summary>Sources and notes</summary>
      <ul class="sources">
        <li>Product content, metric values and formulas: Engineering Excellence demo, <a href="<?= e(cfg('demo_url')) ?>" target="_blank" rel="noopener"><?= e(preg_replace('#^https?://|/$#', '', cfg('demo_url'))) ?></a> (synthetic data, October 2026).</li>
        <li><a href="https://stripe.com/files/reports/the-developer-coefficient.pdf" target="_blank" rel="noopener">Stripe, The Developer Coefficient (2018)</a></li>
        <li><a href="https://cloud.google.com/blog/products/devops-sre/announcing-the-2024-dora-report" target="_blank" rel="noopener">Google Cloud, Highlights from the 10th DORA report (2024)</a></li>
        <li><a href="https://cloud.google.com/blog/products/ai-machine-learning/announcing-the-2025-dora-report" target="_blank" rel="noopener">Google Cloud, Announcing the 2025 DORA Report</a></li>
        <li><a href="https://www.devclass.com/devops/2019/08/27/number-of-elite-devops-organisations-triples-in-a-year-says-dora/1631027" target="_blank" rel="noopener">DevClass, DORA 2019 elite vs low performers</a></li>
        <li><a href="https://devops.com/dora-report-devops-maturity-levels-rise/" target="_blank" rel="noopener">DevOps.com, DORA 2019 report coverage</a></li>
        <li><a href="https://dlsthoughts.substack.com/p/doras-state-of-devops-in-2024" target="_blank" rel="noopener">DORA's State of DevOps in 2024 (overview)</a></li>
        <li><a href="https://scrums.com/blog/deployment-frequency-benchmarks" target="_blank" rel="noopener">Scrums.com, Deployment Frequency Benchmarks: DORA Tiers</a></li>
        <?php foreach ($REFS['evidence'] as $r): ?>
        <li><a href="<?= e($r['url']) ?>" target="_blank" rel="noopener"><?= e($r['src']) ?></a> · <?= e($r['meta']) ?></li>
        <?php endforeach; ?>
        <?php foreach ($REFS['frameworks'] as $fw): ?>
        <li><a href="<?= e($fw['url']) ?>" target="_blank" rel="noopener"><?= e($fw['name']) ?></a> · <?= e($fw['by']) ?>, <?= e($fw['year']) ?></li>
        <?php endforeach; ?>
      </ul>
      <p class="small">ROI figures on this page are illustrative estimates from the inputs you choose. Demo metric values are synthetic and shown to explain the product.</p>
    </details>

    <div class="foot-bottom">
      <span>© <?= date('Y') ?> The Final Leap. All rights reserved.</span>
      <span class="foot-legal">
        <a href="<?= e($main) ?>/legal/#privacy">Privacy Policy</a>
        <a href="<?= e($main) ?>/legal/#terms">Terms of Service</a>
        <a href="<?= e($main) ?>/legal/#security">Security</a>
        <a href="<?= e($main) ?>/legal/#compliance">Compliance</a>
      </span>
    </div>
  </div>
</footer>
<button class="to-top" id="toTop" type="button" aria-label="Back to top" hidden>
  <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="M12 19V5M5 12l7-7 7 7"/></svg>
</button>
<div class="toast" id="toast" role="status" aria-live="polite" hidden></div>
<script src="<?= e(asset('js/app.js')) ?>" defer></script>
</body>
</html>
