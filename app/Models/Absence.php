<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Absence extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'date',
        'check_in_time',
        'status',
        'notes',
        'device_info',
    ];

    protected $casts = [
        'date' => 'date',
        'check_in_time' => 'datetime:H:i:s',
        'device_info' => 'array',
    ];

    /**
     * Boot the model
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($absence) {
            if (empty($absence->date)) {
                $absence->date = now()->toDateString();
            }
            
            if (empty($absence->check_in_time)) {
                $absence->check_in_time = now()->toTimeString();
            }

            // Auto determine status based on check in time
            if (empty($absence->status)) {
                $checkInTime = Carbon::parse($absence->check_in_time);
                $lateTime = Carbon::parse('07:15:00');
                
                $absence->status = $checkInTime->gt($lateTime) ? 'Terlambat' : 'Hadir';
            }
        });
    }

    /**
     * Get the student that owns the absence
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Scope for today's absences
     */
    public function scopeToday($query)
    {
        return $query->whereDate('date', today());
    }

    /**
     * Scope for a specific date
     */
    public function scopeForDate($query, $date)
    {
        return $query->whereDate('date', $date);
    }

    /**
     * Scope for a specific class
     */
    public function scopeForClass($query, $classId)
    {
        return $query->whereHas('student', function ($q) use ($classId) {
            $q->where('class_id', $classId);
        });
    }

    /**
     * Scope for late students
     */
    public function scopeLate($query)
    {
        return $query->where('status', 'Terlambat');
    }

    /**
     * Scope for present students
     */
    public function scopePresent($query)
    {
        return $query->where('status', 'Hadir');
    }

    /**
     * Get formatted check in time
     */
    public function getFormattedCheckInTimeAttribute()
    {
        return Carbon::parse($this->check_in_time)->format('H:i');
    }

    /**
     * Check if student is late
     */
    public function isLate()
    {
        return $this->status === 'Terlambat';
    }
}
