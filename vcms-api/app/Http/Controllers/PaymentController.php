<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    /**
     * Display a listing of payments
     */
    public function index(Request $request)
    {
        $query = Payment::with(['clamping', 'user']);

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by method
        if ($request->has('method')) {
            $query->where('payment_method', $request->method);
        }

        // Sort by date descending
        $payments = $query->orderBy('payment_date', 'desc')->paginate(15);

        return response()->json([
            'success' => true,
            'data' => $payments,
        ]);
    }

    /**
     * Store a newly created payment
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'clamping_id' => 'required|exists:clampings,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:card,cash,bank_transfer,online',
            'transaction_id' => 'nullable|string|unique:payments',
        ]);

        $payment = Payment::create([
            'clamping_id' => $validated['clamping_id'],
            'user_id' => $request->user()->id,
            'amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'],
            'transaction_id' => $validated['transaction_id'] ?? null,
            'status' => 'pending',
            'payment_date' => now(),
        ]);

        // Update clamping status if payment approved
        $payment->clamping->update(['status' => 'paid']);

        return response()->json([
            'success' => true,
            'message' => 'Payment created successfully',
            'data' => $payment->load(['clamping', 'user']),
        ], 201);
    }

    /**
     * Display the specified payment
     */
    public function show(Payment $payment)
    {
        return response()->json([
            'success' => true,
            'data' => $payment->load(['clamping', 'user']),
        ]);
    }

    /**
     * Update the specified payment
     */
    public function update(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'amount' => 'sometimes|numeric|min:0.01',
            'payment_method' => 'sometimes|in:card,cash,bank_transfer,online',
            'status' => 'sometimes|in:pending,completed,failed',
        ]);

        $payment->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Payment updated successfully',
            'data' => $payment,
        ]);
    }

    /**
     * Delete the specified payment
     */
    public function destroy(Payment $payment)
    {
        $payment->delete();

        return response()->json([
            'success' => true,
            'message' => 'Payment deleted successfully',
        ]);
    }

    /**
     * Get revenue statistics
     */
    public function revenue(Request $request)
    {
        $from = $request->query('from', now()->subMonths(1));
        $to = $request->query('to', now());

        $totalRevenue = Payment::where('status', 'completed')
            ->whereBetween('payment_date', [$from, $to])
            ->sum('amount');

        $paymentsByMethod = Payment::where('status', 'completed')
            ->whereBetween('payment_date', [$from, $to])
            ->groupBy('payment_method')
            ->selectRaw('payment_method, COUNT(*) as count, SUM(amount) as total')
            ->get();

        $paymentsByDate = Payment::where('status', 'completed')
            ->whereBetween('payment_date', [$from, $to])
            ->selectRaw('DATE(payment_date) as date, SUM(amount) as total, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'total_revenue' => $totalRevenue,
                'payments_by_method' => $paymentsByMethod,
                'payments_by_date' => $paymentsByDate,
                'period' => [
                    'from' => $from,
                    'to' => $to,
                ],
            ],
        ]);
    }
}
