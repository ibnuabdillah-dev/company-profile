<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ArticleController extends Controller
{
    // Menampilkan daftar artikel
    public function index()
    {
        $articles = Article::latest()->paginate(10);

        return view('admin.articles.index', compact('articles'));
    }

    // Menampilkan form tambah artikel
    public function create()
    {
        return view('admin.articles.create');
    }

    // Menyimpan artikel baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', Rule::in(['draft', 'published'])],
        ]);

        $validated['slug'] = $this->generateSlug($validated['title']);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('articles', 'public');
        }

        $validated['published_at'] = $validated['status'] === 'published'
            ? now()
            : null;

        $article = Article::create($validated);

        // Catat aktivitas
        Activity::create([
            'admin_name' => session('admin_name'),
            'action' => 'create',
            'description' => 'Menambahkan artikel "' . $article->title . '"',
        ]);

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Artikel berhasil ditambahkan.');
    }

    // Menampilkan detail artikel
    public function show(Article $article)
    {
        return view('admin.articles.show', compact('article'));
    }

    // Menampilkan form edit artikel
    public function edit(Article $article)
    {
        return view('admin.articles.edit', compact('article'));
    }

    // Memperbarui artikel
    public function update(Request $request, Article $article)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', Rule::in(['draft', 'published'])],
        ]);

        $validated['slug'] = $this->generateSlug(
            $validated['title'],
            $article->id
        );

        if ($request->hasFile('image')) {
            if ($article->image) {
                Storage::disk('public')->delete($article->image);
            }

            $validated['image'] = $request->file('image')
                ->store('articles', 'public');
        }

        $validated['published_at'] = $validated['status'] === 'published'
            ? ($article->published_at ?? now())
            : null;

        $article->update($validated);

        // Catat aktivitas
        Activity::create([
            'admin_name' => session('admin_name'),
            'action' => 'update',
            'description' => 'Memperbarui artikel "' . $article->title . '"',
        ]);

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    // Menghapus artikel
    public function destroy(Article $article)
    {
        // Simpan judul sebelum data dihapus
        $articleTitle = $article->title;

        if ($article->image) {
            Storage::disk('public')->delete($article->image);
        }

        $article->delete();

        // Catat aktivitas
        Activity::create([
            'admin_name' => session('admin_name'),
            'action' => 'delete',
            'description' => 'Menghapus artikel "' . $articleTitle . '"',
        ]);

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Artikel berhasil dihapus.');
    }

    // Membuat slug unik berdasarkan judul
    private function generateSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $counter = 1;

        while (
            Article::where('slug', $slug)
                ->when($ignoreId, function ($query) use ($ignoreId) {
                    $query->where('id', '!=', $ignoreId);
                })
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}