<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'doctor_id',
        'patient_id',
        'specialization',
        'time',
        'situation',
        'priority',
        'status', // waiting, served, reassigned
    ];

    public static function getPriorityQueue($doctorId = null)
    {
        $query = self::where('status', 'waiting')
            ->orderByDesc('priority')  // High priority first
            ->orderBy('time');         // FIFO for same priority

        if ($doctorId) {
            $query->where('doctor_id', $doctorId);
        }

        return $query->get();
    }
    public function doctor(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }
    public function patient(): \Illuminate\Database\Eloquent\Relations\BelongsTo{
        return $this->belongsTo(Patient::class);
    }
}
