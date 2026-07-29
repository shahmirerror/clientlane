<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MilestoneResource\Pages\CreateMilestone;
use App\Filament\Resources\MilestoneResource\Pages\EditMilestone;
use App\Filament\Resources\MilestoneResource\Pages\ListMilestones;
use App\Models\Milestone;
use Filament\Resources\Resource;

class MilestoneResource extends Resource
{
    protected static ?string $model = Milestone::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-flag';

    protected static ?string $navigationLabel = 'Milestones';

    protected static string|\UnitEnum|null $navigationGroup = 'Activities';

    public static function getPages(): array
    {
        return [
            'index' => ListMilestones::route('/'),
            'create' => CreateMilestone::route('/create'),
            'edit' => EditMilestone::route('/{record}/edit'),
        ];
    }
}
