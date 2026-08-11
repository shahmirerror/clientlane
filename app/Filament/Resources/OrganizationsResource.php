<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrganizationsResource\Pages\CreateOrganization;
use App\Filament\Resources\OrganizationsResource\Pages\EditOrganization;
use App\Filament\Resources\OrganizationsResource\Pages\ListOrganizations;
use App\Models\Organization;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class OrganizationsResource extends Resource
{
    use Concerns\HasResourcePermissions;

    protected static ?string $model = Organization::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-building-office-2';

    protected static ?string $navigationLabel = 'Organizations';

    protected static string|\UnitEnum|null $navigationGroup = 'Organization';
    // protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Organization Name')
                ->required(),
            Textarea::make('description')
                ->label('Description')
                ->nullable(),
            TextInput::make('industry')
                ->label('Industry')
                ->nullable(),
            TextInput::make('address')
                ->label('Address')
                ->nullable(),
            TextInput::make('phone')
                ->label('Phone')
                ->nullable(),
            TextInput::make('email')
                ->label('Email')
                ->email()
                ->nullable(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Organization Name'),
                TextColumn::make('industry')->label('Industry'),
                TextColumn::make('phone')->label('Phone'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOrganizations::route('/'),
            'create' => CreateOrganization::route('/create'),
            'edit' => EditOrganization::route('/{record}/edit'),
        ];
    }
}
