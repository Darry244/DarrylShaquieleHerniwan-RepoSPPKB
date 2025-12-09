<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Owner extends Model
{
    use softDeletes;

    protected $fillable = ['name', 'address', 'nik', 'age', 'vehicle_name', 'vehicle_type', 'golongan', 'tax'];

}
