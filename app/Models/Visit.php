<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    protected $guarded = [];

    public function patient() {
        return $this->belongsTo(Patient::class);
    }

    public function physician() {
        return $this->belongsTo(User::class, 'attending_physician_id');
    }
}