<?php
$status = isset($_GET['lead']) ? $_GET['lead'] : '';
$msgs = [
  'ok'    => ['ok',  'Thank you. Your request has reached our team, and a practitioner will reply within one working day.'],
  'invalid' => ['err', 'Please add your name, a valid work email and your company, then send again.'],
  'limit' => ['err', 'We have already received several requests from you. Please email us directly instead.'],
  'error' => ['err', 'Your request could not be sent. Please email us directly; the address is below.'],
];
$token = csrf_token();
?>
<section class="ch closing-sec" id="contact">
  <div class="wrap">
    <div class="closing">
      <div class="closing-copy">
        <p class="eyebrow on-dark"><b>Next step</b></p>
        <h2>See your own teams through this lens in 30 days.</h2>
        <p>Start with the live demo, walk your leadership through the four scenarios, then connect GitHub, Actions, Jira and ServiceNow for a baseline built on your own delivery data.</p>
        <div class="hero-cta">
          <a class="btn ghost-light" href="<?= e(cfg('demo_url')) ?>" target="_blank" rel="noopener">Open the live demo ↗</a>
          <a class="btn ghost-light" href="#metrics">Review the metric catalogue</a>
        </div>
        <ul class="contact-list">
          <li><span class="kicker">Email</span><span class="copyable" data-copy="<?= e(cfg('email')) ?>"><?= e(cfg('email')) ?></span></li>
          <li><span class="kicker">Phone</span><span class="copyable" data-copy="<?= e(cfg('phone')) ?>"><?= e(cfg('phone')) ?></span></li>
          <li><span class="kicker">Hours</span><span><?= e(cfg('hours')) ?></span></li>
        </ul>
      </div>
      <form class="lead" method="post" action="contact.php" id="leadForm" novalidate>
        <h3>Book a Discovery Call</h3>
        <p class="small">Tell us about your engineering organization. We reply within one working day.</p>
        <?php if (isset($msgs[$status])): ?>
          <div class="form-msg <?= $msgs[$status][0] ?>" role="status"><?= e($msgs[$status][1]) ?></div>
        <?php endif; ?>
        <input type="hidden" name="csrf" value="<?= e($token) ?>">
        <input type="hidden" name="ts" value="<?= time() ?>">
        <div class="hp" aria-hidden="true"><label for="website">Website</label><input id="website" name="website" type="text" tabindex="-1" autocomplete="off"></div>
        <div class="grid2 tight">
          <div class="field"><label for="lf-name">Full name</label><input id="lf-name" name="name" type="text" required maxlength="100" autocomplete="name"></div>
          <div class="field"><label for="lf-email">Work email</label><input id="lf-email" name="email" type="email" required maxlength="150" autocomplete="email"></div>
          <div class="field"><label for="lf-company">Company</label><input id="lf-company" name="company" type="text" required maxlength="150" autocomplete="organization"></div>
          <div class="field"><label for="lf-role">Your role</label>
            <select id="lf-role" name="role"><option>CTO / VP Engineering</option><option>Engineering Director / Manager</option><option>Platform / DevOps lead</option><option>Transformation / PMO</option><option>Other</option></select></div>
          <div class="field"><label for="lf-size">Engineering headcount</label>
            <select id="lf-size" name="size"><option>Under 50</option><option>50–200</option><option selected>200–1,000</option><option>1,000–5,000</option><option>5,000+</option></select></div>
          <div class="field"><label for="lf-interest">Main interest</label>
            <select id="lf-interest" name="interest"><option>DORA benchmarking</option><option>AI value measurement</option><option>Developer experience</option><option>Platform investment case</option><option>Training</option></select></div>
        </div>
        <div class="field"><label for="lf-msg">What would you like to improve? <span class="muted">(optional)</span></label><textarea id="lf-msg" name="message" rows="4" maxlength="2000"></textarea></div>
        <button class="btn brand full" type="submit">Request my discovery call</button>
        <p class="tiny">By sending this form you agree to be contacted about your request. See our <a href="<?= e(rtrim(cfg('main_url'), '/')) ?>/legal/#privacy">Privacy Policy</a>.</p>
      </form>
    </div>
  </div>
</section>
