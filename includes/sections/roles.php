<?php $bands = demo_bands(); ?>
<section class="ch" id="roles">
  <div class="wrap">
    <?php chapter_head(5, 'Role views and playbooks', 'Same numbers. Different questions. Different actions.', 'The developer uses the dashboard as a personal feedback loop, the manager picks one or two team experiments per sprint, and the CTO makes portfolio and investment decisions. Each view ships with a 4-step action plan and a playbook that maps metric to business situation to action.'); ?>
    <div class="ptabs" role="tablist" id="ptabs" aria-label="Role views">
      <?php $first = true; foreach ($PERSONAS as $k => $p): ?>
      <button class="ptab f-<?= e($p['f']) ?>" role="tab" type="button" id="p-<?= e($k) ?>" aria-controls="pp-<?= e($k) ?>" aria-selected="<?= $first ? 'true' : 'false' ?>" data-p="<?= e($k) ?>">
        <span class="avatar"><?= e($p['i']) ?></span><span><b><?= e($p['name']) ?> · <?= e($p['role']) ?></b><span><?= e($p['tag']) ?></span></span>
      </button>
      <?php $first = false; endforeach; ?>
    </div>

    <?php $first = true; foreach ($PERSONAS as $k => $p): ?>
    <div class="ppanel" role="tabpanel" id="pp-<?= e($k) ?>" aria-labelledby="p-<?= e($k) ?>"<?= $first ? '' : ' hidden' ?>>
      <div class="pgrid">
        <div>
          <p class="eyebrow" style="margin-bottom:8px"><b><?= e($p['head']) ?></b></p>
          <p class="muted" style="margin-bottom:16px"><?= e($p['intro']) ?></p>
          <?php if (!empty($p['alert'])): ?>
            <div class="alert"><b>High change failure rate detected.</b> The dashboard suggests: a code review process audit, an enhanced testing strategy and deployment rollback procedures.</div>
          <?php endif; ?>
          <?php foreach ($p['groups'] as $g): ?>
            <div class="tilegroup f-<?= e($g[1]) ?>"><h5><?= e($g[0]) ?></h5><div class="tiles">
              <?php foreach ($g[2] as $t): ?><div class="tile f-<?= e($g[1]) ?>"><small><?= e($t[0]) ?></small><b class="num"><?= e($t[1]) ?></b></div><?php endforeach; ?>
            </div></div>
          <?php endforeach; ?>
          <?php if (!empty($p['cto'])): ?>
            <div class="tilegroup f-dora"><h5>DORA Performance Bands · current signal</h5><div class="tiles">
              <div class="tile f-dora"><small>Deploy frequency</small><?= band_html($bands['df']) ?></div>
              <div class="tile f-dora"><small>Lead time</small><?= band_html($bands['lt']) ?></div>
              <div class="tile f-dora"><small>Change failure rate</small><?= band_html($bands['cfr']) ?></div>
              <div class="tile f-dora"><small>MTTR</small><?= band_html($bands['mttr']) ?></div>
            </div></div>
            <div class="tilegroup f-ai"><h5>Strategic insights</h5><div class="stack">
              <div class="tile f-ai"><small>Reliability · 83.3%</small>Pair reliability with CFR and MTTR before scaling delivery targets.</div>
              <div class="tile f-ai"><small>Org velocity · 0.27 deploys/day</small>Use deployment frequency with lead time and rework to assess sustainable throughput.</div>
              <div class="tile f-ai"><small>Quality guardrail · 77.5% coverage</small>Invest in CI and test stability when quality signals are weak.</div>
            </div></div>
            <div class="tilegroup f-agent"><h5>Team drilldown</h5><div class="tiles">
              <div class="tile f-agent"><small>Infrastructure</small>Platform reliability, services and delivery foundations</div>
              <div class="tile f-agent"><small>Frontend</small>Customer-facing web experience</div>
            </div><p class="muted small">Each team shows its own delivery and engineering-experience tiles for side-by-side comparison.</p></div>
          <?php endif; ?>
        </div>
        <div>
          <h4 style="margin-bottom:12px">Step-by-step action plan</h4>
          <ol class="plan f-<?= e($p['f']) ?>">
            <?php foreach ($p['plan'] as $s): ?><li><b><?= e($s[0]) ?></b><p><?= e($s[1]) ?></p></li><?php endforeach; ?>
          </ol>
        </div>
      </div>
      <h4 style="margin:30px 0 12px"><?= e($p['name']) ?> · <?= e($p['role']) ?> playbook: from metric to action</h4>
      <div class="tablewrap"><table>
        <thead><tr><th>Metric</th><th>Business situation</th><th>Use it to</th></tr></thead>
        <tbody><?php foreach ($p['book'] as $r): ?><tr><td class="mn"><?= e($r[0]) ?></td><td><?= e($r[1]) ?></td><td><?= e($r[2]) ?></td></tr><?php endforeach; ?></tbody>
      </table></div>
    </div>
    <?php $first = false; endforeach; ?>

    <h3 class="sub-h">Role and page coverage</h3>
    <div class="tablewrap">
      <table>
        <thead><tr><th>Role</th><th>Page sections</th><th>Data scope</th></tr></thead>
        <tbody>
          <tr><td class="mn">Developer</td><td>DORA Metrics · Developer Experience · Flow &amp; Quality</td><td>Selected individual and their permitted repositories</td></tr>
          <tr><td class="mn">Manager</td><td>Team DORA Metrics · Team Health Signals · Flow &amp; Quality · Investment &amp; People</td><td>Selected team from login; no cross-team selector</td></tr>
          <tr><td class="mn">Executive</td><td>Organization DORA Performance · Developer Experience Health · Flow &amp; Quality · DORA Performance Bands · Strategic Insights · Investment &amp; People · Team Drilldown</td><td>Entire organization, with comparison drilldown</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</section>
