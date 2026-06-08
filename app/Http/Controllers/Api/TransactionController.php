<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Wallet;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransactionController extends Controller
{
    // admin
    public function index()
    {
        $transactions = Transaction::with(['user', 'wallet', 'product'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status'  => true,
            'message' => 'Data ditemukan',
            'data'    => $transactions
        ], 200);
    }

    // user
    public function me()
    {
        $transactions = Transaction::with(['product'])
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status'  => true,
            'message' => 'Data ditemukan',
            'data'    => $transactions
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'product_id'   => 'required|exists:products,id',
            'phone_number' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Gagal memasukan data',
                'data'    => $validator->errors(),
            ], 422);
        }

        DB::beginTransaction();

        try {
            $product = Product::find($request->product_id);

            if (!$product->is_active) {
                throw new \Exception('Produk tidak tersedia');
            }

            $wallet = Wallet::where('user_id', auth()->id())->first();

            if (!$wallet) {
                throw new \Exception('Wallet tidak ditemukan');
            }

            if ($wallet->balance < $product->selling_price) {
                throw new \Exception('Saldo tidak mencukupi');
            }

            $transaction = Transaction::create([
                'user_id'      => auth()->id(),
                'wallet_id'    => $wallet->id,
                'product_id'   => $product->id,
                'order_id'     => 'TRX-' . strtoupper(Str::random(10)),
                'phone_number' => $request->phone_number,
                'total'        => $product->selling_price,
                'status'       => 'pending',
            ]);

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Pembelian berhasil, menunggu diproses admin',
                'data'    => $transaction->load(['product', 'wallet'])
            ], 201);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status'  => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function success($id)
    {
        DB::beginTransaction();

        try {
            $transaction = Transaction::find($id);

            if (!$transaction) {
                throw new \Exception('Transaksi tidak ditemukan');
            }

            if ($transaction->status !== 'pending') {
                throw new \Exception('Transaksi sudah diproses sebelumnya');
            }

            $wallet = Wallet::find($transaction->wallet_id);

            if (!$wallet) {
                throw new \Exception('Wallet tidak ditemukan');
            }

            if ($wallet->balance < $transaction->total) {
                throw new \Exception('Saldo tidak mencukupi');
            }

            $wallet->balance -= $transaction->total;
            $wallet->save();

            $transaction->status = 'success';
            $transaction->save();

            DB::commit();

            return response()->json([
                'status'       => true,
                'message'      => 'Transaksi berhasil diproses',
                'data'         => $transaction->load(['product', 'wallet']),
                'new_balance'  => $wallet->balance
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status'  => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function failed($id)
    {
        DB::beginTransaction();

        try {
            $transaction = Transaction::find($id);

            if (!$transaction) {
                throw new \Exception('Transaksi tidak ditemukan');
            }

            if ($transaction->status !== 'pending') {
                throw new \Exception('Transaksi sudah diproses sebelumnya');
            }

            $transaction->status = 'failed';
            $transaction->save();

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'Transaksi ditolak',
                'data'    => $transaction
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'status'  => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }

    public function chartToday()
    {
        $today = now()->toDateString();

        $hourly = Transaction::whereDate('created_at', $today)
            ->where('status', 'success')
            ->selectRaw('HOUR(created_at) as hour, COUNT(*) as total')
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();

        $totalSuccess = Transaction::whereDate('created_at', $today)
            ->where('status', 'success')->count();
        $totalPending = Transaction::whereDate('created_at', $today)
            ->where('status', 'pending')->count();
        $totalFailed = Transaction::whereDate('created_at', $today)
            ->where('status', 'failed')->count();

        $topProducts = Transaction::whereDate('created_at', $today)
            ->where('status', 'success')
            ->selectRaw('product_id, COUNT(*) as total')
            ->groupBy('product_id')
            ->orderByDesc('total')
            ->limit(5)
            ->with('product')
            ->get();

        return response()->json([
            'data' => [
                'hourly'        => $hourly,
                'total_success' => $totalSuccess,
                'total_pending' => $totalPending,
                'total_failed'  => $totalFailed,
                'top_products'  => $topProducts,
            ]
        ]);
    }
}
