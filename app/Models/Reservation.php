<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = ['guest_id', 'room_type_id', 'room_id', 'check_in_date', 'check_out_date', 'num_guests', 'status', 'special_requests', 'total_amount'];

    public function guest()
    {
        return $this->belongsTo(Guest::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function roomType()
    {
        return $this->belongsTo(RoomType::class);
    }

    public function checkIn()
    {
        return $this->hasOne(CheckIn::class);
    }
}
