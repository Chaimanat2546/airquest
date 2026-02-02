<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TouristRedeemedModel extends Model
{
    use HasFactory;
    protected $table = 'aq_tourist_redeemed';
    protected $primaryKey = 'tr_id';
    public $timestamps = false;
    protected $fillable = [
        'tr_timestamp',
        'tr_points_redeemed',
        'u_id_tourist',
        'u_id_store',

    ];
}
