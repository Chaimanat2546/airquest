<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TouristCheckpointModel extends Model
{
    use HasFactory;
    protected $table = 'aq_tourist_checkpoints';
    protected $primaryKey = 'tc_id';
    protected $fillable = [
        'u_id',
        'cl_id',

    ];
}
