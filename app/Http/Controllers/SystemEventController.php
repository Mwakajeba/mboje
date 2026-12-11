<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class SystemEventController extends Controller
{
    public function index(Request $request)
    {
        $companyId = $this->companyId();
        $searched = $request->filled('date_from') || $request->filled('date_to');
        $dateFrom = null;
        $dateTo = null;
        $idadi = null;

        if ($searched) {
            $data = $request->validate([
                'date_from' => ['required', 'date'],
                'date_to' => ['required', 'date', 'after_or_equal:date_from'],
            ], [
                'date_from.required' => 'Chagua tarehe ya kuanzia.',
                'date_to.required' => 'Chagua tarehe ya mwisho.',
                'date_to.after_or_equal' => 'Tarehe ya mwisho isiwe kabla ya tarehe ya kuanzia.',
            ]);

            $dateFrom = $data['date_from'];
            $dateTo = $data['date_to'];

            if ($request->ajax() || $request->has('draw')) {
                return $this->eventsTable($companyId, $dateFrom, $dateTo);
            }

            $idadi = $this->eventsQuery($companyId, $dateFrom, $dateTo)->count();
        }

        return view('system-events.index', compact('searched', 'dateFrom', 'dateTo', 'idadi'));
    }

    private function eventsTable(int $companyId, string $dateFrom, string $dateTo)
    {
        $query = $this->eventsQuery($companyId, $dateFrom, $dateTo)->with('user');

        return DataTables::of($query)
            ->addColumn('user_name', function (ActivityLog $log) {
                return e($log->user->name ?? '—');
            })
            ->editColumn('activity_time', function (ActivityLog $log) {
                return optional($log->activity_time)->format('d/m/Y H:i:s')
                    ?? optional($log->created_at)->format('d/m/Y H:i:s');
            })
            ->editColumn('action', function (ActivityLog $log) {
                return e($this->actionLabel($log->action));
            })
            ->editColumn('description', function (ActivityLog $log) {
                return e($log->description ?: '—');
            })
            ->filterColumn('user_name', function ($query, $keyword) {
                $query->whereHas('user', function ($q) use ($keyword) {
                    $q->where('name', 'like', '%'.$keyword.'%');
                });
            })
            ->orderColumn('activity_time', function ($query, $order) {
                $query->orderBy('activity_time', $order)->orderBy('id', $order);
            })
            ->make(true);
    }

    private function eventsQuery(int $companyId, string $dateFrom, string $dateTo)
    {
        return ActivityLog::query()
            ->where('company_id', $companyId)
            ->whereDate('activity_time', '>=', $dateFrom)
            ->whereDate('activity_time', '<=', $dateTo);
    }

    private function actionLabel(?string $action): string
    {
        return match ($action) {
            'create' => 'Kuunda',
            'update' => 'Kubadili',
            'delete' => 'Kufuta',
            default => $action ? ucfirst(str_replace('_', ' ', $action)) : '—',
        };
    }

    private function companyId(): int
    {
        $companyId = auth()->user()->company_id;

        abort_unless($companyId, 403);

        return (int) $companyId;
    }
}
