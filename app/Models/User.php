<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'address'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Subject yang diampu oleh teacher (one-to-one)
     */
    public function subject()
    {
        return $this->hasOne(Subjects::class, 'teacher_id');
    }

    /**
     * Exams yang dibuat oleh teacher
     */
    public function exams()
    {
        return $this->hasMany(Exams::class, 'teacher_id');
    }

    /**
     * Scope untuk teacher
     */
    public function scopeTeachers($query)
    {
        return $query->where('role', 'teacher');
    }

    /**
     * Scope untuk students
     */
    public function scopeStudents($query)
    {
        return $query->where('role', 'student');
    }

    /**
     * Cek apakah user adalah teacher
     */
    public function isTeacher()
    {
        return $this->role === 'teacher';
    }

    /**
     * Cek apakah user adalah student
     */
    public function isStudent()
    {
        return $this->role === 'student';
    }
}
