<?php

namespace App\Http\Controllers;

use App\Models\Budget;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BudgetController extends Controller
{
    public function index()
    {
        $year = date('Y');

        $budgets = Budget::with('user')->orderBy('created_at', 'desc')->get();

        // sums for current year
        $income_khr = Budget::where('budget_year', $year)
            ->where('budget_type', 'income')
            ->sum('budget_amount_khr');

        $income_usd = Budget::where('budget_year', $year)
            ->where('budget_type', 'income')
            ->sum('budget_amount_usd');

        $expend_khr = Budget::where('budget_year', $year)
            ->where('budget_type', 'expend')
            ->sum('budget_amount_khr');

        $expend_usd = Budget::where('budget_year', $year)
            ->where('budget_type', 'expend')
            ->sum('budget_amount_usd');

        $balance_khr = $income_khr - $expend_khr;
        $balance_usd = $income_usd - $expend_usd;

        return view('Admin.budget.budget', compact(
            'budgets',
            'year',
            'income_khr',
            'income_usd',
            'expend_khr',
            'expend_usd',
            'balance_khr',
            'balance_usd'
        ));
    }

    public function create()
    {
        return view('Admin.budget.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'budget_type' => 'required|in:income,expend',
            'budget_title' => 'required|string|max:255',
            'budget_date' => 'required|date',
            'budget_year' => 'nullable|digits:4',
            'budget_description' => 'nullable|string',
            'budget_amount_khr' => 'nullable|numeric',
            'budget_amount_usd' => 'nullable|numeric',
            'budget_attach' => 'nullable|file|mimes:pdf,jpg,jpeg,png,xlsx,xls,doc,docx|max:5120',
            'holder' => 'required|string|max:255',
            'created_by' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('budget_attach')) {
            $path = $request->file('budget_attach')->store('budget', 'public');
            $data['budget_attach'] = $path;
        }

        // generate id_reference like 20251201IN0001 or 20251201EX0001
        $date = $data['budget_date'];
        $prefix = date('Ymd', strtotime($date)) . ($data['budget_type'] === 'income' ? 'IN' : 'EX');
        $last = Budget::where('id_reference', 'like', $prefix . '%')->orderBy('id', 'desc')->first();
        $seq = 1;
        if ($last && is_string($last->id_reference) && strlen($last->id_reference) >= 4) {
            $lastSeq = intval(substr($last->id_reference, -4));
            $seq = $lastSeq + 1;
        }
        $data['id_reference'] = $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);

        // ensure budget_year present
        $data['budget_year'] = $data['budget_year'] ?? date('Y', strtotime($date));

        // prefer explicit created_by, otherwise use authenticated user id
        if (empty($data['created_by'])) {
            $data['created_by'] = $request->user()?->id ? (string)$request->user()->id : null;
        }

        Budget::create($data);

        return redirect()->route('budgets.index')->with('success', 'Budget created.');
    }

    public function show(Budget $budget)
    {
        return view('Admin.budget.show', compact('budget'));
    }

    public function edit(Budget $budget)
    {
        return view('Admin.budget.edit', compact('budget'));
    }

    public function update(Request $request, Budget $budget)
    {
        $data = $request->validate([
            'budget_type' => 'required|in:income,expend',
            'budget_title' => 'required|string|max:255',
            'budget_date' => 'required|date',
            'budget_year' => 'nullable|digits:4',
            'budget_description' => 'nullable|string',
            'budget_amount_khr' => 'nullable|numeric',
            'budget_amount_usd' => 'nullable|numeric',
            'budget_attach' => 'nullable|file|mimes:pdf,jpg,jpeg,png,xlsx,xls,doc,docx|max:5120',
            'holder' => 'required|string|max:255',
            'created_by' => 'nullable|string|max:255',
        ]);

        if ($request->hasFile('budget_attach')) {
            if ($budget->budget_attach) {
                Storage::disk('public')->delete($budget->budget_attach);
            }
            $path = $request->file('budget_attach')->store('budget', 'public');
            $data['budget_attach'] = $path;
        }

        // keep existing id_reference and budget_year unless provided
        $data['budget_year'] = $data['budget_year'] ?? date('Y', strtotime($data['budget_date']));

        $budget->update($data);

        return redirect()->route('budgets.index')->with('success', 'Budget updated.');
    }

    public function destroy(Budget $budget)
    {
        $budget->delete();
        return redirect()->route('budgets.index')->with('success', 'Budget deleted.');
    }
}
