<?php

namespace App\Http\Controllers;

use App\Models\Food;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\File;

class AdminFoodController extends Controller
{
    public function index(): View
    {
        return view('admin.food.index', ['foods' => Food::latest()->get()]);
    }

    public function create(): View
    {
        return view('admin.food.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['id'] = (string) ((int) Food::max('id') + 1);
        $data['gambar'] = $request->file('gambar')->hashName();
        $request->file('gambar')->move(public_path('food-images'), $data['gambar']);
        Food::create($data);

        return redirect()->route('admin-food.index')->with('success', 'Menu food berhasil ditambahkan.');
    }

    public function edit(string $admin_food): View
    {
        $food = Food::where('id', $admin_food)->firstOrFail();

        return view('admin.food.edit', compact('food'));
    }

    public function show(string $admin_food): View
    {
        $food = Food::where('id', $admin_food)->firstOrFail();

        return view('admin.food.show', compact('food'));
    }

    public function update(Request $request, string $admin_food): RedirectResponse
    {
        $food = Food::where('id', $admin_food)->firstOrFail();
        $data = $this->validated($request);

        if ($request->hasFile('gambar')) {
            if ($food->gambar) {
                File::delete(public_path('food-images/' . $food->gambar));
            }
            $data['gambar'] = $request->file('gambar')->hashName();
            $request->file('gambar')->move(public_path('food-images'), $data['gambar']);
        }

        $food->update($data);

        return redirect()->route('admin-food.index')->with('success', 'Menu food berhasil diubah.');
    }

    public function destroy(string $admin_food): RedirectResponse
    {
        $food = Food::where('id', $admin_food)->firstOrFail();
        if ($food->gambar) {
            File::delete(public_path('food-images/' . $food->gambar));
        }
        $food->delete();

        return redirect()->route('admin-food.index')->with('success', 'Menu food berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'gambar' => [$request->isMethod('post') ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'kategori' => ['required', 'in:popcorn,bakery,drink'],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
        ]);
    }
}
