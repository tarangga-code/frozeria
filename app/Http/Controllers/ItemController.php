<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Category;
use Illuminate\Http\Request;
// Tambahkan import ini untuk menangani penghapusan file lama
use Illuminate\Support\Facades\Storage; 

class ItemController extends Controller
{
    public function create()
    {
        $categories = Category::all();
        return view('items.form', compact('categories'));
    }

    public function store(Request $request)
    {
        // Validasi ditingkatkan: photo harus gambar, max 2MB
        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048' 
        ]);

        $data = $request->all();

        // LOGIKA UPLOAD FOTO (Baru)
        if ($request->hasFile('photo')) {
            // Simpan file ke folder 'storage/app/public/items-photos'
            // Laravel akan otomatis meng-generate nama file unik
            $path = $request->file('photo')->store('items-photos', 'public');
            $data['photo'] = $path; // Simpan path-nya ke database
        }

        Item::create($data);
        return redirect()->route('dashboard')->with('success', 'Barang berhasil ditambahkan beserta foto.');
    }

    public function show(Item $item)
    {
        return view('items.show', compact('item'));
    }

    public function edit(Item $item)
    {
        $categories = Category::all();
        return view('items.form', compact('item', 'categories'));
    }

    public function update(Request $request, Item $item)
    {
        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
            'unit' => 'required|string|max:50',
            'price' => 'required|integer|min:0',
            'purchase_price' => 'required|integer|min:0',
            'weight' => 'nullable|string|max:100',
            'storage_location' => 'nullable|string|max:100',
            'description' => 'nullable',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->all();

        // LOGIKA EDIT FOTO (Baru)
        if ($request->hasFile('photo')) {
            // 1. Hapus foto lama dari storage jika ada
            if ($item->photo) {
                Storage::disk('public')->delete($item->photo);
            }
            // 2. Upload foto baru
            $path = $request->file('photo')->store('items-photos', 'public');
            $data['photo'] = $path;
        }

        $item->update($data);
        return redirect()->route('dashboard')->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Item $item)
    {
        // LOGIKA HAPUS FOTO (Baru)
        // Saat barang dihapus, fotonya juga harus dihapus agar storage tidak penuh
        if ($item->photo) {
            Storage::disk('public')->delete($item->photo);
        }

        $item->delete();
        return redirect()->route('dashboard')->with('success', 'Barang berhasil dihapus.');
    }
}