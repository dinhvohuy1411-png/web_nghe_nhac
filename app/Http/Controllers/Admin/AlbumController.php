<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Album;
use Illuminate\Http\Request;

class AlbumController extends Controller
{
    // Hiển thị danh sách album
    public function index()
    {
        $albums = Album::latest()->get();
        return view('albums.index', compact('albums'));
    }

    // Form tạo album
    public function create()
    {
        return view('albums.create');
    }

    // Lưu album mới
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'artist' => 'nullable|string|max:255',
            'cover_image' => 'nullable|image|max:2048',
        ]);

        $data = $request->only('title', 'artist');

        // upload ảnh bìa
        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        Album::create($data);

        return redirect()->route('albums.index')->with('success', 'Tạo album thành công!');
    }

    // Form sửa album
    public function edit($id)
    {
        $album = Album::findOrFail($id);
        return view('albums.edit', compact('album'));
    }

    // Update album
    public function update(Request $request, $id)
    {
        $album = Album::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'artist' => 'nullable|string|max:255',
            'cover_image' => 'nullable|image|max:2048',
        ]);

        $data = $request->only('title', 'artist');

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        $album->update($data);

        return redirect()->route('albums.index')->with('success', 'Cập nhật album thành công!');
    }

    // Xóa album
    public function destroy($id)
    {
        $album = Album::findOrFail($id);
        $album->delete();

        return redirect()->route('albums.index')->with('success', 'Xóa album thành công!');
    }
}
