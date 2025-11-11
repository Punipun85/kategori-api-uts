<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class CategoryController extends Controller
{
    public function index()
    {
        return response()->json(Category::all());
    }

    public function show($id)
    {
        $category = Category::find($id);
        return $category
            ? response()->json($category)
            : response()->json(['message' => 'Not found'], 404);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required',
            'deskripsi'     => 'nullable',
            'kode_kategori' => 'required|unique:categories,kode_kategori'
        ]);

        return response()->json(Category::create($validated), 201);
    }

    public function update(Request $request, $id)
    {
        $category = Category::find($id);
        if (!$category) return response()->json(['message' => 'Not found'], 404);

        $validated = $request->validate([
            'nama_kategori' => 'sometimes|required',
            'deskripsi'     => 'nullable',
            'kode_kategori' => 'sometimes|required|unique:categories,kode_kategori,' . $id
        ]);

        $category->update($validated);
        return response()->json($category);
    }

    public function destroy($id)
    {
        $category = Category::find($id);
        if (!$category) return response()->json(['message' => 'Not found'], 404);

        $category->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
