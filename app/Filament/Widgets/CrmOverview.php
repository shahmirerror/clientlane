<?php

namespace App\Filament\Widgets;

use App\Enums\TaskStatus;
use App\Models\Contact;
use App\Models\Deal;
use App\Models\Lead;
use App\Models\Task;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CrmOverview extends StatsOverviewWidget
{
    protected ?string $pollingInterval = '60s';

    protected function getStats(): array
    {
        return [
            Stat::make('Contacts', Contact::query()->count())
                ->icon('heroicon-o-users'),
            Stat::make('Open leads', Lead::query()->whereNull('converted_at')->count())
                ->icon('heroicon-o-user-plus'),
            Stat::make('Active pipeline', Deal::query()->whereNotIn('stage', ['closed_won', 'closed_lost'])->sum('amount'))
                ->money('USD')
                ->icon('heroicon-o-banknotes'),
            Stat::make('Pending tasks', Task::query()->where('status', TaskStatus::Pending)->count())
                ->icon('heroicon-o-check-circle'),
        ];
    }
}
