<?php

namespace App\Filament\Desk;

use App\Filament\Desk\JyotishNoteResource\Pages;
use App\Models\JyotishNote;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class JyotishNoteResource extends Resource
{
    protected static ?string $model = JyotishNote::class;

    protected static ?string $navigationIcon = 'heroicon-o-sun';

    protected static ?string $navigationLabel = 'Notes';

    protected static ?string $modelLabel = 'Astrology Hindu Simple';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('client_name')->label('Name')->required()->maxLength(180),
                Forms\Components\TextInput::make('birth_label')->label('Birth detail')->required()->maxLength(180),
                Forms\Components\DatePicker::make('asked_on')->label('Asked'),
                Forms\Components\TextInput::make('question')->label('Question')->required()->maxLength(180),
                Forms\Components\TextInput::make('rashi')->label('Rashi noted')->required()->maxLength(180),
                Forms\Components\Toggle::make('follow_up')->label('Follow up'),
                Forms\Components\Textarea::make('remark')->label('Remark')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('client_name')->label('Name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('birth_label')->label('Birth detail')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('asked_on')->label('Asked')->date()->sortable(),
                Tables\Columns\TextColumn::make('question')->label('Question')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('rashi')->label('Rashi noted')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('follow_up')->label('Follow up')->boolean(),
                Tables\Columns\TextColumn::make('remark')->label('Remark')->limit(40)->toggleable(),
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
