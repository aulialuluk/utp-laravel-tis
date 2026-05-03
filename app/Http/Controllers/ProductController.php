<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    private $products = [
        [
            "id" => 1,
            "nama" => "Nivea Soft Cream",
            "kategori" => "Skincare",
            "harga" => 25000,
            "stok" => 40,
            "deskripsi" => "Krim pelembab"
        ],
        [
            "id" => 2,
            "nama" => "Vaseline Petroleum Jelly",
            "kategori" => "Skincare",
            "harga" => 20000,
            "stok" => 30,
            "deskripsi" => "Kulit kering"
        ]
    ];

    public function index()
    {
        return response()->json($this->products);
    }

    public function show($id)
    {
        foreach ($this->products as $product) {
            if ($product['id'] == $id) {
                return response()->json($product);
            }
        }
        return response()->json(["message" => "Not Found"], 404);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required',
            'kategori' => 'required',
            'harga' => 'required',
            'stok' => 'required'
        ]);

        return response()->json($validated, 201);
    }


    public function update(Request $request, $id)
    {
        return response()->json([
            "message" => "Updated",
            "id" => $id,
            "data" => $request->all()
        ]);
    }


    public function partialUpdate(Request $request, $id)
    {
        $existingProduct = null;

        foreach ($this->products as $product) {
            if ($product['id'] == $id) {
                $existingProduct = $product;
                break;
            }
        }

        if (!$existingProduct) {
            return response()->json([
                "message" => "Item dengan ID {$id} tidak Ditemukan"
            ], 404);
        }

        $validated = $request->validate([
            'nama'      => 'sometimes|required',
            'kategori'  => 'sometimes|required',
            'harga'     => 'sometimes|required|numeric',
            'stok'      => 'sometimes|required|integer',
            'deskripsi' => 'sometimes|string'
        ]);

        $updatedProduct = array_merge($existingProduct, $validated);

        return response()->json([
            "message" => "Product partially updated",
            "data" => $updatedProduct
        ], 200);
    }

    public function destroy($id)
    {
        return response()->json([
            "message" => "Deleted ID: " . $id
        ]);
    }
}