@extends('layouts.main')

@section('title', 'Matukio')

@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <x-breadcrumbs-with-icons :links="[
            ['label' => 'Dashibodi', 'url' => route('dashboard'), 'icon' => 'bx bx-home'],
            ['label' => 'Matukio', 'url' => '#', 'icon' => 'bx bx-history']
        ]" />

        <div class="mb-3">
            <h6 class="mb-0 text-uppercase">Matukio katika mfumo</h6>
            <p class="mb-0 text-muted small">Chagua tarehe ya kuanzia na ya mwisho ili kuona idadi ya matukio</p>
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

                <form method="GET" action="{{ route('system-events.index') }}" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label for="date_from" class="form-label">Tarehe ya kuanzia <span class="text-danger">*</span></label>
                        <input type="date" name="date_from" id="date_from" class="form-control" value="{{ old('date_from', $dateFrom) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label for="date_to" class="form-label">Tarehe ya mwisho <span class="text-danger">*</span></label>
                        <input type="date" name="date_to" id="date_to" class="form-control" value="{{ old('date_to', $dateTo) }}" required>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bx bx-search me-1"></i> Onyesha idadi
                        </button>
                    </div>
                </form>
            </div>
        </div>

        @if($searched && $idadi !== null)
            <div class="card border-0 shadow-sm mb-3" style="border-left: 4px solid #6f42c1 !important">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small text-uppercase">Idadi ya matukio</div>
                        <div class="fs-2 fw-bold" style="color: #6f42c1">{{ number_format($idadi) }}</div>
                        <div class="small text-muted">
                            Kuanzia {{ \Carbon\Carbon::parse($dateFrom)->format('d/m/Y') }}
                            mpaka {{ \Carbon\Carbon::parse($dateTo)->format('d/m/Y') }}
                        </div>
                    </div>
                    <span class="dash-icon" style="background: #f3e8ff; color: #6f42c1; width: 42px; height: 42px; border-radius: 10px; display: inline-flex; align-items: center; justify-content: center; font-size: 22px;">
                        <i class="bx bx-history"></i>
                    </span>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="mb-3">Orodha ya matukio</h6>
                    <div class="table-responsive">
                        <table id="systemEventsTable" class="table table-striped table-bordered align-middle" style="width:100%">
                            <thead>
                                <tr>
                                    <th>Tarehe</th>
                                    <th>Mtumiaji</th>
                                    <th>Kitendo</th>
                                    <th>Maelezo</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        @else
            <div class="alert alert-info mb-0">
                Chagua unataka matukio ya toka lini mpaka lini, kisha bonyeza Onyesha idadi.
            </div>
        @endif
    </div>
</div>
@endsection

@if($searched && $idadi !== null)
@push('scripts')
<script nonce="{{ $cspNonce ?? '' }}">
$(document).ready(function () {
    $('#systemEventsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: @json(route('system-events.index')),
            type: 'GET',
            data: function (d) {
                d.date_from = @json($dateFrom);
                d.date_to = @json($dateTo);
            }
        },
        columns: [
            { data: 'activity_time', name: 'activity_time' },
            { data: 'user_name', name: 'user_name' },
            { data: 'action', name: 'action' },
            { data: 'description', name: 'description' }
        ],
        order: [[0, 'desc']],
        pageLength: 25,
        language: {
            processing: '<div class="d-flex justify-content-center"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Inapakia...</span></div></div>',
            search: '',
            searchPlaceholder: 'Tafuta matukio...',
            lengthMenu: 'Onyesha _MENU_ kwa ukurasa',
            info: 'Inaonyesha _START_ hadi _END_ kati ya _TOTAL_',
            infoEmpty: 'Hakuna matukio katika muda huu',
            infoFiltered: '(kuchujwa kutoka _MAX_ jumla)',
            emptyTable: 'Hakuna matukio katika muda huu.',
            zeroRecords: 'Hakuna rekodi zinazolingana',
            paginate: {
                first: 'Kwanza',
                last: 'Mwisho',
                next: 'Ijayo',
                previous: 'Iliyotangulia'
            }
        }
    });
});
</script>
@endpush
@endif
