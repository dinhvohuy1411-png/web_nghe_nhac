<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Playlist;
use Illuminate\Http\Request;

class PlaylistController extends Controller
{
    // Hiển thị danh sách playlist của user
    public function index()
    {
        $playlists = Playlist::where('user_id', auth()->id())->get();
        return view('playlists.index', compact('playlists'));
    }

    // Form tạo playlist
    public function create()
    {
        return view('playlists.create');
    }

    // Lưu playlist
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Playlist::create([
            'name' => $request->name,
            'description' => $request->description,
            'user_id' => auth()->id()
        ]);

        return redirect()->route('playlists.index')->with('success', 'Tạo playlist thành công!');
    }

    // Form sửa playlist
    public function edit($id)
    {
        $playlist = Playlist::where('user_id', auth()->id())->findOrFail($id);
        return view('playlists.edit', compact('playlist'));
    }

    // Update playlist
    public function update(Request $request, $id)
    {
        $playlist = Playlist::where('user_id', auth()->id())->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $playlist->update($request->only('name', 'description'));

        return redirect()->route('playlists.index')->with('success', 'Cập nhật playlist thành công!');
    }

    // Xóa playlist
    public function destroy($id)
    {
        $playlist = Playlist::where('user_id', auth()->id())->findOrFail($id);
        $playlist->delete();

        return redirect()->route('playlists.index')->with('success', 'Xóa playlist thành công!');
    }
}
