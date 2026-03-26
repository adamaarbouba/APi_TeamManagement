<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = ['workspace_id', 'name', 'description', 'admin_id'];

    public function workspace()
    {
        return $this->belongsTo(Workspace::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function recurringTasks()
    {
        return $this->hasMany(RecurringTask::class);
    }
}
