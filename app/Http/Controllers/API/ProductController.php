<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        return Product::all();
    }

    public function store(Request $request)
    {
        $product = Product::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
        ]);

        return response()->json([
            'message' => 'Product berhasil ditambahkan',
            'data' => $product
        ]);
    }

    public function show(string $id)
    {
        return Product::find($id);
    }

    public function update(Request $request, string $id)
    {
        $product = Product::find($id);

        $product->update($request->all());

        return response()->json([
            'message' => 'Product berhasil diupdate',
            'data' => $product
        ]);
    }

    public function destroy(string $id)
    {
        Product::destroy($id);

        return response()->json([
            'message' => 'Product berhasil dihapus'
        ]);
    }
}
