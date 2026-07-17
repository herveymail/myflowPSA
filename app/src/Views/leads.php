<?php $title='Leads'; ?>
<div class="head"><div><h2>Sales pipeline</h2><p>Grouped by status</p></div><button class="btn sm primary"><i class="ti ti-plus"></i> New lead</button></div>
<?php foreach ($statuses as $s):
  $rows = array_filter($leads, fn($l)=>$l['status_id']==$s['id']);
  if (in_array($s['name'],['Lost'])) continue;
  $total = array_sum(array_map(fn($l)=>$l['value_cents'],$rows)); ?>
  <div class="group">
    <div class="grouphd" style="color:<?=e($s['color'])?>"><?=e($s['name'])?> <span style="color:var(--faint);font-weight:400"><?=count($rows)?> · <?=money_k($total)?></span></div>
    <div class="board" style="border-left-color:<?=e($s['color'])?>">
      <table class="grid"><tbody>
      <?php foreach ($rows as $l): ?>
        <tr><td><b><?=e($l['company'])?></b> · <?=e($l['seats'])?> seats</td><td><?=e($l['name'])?></td><td><?=e($l['source'])?></td><td><?=money_k($l['value_cents'])?></td></tr>
      <?php endforeach; if(empty($rows)): ?><tr><td style="color:var(--faint)">No leads.</td></tr><?php endif; ?>
      </tbody></table>
    </div>
  </div>
<?php endforeach; ?>
