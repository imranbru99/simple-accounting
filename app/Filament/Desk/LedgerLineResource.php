<?php

namespace App\Filament\Desk;

use App\Filament\Desk\LedgerLineResource\Pages;
use App\Models\LedgerLine;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class LedgerLineResource extends Resource
{
    protected static ?string $model = LedgerLine::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationLabel = 'Ledger';

    protected static ?string $modelLabel = 'Simple Accounting';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\Select::make('side')->label('Side')->options(['debit' => 'Debit', 'credit' => 'Credit'])->required(),
                Forms\Components\TextInput::make('account')->label('Account')->required()->maxLength(180),
                Forms\Components\TextInput::make('amount')->label('Amount')->numeric(),
                Forms\Components\DatePicker::make('on_date')->label('Date'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('side')->label('Side')->badge()->searchable(),
                Tables\Columns\TextColumn::make('account')->label('Account')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('amount')->label('Amount')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('on_date')->label('Date')->date()->sortable(),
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
