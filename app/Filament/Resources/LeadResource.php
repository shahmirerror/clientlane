<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LeadResource\Pages\CreateLead;
use App\Filament\Resources\LeadResource\Pages\EditLead;
use App\Filament\Resources\LeadResource\Pages\ListLeads;
use App\Models\Lead;
use App\Services\LeadConversionService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LeadResource extends Resource
{
    use Concerns\HasResourcePermissions;

    protected static ?string $model = Lead::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-users';

    protected static string|\UnitEnum|null $navigationGroup = 'Sales & CRM';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')
                ->label('Lead Name')
                ->required(),
            TextInput::make('email')
                ->label('Email')
                ->email()
                ->required(),
            TextInput::make('phone')
                ->label('Phone Number')
                ->nullable(),
            Select::make('status')
                ->label('Status')
                ->options([
                    'new' => 'New',
                    'contacted' => 'Contacted',
                    'qualified' => 'Qualified',
                    'lost' => 'Lost',
                ])
                ->required()
                ->default('new'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Lead Name'),
                TextColumn::make('email')->label('Email'),
                TextColumn::make('phone')->label('Phone Number'),
                TextColumn::make('status')->label('Status'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('convert')
                    ->icon('heroicon-o-arrow-path-rounded-square')
                    ->visible(fn (Lead $record): bool => ! $record->converted_at)
                    ->schema([
                        TextInput::make('company_name')->maxLength(255),
                        TextInput::make('deal_title')->maxLength(255),
                        TextInput::make('deal_amount')->numeric()->minValue(0),
                    ])
                    ->action(function (Lead $record, array $data): void {
                        app(LeadConversionService::class)->convert(
                            $record,
                            $data['company_name'] ?? null,
                            filled($data['deal_title'] ?? null) ? [
                                'title' => $data['deal_title'],
                                'amount' => $data['deal_amount'] ?? 0,
                            ] : null,
                        );
                    })
                    ->successNotificationTitle('Lead converted'),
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
            'index' => ListLeads::route('/'),
            'create' => CreateLead::route('/create'),
            'edit' => EditLead::route('/{record}/edit'),
        ];
    }
}
