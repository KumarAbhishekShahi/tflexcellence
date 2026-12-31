<?php
$FAQ = [
 ['Will this be used to rank or performance-manage engineers?','No, and the product is designed to prevent it. DORA metrics are team and system measures, the developer view is framed as a personal feedback loop, and the guide explicitly warns against comparing engineers. Team drilldowns are for learning and investment decisions, never a ranking without context.'],
 ['What systems do we need to connect?','The core is GitHub, GitHub Actions, Jira and ServiceNow, which together power all DORA, DevEx and most flow metrics. AI telemetry, LMS/HRIS, eNPS, finance, IDE, support and evaluation feeds add the AI, people and cost metrics. Until they are connected, those metrics run as clearly labelled proxies.'],
 ['How do we know the numbers are correct?','Every metric has a published formula with source fields, filters, joins and a worked example, so your engineers can recompute any number. Results carry sample size, confidence and data-quality warnings, and live mode fails visibly instead of falling back to demo data.'],
 ['Is the data in the demo real?','No. The demo runs in synthetic mode, deterministic by team, period and scenario, with four scenarios (healthy, unsafe, friction, strong) that preserve realistic cause-and-effect between speed, controls, quality, cost and trust. It exists to align leaders on the model before connecting live data.'],
 ['How is this different from a standard DORA dashboard?','A DORA dashboard stops at five outcome numbers. This product adds 32 diagnostic, people, investment and AI metrics, pairs each outcome with its nearest lever, gives each role a step-by-step action plan and a playbook, and measures AI value against quality, cost and trust.'],
 ['What about privacy for survey and HR data?','People data is accepted only as team-level aggregates with minimum cohort sizes. Authorization is applied before aggregation. The AI gateway does not take raw prompts, source code, private surveys or sensitive HR records by default.'],
 ['Can it tell us whether our AI coding tools are worth the money?','Yes. Cost per Validated Change sums model, platform, evaluation and human verification cost per validated change. Cycle-time improvement compares matched AI and non-AI cohorts, and every speed gain is read against AI failure, rework, evaluation coverage and developer trust.'],
 ['How quickly will we see value?','A 30-day baseline is enough to pick each team\'s first constraint. The recommended plan runs one owned experiment per team per sprint and reaches a scale-or-stop decision on the first platform investment within 90 days.'],
 ['Is this only software, or do you help us act on it?','Both. The Final Leap pairs the product with Engineering Excellence Consulting and role-based training, so managers get help running experiments and leaders get help building the investment case. Practitioners work inside your repositories and hand the operating rhythm back to your teams.'],
];
?>
<section class="ch" id="faq">
  <div class="wrap faq-wrap">
    <div>
      <?php chapter_head(13, 'Questions buyers ask', 'Objections, answered.', 'Still have a question? Ask us directly; a practitioner, not a sales script, will answer.'); ?>
      <a class="btn brand" href="#contact">Ask a practitioner →</a>
    </div>
    <div class="faq">
      <?php foreach ($FAQ as $i => $q): ?>
        <details<?= $i === 0 ? ' open' : '' ?>><summary><?= e($q[0]) ?></summary><p><?= e($q[1]) ?></p></details>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<script type="application/ld+json">
<?= json_encode([
  '@context' => 'https://schema.org',
  '@type' => 'FAQPage',
  'mainEntity' => array_map(function ($q) {
      return ['@type' => 'Question', 'name' => $q[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $q[1]]];
  }, $FAQ),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>
</script>
