<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FormResource\Pages\CreateForm;
use App\Filament\Resources\FormResource\Pages\EditForm;
use App\Filament\Resources\FormResource\Pages\ListForms;
use App\Models\Form;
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
    protected static ?string $model = Form::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-c-table-cells';

    protected static string|\UnitEnum|null $navigationGroup = 'Engagement';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->unique(Form::class, 'name'),

                Builder::make('fields')
                    ->blocks([
                        Block::make('text')
                            ->schema([
                                TextInput::make('label')->required(),
                                TextInput::make('maxLength')->numeric(),
                                TextInput::make('placeholder'),
                            ]),

                        Block::make('number')
                            ->schema([
                                TextInput::make('label')->required(),
                                TextInput::make('minValue')->numeric(),
                                TextInput::make('maxValue')->numeric(),
                            ]),

                        Block::make('select')
                            ->schema([
                                TextInput::make('label')->required(),
                                KeyValue::make('options')->required(),
                                Toggle::make('multiple'),
                            ]),

                        Block::make('checkbox')
                            ->schema([
                                TextInput::make('label')->required(),
                            ]),

                        Block::make('radio')
                            ->schema([
                                TextInput::make('label')->required(),
                                KeyValue::make('options')->required(),
                            ]),

                        Block::make('textarea')
                            ->schema([
                                TextInput::make('label')->required(),
                                TextInput::make('rows')->numeric(),
                            ]),

                        Block::make('datetime')
                            ->schema([
                                TextInput::make('label')->required(),
                                Toggle::make('enableTime'),
                            ]),

                        Block::make('file')
                            ->schema([
                                TextInput::make('label')->required(),
                                TextInput::make('maxSize')->numeric(),
                                TagsInput::make('acceptedFileTypes'),
                            ]),

                        Block::make('richtext')
                            ->schema([
                                TextInput::make('label')->required(),
                                Toggle::make('enableToolbar'),
                            ]),

                        Block::make('markdown')
                            ->schema([
                                TextInput::make('label')->required(),
                            ]),
                    ])
                    ->reorderable()
                    ->collapsible()
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name'),
                TextColumn::make('created_at')->dateTime(),
            ])
            ->filters([])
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
            'index' => ListForms::route('/'),
            'create' => CreateForm::route('/create'),
            'edit' => EditForm::route('/{record}/edit'),
        ];
    }
}
