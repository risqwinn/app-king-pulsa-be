<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Operator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class OperatorController extends Controller
{
    public function index()
    {
        $operators = Operator::orderBy('name', 'asc')->get();

        return response()->json([
            'status'  => true,
            'message' => 'Data ditemukan',
            'data'    => $operators
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'      => 'required|string',
            'code'      => 'required|string|unique:operators,code',
            'logo'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'is_active' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Gagal memasukan data',
                'data'    => $validator->errors(),
            ], 422);
        }

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('logos', 'public');
        }

        $operator = Operator::create([
            'name'      => $request->name,
            'code'      => $request->code,
            'logo'      => $logoPath,
            'is_active' => $request->is_active ?? true,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Berhasil tambah data',
            'data'    => $operator
        ], 201);
    }

    public function show($id)
    {
        $operator = Operator::whereNull('deleted_at')->find($id);

        if (!$operator) {
            return response()->json([
                'status'  => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Data ditemukan',
            'data'    => $operator
        ], 200);
    }

    public function update(Request $request, $id)
    {
        $operator = Operator::whereNull('deleted_at')->find($id);

        if (!$operator) {
            return response()->json([
                'status'  => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name'      => 'sometimes|string',
            'code'      => 'sometimes|string|unique:operators,code,' . $id,
            'logo'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'is_active' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Gagal update data',
                'data'    => $validator->errors(),
            ], 422);
        }

        if ($request->hasFile('logo')) {
            if ($operator->logo) {
                Storage::disk('public')->delete($operator->logo);
            }
            $operator->logo = $request->file('logo')->store('logos', 'public');
        }

        $operator->name      = $request->name ?? $operator->name;
        $operator->code      = $request->code ?? $operator->code;
        $operator->is_active = $request->is_active ?? $operator->is_active;
        $operator->save();

        return response()->json([
            'status'  => true,
            'message' => 'Berhasil update data',
            'data'    => $operator
        ], 200);
    }

    public function destroy($id)
    {
        $operator = Operator::whereNull('deleted_at')->find($id);

        if (!$operator) {
            return response()->json([
                'status'  => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        $operator->delete();

        return response()->json([
            'status'  => true,
            'message' => 'Berhasil hapus data'
        ], 200);
    }
}