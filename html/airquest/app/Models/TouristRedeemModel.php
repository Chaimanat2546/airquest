<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
class TouristRedeemModel extends Model
{
    use HasFactory;

    // Define the table associated with the model
    protected $table = 'aq_tourist_redeemed';

    // Specify the fields that can be mass assigned
    protected $fillable = [
        'tr_id',
        'tr_timestamp',
        'tr_points_redeemed',
        'u_id_tourist',
        'u_id_store',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'u_id_tourist', 'u_id');
    }

}
