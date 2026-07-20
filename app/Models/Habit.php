<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Habit extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'color',
        'icon',
        'frequency',
        'target_count',
        'reminder_time',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'target_count' => 'integer',
        'reminder_time' => 'datetime:H:i',
    ];

    /**
     * Get the user that owns the habit.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the completions for the habit.
     */
    public function completions()
    {
        return $this->hasMany(HabitCompletion::class);
    }

    /**
     * Get the streak record for the habit.
     */
    public function streak()
    {
        return $this->hasOne(UserStreak::class);
    }

    /**
     * Scope a query to only include active habits.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope a query to only include archived habits.
     */
    public function scopeArchived($query)
    {
        return $query->where('status', 'archived');
    }

    /**
     * Scope a query to only include daily habits.
     */
    public function scopeDaily($query)
    {
        return $query->where('frequency', 'daily');
    }

    /**
     * Scope a query to only include weekly habits.
     */
    public function scopeWeekly($query)
    {
        return $query->where('frequency', 'weekly');
    }
}
