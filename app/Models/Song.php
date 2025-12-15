<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Song extends Model
{
    protected $fillable = ['title', 'slug', 'artist_id', 'album_id', 'genre', 'file_path', 'cover_path', 'listens'];

    public function artist()
    {
        return $this->belongsTo(Artist::class);
    }

    public function album()
    {
        return $this->belongsTo(Album::class);
    }
    public function playlists()
{
    return $this->belongsToMany(Playlist::class);
}

}