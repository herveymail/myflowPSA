<?php
class OpsController {
    public static function expenses() {
        $rows = Database::q("SELECT ex.*, c.company FROM expenses ex LEFT JOIN customers c ON c.id=ex.customer_id ORDER BY ex.spent_on DESC");
        $body = page_head('Expenses','Track and re-bill costs','New expense') . list_table([
            ['label'=>'Category','render'=>fn($r)=>'<b>'.e($r['category']).'</b>'],
            ['label'=>'Note','render'=>fn($r)=>e($r['note'])],
            ['label'=>'Client','render'=>fn($r)=>e($r['company'] ?: '—')],
            ['label'=>'Amount','render'=>fn($r)=>money($r['amount_cents'])],
            ['label'=>'Billable','render'=>fn($r)=>$r['billable']?'<span class="pill p-green">Billable</span>':'<span class="pill p-gray">No</span>'],
            ['label'=>'Date','render'=>fn($r)=>e($r['spent_on'])],
        ], $rows);
        view('page', ['title'=>'Expenses','body'=>$body]);
    }
    public static function contracts() {
        $rows = Database::q("SELECT ct.*, c.company FROM contracts ct LEFT JOIN customers c ON c.id=ct.customer_id ORDER BY c.company");
        $body = page_head('Contracts','Recurring agreements','New contract') . list_table([
            ['label'=>'Name','render'=>fn($r)=>'<b>'.e($r['name']).'</b>'],
            ['label'=>'Client','render'=>fn($r)=>e($r['company'])],
            ['label'=>'Type','render'=>fn($r)=>badge($r['type'])],
            ['label'=>'Seats','render'=>fn($r)=>e($r['seats'])],
            ['label'=>'Monthly','render'=>fn($r)=>money($r['monthly_cents'])],
            ['label'=>'Active','render'=>fn($r)=>$r['active']?'<span class="pill p-green">Active</span>':'<span class="pill p-gray">Ended</span>'],
        ], $rows);
        view('page', ['title'=>'Contracts','body'=>$body]);
    }
    public static function projects() {
        $rows = Database::q("SELECT p.*, c.company,
            (SELECT COUNT(*) FROM tasks t WHERE t.project_id=p.id) task_count,
            (SELECT COUNT(*) FROM milestones m WHERE m.project_id=p.id) ms
            FROM projects p LEFT JOIN customers c ON c.id=p.customer_id ORDER BY p.created_at DESC");
        $body = page_head('Projects','Delivery work','New project') . list_table([
            ['label'=>'Project','render'=>fn($r)=>'<b>'.e($r['name']).'</b>'],
            ['label'=>'Client','render'=>fn($r)=>e($r['company'])],
            ['label'=>'Status','render'=>fn($r)=>badge($r['status'])],
            ['label'=>'Milestones','render'=>fn($r)=>e($r['ms'])],
            ['label'=>'Tasks','render'=>fn($r)=>e($r['task_count'])],
            ['label'=>'Deadline','render'=>fn($r)=>e($r['deadline'])],
        ], $rows);
        view('page', ['title'=>'Projects','body'=>$body]);
    }
    public static function tasks() {
        $rows = Database::q("SELECT t.*, p.name project FROM tasks t LEFT JOIN projects p ON p.id=t.project_id ORDER BY FIELD(t.priority,'urgent','high','medium','low'), t.due_date");
        $body = page_head('Tasks','Assigned work across projects and tickets','New task') . list_table([
            ['label'=>'Task','render'=>fn($r)=>'<b>'.e($r['title']).'</b>'],
            ['label'=>'Project','render'=>fn($r)=>e($r['project'] ?: ($r['ticket_id']?'Ticket #'.$r['ticket_id']:'—'))],
            ['label'=>'Priority','render'=>fn($r)=>badge($r['priority'])],
            ['label'=>'Status','render'=>fn($r)=>badge($r['status'])],
            ['label'=>'Due','render'=>fn($r)=>e($r['due_date'])],
        ], $rows);
        view('page', ['title'=>'Tasks','body'=>$body]);
    }
}
