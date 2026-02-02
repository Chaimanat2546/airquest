<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RegionsModel extends Model
{
    use HasFactory;
    protected $table = 'aq_regions';
    protected $primaryKey = 'rg_id';
    protected $fillable = [
        'rg_id',
        'rg_name',

    ];
}