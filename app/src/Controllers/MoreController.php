<?php
class MoreController {
    public static function kb() {
        $rows = Database::q("SELECT * FROM kb_articles ORDER BY title");
        $body = page_head('Knowledge base','Help articles for staff and portal','New article') . list_table([
            ['label'=>'Title','render'=>fn($r)=>'<b>'.e($r['title']).'</b>'],
            ['label'=>'Slug','render'=>fn($r)=>'/'.e($r['slug'])],
            ['label'=>'Visibility','render'=>fn($r)=>$r['public']?'<span class="pill p-green">Public</span>':'<span class="pill p-gray">Internal</span>'],
        ], $rows);
        view('page', ['title'=>'Knowledge base','body'=>$body]);
    }
    public static function goals() {
        $rows = Database::q("SELECT * FROM goals ORDER BY end_date");
        $cards = '<div class="cards">';
        foreach ($rows as $g) {
            $isMoney = in_array($g['type'],['income','invoiced']);
            $tgt = $isMoney ? money($g['target_cents']) : number_format($g['target_cents']);
            $ach = $isMoney ? money($g['achieved_cents']) : number_format($g['achieved_cents']);
            $pct = $g['target_cents'] ? min(100, round($g['achieved_cents']/$g['target_cents']*100)) : 0;
            $cards .= '<div class="card"><div class="lbl">'.e($g['title']).'</div><div class="big">'.$pct.'%</div>'
                . '<div class="sub">'.$ach.' of '.$tgt.'</div>'
                . '<div style="height:6px;background:var(--line);border-radius:6px;margin-top:8px"><div style="height:6px;width:'.$pct.'%;background:var(--accent);border-radius:6px"></div></div></div>';
        }
        $cards .= '</div>';
        view('page', ['title'=>'Goals','body'=>page_head('Goals','Targets and tracking','New goal').$cards]);
    }
    public static function announcements() {
        $rows = Database::q("SELECT * FROM announcements ORDER BY created_at DESC");
        $body = page_head('Announcements','Broadcast to staff and clients','New announcement') . list_table([
            ['label'=>'Title','render'=>fn($r)=>'<b>'.e($r['title']).'</b>'],
            ['label'=>'Message','render'=>fn($r)=>e($r['body'])],
            ['label'=>'Audience','render'=>fn($r)=>($r['show_to_staff']?'<span class="pill p-blue">Staff</span> ':'').($r['show_to_customers']?'<span class="pill p-green">Clients</span>':'')],
        ], $rows);
        view('page', ['title'=>'Announcements','body'=>$body]);
    }
    public static function surveys() {
        $rows = Database::q("SELECT * FROM surveys ORDER BY id DESC");
        $body = page_head('Surveys','CSAT and account reviews','New survey') . list_table([
            ['label'=>'Survey','render'=>fn($r)=>'<b>'.e($r['name']).'</b>'],
            ['label'=>'Sent','render'=>fn($r)=>e($r['sent'])],
            ['label'=>'Responses','render'=>fn($r)=>e($r['responses'])],
            ['label'=>'Rate','render'=>fn($r)=>($r['sent']?round($r['responses']/$r['sent']*100):0).'%'],
            ['label'=>'Status','render'=>fn($r)=>$r['active']?'<span class="pill p-green">Active</span>':'<span class="pill p-gray">Off</span>'],
        ], $rows);
        view('page', ['title'=>'Surveys','body'=>$body]);
    }
    public static function calendar() {
        $rows = Database::q("SELECT * FROM calendar_events ORDER BY start_at");
        $body = page_head('Calendar','Upcoming events','New event') . list_table([
            ['label'=>'Event','render'=>fn($r)=>'<span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:'.e($r['color']).';margin-right:8px"></span><b>'.e($r['title']).'</b>'],
            ['label'=>'Starts','render'=>fn($r)=>e($r['start_at'])],
        ], $rows);
        view('page', ['title'=>'Calendar','body'=>$body]);
    }
    public static function reports() {
        $income = Database::one("SELECT COALESCE(SUM(amount_cents),0) s FROM payments")['s'];
        $expense = Database::one("SELECT COALESCE(SUM(amount_cents),0) s FROM expenses")['s'];
        $leadsC = Database::one("SELECT COUNT(*) c FROM leads")['c'];
        $won = Database::one("SELECT COUNT(*) c FROM leads l JOIN lead_statuses s ON s.id=l.status_id WHERE s.name='Won'")['c'];
        $cards = '<div class="cards">'
          .'<div class="card"><div class="lbl">Income (payments)</div><div class="big">'.money($income).'</div></div>'
          .'<div class="card"><div class="lbl">Expenses</div><div class="big">'.money($expense).'</div></div>'
          .'<div class="card"><div class="lbl">Net</div><div class="big">'.money($income-$expense).'</div></div>'
          .'<div class="card"><div class="lbl">Lead conversion</div><div class="big">'.($leadsC?round($won/$leadsC*100):0).'%</div><div class="sub">'.$won.' of '.$leadsC.'</div></div>'
          .'</div>';
        $note = '<div class="panelbox"><div class="ph">Available reports</div>'
          .'<div class="rowitem">Sales — proposals, estimates, invoices <span class="r">›</span></div>'
          .'<div class="rowitem">Income vs expenses <span class="r">›</span></div>'
          .'<div class="rowitem">Leads &amp; conversions <span class="r">›</span></div>'
          .'<div class="rowitem">Knowledge base usage <span class="r">›</span></div>'
          .'<div class="rowitem">Timesheets — billable hours <span class="r">›</span></div></div>';
        view('page', ['title'=>'Reports','body'=>page_head('Reports','Sales, finance, and service').$cards.$note]);
    }
    public static function staff() {
        $rows = Database::q("SELECT s.*, r.name role FROM staff s LEFT JOIN roles r ON r.id=s.role_id ORDER BY s.first_name");
        $body = page_head('Staff','Team members and roles','New staff') . list_table([
            ['label'=>'Name','render'=>fn($r)=>'<b>'.e(trim($r['first_name'].' '.$r['last_name'])).'</b>'],
            ['label'=>'Email','render'=>fn($r)=>e($r['email'])],
            ['label'=>'Role','render'=>fn($r)=>e($r['role'] ?: ($r['is_admin']?'Administrator':'—'))],
            ['label'=>'Status','render'=>fn($r)=>$r['active']?'<span class="pill p-green">Active</span>':'<span class="pill p-gray">Disabled</span>'],
        ], $rows);
        view('page', ['title'=>'Staff','body'=>$body]);
    }
    public static function settings() {
        $groups = ['General','Company info','Finance / tax','Payment gateways','Email &amp; Google Workspace',
                   'Support (departments, SLA, canned replies)','Leads (sources, web-to-lead)','Custom fields',
                   'Roles &amp; permissions','Customer portal'];
        $rows = '';
        foreach ($groups as $g) $rows .= '<div class="rowitem"><i class="ti ti-settings" style="color:var(--muted)"></i> '.$g.' <span class="r">›</span></div>';
        view('page', ['title'=>'Settings','body'=>page_head('Settings','Configure MyFlow').'<div class="panelbox">'.$rows.'</div>']);
    }
}
