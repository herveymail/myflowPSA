<?php $u = Auth::user(); $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
function navon($p,$cur){ return ($cur===$p || ($p!=='/' && str_starts_with($cur,$p))) ? 'on' : ''; }
$initials = strtoupper(substr($u['name']??'A',0,2)); ?>
<!doctype html><html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>MyFlow PSA</title>
<link rel="stylesheet" href="/assets/app.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tabler-icons/2.47.0/tabler-icons.min.css">
</head><body>
<div class="app">
  <aside class="rail" style="overflow:auto">
    <div class="brand"><div class="mark"><i class="ti ti-wave-sine"></i></div><div><b>MyFlow</b><small>Run the shop.</small></div></div>
    <a class="nav <?=navon('/',$path)?>" href="/"><i class="ti ti-layout-dashboard"></i> Dashboard</a>
    <div class="navlabel">Sales</div>
    <a class="nav <?=navon('/leads',$path)?>" href="/leads"><i class="ti ti-filter"></i> Leads</a>
    <a class="nav <?=navon('/clients',$path)?>" href="/clients"><i class="ti ti-building"></i> Clients</a>
    <a class="nav <?=navon('/proposals',$path)?>" href="/proposals"><i class="ti ti-file-text"></i> Proposals</a>
    <a class="nav <?=navon('/estimates',$path)?>" href="/estimates"><i class="ti ti-file-dollar"></i> Estimates</a>
    <a class="nav <?=navon('/invoices',$path)?>" href="/invoices"><i class="ti ti-file-invoice"></i> Invoices</a>
    <a class="nav <?=navon('/payments',$path)?>" href="/payments"><i class="ti ti-credit-card"></i> Payments</a>
    <a class="nav <?=navon('/credit-notes',$path)?>" href="/credit-notes"><i class="ti ti-receipt-refund"></i> Credit notes</a>
    <a class="nav <?=navon('/items',$path)?>" href="/items"><i class="ti ti-package"></i> Items</a>
    <a class="nav <?=navon('/expenses',$path)?>" href="/expenses"><i class="ti ti-cash"></i> Expenses</a>
    <div class="navlabel">Delivery</div>
    <a class="nav <?=navon('/contracts',$path)?>" href="/contracts"><i class="ti ti-file-certificate"></i> Contracts</a>
    <a class="nav <?=navon('/projects',$path)?>" href="/projects"><i class="ti ti-briefcase"></i> Projects</a>
    <a class="nav <?=navon('/tasks',$path)?>" href="/tasks"><i class="ti ti-checkbox"></i> Tasks</a>
    <div class="navlabel">Service</div>
    <a class="nav <?=navon('/tickets',$path)?>" href="/tickets"><i class="ti ti-headset"></i> Helpdesk</a>
    <a class="nav <?=navon('/knowledge-base',$path)?>" href="/knowledge-base"><i class="ti ti-book"></i> Knowledge base</a>
    <div class="navlabel">Utilities</div>
    <a class="nav <?=navon('/calendar',$path)?>" href="/calendar"><i class="ti ti-calendar"></i> Calendar</a>
    <a class="nav <?=navon('/goals',$path)?>" href="/goals"><i class="ti ti-target"></i> Goals</a>
    <a class="nav <?=navon('/announcements',$path)?>" href="/announcements"><i class="ti ti-speakerphone"></i> Announcements</a>
    <a class="nav <?=navon('/surveys',$path)?>" href="/surveys"><i class="ti ti-clipboard-check"></i> Surveys</a>
    <a class="nav <?=navon('/reports',$path)?>" href="/reports"><i class="ti ti-chart-bar"></i> Reports</a>
    <div class="navlabel">Admin</div>
    <a class="nav <?=navon('/staff',$path)?>" href="/staff"><i class="ti ti-users"></i> Staff</a>
    <a class="nav <?=navon('/settings',$path)?>" href="/settings"><i class="ti ti-settings"></i> Settings</a>
    <div class="railfoot"><div class="avatar"><?=e($initials)?></div>
      <div style="font-size:12px"><b style="display:block"><?=e($u['name'])?></b><a href="/logout" style="color:var(--faint)">Sign out</a></div></div>
  </aside>
  <div class="main">
    <div class="topbar"><h1><?=e($title ?? 'MyFlow PSA')?></h1><div class="spacer"></div>
      <span class="btn sm"><i class="ti ti-brand-google" style="color:#2f6fed"></i> Workspace</span></div>
    <div class="content"><?= $content ?></div>
  </div>
</div>
</body></html>
