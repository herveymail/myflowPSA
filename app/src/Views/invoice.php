<?php $title='Invoice #'.$invoice['number'];
$total = 0; foreach ($items as $it) { $total += $it['qty']*$it['unit_cents']; } ?>
<div class="head"><div><h2>Invoice #<?=e($invoice['number'])?></h2><p><?=e($invoice['company'])?> · <?=badge($invoice['status'])?></p></div>
<div style="display:flex;gap:8px"><a class="btn sm" href="/invoices"><i class="ti ti-arrow-left"></i> Back</a>
<button class="btn sm primary"><i class="ti ti-send"></i> Send via Workspace</button></div></div>
<div class="panelbox" style="max-width:640px">
  <div style="padding:16px">
    <div class="kv"><span>Issued</span><b><?=e($invoice['issued_date'])?></b></div>
    <div class="kv"><span>Due</span><b><?=e($invoice['due_date'])?></b></div>
    <div class="kv"><span>Recurring</span><b><?=e(ucfirst($invoice['recurring']))?></b></div>
    <table class="grid" style="margin-top:12px"><thead><tr><th>Description</th><th>Qty</th><th>Amount</th></tr></thead><tbody>
    <?php foreach ($items as $it): ?><tr><td><?=e($it['description'])?></td><td><?=e(rtrim(rtrim($it['qty'],'0'),'.'))?></td><td><?=money($it['qty']*$it['unit_cents'])?></td></tr><?php endforeach; ?>
    </tbody></table>
    <div style="display:flex;justify-content:space-between;padding:14px 16px 0;font-weight:700;font-size:16px"><span>Total</span><span><?=money($total)?></span></div>
  </div>
</div>
