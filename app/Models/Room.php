<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = ['name', 'room_type_id', 'image'];

    public function room_type()
    {
        return $this->belongsTo(RoomType::class);
    }
}
