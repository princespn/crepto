<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductsController extends Controller
{

    public function index(Request $request, $slug = null)
{
    if ($slug) {
        $products = Product::whereHas('categories', function ($query) use ($slug) {
            $query->where('slug', $slug);
        })
        ->with('categories')
        ->paginate(20);

        return response()->json([
            "status" => true,
            "category_slug" => $slug,
            "data" => $products
        ]);
    }

    $products = Product::with('categories')->paginate(20);

    return response()->json([
        "status" => true,
        "data" => $products
    ]);
}

    public function store(Request $request)
    {
        $product = Product::create($request->all());

        // attach categories
        if ($request->category_ids) {
            $product->categories()->sync($request->category_ids);
        }

        return response()->json([
            "status" => true,
            "message" => "Product created successfully",
            "data" => $product
        ]);
    }

    // PRODUCT DETAILS
    public function show($id)
    {
        $product = Product::with('categories')->find($id);

        if (!$product) {
            return response()->json([
                "status" => false,
                "message" => "Product not found"
            ], 404);
        }

        return response()->json([
            "status" => true,
            "data" => $product
        ]);
    }

    // UPDATE PRODUCT
    public function update(Request $request, $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                "status" => false,
                "message" => "Product not found"
            ], 404);
        }

        $product->update($request->all());

        if ($request->category_ids) {
            $product->categories()->sync($request->category_ids);
        }

        return response()->json([
            "status" => true,
            "message" => "Product updated successfully",
            "data" => $product
        ]);
    }

    // DELETE PRODUCT
    public function destroy($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                "status" => false,
                "message" => "Product not found"
            ], 404);
        }

        $product->delete();

        return response()->json([
            "status" => true,
            "message" => "Product deleted successfully"
        ]);
    }
}
