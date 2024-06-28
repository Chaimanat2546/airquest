<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LocationDataModel extends Model
{
    use HasFactory;
    protected $table = 'aq_location_data';
    protected $primaryKey = 'ld_id';
    protected $fillable = [
        'ld_timestamp',
        'ld_image_path',
        'ld_aqi_value',
        'ld_image_title',
        'u_id',
        'cl_id',
    ];
}
