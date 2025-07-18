<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'nisn',
        'student_id',
        'name',
        'gender',
        'birth_date',
        'phone',
        'address',
        'parent_name',
        'parent_phone',
        'class_id',
        'barcode',
        'photo',
        'is_active',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($student) {
            if (empty($student->barcode)) {
                $student->barcode = $student->generateUniqueBarcode();
            }
        });
    }

    /**
     * Generate unique barcode based on NISN
     */
    public function generateUniqueBarcode()
    {
        do {
            $barcode = 'STD' . strtoupper(Str::random(8)) . $this->nisn;
        } while (static::where('barcode', $barcode)->exists());

        return $barcode;
    }

    /**
     * Get the class that owns the student
     */
    public function class()
    {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }

    /**
     * Get the student's absences
     */
    public function absences()
    {
        return $this->hasMany(Absence::class);
    }

    /**
     * Get today's absence
     */
    public function todayAbsence()
    {
        return $this->hasOne(Absence::class)->whereDate('date', today());
    }

    /**
     * Check if student has attended today
     */
    public function hasAttendedToday()
    {
        return $this->absences()->whereDate('date', today())->exists();
    }

    /**
     * Scope for active students
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get full name with student ID
     */
    public function getFullNameAttribute()
    {
        return "{$this->name} ({$this->student_id})";
    }
}
