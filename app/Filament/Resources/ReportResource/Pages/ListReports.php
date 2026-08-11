<?php

namespace App\Filament\Resources\ReportResource\Pages;

use App\Filament\Resources\ReportResource;
use App\Services\ReportGenerationService;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\DatePicker;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Carbon;

class ListReports extends ListRecords
{
    protected static string $resource = ReportResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('generate')
                ->label('Generate CRM reports')
                ->icon('heroicon-o-chart-bar-square')
                ->schema([
                    DatePicker::make('start')->required()->default(now()->startOfMonth()),
                    DatePicker::make('end')->required()->default(now()->endOfMonth())->afterOrEqual('start'),
                ])
                ->action(fn (array $data) => app(ReportGenerationService::class)->generate(
                    Carbon::parse($data['start']),
                    Carbon::parse($data['end']),
                ))
                ->successNotificationTitle('Reports generated'),
            CreateAction::make(),
        ];
    }
}
