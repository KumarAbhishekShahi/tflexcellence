<section class="ch alt" id="bands">
  <div class="wrap">
    <?php chapter_head(6, 'Benchmark yourself', 'Where would your teams land on the DORA performance bands?', 'The CTO dashboard classifies delivery against the same bands used below. Move the sliders to your own numbers. The defaults are the demo organization\'s current signals.'); ?>
    <div class="bandgrid">
      <div class="card">
        <div class="ctrl f-dora"><label for="sDF">Deployment frequency <output id="oDF" for="sDF"></output></label><input id="sDF" type="range" min="-2" max="1" step="0.01" value="-0.5686"></div>
        <div class="ctrl f-devex"><label for="sLT">Lead time for changes <output id="oLT" for="sLT"></output></label><input id="sLT" type="range" min="-0.3" max="3.3" step="0.01" value="1.4771"></div>
        <div class="ctrl f-invest"><label for="sCFR">Change failure rate <output id="oCFR" for="sCFR"></output></label><input id="sCFR" type="range" min="0" max="60" step="0.1" value="33.3"></div>
        <div class="ctrl f-flow"><label for="sMT">Mean time to restore <output id="oMT" for="sMT"></output></label><input id="sMT" type="range" min="-1" max="2.5" step="0.01" value="0.9542"></div>
        <button class="btn sm" id="bandReset" type="button" style="margin-top:12px">Reset to demo values</button>
      </div>
      <div class="verdict" aria-live="polite">
        <div class="vrow"><span>Deployment frequency</span><span id="bDF"></span></div>
        <div class="vrow"><span>Lead time for changes</span><span id="bLT"></span></div>
        <div class="vrow"><span>Change failure rate</span><span id="bCFR"></span></div>
        <div class="vrow"><span>Mean time to restore</span><span id="bMT"></span></div>
        <div class="overall" id="overall"><small>Overall band (set by your weakest metric)</small><b id="ovB"></b><span id="ovT"></span></div>
      </div>
    </div>
    <div class="bandtable">
      <div class="bt" style="--bc:var(--good)"><h4>Elite</h4><span class="mono small">&gt;1 deploy/day · &lt;1 day lead time · &lt;15% CFR · &lt;1h MTTR</span><p>Sustained high delivery speed with low operational risk.</p></div>
      <div class="bt" style="--bc:var(--dora)"><h4>High</h4><span class="mono small">1/week to 1/day · 1–7 day lead time · 15–30% CFR · 1–24h MTTR</span><p>Healthy baseline with targeted improvement opportunities.</p></div>
      <div class="bt" style="--bc:var(--warn)"><h4>Medium / Low</h4><span class="mono small">Outside the High range</span><p>Review trends and sample sizes before acting. Use team context and quality signals before setting targets.</p></div>
    </div>
  </div>
</section>
