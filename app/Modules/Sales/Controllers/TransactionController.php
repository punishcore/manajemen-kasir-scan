<?php

namespace App\Modules\Sales\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Modules\Sales\Requests\CheckoutRequest;
use App\Modules\Sales\Services\CheckoutService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TransactionController extends Controller
{
    public function __construct(private readonly CheckoutService $checkoutService) {}

    public function index(Request $request): Response
    {
        $user = $request->user();

        $query = Transaction::with('user')
            ->when(! $user->isAdmin(), fn ($q) => $q->where('user_id', $user->id))
            ->when($request->filled('date_from'), fn ($q) => $q->whereDate('created_at', '>=', $request->input('date_from')))
            ->when($request->filled('date_to'), fn ($q) => $q->whereDate('created_at', '<=', $request->input('date_to')))
            ->when($request->filled('payment_method'), fn ($q) => $q->where('payment_method', $request->input('payment_method')))
            ->latest()
            ->paginate(20);

        return Inertia::render('Transactions/Index', [
            'transactions' => $query,
            'filters'      => $request->only(['date_from', 'date_to', 'payment_method']),
        ]);
    }

    public function show(Transaction $transaction): Response
    {
        $user = request()->user();

        // Kasir can only see their own transactions
        if (! $user->isAdmin() && $transaction->user_id !== $user->id) {
            abort(403);
        }

        return Inertia::render('Transactions/Show', [
            'transaction' => $transaction->load(['user', 'items']),
        ]);
    }

    /**
     * API: process checkout from POS.
     */
    public function store(CheckoutRequest $request): JsonResponse
    {
        try {
            $transaction = $this->checkoutService->checkout(
                $request->validated(),
                $request->user()->id,
            );

            return response()->json([
                'success'     => true,
                'message'     => 'Transaksi berhasil.',
                'transaction' => $transaction,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'errors'  => $e->errors(),
            ], 422);
        }
    }
}
