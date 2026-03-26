<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = ['project_id', 'title', 'description', 'status', 'priority', 'assigned_to', 'deadline', 'time_spent'];

    protected $casts = [
        'deadline' => 'datetime',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function timers()
    {
        return $this->hasMany(TaskTimer::class);
    }

    public function getTotalTimeSpentAttribute()
    {
        return $this->timers()
            ->where('is_running', false)
            ->get()
            ->sum(function ($timer) {
                return $timer->started_at->diffInSeconds($timer->ended_at) / 60;
            });
    }
}
