<?php 

namespace App\Filament\Widgets;

use App\Models\Project;
use App\Models\ArchivedProject; 
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ProjectStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Projects', Project::count()),
            Stat::make('Archived Projects', ArchivedProject::count()), 
        ];
    }
}