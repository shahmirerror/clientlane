<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MilestoneResource\Pages\CreateMilestone;
use App\Filament\Resources\MilestoneResource\Pages\EditMilestone;
use App\Filament\Resources\MilestoneResource\Pages\ListMilestones;
use App\Models\Milestone;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MilestoneResource extends Resource
{
    use Concerns\HasResourcePermissions;

    protected static ?string $model = Milestone::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-flag';

    protected static ?string $navigationLabel = 'Milestones';

    protected static string|\UnitEnum|null $navigationGroup = 'Activities';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('project_id')->relationship('project', 'name')->searchable()->preload(),
            TextInput::make('title')->required()->maxLength(255),
            DatePicker::make('due_date'),
            Toggle::make('completed')->default(false),
            Textarea::make('description')->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->searchable()->sortable(),
                TextColumn::make('project.name')->label('Project')->searchable(),
                TextColumn::make('due_date')->date()->sortable(),
                IconColumn::make('completed')->boolean(),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([
                BulkActionGroup::make([DeleteBulkAction::make()]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMilestones::route('/'),
            'create' => CreateMilestone::route('/create'),
            'edit' => EditMilestone::route('/{record}/edit'),
        ];
    }
}
