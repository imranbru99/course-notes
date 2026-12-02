<?php

namespace App\Filament\Desk;

use App\Filament\Desk\CourseNoteResource\Pages;
use App\Models\CourseNote;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CourseNoteResource extends Resource
{
    protected static ?string $model = CourseNote::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $navigationLabel = 'Course';

    protected static ?string $modelLabel = 'Course Notes';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('course')->label('Course')->required()->maxLength(180),
                Forms\Components\TextInput::make('lesson_no')->label('Lesson')->numeric(),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
                Forms\Components\TextInput::make('assignment')->label('Assignment')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('course')->label('Course')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('lesson_no')->label('Lesson')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('assignment')->label('Assignment')->searchable()->sortable(),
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
