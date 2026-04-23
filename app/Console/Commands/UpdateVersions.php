<?php

namespace App\Console\Commands;

use App\Models\Project;
use App\Services\WordpressVersionService;
use App\Services\Typo3VersionService;
use Illuminate\Console\Command;

class UpdateVersions extends Command
{
    protected $signature = 'cms:update-versions';
    protected $description = 'Aktualisiert die CMS-Version aller WordPress- und TYPO3-Projekte';

    public function handle(): int
    {
        $wordpressService = app(WordpressVersionService::class);
        $typo3Service = app(Typo3VersionService::class);

        $projects = Project::whereIn('cms', ['wordpress', 'typo3'])->get();

        foreach ($projects as $project) {
            try {
                if ($project->cms === 'wordpress') {
                    $version = $wordpressService->fetch($project->domain);
                } elseif ($project->cms === 'typo3') {
                    $version = $typo3Service->fetch($project->domain);
                } else {
                    throw new \Exception('Unbekanntes CMS: ' . $project->cms);
                }

                $project->update([
                    'cms_version' => $version,
                ]);

                $this->info("OK: {$project->cms} | {$project->domain} -> {$version}");
            } catch (\Throwable $e) {
                $this->error("Fehler bei {$project->cms} | {$project->domain}: {$e->getMessage()}");
            }
        }

        return self::SUCCESS;
    }
}