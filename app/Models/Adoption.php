<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Adoption extends Model
{
    // Without this, Adoption::create() will fail silently
    protected $fillable = [
        'user_id',
        'pet_id',
        'status',
        'adoption_reason'
    ];

    public function pet() {
        return $this->belongsTo(Pet::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }
}
