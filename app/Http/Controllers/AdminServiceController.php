<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminServiceController extends Controller
{
    // MENAMPILKAN DAFTAR PRODUK / LAYANAN
    public function index()
    {
        $services = Service::latest()->paginate(10);

        return view('admin.products.index', compact('services'));
    }

    // MENAMPILKAN FORM TAMBAH
    public function create()
    {
        return view('admin.products.create');
    }

    // MENYIMPAN PRODUK / LAYANAN BARU
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'target' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'string', 'max:255'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'external_url' => ['nullable', 'url', 'max:255'],
        ]);

        $slug = Str::slug($validated['name']);
        $originalSlug = $slug;
        $counter = 1;

        while (Service::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        $validated['slug'] = $slug;

        $validated['image'] = $request->file('image')
            ->store('services', 'public');

        $service = Service::create($validated);

        // Catat aktivitas
        Activity::create([
            'admin_name' => session('admin_name'),
            'action' => 'create',
            'description' => 'Menambahkan produk / layanan "' . $service->name . '"',
        ]);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk / layanan berhasil ditambahkan.');
    }

    // MENAMPILKAN DETAIL
    public function show(Service $product)
    {
        return view('admin.products.show', compact('product'));
    }

    // MENAMPILKAN FORM EDIT
    public function edit(Service $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    // MEMPERBARUI PRODUK / LAYANAN
    public function update(Request $request, Service $product)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'target' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'external_url' => ['nullable', 'url', 'max:255'],
        ]);

        $slug = Str::slug($validated['name']);
        $originalSlug = $slug;
        $counter = 1;

        while (
            Service::where('slug', $slug)
                ->where('id', '!=', $product->id)
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        $validated['slug'] = $slug;

        if ($request->hasFile('image')) {

            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $validated['image'] = $request->file('image')
                ->store('services', 'public');
        } else {
            unset($validated['image']);
        }

        $product->update($validated);

        // Catat aktivitas
        Activity::create([
            'admin_name' => session('admin_name'),
            'action' => 'update',
            'description' => 'Memperbarui produk / layanan "' . $product->name . '"',
        ]);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk / layanan berhasil diperbarui.');
    }

    // MENGHAPUS PRODUK / LAYANAN
    public function destroy(Service $product)
    {
        // Simpan nama sebelum data dihapus
        $productName = $product->name;

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        // Catat aktivitas
        Activity::create([
            'admin_name' => session('admin_name'),
            'action' => 'delete',
            'description' => 'Menghapus produk / layanan "' . $productName . '"',
        ]);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk / layanan berhasil dihapus.');
    }
}