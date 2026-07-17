<?php
class ClientsController {
    public static function index() {
        $clients = Database::q("SELECT c.*, 
            (SELECT COUNT(*) FROM tickets t WHERE t.customer_id=c.id AND t.status IN('new','open','pending')) open_tickets,
            (SELECT COALESCE(SUM(monthly_cents),0) FROM contracts ct WHERE ct.customer_id=c.id AND ct.active=1) mrr
            FROM customers c ORDER BY c.company");
        view('clients', compact('clients'));
    }
    public static function show(int $id) {
        $client   = Database::one("SELECT * FROM customers WHERE id=?", [$id]);
        if (!$client) { http_response_code(404); view('clients', ['clients'=>[]]); return; }
        $contacts = Database::q("SELECT * FROM contacts WHERE customer_id=?", [$id]);
        $assets   = Database::q("SELECT * FROM assets WHERE customer_id=?", [$id]);
        $contracts= Database::q("SELECT * FROM contracts WHERE customer_id=?", [$id]);
        $tickets  = Database::q("SELECT * FROM tickets WHERE customer_id=? ORDER BY created_at DESC LIMIT 20", [$id]);
        $invoices = Database::q("SELECT inv.*, (SELECT SUM(qty*unit_cents) FROM invoice_items WHERE invoice_id=inv.id) total FROM invoices inv WHERE customer_id=? ORDER BY created_at DESC LIMIT 20", [$id]);
        view('client', compact('client','contacts','assets','contracts','tickets','invoices'));
    }
}
