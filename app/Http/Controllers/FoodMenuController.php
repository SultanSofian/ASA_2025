<?php

namespace App\Http\Controllers;

use App\Models\FoodMenu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FoodMenuController extends Controller
{
    // public function index()
    // {
    //     $foodMenus = FoodMenu::all();
    //     return view('foodmenu.index', compact('foodMenus'));
    // }

    public function show($id)
    {
        $foodMenu = FoodMenu::findOrFail($id);
        return view('foodmenu.show', compact('foodMenu'));
    }

    public function index(Request $request)
    {
        $query = FoodMenu::query();
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->input('search') . '%');
        }

        if ($request->has('category') && $request->input('category')!= '') {
            $query->where('category', $request->input('category'));
        }

        $foodMenus = $query->get();
        return view('foodmenu.index', compact('foodMenus'));
    }

    public function destroy($id)
    {
        $foodMenu = FoodMenu::findOrFail($id);
        // Hapus gambar terkait jika ada (opsional, untuk hard delete)
        if ($foodMenu->image) {
            Storage::delete('public/food_images/' . $foodMenu->image);
        }
        // Melakukan soft delete (jika model menggunakan trait SoftDeletes)
        // $foodMenu->delete();
        // Melakukan hard delete
        $foodMenu->forceDelete(); // Gunakan ini untuk hard delete jika soft deletes aktif
        
        // Atau $foodMenu->delete(); jika soft deletes tidak aktif
        return redirect()->route('foodmenu.index')->with('success', 'Menu makanan berhasil dihapus.');
    }

    public function create()
    {
        // Menampilkan form tambah menu
        return view('foodmenu.create');
    }

    public function store(Request $request)
    {
        // Validasi data
        $validatedData = $request->validate([
            'name' => 'required|string|min:3|unique:food_menus,name',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0.01',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        // Upload gambar jika ada
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('public/food_images');
            $validatedData['image'] = basename($imagePath);
        }

        // Simpan ke database
        FoodMenu::create($validatedData);

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('foodmenu.index')->with('success', 'Menu makanan berhasil ditambahkan.');
    }

    // Method untuk menampilkan form edit
    public function edit($id)
    {
        $foodMenu = FoodMenu::findOrFail($id);
        return view('foodmenu.edit', compact('foodMenu'));
    }

    // Method untuk menyimpan perubahan
    public function update(Request $request, $id)
    {
        $foodMenu = FoodMenu::findOrFail($id);
        // Validasi data
        $validatedData = $request->validate([
            'name' =>
            'required|string|min:3|unique:food_menus,name,' .
            $foodMenu->id,
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0.01',
            // 'category' => 'required|in:main_course,appetizer,drink',
            'image' =>
            'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {

        // Hapus gambar lama jika ada
        if ($foodMenu->image) {
        Storage::delete('public/food_images/' . $foodMenu->image);
        }

        $imagePath = $request->file('image')->store('public/food_images');
        $validatedData['image'] = basename($imagePath);
        } else {
        // Pertahankan gambar lama jika tidak ada unggahan baru
        $validatedData['image'] = $foodMenu->image;
        }

        // Update menu item
        $foodMenu->update($validatedData);
        return redirect()->route('foodmenu.index')->with('success', 'Menu makanan berhasil diperbarui.');
    }
    

}
