<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'email', 'phone', 'gender', 'dob', 'address',
        'doctor_id', 'department_id', 'schedule_time', 'status',
        'emergency_contact', 'blood_type', 'height', 'weight',
        'insurance', 'last_visit', 'next_appointment',
        'medical_history', 'allergies', 'medications',
    ];

    protected $casts = [
        'medical_history' => 'array',
        'allergies' => 'array',
        'medications' => 'array',
        'schedule_time' => 'datetime',
        'dob' => 'date',
        'last_visit' => 'date',
        'next_appointment' => 'date',
    ];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}
