<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Room extends Model
{
    use HasFactory; 
    
    protected $table = 'rooms';
    protected $primaryKey = 'room_id';
    protected $guarded = [];

    public function reservations(): BelongsToMany
    {
        return $this->belongsToMany(
            Reservation::class,
            'reservation_room',
            'room_id',
            'reservation_id'
        )->withTimestamps();
    }
}
