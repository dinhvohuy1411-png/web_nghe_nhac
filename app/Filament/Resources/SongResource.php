<?php

namespace App\Filament\Resources;
use Illuminate\Support\Str;
use App\Filament\Resources\SongResource\Pages;
use App\Filament\Resources\SongResource\RelationManagers;
use App\Models\Song;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SongResource extends Resource
{
    protected static ?string $model = Song::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
        ->schema([
            Forms\Components\Section::make('Thông tin bài hát')
                ->schema([
                    Forms\Components\TextInput::make('title')
                        ->required()
                        ->maxLength(255)
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn ($state, $set) => $set('slug', Str::slug($state))),

                    Forms\Components\TextInput::make('slug')
                        ->required()
                        ->unique(Song::class, 'slug', ignoreRecord: true),

                    Forms\Components\Select::make('artist_id')
                        ->relationship('artist', 'name')
                        ->searchable()
                        ->preload()
                        ->required(),

                    Forms\Components\Select::make('album_id')
                        ->relationship('album', 'title')
                        ->searchable()
                        ->nullable(),

                    Forms\Components\TextInput::make('genre')
                        ->maxLength(100),

                    Forms\Components\FileUpload::make('cover_path')
                        ->image()
                        ->directory('covers')
                        ->imageEditor()
                        ->label('Ảnh bìa'),

                    Forms\Components\FileUpload::make('file_path')
                        ->acceptedFileTypes(['audio/mpeg', 'audio/wav'])
                        ->directory('songs')
                        ->label('File nhạc (.mp3, .wav)')
                        ->required(),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
        ->columns([
            Tables\Columns\ImageColumn::make('cover_path')
                ->label('Bìa')
                ->circular(),

            Tables\Columns\TextColumn::make('title')
                ->searchable()
                ->sortable()
                ->limit(30),

            Tables\Columns\TextColumn::make('artist.name')
                ->searchable()
                ->sortable(),

            Tables\Columns\TextColumn::make('album.title')
                ->badge()
                ->color('success'),

            Tables\Columns\TextColumn::make('genre')
                ->badge(),

            Tables\Columns\TextColumn::make('listens')
                ->label('Lượt nghe')
                ->sortable()
                ->icon('heroicon-o-play'),

            Tables\Columns\TextColumn::make('created_at')
                ->dateTime()
                ->sortable()
                ->toggleable(isToggledHiddenByDefault: true),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('genre')->options([
                'Pop' => 'Pop',
                'Rock' => 'Rock',
                'Electronic' => 'Electronic',
            ]),
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
            Tables\Actions\Action::make('play')
                ->icon('heroicon-o-play')
                ->url(fn (Song $record) => asset('storage/' . $record->file_path))
                ->openUrlInNewTab(),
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
            'index' => Pages\ListSongs::route('/'),
            'create' => Pages\CreateSong::route('/create'),
            'edit' => Pages\EditSong::route('/{record}/edit'),
        ];
    }
}
