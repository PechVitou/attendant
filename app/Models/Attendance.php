<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    // Table name if not default 'attendances'
    protected $table = 'attendances';

    // Primary key if not 'id'
    protected $primaryKey = 'id';

    // Which fields can be mass assigned
    protected $fillable = [
        'datetime',
        'attendant_status',
        'qr_key',
        'academic_session_id',
        'user_profile_id',
        'class_id',
        'group_name_id',
        'subject_id',
    ];

    // If you want to disable timestamps, set this to false (you have created_at and updated_at)
    public $timestamps = true;

    public function academicSession()
    {
        return $this->belongsTo(SessionModel::class, 'academic_session_id');
    }

    public function groupName()
    {
        return $this->belongsTo(GroupModel::class, 'group_name_id');
    }

    public function class()
    {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }

    public function subject()
    {
        return $this->belongsTo(SubjectModel::class, 'subject_id');
    }

    public function teacher()
    {
        return $this->belongsTo(UserProfile::class, 'user_profile_id');
    }

    // Add a helper to get the related username directly
    public function teacherUsername()
    {
        return $this->teacher ? $this->teacher->user->username : null;
    }

    public function userProfiles()
    {
        return $this->belongsToMany(UserProfile::class, 'attendance_user_profile')
            ->withPivot(['permission', 'status', 'created_at', 'updated_at'])
            ->withTimestamps();
    }
}