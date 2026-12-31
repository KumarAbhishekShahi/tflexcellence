<?php
/** Role views: demo dashboard values, action plans and playbooks. */
$DORA_T = [['Deployment Frequency','0.13/day'],['Reliability','83.3%'],['Lead Time for Changes','30.00 h'],['Change Failure Rate','33.3%'],['Mean Time to Restore','9.0h']];
$DEVX_T = [['PR Cycle Time','30.00 h'],['Code Review Latency','6.0h'],['CI/CD Success Rate','66.7%'],['Rework Rate','0.0%']];
$flow = function ($wip) {
    return [['Feature Lead Time','168.00 h'],['Work in Progress',$wip],['Flow Efficiency','12.9%'],['Code Review Effectiveness','77.8%'],['Test Automation Coverage','77.5%'],['Change Batch Size','360'],['Flaky Test Rate','28.6%'],['Mean Time to Detect','1.0h']];
};
$inv = function ($cost) {
    return [['KTLO Ratio','29.6%'],['Developer Satisfaction','75.0%'],['Cost per Deployment',$cost],['Learning Investment','5.0%'],['Onboarding Time','7.0 days']];
};

return [
'ajit' => [
  'f'=>'devex','i'=>'A','name'=>'Ajit','role'=>'Developer','tag'=>'Personal feedback loop',
  'head'=>'Developer Dashboard · personal delivery, quality, flow and developer experience',
  'intro'=>'Use PR cycle time, review latency, CI success and rework to improve the path from idea to merged code. Look for friction you can remove this sprint, not for comparisons with another engineer.',
  'groups'=>[['DORA Metrics','dora',$DORA_T],['Developer Experience','devex',$DEVX_T],['Flow & Quality','flow',$flow('1.00')]],
  'plan'=>[
    ['Select one constraint','Start with the highest personal signal: 30.0h lead time, 1.0 WIP, or 77.5% coverage. Use the metric with the clearest sample size; do not optimize every number at once.'],
    ['Prepare a small change','Split the next work item into a reviewable slice and link it to its requirement. Target one focused PR and record its review wait and cycle time.'],
    ['Improve the feedback loop','Check review latency and CI quality; current flaky-test rate is 28.6%. Ask for a reviewer early and separate product failures from test infrastructure failures.'],
    ['Review next period','Compare the next result with the 33.3% change failure rate and the current sample size. Keep the experiment only if delivery is faster without increasing failure or rework.'],
  ],
  'book'=>[
    ['DORA: Lead Time','Ajit\'s change takes 4 days from PR open to merge.','Ask where it waited: review, CI, dependency or unclear requirements. Split the next change into smaller pieces.'],
    ['DORA: Change Failure Rate','One of Ajit\'s ten releases caused a rollback.','Review the failure with the team, add a regression test or safer rollout, and avoid treating the number as a personal score.'],
    ['DORA: MTTR','A production issue assigned to Ajit took 6 hours to restore.','Improve the runbook, alert context, ownership or rollback path so the next response is faster.'],
    ['DevEx: PR Cycle Time','A small pull request stayed open for two days waiting for feedback.','Request a reviewer early, keep the PR focused and make the acceptance criteria explicit.'],
    ['DevEx: Review Latency','The first review arrived after 18 hours.','Use reviewer rotation or a team review window instead of simply asking for more reviewers.'],
    ['DevEx: CI Success Rate','The build fails twice a week because of setup problems.','Separate product failures from flaky infrastructure and file one improvement with evidence.'],
    ['DevEx: Rework Rate','A merged change needs two follow-up fixes.','Add a lightweight checklist or test before merge and reduce the batch size.'],
    ['Leading: WIP and Batch Size','Ajit has four open branches and a 20-file PR.','Finish or close stale work, then ship a smaller slice that is easier to review and recover.'],
    ['Leading: Testability and Flow','Coverage looks healthy, but work waits three days for an environment.','Improve environment access or dependency handoff; adding more tests will not fix a queue.'],
    ['People: Learning and Satisfaction','Ajit reports low confidence in the deployment tool after repeated failures.','Reserve learning time for the tool and raise the recurring friction in the team improvement discussion.'],
  ],
],
'praveen' => [
  'f'=>'flow','i'=>'P','name'=>'Praveen','role'=>'Manager','tag'=>'Team improvement',
  'head'=>'Manager Dashboard · Praveen | Infrastructure | team delivery, quality and flow health',
  'intro'=>'Use team DORA, quality, flow and diagnostic signals to choose one tactical intervention per sprint: WIP limits, smaller batches, review agreements or test stabilization. Combine every outcome with its nearest leading indicator before changing process or staffing.',
  'alert'=>true,
  'groups'=>[['Team DORA Metrics','dora',$DORA_T],['Team Health Signals','devex',$DEVX_T],['Flow & Quality','flow',$flow('1.00')],['Investment & People','invest',$inv('125.00')]],
  'plan'=>[
    ['Diagnose the bottleneck','Review team lead time (30.0h), WIP (1.0) and flow efficiency together. Identify the largest queue, dependency or handoff before changing process.'],
    ['Run one team experiment','Set a WIP limit, reviewer ownership window or smaller-batch policy for one sprint. Name an owner, baseline, target and end date in the team backlog.'],
    ['Protect quality','Pair the experiment with 77.5% test coverage, 28.6% flakiness and 33.3% CFR. Add regression coverage or stabilize tests when quality signals worsen; avoid blanket approvals.'],
    ['Decide with evidence','Recheck MTTR (9.0h), reliability and rework at sprint review. Continue, adjust or stop the experiment based on outcome and leading-indicator movement.'],
  ],
  'book'=>[
    ['DORA: Deployment Frequency','Infrastructure ships 0.3 successful deployments per day while WIP is rising.','Set a WIP limit and remove the largest queue before asking the team to take on more work.'],
    ['DORA: Lead Time','Most changes take 8 days, but feature lead time is 40 days.','Partner with Product on refinement and prioritization; the engineering pipeline is only part of the delay.'],
    ['DORA: Change Failure Rate','Failure rate is 25% and median batch size is high.','Pilot smaller releases and progressive rollout before adding heavyweight approval gates.'],
    ['DORA: MTTR and MTTD','MTTR is 30 hours and detection consumes 12 of them.','Prioritize monitoring and alert quality; a response-training session alone will not solve the gap.'],
    ['DevEx: Review and CI','Reviews wait 14 hours and CI has a 20% failure rate.','Create reviewer ownership and stabilize the build so developers trust the feedback loop.'],
    ['DevEx: Rework','Rework rises after a team starts handling larger cross-service changes.','Map dependencies, use smaller slices and add a design check for high-risk changes.'],
    ['Leading: Flow Efficiency','Only 10% of a 10-day cycle is active work.','Visualize queues and handoffs, then remove one approval or dependency bottleneck.'],
    ['Leading: KTLO Ratio','55% of change requests are operational or unfinished work.','Make a capacity decision: fund platform work, reduce scope or add support capacity.'],
    ['People: Onboarding','A new engineer needs six weeks to make a first production change.','Improve documentation, local setup, access requests and the paved path for a first delivery.'],
    ['People: L&D and Satisfaction','The team has high rework and low learning investment, alongside falling pulse results.','Schedule targeted training and address workload or on-call causes rather than launching another process mandate.'],
  ],
],
'kumar' => [
  'f'=>'invest','i'=>'K','name'=>'Kumar','role'=>'CTO','tag'=>'Portfolio investment',
  'head'=>'CTO Dashboard · Kumar | organization view | compare engineering excellence across teams',
  'intro'=>'Use organization outcomes, team drilldowns, KTLO, cost, onboarding, learning and satisfaction to prioritize platform investment, staffing and sustainable delivery. Look for patterns across teams and protect teams from metric-driven competition.',
  'cto'=>true,
  'groups'=>[['Organization DORA Performance','dora',[['Deployment Frequency','0.27/day'],['Reliability','83.3%'],['Lead Time for Changes','30.00 h'],['Change Failure Rate','33.3%'],['Mean Time to Restore','9.0h']]],['Developer Experience Health','devex',$DEVX_T],['Flow & Quality','flow',$flow('2.00')],['Investment & People','invest',$inv('62.50')]],
  'plan'=>[
    ['Find the systemic pattern','Compare delivery speed, reliability, 33.3% CFR and 9.0h MTTR across teams. Use team drilldown to distinguish a local constraint from an organization-wide platform tax.'],
    ['Prioritize one investment','Select the constraint repeated across teams: CI, observability, developer platform, staffing or product flow. Define the expected metric movement, investment owner, budget and 30/60/90-day milestones.'],
    ['Fund a controlled rollout','Pair throughput goals with 77.5% coverage and 28.6% flaky-test signals. Pilot with representative teams and require quality, safety and adoption evidence.'],
    ['Scale or stop','Review the next reporting cycle and publish the decision with its evidence. Scale only when delivery improves without unacceptable reliability, rework, cost or satisfaction trade-offs.'],
  ],
  'book'=>[
    ['DORA: Speed versus Stability','Frontend deploys frequently but has a higher failure rate than Infrastructure.','Fund testability or progressive delivery where it changes risk; do not reward frequency without reliability.'],
    ['DORA: Lead Time','Company lead time is stable, but one team is twice as slow.','Use the drilldown to investigate platform, dependency or staffing constraints before setting a global target.'],
    ['DORA: MTTR and Reliability','Reliability is declining while incident recovery takes longer.','Prioritize observability, resilience and clear service ownership as an investment theme.'],
    ['DevEx: PR and CI Health','All teams lose engineering time to slow reviews and unreliable CI.','Invest in shared developer-platform improvements that remove the repeated organization-wide tax.'],
    ['Leading: Cost per Deployment','Two teams have similar outcomes, but one costs twice as much per successful deployment.','Inspect architecture, toil and team boundaries; use cost as an investigation signal, not a standalone ranking.'],
    ['Leading: KTLO versus Innovation','A department spends 60% of capacity on operational work.','Make the trade-off visible in portfolio planning: reduce commitments, pay down debt or fund platform capacity.'],
    ['Leading: Feature Lead Time','DORA lead time is 4 days, but idea-to-production time is 45 days.','Work with Product and governance on prioritization, discovery and dependency policy.'],
    ['People: L&D','Teams with the highest rework have almost no recorded learning time.','Create role-relevant enablement and measure whether quality and confidence improve afterward.'],
    ['People: eNPS / Satisfaction','Satisfaction falls in teams with high on-call load while DORA remains flat.','Treat this as an early burnout signal: reduce toil, improve rotations and check again before attrition occurs.'],
    ['People: Onboarding','Time to first production contribution is rising across the organization.','Fund internal developer platform, documentation, access automation and a consistent onboarding path.'],
  ],
],
];
