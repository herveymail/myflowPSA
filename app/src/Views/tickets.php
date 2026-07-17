<?php $title='Helpdesk'; ?>
<div class="head"><div><h2>Helpdesk</h2><p>Email in and out via Google Workspace</p></div><button class="btn sm primary"><i class="ti ti-plus"></i> New ticket</button></div>
<div class="panelbox"><table class="grid"><thead><tr><th>#</th><th>Subject</th><th>Client</th><th>Priority</th><th>Status</th><th>SLA</th></tr></thead><tbody>
<?php foreach ($tickets as $t): ?>
<tr onclick="location='/tickets/<?=e($t['id'])?>'" style="cursor:pointer">
  <td><?=e($t['number'])?></td><td><b><?=e($t['subject'])?></b></td><td><?=e($t['company'])?></td>
  <td><?=badge($t['priority'])?></td><td><?=badge($t['status'])?></td><td><?=e($t['sla'])?></td>
</tr>
<?php endforeach; ?>
</tbody></table></div>
