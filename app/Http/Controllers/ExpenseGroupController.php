<?php

namespace App\Http\Controllers;

use App\Models\ExpenseGroup;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ExpenseGroupController extends Controller
{
    public function index()
    {
        $companyId = $this->companyId();

        $groups = ExpenseGroup::query()
            ->where('company_id', $companyId)
            ->withCount('records')
            ->orderBy('name')
            ->get();

        return view('expense-groups.index', compact('groups'));
    }

    public function store(Request $request)
    {
        $companyId = $this->companyId();

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('expense_groups', 'name')->where(fn ($q) => $q->where('company_id', $companyId)),
            ],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        ExpenseGroup::create([
            'company_id' => $companyId,
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'user_id' => auth()->id(),
        ]);

        return redirect()
            ->route('expense-groups.index')
            ->with('success', 'Kundi la matumizi limesajiliwa.');
    }

    public function edit(ExpenseGroup $expenseGroup)
    {
        $this->authorizeGroup($expenseGroup);

        return view('expense-groups.edit', compact('expenseGroup'));
    }

    public function update(Request $request, ExpenseGroup $expenseGroup)
    {
        $this->authorizeGroup($expenseGroup);
        $companyId = $this->companyId();

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('expense_groups', 'name')
                    ->where(fn ($q) => $q->where('company_id', $companyId))
                    ->ignore($expenseGroup->id),
            ],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $expenseGroup->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
        ]);

        return redirect()
            ->route('expense-groups.index')
            ->with('success', 'Kundi la matumizi limebadilishwa.');
    }

    public function destroy(ExpenseGroup $expenseGroup)
    {
        $this->authorizeGroup($expenseGroup);

        if ($expenseGroup->records()->exists()) {
            return redirect()
                ->route('expense-groups.index')
                ->with('error', 'Huwezi kufuta kundi hili kwa sababu lina matumizi yaliyorekodiwa.');
        }

        $expenseGroup->delete();

        return redirect()
            ->route('expense-groups.index')
            ->with('success', 'Kundi la matumizi limefutwa.');
    }

    private function companyId(): int
    {
        $companyId = auth()->user()->company_id;

        abort_unless($companyId, 403);

        return (int) $companyId;
    }

    private function authorizeGroup(ExpenseGroup $expenseGroup): void
    {
        abort_unless((int) $expenseGroup->company_id === $this->companyId(), 404);
    }
}
