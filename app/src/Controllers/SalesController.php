<?php
class SalesController {
    public static function proposals() {
        $rows = Database::q("SELECT p.*, c.company FROM proposals p LEFT JOIN customers c ON c.id=p.customer_id ORDER BY p.created_at DESC");
        $body = page_head('Proposals','Sent to leads and customers','New proposal') . list_table([
            ['label'=>'Subject','render'=>fn($r)=>'<b>'.e($r['subject']).'</b>'],
            ['label'=>'To','render'=>fn($r)=>e($r['company'] ?: 'Lead')],
            ['label'=>'Total','render'=>fn($r)=>money($r['total_cents'])],
            ['label'=>'Status','render'=>fn($r)=>badge($r['status'])],
            ['label'=>'Valid until','render'=>fn($r)=>e($r['valid_until'])],
        ], $rows);
        view('page', ['title'=>'Proposals','body'=>$body]);
    }
    public static function estimates() {
        $rows = Database::q("SELECT es.*, c.company FROM estimates es LEFT JOIN customers c ON c.id=es.customer_id ORDER BY es.created_at DESC");
        $body = page_head('Estimates','Quotes that convert to invoices','New estimate') . list_table([
            ['label'=>'#','render'=>fn($r)=>'<b>'.e($r['number']).'</b>'],
            ['label'=>'Client','render'=>fn($r)=>e($r['company'])],
            ['label'=>'Total','render'=>fn($r)=>money($r['total_cents'])],
            ['label'=>'Status','render'=>fn($r)=>badge($r['status'])],
            ['label'=>'Expiry','render'=>fn($r)=>e($r['expiry'])],
        ], $rows);
        view('page', ['title'=>'Estimates','body'=>$body]);
    }
    public static function payments() {
        $rows = Database::q("SELECT pm.*, i.number, c.company FROM payments pm JOIN invoices i ON i.id=pm.invoice_id LEFT JOIN customers c ON c.id=i.customer_id ORDER BY pm.paid_at DESC");
        $body = page_head('Payments','Received against invoices') . list_table([
            ['label'=>'Invoice','render'=>fn($r)=>'#'.e($r['number'])],
            ['label'=>'Client','render'=>fn($r)=>e($r['company'])],
            ['label'=>'Amount','render'=>fn($r)=>money($r['amount_cents'])],
            ['label'=>'Method','render'=>fn($r)=>e($r['method'])],
            ['label'=>'Date','render'=>fn($r)=>e($r['paid_at'])],
        ], $rows);
        view('page', ['title'=>'Payments','body'=>$body]);
    }
    public static function creditNotes() {
        $rows = Database::q("SELECT cn.*, c.company FROM credit_notes cn LEFT JOIN customers c ON c.id=cn.customer_id ORDER BY cn.created_at DESC");
        $body = page_head('Credit notes','Client credits','New credit note') . list_table([
            ['label'=>'#','render'=>fn($r)=>'<b>'.e($r['number']).'</b>'],
            ['label'=>'Client','render'=>fn($r)=>e($r['company'])],
            ['label'=>'Amount','render'=>fn($r)=>money($r['amount_cents'])],
            ['label'=>'Reason','render'=>fn($r)=>e($r['reason'])],
            ['label'=>'Status','render'=>fn($r)=>badge($r['status'])],
        ], $rows);
        view('page', ['title'=>'Credit notes','body'=>$body]);
    }
    public static function items() {
        $rows = Database::q("SELECT * FROM items ORDER BY description");
        $body = page_head('Items','Products & services library','New item') . list_table([
            ['label'=>'Description','render'=>fn($r)=>'<b>'.e($r['description']).'</b>'],
            ['label'=>'Rate','render'=>fn($r)=>money($r['rate_cents'])],
            ['label'=>'Unit','render'=>fn($r)=>e($r['unit'])],
            ['label'=>'Tax','render'=>fn($r)=>e($r['tax_rate']).'%'],
        ], $rows);
        view('page', ['title'=>'Items','body'=>$body]);
    }
}
