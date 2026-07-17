<?php $title = '#'.$ticket['number'].' '.$ticket['subject']; ?>
<div class="head"><div><h2><?=e($ticket['subject'])?></h2><p>#<?=e($ticket['number'])?> · <?=e($ticket['company'])?> · <?=badge($ticket['status'])?> <?=badge($ticket['priority'])?></p></div>
<a class="btn sm" href="/tickets"><i class="ti ti-arrow-left"></i> Back</a></div>
<div class="two">
  <div class="panelbox">
    <div class="ph">Conversation</div>
    <div class="thread">
    <?php foreach ($replies as $r): ?>
      <div class="msg <?=$r['author_type']==='staff'?'staff':''?>">
        <div class="who"><?=e($r['author_name'])?> · <?=$r['author_type']==='staff'?'agent':'via email'?> · <?=e($r['created_at'])?></div>
        <?=e($r['body'])?>
      </div>
    <?php endforeach; ?>
    </div>
    <div style="padding:12px 16px;border-top:1px solid var(--line)">
      <form method="post" action="/tickets/<?=e($ticket['id'])?>/reply">
        <textarea name="body" placeholder="Reply — sends via Google Workspace" style="min-height:60px"></textarea>
        <div style="display:flex;justify-content:flex-end;margin-top:8px"><button class="btn sm primary"><i class="ti ti-send"></i> Send reply</button></div>
      </form>
    </div>
  </div>
  <div class="panelbox"><div class="ph">Details</div>
    <div style="padding:8px 16px">
      <div class="kv"><span>Requester</span><b><?=e($contact['first_name']??'—')?> <?=e($contact['last_name']??'')?></b></div>
      <div class="kv"><span>Email</span><b><?=e($contact['email']??'—')?></b></div>
      <div class="kv"><span>Type</span><b><?=e($ticket['type'])?></b></div>
      <div class="kv"><span>SLA</span><b><?=e($ticket['sla'])?></b></div>
    </div>
  </div>
</div>
