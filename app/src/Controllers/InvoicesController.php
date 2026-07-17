<?php
class InvoicesController {
    public static function index() {
        $invoices = Database::q("SELECT inv.*, c.company,
            (SELECT SUM(qty*unit_cents) FROM invoice_items WHERE invoice_id=inv.id) total
            FROM invoices inv LEFT JOIN customers c ON c.id=inv.customer_id ORDER BY inv.created_at DESC");
        view('invoices', compact('invoices'));
    }
    public static function show(int $id) {
        $invoice = Database::one("SELECT inv.*, c.company FROM invoices inv LEFT JOIN customers c ON c.id=inv.customer_id WHERE inv.id=?", [$id]);
        if (!$invoice) { http_response_code(404); InvoicesController::index(); return; }
        $items   = Database::q("SELECT * FROM invoice_items WHERE invoice_id=?", [$id]);
        $payments= Database::q("SELECT * FROM payments WHERE invoice_id=?", [$id]);
        view('invoice', compact('invoice','items','payments'));
    }
}
