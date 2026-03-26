<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecurringTask extends Model
{
    protected $fillable = ['project_id', 'title', 'description', 'priority', 'assigned_to', 'frequency', 'next_occurrence'];

    protected $casts = [
        'next_occurrence' => 'datetime',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
