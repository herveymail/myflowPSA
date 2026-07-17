<?php $title=e($client['company']); ?>
<div class="head"><div><h2><?=e($client['company'])?></h2><p><?=badge($client['status'])?> · <?=e($client['contract_tier'])?> · <?=e($client['phone'])?></p></div>
<a class="btn sm" href="/clients"><i class="ti ti-arrow-left"></i> Back</a></div>
<div class="two">
  <div class="panelbox"><div class="ph">Contacts</div>
    <?php foreach ($contacts as $ct): ?><div class="rowitem"><?=e($ct['first_name'].' '.$ct['last_name'])?> <span class="r"><?=e($ct['email'])?></span></div><?php endforeach; ?>
  </div>
  <div class="panelbox"><div class="ph">Assets / configurations</div>
    <?php foreach ($assets as $a): ?><div class="rowitem"><?=e($a['name'])?> <span class="r"><?=e($a['type'])?> · <?=e($a['os'])?></span></div><?php endforeach; ?>
    <?php if(empty($assets)): ?><div class="rowitem">No assets recorded.</div><?php endif; ?>
  </div>
</div>
<div class="two">
  <div class="panelbox"><div class="ph">Recent tickets</div>
    <?php foreach ($tickets as $t): ?><a class="rowitem" href="/tickets/<?=e($t['id'])?>"><?=e($t['subject'])?> <span class="r"><?=badge($t['status'])?></span></a><?php endforeach; ?>
    <?php if(empty($tickets)): ?><div class="rowitem">No tickets.</div><?php endif; ?>
  </div>
  <div class="panelbox"><div class="ph">Invoices</div>
    <?php foreach ($invoices as $inv): ?><a class="rowitem" href="/invoices/<?=e($inv['id'])?>">#<?=e($inv['number'])?> — <?=money($inv['total'])?> <span class="r"><?=badge($inv['status'])?></span></a><?php endforeach; ?>
    <?php if(empty($invoices)): ?><div class="rowitem">No invoices.</div><?php endif; ?>
  </div>
</div>
