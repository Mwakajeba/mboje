<?php

namespace App\Http\Controllers;

use App\Models\ExpenseGroup;
use App\Models\ExpenseRecord;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;

class ExpenseRecordController extends Controller
{
    public function index(Request $request)
    {
        $companyId = $this->companyId();
        $branchId = $this->branchId();

        if ($request->ajax()) {
            return $this->recordsTable($companyId, $branchId);
        }

        $groups = ExpenseGroup::query()
            ->where('company_id', $companyId)
            ->orderBy('name')
            ->get();

        $jumla = (float) ExpenseRecord::query()
            ->where('company_id', $companyId)
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->sum('amount');

        return view('expense-records.index', compact('groups', 'jumla'));
    }

    public function store(Request $request)
    {
        $companyId = $this->companyId();

        $data = $request->validate([
            'expense_group_id' => [
                'required',
                Rule::exists('expense_groups', 'id')->where(fn ($q) => $q->where('company_id', $companyId)),
            ],
            'expense_date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        ExpenseRecord::create([
            'company_id' => $companyId,
            'branch_id' => $this->branchId(),
            'expense_group_id' => $data['expense_group_id'],
            'expense_date' => $data['expense_date'],
            'amount' => $data['amount'],
            'description' => $data['description'] ?? null,
            'user_id' => auth()->id(),
        ]);

        return redirect()
            ->route('expense-records.index')
            ->with('success', 'Matumizi yamerekodiwa.');
    }

    public function report(Request $request)
    {
        $pulled = $request->filled('date_from') || $request->filled('date_to');
        $dateFrom = null;
        $dateTo = null;
        $records = collect();
        $jumla = 0.0;

        if ($pulled) {
            [$dateFrom, $dateTo] = $this->validatedReportDates($request);
            $records = $this->reportQuery($dateFrom, $dateTo)->get();
            $jumla = (float) $records->sum('amount');
        }

        return view('expense-records.report', compact('pulled', 'dateFrom', 'dateTo', 'records', 'jumla'));
    }

    public function reportPdf(Request $request)
    {
        [$dateFrom, $dateTo] = $this->validatedReportDates($request);
        $records = $this->reportQuery($dateFrom, $dateTo)->get();
        $jumla = (float) $records->sum('amount');
        $company = auth()->user()->company;

        $pdf = Pdf::loadView('expense-records.report-pdf', compact(
            'records',
            'jumla',
            'dateFrom',
            'dateTo',
            'company'
        ))->setPaper('a4', 'portrait');

        $fileName = 'ripoti-matumizi-'.$dateFrom.'-'.$dateTo.'.pdf';

        return $pdf->download($fileName);
    }

    public function destroy(Request $request, ExpenseRecord $expenseRecord)
    {
        abort_unless((int) $expenseRecord->company_id === $this->companyId(), 404);

        $branchId = $this->branchId();
        if ($branchId && (int) $expenseRecord->branch_id !== $branchId) {
            abort(404);
        }

        $expenseRecord->delete();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Rekodi ya matumizi imefutwa.',
            ]);
        }

        return redirect()
            ->route('expense-records.index')
            ->with('success', 'Rekodi ya matumizi imefutwa.');
    }

    private function recordsTable(int $companyId, ?int $branchId)
    {
        $query = ExpenseRecord::query()
            ->with('group')
            ->where('company_id', $companyId)
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId));

        return DataTables::of($query)
            ->addColumn('group_name', function ($row) {
                return e($row->group->name ?? '—');
            })
            ->filterColumn('group_name', function ($query, $keyword) {
                $query->whereHas('group', function ($q) use ($keyword) {
                    $q->where('name', 'like', '%'.$keyword.'%');
                });
            })
            ->orderColumn('group_name', function ($query, $order) {
                $query->orderBy(
                    ExpenseGroup::query()
                        ->select('name')
                        ->whereColumn('expense_groups.id', 'expense_records.expense_group_id'),
                    $order
                );
            })
            ->editColumn('expense_date', function ($row) {
                return $row->expense_date ? $row->expense_date->format('d/m/Y') : '—';
            })
            ->editColumn('description', function ($row) {
                return e($row->description ?: '—');
            })
            ->editColumn('amount', function ($row) {
                return number_format((float) $row->amount, 2);
            })
            ->addColumn('action', function ($row) {
                $url = route('expense-records.destroy', $row->id);

                return '<button type="button" class="btn btn-sm btn-outline-danger delete-expense" data-url="'.e($url).'">Futa</button>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    private function validatedReportDates(Request $request): array
    {
        $data = $request->validate([
            'date_from' => ['required', 'date'],
            'date_to' => ['required', 'date', 'after_or_equal:date_from'],
        ], [
            'date_from.required' => 'Chagua tarehe ya kuanzia.',
            'date_to.required' => 'Chagua tarehe ya mwisho.',
            'date_to.after_or_equal' => 'Tarehe ya mwisho isiwe kabla ya tarehe ya kuanzia.',
        ]);

        return [$data['date_from'], $data['date_to']];
    }

    private function reportQuery(string $dateFrom, string $dateTo)
    {
        $companyId = $this->companyId();
        $branchId = $this->branchId();

        return ExpenseRecord::query()
            ->with('group')
            ->where('company_id', $companyId)
            ->when($branchId, fn ($q) => $q->where('branch_id', $branchId))
            ->whereDate('expense_date', '>=', $dateFrom)
            ->whereDate('expense_date', '<=', $dateTo)
            ->orderBy('expense_date')
            ->orderBy('id');
    }

    private function companyId(): int
    {
        $companyId = auth()->user()->company_id;

        abort_unless($companyId, 403);

        return (int) $companyId;
    }

    private function branchId(): ?int
    {
        $branchId = session('branch_id') ?? auth()->user()->branch_id;

        return $branchId ? (int) $branchId : null;
    }
}
