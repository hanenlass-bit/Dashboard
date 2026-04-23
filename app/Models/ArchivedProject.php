<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArchivedProject extends Model
{
    protected $table = 'archived_projects';

    protected $guarded = [];

    protected $casts = [
        'analytics' => 'array',
        'domain_management_access' => 'boolean',
        'hosting_management_access' => 'boolean',
        'ftp_access' => 'boolean',
        'ssh_access' => 'boolean',
        'staging' => 'boolean',
    ];

    public function developer(): BelongsTo
    {
        return $this->belongsTo(Developer::class);
    }

    public function projectManager(): BelongsTo
    {
        return $this->belongsTo(ProjectManager::class);
    }
}