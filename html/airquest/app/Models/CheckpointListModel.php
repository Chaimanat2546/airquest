<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CheckpointListModel extends Model
{
    use HasFactory;
    protected $table = 'aq_checkpoint_list';
    protected $primaryKey = 'cl_id';
    protected $fillable = [
        'cl_name',
        'cl_lat',
        'cl_long',
        'cl_template_image',
        'rg_id',
    ];
}
