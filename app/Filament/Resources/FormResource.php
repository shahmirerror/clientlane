<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FormResource\Pages\CreateForm;
use App\Filament\Resources\FormResource\Pages\EditForm;
use App\Filament\Resources\FormResource\Pages\ListForms;
use App\Models\Form;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Builder;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FormResource extends Resource
{
    use Concerns\HasResourcePermissions;

    protected static ?string $model = Form::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-c-table-cells';

    protected static string|\UnitEnum|null $navigationGroup = 'Engagement';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->unique(Form::class, 'name', ignoreRecord: true),

                Builder::make('fields')
                    ->blocks([
                        Block::make('text')
                            ->schema([
                                ...self::commonFieldComponents(),
                                TextInput::make('maxLength')->numeric(),
                                TextInput::make('placeholder'),
                            ]),

                        Block::make('number')
                            ->schema([
                                ...self::commonFieldComponents(),
                                TextInput::make('minValue')->numeric(),
                                TextInput::make('maxValue')->numeric(),
                            ]),

                        Block::make('select')
                            ->schema([
                                ...self::commonFieldComponents(),
                                KeyValue::make('options')->required(),
                                Toggle::make('multiple'),
                            ]),

                        Block::make('checkbox')
                            ->schema([
                                ...self::commonFieldComponents(),
                            ]),

                        Block::make('radio')
                            ->schema([
                                ...self::commonFieldComponents(),
                                KeyValue::make('options')->required(),
                            ]),

                        Block::make('textarea')
                            ->schema([
                                ...self::commonFieldComponents(),
                                TextInput::make('rows')->numeric(),
                            ]),

                        Block::make('datetime')
                            ->schema([
                                ...self::commonFieldComponents(),
                                Toggle::make('enableTime'),
                            ]),

                        Block::make('file')
                            ->schema([
                                ...self::commonFieldComponents(),
                                TextInput::make('maxSize')->numeric(),
                                TagsInput::make('acceptedFileTypes'),
                            ]),

                        Block::make('richtext')
                            ->schema([
                                ...self::commonFieldComponents(),
                                Toggle::make('enableToolbar'),
                            ]),

                        Block::make('markdown')
                            ->schema([
                                ...self::commonFieldComponents(),
                            ]),
                    ])
                    ->reorderable()
                    ->collapsible()
                    ->required(),
            ]);
    }

    private static function commonFieldComponents(): array
    {
        return [
            TextInput::make('label')->required()->maxLength(255),
            TextInput::make('name')
                ->helperText('Optional stable key used in exports and integrations.')
                ->alphaDash()
                ->maxLength(64),
            Toggle::make('required'),
        ];
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name'),
                TextColumn::make('created_at')->dateTime(),
                TextColumn::make('submissions_count')->counts('submissions')->label('Responses'),
            ])
            ->filters([])
            ->recordActions([
                Action::make('open')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn (Form $record): string => route('forms.show', $record))
                    ->openUrlInNewTab(),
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
            'index' => ListForms::route('/'),
            'create' => CreateForm::route('/create'),
            'edit' => EditForm::route('/{record}/edit'),
        ];
    }
}
