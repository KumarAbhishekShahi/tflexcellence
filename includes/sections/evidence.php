<?php
$EV = $REFS['evidence'];
$chart = array_values(array_filter($EV, function ($r) { return $r['pct'] !== null; }));
usort($chart, function ($a, $b) { return $b['pct'] <=> $a['pct']; });
?>
<section class="ch alt" id="evidence">
  <div class="wrap">
    <?php chapter_head(10, 'Industry evidence', 'The industry agrees on the problem. Few can measure it in their own teams.', 'Independent research from McKinsey, Atlassian, CISQ, Uptime Institute, Google, MIT, Stack Overflow and Gartner points to the same gaps this product closes. A statistic without a source is a slogan, so every figure below links to where it came from.'); ?>

    <div class="evi-top">
      <div class="card evi-chart">
        <h3><?= count($chart) ?> numbers every engineering leader should know</h3>
        <p class="muted small">Share of respondents, tests or initiatives, from the studies below.</p>
        <div class="hbars">
          <?php foreach ($chart as $r): ?>
          <div class="hbar f-<?= e($r['f']) ?>">
            <span class="hlabel"><?= e($r['title']) ?></span>
            <span class="htrack"><i style="--w:<?= (int) $r['pct'] ?>%"></i></span>
            <span class="hval num"><?= (int) $r['pct'] ?>%</span>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <figure class="photo tall">
        <img src="<?= e(img('analytics-charts-pixabay.jpg')) ?>" alt="Analytics charts on a screen" loading="lazy" decoding="async" onerror="this.closest('figure').hidden=true">
        <figcaption>Engineering Excellence turns these industry averages into numbers for <b>your</b> teams, with owners and a next step.</figcaption>
      </figure>
    </div>

    <div class="refs">
      <?php foreach ($EV as $r): ?>
      <article class="ref f-<?= e($r['f']) ?>">
        <div class="ref-head"><span class="ref-fig num"><?= e($r['fig']) ?></span><h4><?= e($r['title']) ?></h4></div>
        <p><?= e($r['claim']) ?></p>
        <p class="ref-meta"><?= e($r['meta']) ?> · <a href="<?= e($r['url']) ?>" target="_blank" rel="noopener"><?= e($r['src']) ?> ↗</a></p>
        <div class="ref-answer">
          <span class="kicker">How Engineering Excellence answers it</span>
          <p><?= e($r['answer']) ?></p>
          <div class="chips"><?php foreach ($r['m'] as $mm): ?><span class="chip"><?= e($mm) ?></span><?php endforeach; ?></div>
        </div>
      </article>
      <?php endforeach; ?>
    </div>

    <h3 class="sub-h">Built on the frameworks the industry already trusts</h3>
    <div class="frameworks">
      <?php foreach ($REFS['frameworks'] as $fw): ?>
      <a class="fw" href="<?= e($fw['url']) ?>" target="_blank" rel="noopener">
        <span class="fw-year mono"><?= e($fw['year']) ?></span>
        <b><?= e($fw['name']) ?></b>
        <span class="muted small"><?= e($fw['by']) ?></span>
        <span class="fw-what"><?= e($fw['what']) ?></span>
        <span class="fw-maps"><span class="kicker">In this product</span><?= e($fw['maps']) ?></span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
