<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use App\Events\TransactionCompleted;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $transactions = Transaction::where('sender_id', $request->user()->id)
            ->orWhere('receiver_id', $request->user()->id)
            ->with(['sender', 'receiver'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return response()->json($transactions);
    }

    public function store(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'amount' => 'required|numeric|min:0.01',
        ]);

        $sender = $request->user();
        $receiverId = $request->receiver_id;
        $amount = $request->amount;

        // Check if sender is not sending to themselves
        if ($sender->id == $receiverId) {
            throw ValidationException::withMessages([
                'receiver_id' => 'You cannot send money to yourself.',
            ]);
        }

        // Calculate commission (1.5%)
        $commissionFee = round($amount * 0.015, 2);
        $totalDeduction = $amount + $commissionFee;

        // Check if sender has sufficient balance
        if ($sender->balance < $totalDeduction) {
            throw ValidationException::withMessages([
                'amount' => 'Insufficient balance. You need ' . number_format($totalDeduction, 2) . ' (including 1.5% commission).',
            ]);
        }

        // Find receiver
        $receiver = User::findOrFail($receiverId);

        // Perform transaction in database transaction
        DB::beginTransaction();
        try {
            // Deduct from sender
            $sender->balance -= $totalDeduction;
            $sender->save();

            // Add to receiver
            $receiver->balance += $amount;
            $receiver->save();

            // Create transaction record
            $transaction = Transaction::create([
                'sender_id' => $sender->id,
                'receiver_id' => $receiver->id,
                'amount' => $amount,
                'commission_fee' => $commissionFee,
            ]);

            // Load relationships
            $transaction->load(['sender', 'receiver']);

            DB::commit();

            // Broadcast to both sender and receiver
            \Log::info('Broadcasting to sender', ['user_id' => $sender->id, 'channel' => 'private-user.' . $sender->id]);
            broadcast(new TransactionCompleted($transaction, $sender->id));
            
            \Log::info('Broadcasting to receiver', ['user_id' => $receiver->id, 'channel' => 'private-user.' . $receiver->id]);
            broadcast(new TransactionCompleted($transaction, $receiver->id));

            return response()->json([
                'message' => 'Transfer successful',
                'transaction' => $transaction,
                'new_balance' => $sender->balance,
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
