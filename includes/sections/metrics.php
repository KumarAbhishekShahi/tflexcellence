<?php $bands = demo_bands(); $FAM = $METRICS['families']; $ALL = $METRICS['metrics']; ?>
<section class="ch alt" id="metrics">
  <div class="wrap">
    <?php chapter_head(4, 'Every metric, explained', '37 metrics. What each one is, how it is calculated, and why the business should care.', 'Each card shows the value from the demo workspace, a plain-language definition and the exact formula. Open "Full breakdown" for source fields, filters and joins, a worked example, the business value and how the organization benefits. Values come from the demo\'s synthetic data and are illustrative.'); ?>
    <div class="famgrid" id="famgrid">
      <?php foreach ($FAM as $k => $fam):
        $n = count(array_filter($ALL, function ($m) use ($k) { return $m['f'] === $k; })); ?>
        <button class="fam f-<?= e($k) ?>" type="button" aria-pressed="false" data-f="<?= e($k) ?>">
          <span class="famn num"><?= $n ?></span><b><?= e($fam['label']) ?></b><span class="muted"><?= e($fam['q']) ?></span>
        </button>
      <?php endforeach; ?>
    </div>
    <div class="toolbar">
      <label class="search-wrap" for="msearch">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
        <input class="search" id="msearch" type="search" placeholder="Search metrics, e.g. review, cost, flaky…" aria-label="Search metrics">
      </label>
      <button class="btn" id="expandAll" type="button">Expand all breakdowns</button>
      <span class="count" id="mcount" aria-live="polite"><?= count($ALL) ?> of <?= count($ALL) ?> metrics</span>
    </div>
    <div class="mgrid" id="mgrid">
      <?php foreach ($ALL as $m):
        $search = strtolower($m['n'] . ' ' . $m['w'] . ' ' . $m['h'] . ' ' . $FAM[$m['f']]['label']); ?>
      <article class="metric f-<?= e($m['f']) ?>" data-f="<?= e($m['f']) ?>" data-search="<?= e($search) ?>">
        <div class="top">
          <div class="row1">
            <div><span class="kicker"><?= e($FAM[$m['f']]['label']) ?></span><h4><?= e($m['n']) ?></h4></div>
            <div class="val num"><?= e($m['v']) ?><?php if (!empty($m['vs'])): ?><small><?= e($m['vs']) ?></small><?php endif; ?></div>
          </div>
          <p class="what"><?= e($m['w']) ?><?php if (!empty($m['band'])) echo ' ' . band_html($bands[$m['band']]); ?></p>
          <div class="formula"><?= e($m['h']) ?></div>
        </div>
        <details>
          <summary>Full breakdown</summary>
          <dl>
            <div><dt>Source attributes</dt><dd><?= e($m['s']) ?></dd></div>
            <div><dt>Filter and join</dt><dd><?= e($m['j']) ?></dd></div>
            <div><dt>Worked example</dt><dd class="mono small"><?= e($m['e']) ?></dd></div>
            <div><dt>Why it matters</dt><dd><?= e($m['y']) ?> Use it to: <?= e($m['u']) ?></dd></div>
            <div><dt>How the organization benefits</dt><dd><?= e($m['b']) ?></dd></div>
            <?php if (!empty($m['a'])): ?><div><dt>Demo note</dt><dd class="approx"><?= e($m['a']) ?></dd></div><?php endif; ?>
          </dl>
        </details>
      </article>
      <?php endforeach; ?>
    </div>
    <p class="muted empty" id="mempty" hidden>No metrics match that search.</p>
  </div>
</section>
