<?php
$chapters = [
    'why' => 'Why now', 'product' => 'Product', 'how' => 'How it works', 'metrics' => '37 metrics',
    'roles' => 'Role views', 'bands' => 'Benchmark', 'ai' => 'AI excellence', 'value' => 'Business value',
    'trust' => 'Why believe it', 'evidence' => 'Industry evidence', 'rollout' => 'Rollout',
    'partner' => 'Why The Final Leap', 'faq' => 'FAQ',
];
$main = rtrim(cfg('main_url'), '/');
?>
<body>
<a class="skip" href="#main">Skip to main content</a>
<header class="nav" id="siteNav">
  <div class="wrap nav-in">
    <a class="logo" href="#top" aria-label="Engineering Excellence by The Final Leap, back to top"><?= brand_logo(true) ?></a>
    <nav class="chapters" id="chapters" aria-label="Chapters">
      <?php foreach ($chapters as $id => $label): ?>
        <a href="#<?= e($id) ?>"><?= e($label) ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="nav-actions">
      <button class="theme-btn" id="themeBtn" type="button" aria-label="Switch colour theme" title="Switch colour theme">
        <svg class="i-sun" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
        <svg class="i-moon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 12.8A9 9 0 1111.2 3a7 7 0 009.8 9.8z"/></svg>
      </button>
      <a class="btn brand sm" href="#contact">Book a Discovery Call</a>
    </div>
  </div>
  <div class="progress" aria-hidden="true"><span id="progressBar"></span></div>
</header>
