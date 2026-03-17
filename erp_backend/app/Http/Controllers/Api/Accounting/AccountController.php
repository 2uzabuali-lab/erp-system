<?php

namespace App\Http\Controllers\Api\Accounting;

use App\Http\Controllers\Controller;
use App\Models\Accounting\Account;
use App\Models\Accounting\Transaction;
use App\Models\Accounting\Invoice;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function index(Request $request)
    {
        $query = Account::with('children');
        if ($request->business_id) $query->where('business_id', $request->business_id);
        if ($request->type) $query->where('type', $request->type);
        return response()->json($query->whereNull('parent_id')->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'type' => 'required|in:asset,liability,equity,revenue,expense',
            'business_id' => 'required|exists:businesses,id',
        ]);
        return response()->json(Account::create($request->all()), 201);
    }

    public function show(Account $account)
    {
        return response()->json($account->load(['children', 'transactions']));
    }

    public function update(Request $request, Account $account)
    {
        $account->update($request->all());
        return response()->json($account);
    }

    public function destroy(Account $account)
    {
        $account->delete();
        return response()->json(['message' => 'Deleted']);
    }

    // Transactions
    public function transactions(Request $request)
    {
        $query = Transaction::with(['account', 'createdBy']);
        if ($request->account_id) $query->where('account_id', $request->account_id);
        if ($request->type) $query->where('type', $request->type);
        if ($request->from) $query->whereDate('date', '>=', $request->from);
        if ($request->to) $query->whereDate('date', '<=', $request->to);
        return response()->json($query->orderByDesc('date')->paginate(20));
    }

    public function storeTransaction(Request $request)
    {
        $request->validate([
            'account_id' => 'required|exists:accounts,id',
            'type' => 'required|in:debit,credit',
            'amount' => 'required|numeric|min:0',
            'date' => 'required|date',
        ]);

        $data = $request->all();
        $data['created_by'] = $request->user()?->id;
        $transaction = Transaction::create($data);

        $account = Account::find($request->account_id);
        if ($request->type === 'debit') {
            $account->increment('balance', $request->amount);
        } else {
            $account->decrement('balance', $request->amount);
        }

        return response()->json($transaction->load('account'), 201);
    }

    // Invoices
    public function invoices(Request $request)
    {
        $query = Invoice::query();
        if ($request->business_id) $query->where('business_id', $request->business_id);
        if ($request->type) $query->where('type', $request->type);
        if ($request->status) $query->where('status', $request->status);
        return response()->json($query->orderByDesc('created_at')->paginate(20));
    }

    public function storeInvoice(Request $request)
    {
        $request->validate([
            'type' => 'required|in:sales,purchase',
            'total' => 'required|numeric|min:0',
            'business_id' => 'required|exists:businesses,id',
        ]);

        $data = $request->all();
        $data['invoice_number'] = ($request->type === 'sales' ? 'SINV' : 'PINV') . '-' . date('Ymd') . '-' . str_pad(Invoice::whereDate('created_at', today())->count() + 1, 4, '0', STR_PAD_LEFT);

        return response()->json(Invoice::create($data), 201);
    }

    public function updateInvoice(Request $request, Invoice $invoice)
    {
        $invoice->update($request->all());
        return response()->json($invoice);
    }
}
