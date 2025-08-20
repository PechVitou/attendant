<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GroupModel extends Model
{
    use HasFactory;
    protected $table = 'group_name';  // Table name
    public $timestamps = false;
    protected $fillable = [
        'group_name',
    ];


    public function profiles()
    {
        return $this->hasMany(UserProfile::class, 'group_id');
    }
}