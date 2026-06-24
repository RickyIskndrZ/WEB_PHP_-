<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    protected $fillable = ['first_name', 'last_name', 'email', 'phone', 'id_type', 'id_number', 'nationality', 'address', 'vip_status', 'notes'];

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}
