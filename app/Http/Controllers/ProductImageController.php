<?php

namespace App\Http\Controllers;

use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ProductImageController extends Controller
{
    public function index()
    {
        try {
            return ProductImage::with('product')->get();
        } catch (\Exception $e) {
            Log::error('Failed to fetch product images: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to fetch product images'], 500);
        }
    }

    public function show($id)
    {
        try {
            $image = ProductImage::with('product')->find($id);

            if (!$image) {
                return response()->json(['message' => 'Product image not found'], 404);
            }

            return response()->json($image);
        } catch (\Exception $e) {
            Log::error('Failed to show product image: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to show product image'], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                'product_id' => 'required|exists:products,id',
                'image' => 'required|image|mimes:jpeg,png,jpg|max:2048' // maksimal 2MB
            ]);

            // simpan file ke storage
            $imagePath = $request->file('image')->store('product_images', 'public');

            $image = ProductImage::create([
                'product_id' => $request->product_id,
                'image' => $imagePath,
            ]);

            return response()->json([
                'message' => 'Product image created successfully',
                'data' => $image
            ], 201);
        } catch (\Exception $e) {
            Log::error('Failed to create product image: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to create product image'], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $image = ProductImage::find($id);

            if (!$image) {
                return response()->json(['message' => 'Product image not found'], 404);
            }

            $request->validate([
                'product_id' => 'sometimes|required|exists:products,id',
                'image' => 'sometimes|image|mimes:jpeg,png,jpg|max:2048'
            ]);

            // Jika ada file gambar baru
            if ($request->hasFile('image')) {
                Log::info('New image uploaded');

                // Hapus gambar lama jika ada
                if ($image->image && Storage::disk('public')->exists($image->image)) {
                    Storage::disk('public')->delete($image->image);
                    Log::info('Old image deleted: ' . $image->image);
                }

                // Simpan gambar baru
                $imagePath = $request->file('image')->store('product_images', 'public');
                $image->image = $imagePath;
            } else {
                Log::warning('No image uploaded');
            }

            // Jika ada perubahan pada product_id
            if ($request->filled('product_id')) {
                $image->product_id = $request->product_id;
            }

            $image->save();

            return response()->json([
                'message' => 'Product image updated successfully',
                'data' => $image
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to update product image: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to update product image'], 500);
        }
    }



    public function destroy($id)
    {
        try {
            $image = ProductImage::find($id);

            if (!$image) {
                return response()->json(['message' => 'Product image not found'], 404);
            }

            $image->delete();

            return response()->json(['message' => 'Product image deleted successfully']);
        } catch (\Exception $e) {
            Log::error('Failed to delete product image: ' . $e->getMessage());
            return response()->json(['message' => 'Failed to delete product image'], 500);
        }
    }
}
