<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $guarded = [];

    public function medicalHistories() {
        return $this->hasMany(MedicalHistory::class);
    }

    public function visits() {
        return $this->hasMany(Visit::class)->latest('visit_date');
    }
}