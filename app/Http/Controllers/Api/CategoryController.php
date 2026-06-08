<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $data = Category::orderBy('name', 'asc')->get();
        return response()->json([
            'status'  => true,
            'message' => 'Data ditemukan',
            'data'    => $data,
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'      => 'required|string|max:255|unique:categories,name',
            'icon'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'is_active' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Gagal memasukan data',
                'data'    => $validator->errors(),
            ], 422);
        }

        $iconPath = null;
        if ($request->hasFile('icon')) {
            $iconPath = $request->file('icon')->store('icons', 'public');
        }

        $dataCategory = Category::create([
            'name'      => $request->name,
            'slug'      => Str::slug($request->name),
            'icon'      => $iconPath,
            'is_active' => $request->is_active ?? true,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Berhasil tambah data',
            'data'    => $dataCategory,
        ], 201);
    }

    public function show(string $id)
    {
        // whereNull memastikan data yang sudah dihapus tidak ditampilkan
        $dataCategory = Category::whereNull('deleted_at')->find($id);

        if (!$dataCategory) {
            return response()->json([
                'status'  => false,
                'message' => 'Data tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Data ditemukan',
            'data'    => $dataCategory,
        ], 200);
    }

    public function update(Request $request, string $id)
    {
        $dataCategory = Category::whereNull('deleted_at')->find($id);

        if (!$dataCategory) {
            return response()->json([
                'status'  => false,
                'message' => 'Data tidak ditemukan',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name'      => 'required|string|max:255|unique:categories,name,' . $id,
            'icon'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'is_active' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Gagal update data',
                'data'    => $validator->errors(),
            ], 422);
        }

        $iconPath = $dataCategory->icon;
        if ($request->hasFile('icon')) {
            if ($dataCategory->icon) {
                Storage::disk('public')->delete($dataCategory->icon);
            }
            $iconPath = $request->file('icon')->store('icons', 'public');
        }

        $dataCategory->update([
            'name'      => $request->name,
            'slug'      => Str::slug($request->name),
            'icon'      => $iconPath,
            'is_active' => $request->is_active ?? $dataCategory->is_active,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Berhasil update data',
            'data'    => $dataCategory,
        ], 200);
    }

    public function destroy(string $id)
    {
        $dataCategory = Category::whereNull('deleted_at')->find($id);

        if (!$dataCategory) {
            return response()->json([
                'status'  => false,
                'message' => 'Data tidak ditemukan',
            ], 404);
        }

        if ($dataCategory->icon) {
            Storage::disk('public')->delete($dataCategory->icon);
        }

        $dataCategory->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Berhasil hapus data',
        ], 200);
    }
}