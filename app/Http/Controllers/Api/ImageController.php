<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ImageController extends Controller
{
    /**
     * رفع صورة جديدة
     */
    public function upload(Request $request)
    {
        // التحقق من صحة البيانات
        $validator = Validator::make($request->all(), [
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // max 2MB
            'imageable_type' => 'nullable|string',
            'imageable_id' => 'nullable|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // رفع الصورة
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('public/images', $filename);

            // حفظ معلومات الصورة في قاعدة البيانات
            $image = Image::create([
                'filename' => $file->getClientOriginalName(),
                'path' => str_replace('public/', '', $path), // نحذف 'public/' من المسار
                'mime_type' => $file->getMimeType(),
                'size' => $file->getSize(),
                'user_id' => $request->user()->id ?? null,
                'imageable_type' => $request->imageable_type,
                'imageable_id' => $request->imageable_id,
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Image uploaded successfully',
                'data' => [
                    'id' => $image->id,
                    'url' => asset('storage/' . $image->path),
                    'filename' => $image->filename,
                    'mime_type' => $image->mime_type,
                    'size' => $image->size,
                ]
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Upload failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * رفع عدة صور دفعة واحدة
     */
    public function uploadMultiple(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'images' => 'required|array',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $uploadedImages = [];

        foreach ($request->file('images') as $file) {
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('public/images', $filename);

            $image = Image::create([
                'filename' => $file->getClientOriginalName(),
                'path' => str_replace('public/', '', $path),
                'mime_type' => $file->getMimeType(),
                'size' => $file->getSize(),
                'user_id' => $request->user()->id ?? null,
            ]);

            $uploadedImages[] = [
                'id' => $image->id,
                'url' => asset('storage/' . $image->path),
                'filename' => $image->filename,
            ];
        }

        return response()->json([
            'status' => 'success',
            'message' => count($uploadedImages) . ' images uploaded successfully',
            'data' => $uploadedImages
        ], 201);
    }

    /**
     * عرض جميع الصور
     */
    public function index()
    {
        $images = Image::latest()->paginate(20);

        $images->getCollection()->transform(function ($image) {
            return [
                'id' => $image->id,
                'url' => asset('storage/' . $image->path),
                'filename' => $image->filename,
                'mime_type' => $image->mime_type,
                'size' => $image->size,
                'created_at' => $image->created_at->toISOString(),
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => $images
        ]);
    }

    /**
     * عرض صورة محددة
     */
    public function show($id)
    {
        $image = Image::findOrFail($id);

        return response()->json([
            'status' => 'success',
            'data' => [
                'id' => $image->id,
                'url' => asset('storage/' . $image->path),
                'filename' => $image->filename,
                'mime_type' => $image->mime_type,
                'size' => $image->size,
                'created_at' => $image->created_at->toISOString(),
            ]
        ]);
    }

    /**
     * حذف صورة
     */
    public function destroy($id)
    {
        $image = Image::findOrFail($id);

        // حذف الملف من التخزين
        Storage::delete('public/' . $image->path);

        // حذف السجل من قاعدة البيانات
        $image->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Image deleted successfully'
        ]);
    }

    /**
     * الحصول على الصور المرتبطة بكيان معين
     */
    public function getByEntity(Request $request, $type, $id)
    {
        $images = Image::where('imageable_type', $type)
                       ->where('imageable_id', $id)
                       ->get();

        $images->transform(function ($image) {
            return [
                'id' => $image->id,
                'url' => asset('storage/' . $image->path),
                'filename' => $image->filename,
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => $images
        ]);
    }
}
