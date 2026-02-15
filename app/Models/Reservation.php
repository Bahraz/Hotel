<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Reservation extends Model
{
    protected $table = 'reservations';
    protected $primaryKey = 'reservation_id';
    protected $guarded = ['reservation_id'];

    public function rooms(): BelongsToMany
    {
        return $this->belongsToMany(
            Room::class,
            'reservation_room',
            'reservation_id',
            'room_id'
        )->withTimestamps();
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }


}
