<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TopUpTransaction;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TopUpTransactionController extends Controller
{
    // admin
    public function index()
    {
        $topUps = TopUpTransaction::with(['user', 'wallet'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status'  => true,
            'message' => 'Data ditemukan',
            'data'    => $topUps
        ], 200);
    }

    // user
    public function me()
    {
        $topUps = TopUpTransaction::with('wallet')
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status'  => true,
            'message' => 'Data ditemukan',
            'data'    => $topUps
        ], 200);
    }

    // user
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'amount'         => 'required|integer|min:10000',
            'payment_method' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Gagal memasukan data',
                'data'    => $validator->errors(),
            ], 422);
        }

        $wallet = Wallet::where('user_id', auth()->id())->first();

        if (!$wallet) {
            return response()->json([
                'status'  => false,
                'message' => 'Wallet tidak ditemukan'
            ], 404);
        }

        $topUp = TopUpTransaction::create([
            'user_id'        => auth()->id(),
            'wallet_id'      => $wallet->id,
            'amount'         => $request->amount,
            'payment_method' => $request->payment_method,
            'status'         => 'pending',
            'expired_at'     => now()->addHours(24),
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Request top up berhasil, menunggu konfirmasi admin',
            'data'    => $topUp
        ], 201);
    }
    
    // admin
    public function approve($id)
    {
        $topUp = TopUpTransaction::find($id);

        if (!$topUp) {
            return response()->json([
                'status'  => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        if ($topUp->status !== 'pending') {
            return response()->json([
                'status'  => false,
                'message' => 'Top up sudah diproses sebelumnya'
            ], 400);
        }

        // tambah saldo
        $wallet = Wallet::find($topUp->wallet_id);
        $wallet->balance += $topUp->amount;
        $wallet->save();

        // update status top up
        $topUp->status = 'success';
        $topUp->save();

        return response()->json([
            'status'  => true,
            'message' => 'Top up berhasil disetujui, saldo bertambah',
            'data'    => $topUp
        ], 200);
    }

    // admin
    public function reject($id)
    {
        $topUp = TopUpTransaction::find($id);

        if (!$topUp) {
            return response()->json([
                'status'  => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }

        if ($topUp->status !== 'pending') {
            return response()->json([
                'status'  => false,
                'message' => 'Top up sudah diproses sebelumnya'
            ], 400);
        }

        $topUp->status = 'failed';
        $topUp->save();

        return response()->json([
            'status'  => true,
            'message' => 'Top up ditolak',
            'data'    => $topUp
        ], 200);
    }
}