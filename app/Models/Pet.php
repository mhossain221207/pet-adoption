<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pet extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'species',
        'breed',
        'age',
        'description',
        'image_path',
        'is_featured',
        'status',
        'user_id' // Added this to allow associating the pet with a user/moderator
    ];

    /**
     * Get the user that owns the pet post.
     * This relationship is required for Pet::with('user') to work.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
