<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $table = 'aq_users';
    protected $primaryKey = 'u_id';
    protected $fillable = [
        'u_name',
        'u_facebook_id',
        'u_google_id',
        'u_email',
        'u_username',
        'u_password',
        'u_points',
        'u_status',
        'u_role_id',
        'rg_id',
        'u_avatar',

    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function region()
    {
        return $this->belongsTo(RegionsModel::class, 'rg_id', 'rg_id');
    }
}
