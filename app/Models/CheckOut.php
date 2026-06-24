<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CheckOut extends Model
{
    protected $fillable = ['checkin_id', 'checked_out_by_id', 'check_out_time', 'notes'];

    public function checkIn()
    {
        return $this->belongsTo(CheckIn::class, 'checkin_id');
    }
}
