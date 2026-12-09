<?php

namespace App\Http\Controllers;

use App\Http\Requests\TransactionRequest;
use App\Models\Category;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function create(Request $request): View
    {
        // ?month=2026-10 で来たら、その月の1日ではなく「今日 or その月末」を初期値にする
        $defaultDate = now()->toDateString();
        if (preg_match('/^\d{4}-\d{2}$/', (string) $request->query('month'))) {
            $m = Carbon::createFromFormat('!Y-m', $request->query('month'));
            if (! $m->isSameMonth(now())) {
                $defaultDate = $m->endOfMonth()->toDateString();
            }
        }

        return view('transactions.create', [
            'transaction' => new Transaction([
                'date' => $defaultDate,
                'type' => Transaction::EXPENSE,
            ]),
            'categories' => Category::orderBy('type', 'desc')->orderBy('id')->get(),
        ]);
    }

    public function store(TransactionRequest $request): RedirectResponse
    {
        $transaction = Transaction::create([
            ...$request->validated(),
            'user_id' => $request->user()->id,
        ]);

        return $this->backToMonth($transaction, '登録しました。');
    }

    public function edit(Request $request, Transaction $transaction): View
    {
        $this->ensureOwner($request, $transaction);

        return view('transactions.edit', [
            'transaction' => $transaction,
            'categories' => Category::orderBy('type', 'desc')->orderBy('id')->get(),
        ]);
    }

    public function update(TransactionRequest $request, Transaction $transaction): RedirectResponse
    {
        $this->ensureOwner($request, $transaction);

        $transaction->update($request->validated());

        return $this->backToMonth($transaction, '更新しました。');
    }

    public function destroy(Request $request, Transaction $transaction): RedirectResponse
    {
        $this->ensureOwner($request, $transaction);

        $transaction->delete();

        return $this->backToMonth($transaction, '削除しました。');
    }

    /** 他のユーザーの取引は、存在しないものとして404にする（IDを変えてのアクセス対策） */
    private function ensureOwner(Request $request, Transaction $transaction): void
    {
        abort_unless((int) $transaction->user_id === (int) $request->user()->id, 404);
    }

    private function backToMonth(Transaction $transaction, string $message): RedirectResponse
    {
        return redirect()
            ->route('months.show', ['month' => $transaction->date->format('Y-m')])
            ->with('status', $message);
    }
}
