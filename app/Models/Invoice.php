<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = ['guest_id', 'reservation_id', 'invoice_number', 'status', 'subtotal', 'tax', 'discount', 'total', 'notes'];

    public function guest()
    {
        return $this->belongsTo(Guest::class);
    }

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }

    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
    
    public function recalculate()
    {
        $this->total = max(0, $this->subtotal + $this->tax - $this->discount);
        $this->save();
    }
}
