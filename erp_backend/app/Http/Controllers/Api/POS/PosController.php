<?php

namespace App\Http\Controllers\Api\POS;

use App\Http\Controllers\Controller;
use App\Models\POS\PosSession;
use App\Models\POS\PosTransaction;
use Illuminate\Http\Request;

class PosController extends Controller
{
    public function sessions(Request $request)
    {
        $query = PosSession::with('user');
        if ($request->business_id) $query->where('business_id', $request->business_id);
        if ($request->status) $query->where('status', $request->status);
        return response()->json($query->orderByDesc('opened_at')->paginate(20));
    }

    public function openSession(Request $request)
    {
        $request->validate([
            'opening_balance' => 'required|numeric|min:0',
            'business_id' => 'required|exists:businesses,id',
        ]);

        $session = PosSession::create([
            'user_id' => $request->user()->id,
            'opened_at' => now(),
            'opening_balance' => $request->opening_balance,
            'business_id' => $request->business_id,
        ]);

        return response()->json($session, 201);
    }

    public function closeSession(Request $request, PosSession $posSession)
    {
        $request->validate(['closing_balance' => 'required|numeric|min:0']);

        $posSession->update([
            'closed_at' => now(),
            'closing_balance' => $request->closing_balance,
            'total_sales' => $posSession->transactions()->sum('total'),
            'status' => 'closed',
        ]);

        return response()->json($posSession);
    }

    public function showSession(PosSession $posSession)
    {
        return response()->json($posSession->load(['user', 'transactions']));
    }

    // POS Transactions
    public function transactions(Request $request)
    {
        $query = PosTransaction::with('session.user');
        if ($request->pos_session_id) $query->where('pos_session_id', $request->pos_session_id);
        return response()->json($query->orderByDesc('created_at')->paginate(20));
    }

    public function createTransaction(Request $request)
    {
        $request->validate([
            'pos_session_id' => 'required|exists:pos_sessions,id',
            'items' => 'required|array|min:1',
            'total' => 'required|numeric|min:0',
            'payment_method' => 'required|string',
        ]);

        $transaction = PosTransaction::create($request->all());

        return response()->json($transaction, 201);
    }

    public function showTransaction(PosTransaction $posTransaction)
    {
        return response()->json($posTransaction->load('session'));
    }
}
