<?php $title='Invoices'; ?>
<div class="head"><div><h2>Invoices</h2><p>Billing · emailed via Google Workspace</p></div><button class="btn sm primary"><i class="ti ti-plus"></i> New invoice</button></div>
<div class="panelbox"><table class="grid"><thead><tr><th>Invoice</th><th>Client</th><th>Issued</th><th>Amount</th><th>Status</th></tr></thead><tbody>
<?php foreach ($invoices as $inv): ?>
<tr onclick="location='/invoices/<?=e($inv['id'])?>'" style="cursor:pointer">
  <td><b>#<?=e($inv['number'])?></b></td><td><?=e($inv['company'])?></td><td><?=e($inv['issued_date'])?></td>
  <td><?=money($inv['total'])?></td><td><?=badge($inv['status'])?></td>
</tr>
<?php endforeach; ?>
</tbody></table></div>
