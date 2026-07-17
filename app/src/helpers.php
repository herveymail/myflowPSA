<?php
function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function money($cents){ return '$' . number_format(((int)$cents)/100, 2); }
function money_k($cents){ return '$' . number_format(((int)$cents)/100000, 0) . 'k'; }
function view($name, $data = []) {
    extract($data);
    $viewFile = __DIR__ . "/Views/$name.php";
    ob_start(); include $viewFile; $content = ob_get_clean();
    include __DIR__ . "/Views/layout.php";
}
function badge($status) {
    $map = [
      'active'=>'p-green','prospect'=>'p-blue','inactive'=>'p-gray',
      'paid'=>'p-green','sent'=>'p-amber','overdue'=>'p-red','draft'=>'p-gray','void'=>'p-gray','partially_paid'=>'p-amber',
      'new'=>'p-blue','open'=>'p-red','pending'=>'p-amber','solved'=>'p-green','closed'=>'p-gray',
      'urgent'=>'p-red','high'=>'p-amber','medium'=>'p-blue','low'=>'p-gray',
    ];
    $cls = $map[$status] ?? 'p-gray';
    return '<span class="pill '.$cls.'">'.e(ucwords(str_replace('_',' ',$status))).'</span>';
}

// Generic list-page rendering used by the many Perfex-style modules.
function page_head($h, $sub = '', $newLabel = null) {
    $btn = $newLabel ? '<button class="btn sm primary"><i class="ti ti-plus"></i> '.e($newLabel).'</button>' : '';
    return '<div class="head"><div><h2>'.e($h).'</h2>'.($sub?'<p>'.e($sub).'</p>':'').'</div>'.$btn.'</div>';
}
function list_table(array $cols, array $rows, $emptyMsg = 'Nothing here yet.') {
    $th = '';
    foreach ($cols as $c) $th .= '<th>'.e($c['label']).'</th>';
    $body = '';
    foreach ($rows as $r) {
        $link = isset($cols[0]['link']) ? ($cols[0]['link'])($r) : null;
        $click = $link ? ' onclick="location=\''.e($link).'\'" style="cursor:pointer"' : '';
        $tds = '';
        foreach ($cols as $c) $tds .= '<td>'.($c['render'])($r).'</td>';
        $body .= "<tr$click>$tds</tr>";
    }
    if (!$rows) $body = '<tr><td colspan="'.count($cols).'" style="color:var(--faint)">'.e($emptyMsg).'</td></tr>';
    return '<div class="panelbox"><table class="grid"><thead><tr>'.$th.'</tr></thead><tbody>'.$body.'</tbody></table></div>';
}
