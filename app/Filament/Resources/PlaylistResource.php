<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PlaylistResource\Pages;
use App\Filament\Resources\PlaylistResource\RelationManagers;
use App\Models\Playlist;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Select;
Select::make('songs')
    ->multiple()
    ->relationship('songs', 'title')  
    ->preload()
    ->searchable();
class PlaylistResource extends Resource
{
    
    protected static ?string $model = Playlist::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form->schema([
        Forms\Components\TextInput::make('name')->required(),
        Forms\Components\Toggle::make('is_public')->label('Công khai'),
        Forms\Components\TagsInput::make('tags'),
        
        Forms\Components\Select::make('songs')
            ->label('Bài hát')
            ->multiple()
            ->relationship('songs', 'title')
            ->searchable()
            ->preload()
        ]);
        Forms\Components\TagsInput::make('tags')
            ->label('Tags')
            ->separator(',')
            ->suggestions(['lofi', 'remix', 'chill', 'anime', 'pop', 'rock']);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
            Tables\Columns\TextColumn::make('name')->searchable(),
            Tables\Columns\TextColumn::make('user.name')->badge(),
            Tables\Columns\BooleanColumn::make('is_public'),
            Tables\Columns\TextColumn::make('songs_count')->counts('songs'),
            Tables\Columns\TextColumn::make('tags')->label('Tags')
    ->badge()
    ->separator(', '),
        ])
            ->filters([
                //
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

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPlaylists::route('/'),
            'create' => Pages\CreatePlaylist::route('/create'),
            'edit' => Pages\EditPlaylist::route('/{record}/edit'),
        ];
    }
}
