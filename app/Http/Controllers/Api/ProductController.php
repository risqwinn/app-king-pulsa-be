<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['operator', 'category'])
            ->orderBy('name', 'asc')
            ->get();

        return response()->json([
            'status'  => true,
            'message' => 'Data ditemukan',
            'data'    => $products
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'operator_id'   => 'required|exists:operators,id',
            'category_id'   => 'required|exists:categories,id',
            'name'          => 'required|string',
            'code'          => 'required|string|unique:products,code',
            'price'         => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'is_active'     => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Gagal memasukan data',
                'data'    => $validator->errors(),
            ], 422);
        }

        $product = Product::create([
            'operator_id'   => $request->operator_id,
            'category_id'   => $request->category_id,
            'name'          => $request->name,
            'code'          => $request->code,
            'price'         => $request->price,
            'selling_price' => $request->selling_price,
            'is_active'     => $request->is_active ?? true,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Berhasil tambah data',
            'data'    => $product->load(['operator', 'category'])
        ], 201);
    }

    public function show($id)
    {
        $product = Product::with(['operator', 'category'])
            ->whereNull('deleted_at')
            ->find($id);

        if (!$product) {
            return response()->json([
                'status'  => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Data ditemukan',
            'data'    => $product
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $product = Product::whereNull('deleted_at')->find($id);

        if (!$product) {
            return response()->json([
                'status'  => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'operator_id'   => 'sometimes|exists:operators,id',
            'category_id'   => 'sometimes|exists:categories,id',
            'name'          => 'sometimes|string',
            'code'          => 'sometimes|string|unique:products,code,' . $id,
            'price'         => 'sometimes|numeric|min:0',
            'selling_price' => 'sometimes|numeric|min:0',
            'is_active'     => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Gagal update data',
                'data'    => $validator->errors(),
            ], 422);
        }

        $product->operator_id   = $request->operator_id ?? $product->operator_id;
        $product->category_id   = $request->category_id ?? $product->category_id;
        $product->name          = $request->name ?? $product->name;
        $product->code          = $request->code ?? $product->code;
        $product->price         = $request->price ?? $product->price;
        $product->selling_price = $request->selling_price ?? $product->selling_price;
        $product->is_active     = $request->is_active ?? $product->is_active;
        $product->save();

        return response()->json([
            'status'  => true,
            'message' => 'Berhasil update data',
            'data'    => $product->load(['operator', 'category'])
        ], 200);
    }

    public function destroy($id)
    {
        $product = Product::whereNull('deleted_at')->find($id);

        if (!$product) {
            return response()->json([
                'status'  => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $product->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Berhasil hapus data'
        ], 200);
    }
}