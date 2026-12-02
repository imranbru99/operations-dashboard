<?php

namespace App\Filament\Desk;

use App\Filament\Desk\OpsPulseResource\Pages;
use App\Models\OpsPulse;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class OpsPulseResource extends Resource
{
    protected static ?string $model = OpsPulse::class;

    protected static ?string $navigationIcon = 'heroicon-o-presentation-chart-line';

    protected static ?string $navigationLabel = 'Ops';

    protected static ?string $modelLabel = 'Operations Dashboard';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\DatePicker::make('for_date')->label('Date'),
                Forms\Components\TextInput::make('open_orders')->label('Open')->numeric(),
                Forms\Components\TextInput::make('late')->label('Late')->numeric(),
                Forms\Components\TextInput::make('blocker')->label('Blocker')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('for_date')->label('Date')->date()->sortable(),
                Tables\Columns\TextColumn::make('open_orders')->label('Open')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('late')->label('Late')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('blocker')->label('Blocker')->searchable()->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
