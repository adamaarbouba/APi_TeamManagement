<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskTimer extends Model
{
    protected $fillable = ['task_id', 'user_id', 'started_at', 'ended_at', 'is_running'];

    protected $casts = [
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
    ];

    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getDurationInMinutesAttribute()
    {
        if ($this->ended_at) {
            return $this->started_at->diffInMinutes($this->ended_at);
        }
        return $this->is_running ? $this->started_at->diffInMinutes(now()) : 0;
    }
}
