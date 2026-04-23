<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Developer;
use App\Models\ProjectManager;

class Project extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'customer',
        'domain',
        'cms',
        'cms_version',
        'hosting',
        'developer_id',
        'project_manager_id',

        'hosting_provider',
        'hosting_access',
        'domain_management_access',
        'hosting_management_access',

        'ftp_access',
        'ssh_access',
        'staging',
        'analytics',

        'notes',

        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'domain_management_access' => 'boolean',
        'hosting_management_access' => 'boolean',

        'ftp_access' => 'boolean',
        'ssh_access' => 'boolean',
        'analytics' => 'array',

        'created_at' => 'date',
        'updated_at' => 'date',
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