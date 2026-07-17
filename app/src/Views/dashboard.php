<?php $title='Dashboard'; ?>
<div class="head"><div><h2>Good morning, <?=e(explode(' ',Auth::user()['name'])[0])?></h2><p>Here's the shop at a glance</p></div></div>
<div class="cards">
  <div class="card"><div class="lbl">Open tickets</div><div class="big"><?=e($openTickets ?? 0)?></div><div class="sub warn">helpdesk</div></div>
  <div class="card"><div class="lbl">Pipeline value</div><div class="big"><?=money_k($pipeline ?? 0)?></div><div class="sub">open leads</div></div>
  <div class="card"><div class="lbl">Unpaid invoices</div><div class="big"><?=money($unpaid ?? 0)?></div><div class="sub down">outstanding</div></div>
  <div class="card"><div class="lbl">Monthly recurring</div><div class="big"><?=money($mrr ?? 0)?></div><div class="sub up">contracts</div></div>
</div>
<div class="panelbox"><div class="ph">Ticket queue</div>
<?php foreach (($queue ?? []) as $t): $c=['urgent'=>'#d64545','high'=>'#e19a1a','medium'=>'#2f6fed','low'=>'#9aa1ab'][$t['priority']]; ?>
  <a class="rowitem" href="/tickets/<?=e($t['id'])?>"><span class="dot" style="background:<?=$c?>"></span> <?=e($t['subject'])?> — <?=e($t['company'])?> <span class="r">#<?=e($t['number'])?></span></a>
<?php endforeach; if (empty($queue)): ?><div class="rowitem">No open tickets.</div><?php endif; ?>
</div>
