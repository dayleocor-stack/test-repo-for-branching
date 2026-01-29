<?php

namespace App\Http\Controllers\Api;

use App\Models\Payment;
use App\Models\ClampingRecord;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class PaymentController extends \App\Http\Controllers\Controller
{
    /**
     * Get payments with filters
     */
    public function index(Request $request): JsonResponse
    {
        $query = Payment::with(['clampingRecord', 'user', 'processedBy'])
            ->orderBy('created_at', 'desc');

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->has('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        $payments = $query->paginate($request->get('per_page', 15));

        return response()->json($payments);
    }

    /**
     * Create payment for clamping record
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'clamping_record_id' => 'required|exists:clamping_records,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:credit_card,debit_card,online_banking,wallet,cash',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $payment = Payment::create([
                'clamping_record_id' => $request->clamping_record_id,
                'user_id' => $request->user()->id,
                'amount' => $request->amount,
                'payment_method' => $request->payment_method,
                'status' => 'pending',
                'reference_number' => 'REF-' . Str::upper(Str::random(10)),
            ]);

            return response()->json([
                'message' => 'Payment initiated',
                'data' => $payment,
            ], 201);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to create payment'], 500);
        }
    }

    /**
     * Confirm payment (mock PayMongo integration)
     */
    public function confirm(Request $request, $id): JsonResponse
    {
        $payment = Payment::find($id);

        if (!$payment) {
            return response()->json(['error' => 'Payment not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'paymongo_id' => 'sometimes|string',
            'receipt_image' => 'nullable|image|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $payment->update([
                'status' => 'completed',
                'paymongo_id' => $request->paymongo_id,
                'paid_at' => now(),
                'processed_by' => $request->user()->id,
            ]);

            if ($request->hasFile('receipt_image')) {
                $path = $request->file('receipt_image')->store('receipts', 'public');
                $payment->receipt_image = $path;
                $payment->save();
            }

            // Update clamping record status
            $payment->clampingRecord->update(['status' => 'paid']);

            return response()->json([
                'message' => 'Payment confirmed successfully',
                'data' => $payment,
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to confirm payment'], 500);
        }
    }

    /**
     * Get payment details
     */
    public function show($id): JsonResponse
    {
        $payment = Payment::with(['clampingRecord', 'user', 'processedBy'])->find($id);

        if (!$payment) {
            return response()->json(['error' => 'Payment not found'], 404);
        }

        return response()->json(['data' => $payment]);
    }
}
