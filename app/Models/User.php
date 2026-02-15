<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'first_name',
        'surname',
        'email',
        'password',
        'type_id',
    ];

    protected $primaryKey = 'user_id';

    public function userType()
    {
        return $this->belongsTo(UserType::class, 'type_id', 'type_id');
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'user_id', 'user_id');
    }

    public function isUser()
    {
        return $this->type_id === 3;
    }

    public function isEmployee()
    {
        return $this->type_id === 2;
    }

    public function isAdmin()
    {
        return $this->type_id === 1;
    }
}
