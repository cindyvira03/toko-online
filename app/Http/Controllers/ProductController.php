<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    public function index()
    {
        try {
            return Product::with('category')->get();
        } catch (\Exception $e) {
            Log::error('Failed to fetch products: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to fetch products'], 500);
        }
    }

    public function show($id)
    {
        try {
            $product = Product::with('category')->find($id);

            if (!$product) {
                return response()->json(['message' => 'Product not found'], 404);
            }

            return response()->json($product);
        } catch (\Exception $e) {
            Log::error('Failed to show product: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to show product'], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'category_id' => 'required|exists:categories,id',
                'product_name' => 'required|string|max:255',
                'price' => 'required|integer|min:0',
                'discount' => 'nullable|integer|min:0',
                'description' => 'required|string',
            ]);

            $product = Product::create([
                'category_id' => $request->category_id,
                'product_name' => $request->product_name,
                'slug' => Str::slug($request->product_name),
                'price' => $request->price,
                'discount' => $request->discount,
                'description' => $request->description,
            ]);

            return response()->json([
                'message' => 'Product created successfully',
                'data' => $product
            ], 201);
        } catch (\Exception $e) {
            Log::error('Failed to create product: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to create product'], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $product = Product::find($id);

            if (!$product) {
                return response()->json(['message' => 'Product not found'], 404);
            }

            $request->validate([
                'category_id' => 'sometimes|required|exists:categories,id',
                'product_name' => 'sometimes|required|string|max:255',
                'price' => 'sometimes|required|integer|min:0',
                'discount' => 'nullable|integer|min:0',
                'description' => 'sometimes|required|string',
            ]);

            $product->update([
                'category_id' => $request->category_id ?? $product->category_id,
                'product_name' => $request->product_name ?? $product->product_name,
                'slug' => Str::slug($request->product_name ?? $product->product_name),
                'price' => $request->price ?? $product->price,
                'discount' => $request->discount,
                'description' => $request->description ?? $product->description,
            ]);


            return response()->json([
                'message' => 'Product updated successfully',
                'data' => $product
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update product: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to update product'], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $product = Product::find($id);

            if (!$product) {
                return response()->json(['message' => 'Product not found'], 404);
            }

            $product->delete();

            return response()->json(['message' => 'Product deleted successfully']);
        } catch (\Exception $e) {
            Log::error('Failed to delete product: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to delete product'], 500);
        }
    }
}
