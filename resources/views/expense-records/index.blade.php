@extends('layouts.main')

@section('title', 'Rekodi Matumizi')

@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <x-breadcrumbs-with-icons :links="[
            ['label' => 'Dashibodi', 'url' => route('dashboard'), 'icon' => 'bx bx-home'],
            ['label' => 'Rekodi Matumizi', 'url' => '#', 'icon' => 'bx bx-receipt']
        ]" />

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h6 class="mb-0 text-uppercase">Rekodi Matumizi</h6>
                <p class="mb-0 text-muted small">Chagua kundi, tarehe, kisha ingiza kiasi na maelezo</p>
            </div>
            <a href="{{ route('expense-groups.index') }}" class="btn btn-outline-primary btn-sm">
                <i class="bx bx-category me-1"></i> Makundi ya Matumizi
            </a>
        </div>

        <div class="row g-3">
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="mb-3">Matumizi mapya</h6>

                        @if($groups->isEmpty())
                            <div class="alert alert-warning">
                                Hakuna kundi bado.
                                <a href="{{ route('expense-groups.index') }}">Unda kundi la matumizi</a>
                                kwanza, mfano Umeme.
                            </div>
                            <a href="{{ route('expense-records.report') }}" class="btn btn-outline-secondary">
                                <i class="bx bx-file me-1"></i> Ripoti ya matumizi
                            </a>
                        @else
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('expense-records.store') }}">
                                @csrf
                                <div class="mb-3">
                                    <label for="expense_group_id" class="form-label">Kundi <span class="text-danger">*</span></label>
                                    <select name="expense_group_id" id="expense_group_id" class="form-select" required>
                                        <option value="">Chagua kundi</option>
                                        @foreach($groups as $group)
                                            <option value="{{ $group->id }}" {{ (string) old('expense_group_id') === (string) $group->id ? 'selected' : '' }}>
                                                {{ $group->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="expense_date" class="form-label">Tarehe <span class="text-danger">*</span></label>
                                    <input type="date" name="expense_date" id="expense_date" class="form-control" value="{{ old('expense_date', now()->toDateString()) }}" required>
                                </div>
                                <div class="mb-3">
                                    <label for="amount" class="form-label">Kiasi <span class="text-danger">*</span></label>
                                    <input type="number" name="amount" id="amount" class="form-control" value="{{ old('amount') }}" min="0.01" step="0.01" placeholder="0.00" required>
                                </div>
                                <div class="mb-3">
                                    <label for="description" class="form-label">Maelezo</label>
                                    <textarea name="description" id="description" class="form-control" rows="3" placeholder="Maelezo ya matumizi">{{ old('description') }}</textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bx bx-save me-1"></i> Hifadhi matumizi
                                </button>
                                <a href="{{ route('expense-records.report') }}" class="btn btn-outline-secondary ms-1">
                                    <i class="bx bx-file me-1"></i> Ripoti ya matumizi
                                </a>
                            </form>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="mb-0">Matumizi yaliyorekodiwa</h6>
                            <span class="fw-semibold">Jumla: {{ number_format($jumla, 2) }}</span>
                        </div>
                        <div class="table-responsive">
                            <table id="expenseRecordsTable" class="table table-striped table-bordered align-middle" style="width:100%">
                                <thead>
                                    <tr>
                                        <th>Tarehe</th>
                                        <th>Kundi</th>
                                        <th>Maelezo</th>
                                        <th class="text-end">Kiasi</th>
                                        <th></th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script nonce="{{ $cspNonce ?? '' }}">
$(document).ready(function () {
    var table = $('#expenseRecordsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route('expense-records.index') }}',
            type: 'GET'
        },
        columns: [
            { data: 'expense_date', name: 'expense_date' },
            { data: 'group_name', name: 'group_name' },
            { data: 'description', name: 'description' },
            { data: 'amount', name: 'amount', className: 'text-end fw-semibold' },
            { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-end' }
        ],
        order: [[0, 'desc']],
        pageLength: 25,
        responsive: true,
        language: {
            processing: '<div class="d-flex justify-content-center"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Inapakia...</span></div></div>',
            search: '',
            searchPlaceholder: 'Tafuta matumizi...',
            lengthMenu: 'Onyesha _MENU_ kwa ukurasa',
            info: 'Inaonyesha _START_ hadi _END_ kati ya _TOTAL_',
            infoEmpty: 'Inaonyesha 0 hadi 0 kati ya 0',
            infoFiltered: '(kuchujwa kutoka _MAX_ jumla)',
            emptyTable: 'Bado hakuna matumizi yaliyorekodiwa.',
            zeroRecords: 'Hakuna rekodi zinazolingana',
            paginate: {
                first: 'Kwanza',
                last: 'Mwisho',
                next: 'Ijayo',
                previous: 'Iliyotangulia'
            }
        }
    });

    $(document).on('click', '.delete-expense', function () {
        var url = $(this).data('url');
        Swal.fire({
            title: 'Futa rekodi?',
            text: 'Rekodi hii ya matumizi itafutwa.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonText: 'Ghairi',
            confirmButtonText: 'Futa'
        }).then(function (result) {
            if (!result.isConfirmed) {
                return;
            }
            $.ajax({
                url: url,
                type: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function () {
                    table.ajax.reload(null, false);
                    Swal.fire({
                        icon: 'success',
                        title: 'Imefutwa',
                        timer: 1400,
                        showConfirmButton: false
                    });
                },
                error: function () {
                    Swal.fire('Imeshindwa', 'Rekodi haikufutwa.', 'error');
                }
            });
        });
    });
});
</script>
@endpush
