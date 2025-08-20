<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubjectModel extends Model
{
    protected $table = 'subjects';  // Table name
    public $timestamps = false;
    protected $fillable = [
        'subject_name',
    ];
}