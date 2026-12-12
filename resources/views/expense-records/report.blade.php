@extends('layouts.main')

@section('title', 'Ripoti ya Matumizi')

@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <x-breadcrumbs-with-icons :links="[
            ['label' => 'Dashibodi', 'url' => route('dashboard'), 'icon' => 'bx bx-home'],
            ['label' => 'Rekodi Matumizi', 'url' => route('expense-records.index'), 'icon' => 'bx bx-receipt'],
            ['label' => 'Ripoti ya Matumizi', 'url' => '#', 'icon' => 'bx bx-file']
        ]" />

        <div class="mb-3">
            <h6 class="mb-0 text-uppercase">Ripoti ya Matumizi</h6>
            <p class="mb-0 text-muted small">Weka tarehe ya kuanzia na ya mwisho, kisha vuta matumizi</p>
        </div>

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="GET" action="{{ route('expense-records.report') }}" class="row g-3 align-items-end no-global-submit-guard">
                    <div class="col-md-4">
                        <label for="date_from" class="form-label">Tarehe ya kuanzia <span class="text-danger">*</span></label>
                        <input type="date" name="date_from" id="date_from" class="form-control" value="{{ old('date_from', $dateFrom) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label for="date_to" class="form-label">Tarehe ya mwisho <span class="text-danger">*</span></label>
                        <input type="date" name="date_to" id="date_to" class="form-control" value="{{ old('date_to', $dateTo) }}" required>
                    </div>
                    <div class="col-md-4 d-flex flex-wrap gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-download me-1"></i> Vuta matumizi
                        </button>
                        @if($pulled)
                            <a href="{{ route('expense-records.report.pdf', ['date_from' => $dateFrom, 'date_to' => $dateTo]) }}" class="btn btn-danger">
                                <i class="bx bxs-file-pdf me-1"></i> Export PDF
                            </a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        @if($pulled)
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="mb-0">
                            Matumizi kuanzia {{ \Carbon\Carbon::parse($dateFrom)->format('d/m/Y') }}
                            mpaka {{ \Carbon\Carbon::parse($dateTo)->format('d/m/Y') }}
                        </h6>
                        <span class="fw-semibold">Jumla: {{ number_format($jumla, 2) }}</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Tarehe</th>
                                    <th>Kundi</th>
                                    <th>Maelezo</th>
                                    <th class="text-end">Kiasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($records as $record)
                                    <tr>
                                        <td>{{ $record->expense_date?->format('d/m/Y') }}</td>
                                        <td>{{ $record->group->name ?? '—' }}</td>
                                        <td>{{ $record->description ?: '—' }}</td>
                                        <td class="text-end fw-semibold">{{ number_format((float) $record->amount, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">Hakuna matumizi katika muda huu.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            @if($records->isNotEmpty())
                                <tfoot>
                                    <tr>
                                        <th colspan="3" class="text-end">Jumla</th>
                                        <th class="text-end">{{ number_format($jumla, 2) }}</th>
                                    </tr>
                                </tfoot>
                            @endif
                        </table>
                    </div>
                </div>
            </div>
        @else
            <div class="alert alert-info mb-0">
                Weka tarehe kutoka mpaka lini, kisha bonyeza Vuta matumizi.
            </div>
        @endif
    </div>
</div>
@endsection
