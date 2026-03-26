<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Workspace extends Model
{
    protected $fillable = ['user_id', 'name', 'description'];

    public function creator()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function members()
    {
        return $this->belongsToMany(User::class, 'workspace_user')->withPivot('role');
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }
}
