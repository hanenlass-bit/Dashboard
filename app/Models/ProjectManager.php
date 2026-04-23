<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProjectManager extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'name',
        'email',
        'avatar',
    ];

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }
}