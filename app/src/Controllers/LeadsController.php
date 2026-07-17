<?php
class LeadsController {
    public static function index() {
        $statuses = Database::q("SELECT * FROM lead_statuses ORDER BY position");
        $leads    = Database::q("SELECT l.*, s.name status_name, s.color FROM leads l LEFT JOIN lead_statuses s ON s.id=l.status_id ORDER BY l.value_cents DESC");
        view('leads', compact('statuses','leads'));
    }
}
