<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Outlet;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $outlets = Outlet::where('is_active', true)->get();

        $expenses = Expense::with(['outlet', 'user'])
            ->when(! $user->isOwner(), fn ($q) => $q->where('outlet_id', $user->outlet_id))
            ->latest('expense_date')
            ->paginate(12);

        return view('expenses.index', compact('expenses', 'outlets'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'outlet_id' => ['required', 'exists:outlets,id'],
            'title' => ['required', 'string', 'max:150'],
            'category' => ['required', 'in:detergen_parfum,listrik_air,gaji,perawatan_mesin,lainnya'],
            'amount' => ['required', 'numeric', 'min:100'],
            'expense_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:300'],
        ]);

        Expense::create(array_merge($validated, ['user_id' => $request->user()->id]));

        return back()->with('success', 'Pengeluaran operasional berhasil dicatat.');
    }
}
