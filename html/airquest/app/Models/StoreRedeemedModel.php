<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoreRedeemedModel extends Model
{
    use HasFactory;
    protected $table = 'aq_store_redeemed';
    protected $primaryKey = 'sr_id';
    public $timestamps = false;
    protected $fillable = [
        'sr_timestamp',
        'sr_points_redeemed',
        'u_id_store',
        'u_id_manager',

    ];
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id'); // Assuming the foreign key in the store_redeem_models table is user_id
    }
}
