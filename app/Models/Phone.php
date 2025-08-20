<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Phone extends Model
{
    use HasFactory;
    protected $primaryKey = null;   // no primary key column
    public $incrementing = false;   // no auto-increment
    
    protected $fillable = [
        'user_id',
        'phone_number',
    ];
    public $timestamps = false;
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}