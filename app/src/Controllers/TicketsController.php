<?php
class TicketsController {
    public static function index() {
        $tickets = Database::q("SELECT t.*, c.company, sp.name sla FROM tickets t LEFT JOIN customers c ON c.id=t.customer_id LEFT JOIN sla_policies sp ON sp.id=t.sla_policy_id ORDER BY FIELD(t.priority,'urgent','high','medium','low'), t.updated_at DESC");
        view('tickets', compact('tickets'));
    }
    public static function show(int $id) {
        $ticket  = Database::one("SELECT t.*, c.company, sp.name sla FROM tickets t LEFT JOIN customers c ON c.id=t.customer_id LEFT JOIN sla_policies sp ON sp.id=t.sla_policy_id WHERE t.id=?", [$id]);
        if (!$ticket) { http_response_code(404); TicketsController::index(); return; }
        $contact = $ticket['contact_id'] ? Database::one("SELECT * FROM contacts WHERE id=?", [$ticket['contact_id']]) : null;
        $replies = Database::q("SELECT * FROM ticket_replies WHERE ticket_id=? ORDER BY created_at", [$id]);
        $canned  = Database::q("SELECT * FROM canned_responses");
        view('ticket', compact('ticket','contact','replies','canned'));
    }
    public static function reply(int $id) {
        $body = trim($_POST['body'] ?? '');
        if ($body !== '') {
            $u = Auth::user();
            Database::exec("INSERT INTO ticket_replies (ticket_id,author_type,author_name,body,internal) VALUES (?,?,?,?,0)",
                [$id, 'staff', $u['name'] ?? 'Agent', $body]);
            Database::exec("UPDATE tickets SET status='open' WHERE id=? AND status='new'", [$id]);
            // TODO: send via Gmail API (Google Workspace) here.
        }
        header('Location: /tickets/'.$id);
    }
}
