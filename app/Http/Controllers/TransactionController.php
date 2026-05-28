<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransactionRequest;
use App\Http\Requests\UpdateTransactionRequest;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::withoutGlobalScopes()
            ->where('user_id', Auth::id())
            ->with(['category' => fn($q) => $q->withoutGlobalScopes()]);

        if ($request->filled('search')) {
            $query->where('description', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('wallet')) {
            $query->where('wallet', $request->wallet);
        }
        if ($request->filled('date_from')) {
            $query->where('date', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->where('date', '<=', $request->date_to);
        }

        $transactions = $query->orderByDesc('date')->orderByDesc('created_at')->paginate(15)->withQueryString();
        $categories   = Category::withoutGlobalScopes()->where('user_id', Auth::id())->get();
        $walletBalances = Auth::user()->getWalletBalances();

        return view('transactions.index', compact('transactions', 'categories', 'walletBalances'));
    }

    public function create()
    {
        $categories = Category::withoutGlobalScopes()->where('user_id', Auth::id())->get();
        return view('transactions.create', compact('categories'));
    }

    public function store(StoreTransactionRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id();

        if ($request->hasFile('receipt')) {
            $data['receipt_path'] = $request->file('receipt')
                ->store('receipts/' . Auth::id(), 'private');
        }

        Transaction::withoutGlobalScopes()->create($data);

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil ditambahkan!');
    }

    public function show(Transaction $transaction)
    {
        $this->authorize('view', $transaction);
        $transaction->load(['category' => fn($q) => $q->withoutGlobalScopes()]);
        return view('transactions.show', compact('transaction'));
    }

    public function edit(Transaction $transaction)
    {
        $this->authorize('update', $transaction);
        $categories = Category::withoutGlobalScopes()->where('user_id', Auth::id())->get();
        return view('transactions.edit', compact('transaction', 'categories'));
    }

    public function update(UpdateTransactionRequest $request, Transaction $transaction)
    {
        $this->authorize('update', $transaction);
        $data = $request->validated();

        if ($request->hasFile('receipt')) {
            if ($transaction->receipt_path) {
                Storage::disk('private')->delete($transaction->receipt_path);
            }
            $data['receipt_path'] = $request->file('receipt')
                ->store('receipts/' . Auth::id(), 'private');
        }

        $transaction->update($data);

        return redirect()->route('transactions.show', $transaction)
            ->with('success', 'Transaksi berhasil diperbarui!');
    }

    public function destroy(Transaction $transaction)
    {
        $this->authorize('delete', $transaction);
        $transaction->delete();

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus!');
    }

    public function receipt(Transaction $transaction)
    {
        $this->authorize('view', $transaction);

        if (!$transaction->receipt_path || !Storage::disk('private')->exists($transaction->receipt_path)) {
            abort(404);
        }

        return Storage::disk('private')->response($transaction->receipt_path);
    }
}
