<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Address extends Model
{
    use HasFactory;
    public $timestamps = false;
    protected $fillable = [
        'street',
        'village_id',
        'province_id',
        'commune_id',
    ];

}