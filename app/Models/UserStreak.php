<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserStreak extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'habit_id',
        'current_streak',
        'longest_streak',
        'last_completed_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'current_streak' => 'integer',
        'longest_streak' => 'integer',
        'last_completed_at' => 'date',
    ];

    /**
     * Get the user that owns the streak.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the habit associated with the streak.
     */
    public function habit()
    {
        return $this->belongsTo(Habit::class);
    }
}
