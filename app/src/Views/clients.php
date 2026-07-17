<?php $title='Clients'; ?>
<div class="head"><div><h2>Clients</h2><p>Active accounts</p></div><button class="btn sm primary"><i class="ti ti-plus"></i> New client</button></div>
<div class="panelbox"><table class="grid"><thead><tr><th>Client</th><th>Tier</th><th>Status</th><th>MRR</th><th>Open tickets</th></tr></thead><tbody>
<?php foreach ($clients as $c): ?>
<tr onclick="location='/clients/<?=e($c['id'])?>'" style="cursor:pointer">
  <td><b><?=e($c['company'])?></b></td><td><?=e($c['contract_tier'])?></td>
  <td><?=badge($c['status'])?></td><td><?=money($c['mrr'])?></td>
  <td><?=$c['open_tickets'] ? '<span class="pill p-amber">'.e($c['open_tickets']).' open</span>' : '<span class="pill p-green">Clear</span>'?></td>
</tr>
<?php endforeach; ?>
</tbody></table></div>
