<?php
class DashboardController {
    public static function index() {
        $openTickets = Database::one("SELECT COUNT(*) c FROM tickets WHERE status IN('new','open','pending')")['c'];
        $pipeline    = Database::one("SELECT COALESCE(SUM(value_cents),0) s FROM leads WHERE status_id NOT IN (SELECT id FROM lead_statuses WHERE name IN('Won','Lost'))")['s'];
        $unpaid      = Database::one("SELECT COALESCE(SUM(i.total),0) s FROM (SELECT inv.id, SUM(it.qty*it.unit_cents) total FROM invoices inv JOIN invoice_items it ON it.invoice_id=inv.id WHERE inv.status IN('sent','overdue','partially_paid') GROUP BY inv.id) i")['s'];
        $mrr         = Database::one("SELECT COALESCE(SUM(monthly_cents),0) s FROM contracts WHERE active=1")['s'];
        $queue       = Database::q("SELECT t.*, c.company FROM tickets t LEFT JOIN customers c ON c.id=t.customer_id WHERE t.status IN('new','open','pending') ORDER BY t.updated_at DESC LIMIT 6");
        view('dashboard', compact('openTickets','pipeline','unpaid','mrr','queue'));
    }
}
