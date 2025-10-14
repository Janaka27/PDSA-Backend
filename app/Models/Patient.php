<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'phone',
        'gender',
        'age',
        'address',
    ];

    public function appointments(): \Illuminate\Database\Eloquent\Relations\HasMany{
        return $this->hasMany(Appointment::class);
    }

}
