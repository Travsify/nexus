<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ExchangeRate;
use App\Models\Recipient;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TransferController extends Controller
{
    public function quote(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'source_currency' => 'required|size:3',
            'target_currency' => 'required|size:3',
        ]);

        // Mock rate logic (In production, fetch from live provider or DB latest)
        $rate = 1450.00; // GBP to NGN
        $feePercentage = 0.01; // 1%

        $amount = $request->amount;
        $exchangeRate = $rate; // Simplified
        $fee = $amount * $feePercentage;
        $total = $amount + $fee;
        $receivedAmount = $amount * $exchangeRate;

        return response()->json([
            'rate' => $exchangeRate,
            'fee' => $fee,
            'total_to_pay' => $total,
            'amount_to_receive' => $receivedAmount,
            'source_currency' => $request->source_currency,
            'target_currency' => $request->target_currency,
            'expires_at' => now()->addMinutes(15),
        ]);
    }

    public function create(Request $request)
    {
        $request->validate([
            'recipient_id' => 'required|exists:recipients,id',
            'amount' => 'required|numeric|min:1',
            'source_currency' => 'required|string',
            'target_currency' => 'required|string',
            'quote_id' => 'nullable|string', // To lock in rate
        ]);

        $user = $request->user();
        $recipient = Recipient::find($request->recipient_id);

        // Re-calculate for MVP (should use locked quote in prod)
        $rate = 1450.00;
        $fee = $request->amount * 0.01;

        $transaction = Transaction::create([
            'user_id' => $user->id,
            'recipient_id' => $recipient->id,
            'amount' => $request->amount, // Amount sent
            'source_currency' => $request->source_currency,
            'target_currency' => $request->target_currency,
            'exchange_rate' => $rate,
            'fee' => $fee,
            'total_amount' => $request->amount + $fee,
            'status' => 'pending', // Waiting for payment
            'delivery_method' => 'bank_transfer', // Default for now
            'metadata' => [
                'recipient_name' => $recipient->name,
                'bank_details' => $recipient->bank_account,
            ],
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Transfer initiated',
            'data' => $transaction
        ]);
    }

    public function history(Request $request)
    {
        $transactions = Transaction::where('user_id', $request->user()->id)
            ->with(['recipient'])
            ->latest()
            ->paginate(20);

        return response()->json([
            'status' => 'success',
            'data' => $transactions
        ]);
    }

    public function confirm(Request $request, string $id)
    {
        // Mock payment confirmation
        $transaction = Transaction::where('user_id', $request->user()->id)->findOrFail($id);

        if ($transaction->status !== 'pending') {
             return response()->json(['message' => 'Transaction already processed'], 400);
        }

        $transaction->update([
            'status' => 'processing',
            'provider_reference' => 'MOCK-' . Str::random(10),
        ]);

        // Trigger background job to payout via provider...

        return response()->json([
            'status' => 'success',
            'message' => 'Payment confirmed, processing transfer',
            'data' => $transaction
        ]);
    }
}
