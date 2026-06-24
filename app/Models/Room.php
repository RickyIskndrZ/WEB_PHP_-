<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = ['number', 'floor', 'room_type_id', 'status', 'amenities', 'notes'];

    public function roomType()
    {
        return $this->belongsTo(RoomType::class);
    }

    public function activeCheckin()
    {
        return $this->hasOne(CheckIn::class)->latestOfMany();
    }
}
