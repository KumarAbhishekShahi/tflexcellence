<?php
$aiExec = [['Time to Validated Value','3.7 days'],['Human Review Coverage','93.8%'],['Cycle-Time Improvement','20.0%'],['Evaluation Coverage','93.8%'],['AI Change Failure Rate','6.2%'],['Cost / Validated Change','4.8 USD'],['AI Rework Rate','6.2%'],['Developer Trust','85.7%']];
$aiDiag = [['Requirement Traceability','93.8'],['AI Friction','12.5'],['Agent Task Success','81.2'],['Verification Burden','1.4'],['Agent Intervention','12.5'],['Support Resolution Quality','93.8'],['Human Handoff Latency','2.8']];
$scen = [
  ['healthy','var(--good)','Gains with controls intact','Faster delivery while review, evaluation and failure stay in range. The scenario shown on this page.',[65,90,80]],
  ['unsafe','var(--bad)','Speed bought with risk','Throughput rises while review and evaluation coverage slip and AI failures climb. Signal to pause or redesign.',[90,35,50]],
  ['friction','var(--warn)','Gains eaten by overhead','Interventions, verification hours and handoff waits absorb the time AI saved, and trust erodes.',[40,75,35]],
  ['strong','var(--dora)','Ready to scale','Speed, quality, cost and trust all improve together. The evidence needed to expand usage org-wide.',[88,92,90]],
];
?>
<section class="ch" id="ai">
  <div class="wrap">
    <?php chapter_head(7, 'AI Engineering Excellence', 'Prove AI is creating validated value, safely, at a sensible cost, without burning people out.', 'The AI Dashboard measures value, quality, safety, economics and human sustainability across AI-assisted delivery. It refuses to count prompts, tokens or generated lines as productivity. Shown below: the demo\'s Infrastructure team in the "healthy" synthetic scenario.'); ?>

    <div class="grid2">
      <div class="card f-ai">
        <span class="kicker">Executive summary</span>
        <div class="tiles" style="margin-top:12px"><?php foreach ($aiExec as $t): ?><div class="tile f-ai"><small><?= e($t[0]) ?></small><b class="num"><?= e($t[1]) ?></b></div><?php endforeach; ?></div>
      </div>
      <div class="card f-agent">
        <span class="kicker">Agentic workflow diagnostics</span>
        <div class="tiles" style="margin-top:12px"><?php foreach ($aiDiag as $t): ?><div class="tile f-agent"><small><?= e($t[0]) ?></small><b class="num"><?= e($t[1]) ?></b></div><?php endforeach; ?></div>
      </div>
    </div>

    <h3 class="sub-h">The pairing rule</h3>
    <p class="muted sub-p">The product's interpretation rule: pair every speed or adoption signal with failure rate, rework, evaluation coverage, cost and developer trust. A speed gain that breaks a guardrail is not a gain.</p>
    <div class="pair card">
      <div class="side speed">
        <span class="kicker f-ai">Speed and adoption</span>
        <div><span>Cycle-time improvement</span><span class="num">20.0%</span></div>
        <div><span>Time to validated value</span><span class="num">3.7 days</span></div>
        <div><span>Agent task success</span><span class="num">81.2%</span></div>
      </div>
      <div class="mid">
        <svg viewBox="0 0 54 54" aria-hidden="true"><circle cx="27" cy="27" r="25" fill="none" stroke="var(--line)" stroke-width="2"/><path d="M12 27h30M34 19l8 8-8 8M20 19l-8 8 8 8" fill="none" stroke="#ED9010" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
        always read<br>together
      </div>
      <div class="side guard">
        <span class="kicker f-agent">Guardrails</span>
        <div><span>AI change failure rate</span><span class="num">6.2%</span></div>
        <div><span>AI rework rate</span><span class="num">6.2%</span></div>
        <div><span>Evaluation coverage</span><span class="num">93.8%</span></div>
        <div><span>Cost per validated change</span><span class="num">4.8 USD</span></div>
        <div><span>Developer trust</span><span class="num">85.7%</span></div>
      </div>
    </div>

    <h3 class="sub-h">Four built-in scenarios to rehearse decisions</h3>
    <p class="muted sub-p">Synthetic mode is deterministic by team, period and scenario, and it preserves the causal links between speed, controls, quality, cost and trust. Leaders can rehearse how they would respond before live data is connected. The bars sketch the pattern each scenario represents.</p>
    <div class="scen">
      <?php foreach ($scen as $s): ?>
      <div class="sc"><span class="pill" style="--c:<?= $s[1] ?>"><?= e($s[0]) ?></span><h4><?= e($s[2]) ?></h4><p class="muted small"><?= e($s[3]) ?></p>
        <div class="bars">
          <div class="bar"><span>Speed</span><i style="--w:<?= (int) $s[4][0] ?>%;--bc:var(--ai)"></i></div>
          <div class="bar"><span>Controls</span><i style="--w:<?= (int) $s[4][1] ?>%;--bc:var(--agent)"></i></div>
          <div class="bar"><span>Trust</span><i style="--w:<?= (int) $s[4][2] ?>%;--bc:var(--devex)"></i></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <h3 class="sub-h">AI action plan</h3>
    <ol class="plan f-ai grid2">
      <li><b>Confirm value</b><p>Review validated-value time (3.7 days) against the equivalent non-AI baseline. Adopt only use cases that improve delivery outcomes without weakening controls.</p></li>
      <li><b>Check controls</b><p>Verify human review (93.8%) and evaluation coverage (93.8%). Set minimum review and evaluation gates by risk tier before expanding usage.</p></li>
      <li><b>Protect quality</b><p>Monitor AI change failure (6.2%) and rework (6.2%). Pause or redesign workflows when speed gains are offset by failures or corrective work.</p></li>
      <li><b>Scale responsibly</b><p>Review developer trust (85.7%) and verification burden (1.4). Scale org-wide only when trust, cost, quality and human oversight remain healthy.</p></li>
    </ol>

    <div class="callout f-ai" style="margin-top:22px">
      <span class="ic">!</span>
      <div><b>Why this matters now.</b> <span class="muted">McKinsey's 2025 State of AI found 88% of organizations use AI, yet only 39% report any enterprise-level EBIT impact. MIT's NANDA initiative found about 95% of generative-AI pilots show no measurable P&amp;L effect. The AI Dashboard exists to put your organization on the right side of that gap.</span> <a href="#evidence">See the evidence ↓</a></div>
    </div>
  </div>
</section>
