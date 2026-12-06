<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminGalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::latest()->paginate(10);

        return view('admin.galleries.index', compact('galleries'));
    }

    public function create()
    {
        return view('admin.galleries.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $validated['image'] = $request->file('image')
            ->store('galleries', 'public');

        $gallery = Gallery::create($validated);

        // Catat aktivitas
        Activity::create([
            'admin_name' => session('admin_name'),
            'action' => 'create',
            'description' => 'Menambahkan foto galeri "' . $gallery->title . '"',
        ]);

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function show(Gallery $gallery)
    {
        return view('admin.galleries.show', compact('gallery'));
    }

    public function edit(Gallery $gallery)
    {
        return view('admin.galleries.edit', compact('gallery'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($gallery->image) {
                Storage::disk('public')->delete($gallery->image);
            }

            $validated['image'] = $request->file('image')
                ->store('galleries', 'public');
        }

        $gallery->update($validated);

        // Catat aktivitas
        Activity::create([
            'admin_name' => session('admin_name'),
            'action' => 'update',
            'description' => 'Memperbarui foto galeri "' . $gallery->title . '"',
        ]);

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery)
    {
        // Simpan judul sebelum data dihapus
        $galleryTitle = $gallery->title;

        if ($gallery->image) {
            Storage::disk('public')->delete($gallery->image);
        }

        $gallery->delete();

        // Catat aktivitas
        Activity::create([
            'admin_name' => session('admin_name'),
            'action' => 'delete',
            'description' => 'Menghapus foto galeri "' . $galleryTitle . '"',
        ]);

        return redirect()
            ->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil dihapus.');
    }
}