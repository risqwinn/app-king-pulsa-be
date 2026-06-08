<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Wallet;

class WalletController extends Controller
{
    //admin
    public function index()
    {
        $wallets = Wallet::with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status'  => true,
            'message' => 'Data ditemukan',
            'data'    => $wallets
        ], 200);
    }

    //user
    public function me()
    {
        $wallet = Wallet::where('user_id', auth()->id())->first();

        if (!$wallet) {
            return response()->json([
                'status'  => false,
                'message' => 'Wallet tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'status'  => true,
            'message' => 'Data ditemukan',
            'data'    => $wallet
        ], 200);
    }
}