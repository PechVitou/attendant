<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SessionModel extends Model
{
    protected $table = 'academic_sessions';  // Table name
    public $timestamps = false;
    protected $fillable = [
        'session_name',
    ];

}