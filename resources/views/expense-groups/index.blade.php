@extends('layouts.main')

@section('title', 'Makundi ya Matumizi')

@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <x-breadcrumbs-with-icons :links="[
            ['label' => 'Dashibodi', 'url' => route('dashboard'), 'icon' => 'bx bx-home'],
            ['label' => 'Makundi ya Matumizi', 'url' => '#', 'icon' => 'bx bx-category']
        ]" />

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h6 class="mb-0 text-uppercase">Makundi ya Matumizi</h6>
                <p class="mb-0 text-muted small">Andika jina na maelezo ya kundi, mfano Umeme</p>
            </div>
            <a href="{{ route('expense-records.index') }}" class="btn btn-outline-primary btn-sm">
                <i class="bx bx-receipt me-1"></i> Rekodi Matumizi
            </a>
        </div>

        <div class="row g-3">
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="mb-3">Kundi jipya</h6>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('expense-groups.store') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="name" class="form-label">Jina la kundi <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" placeholder="Mfano: Umeme" required>
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Maelezo</label>
                                <textarea name="description" id="description" class="form-control" rows="3" placeholder="Maelezo ya kundi la matumizi">{{ old('description') }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-save me-1"></i> Hifadhi kundi
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="mb-3">Makundi yaliyopo</h6>
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Jina</th>
                                        <th>Maelezo</th>
                                        <th class="text-end">Matumizi</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($groups as $group)
                                        <tr>
                                            <td class="fw-semibold">{{ $group->name }}</td>
                                            <td class="text-muted">{{ $group->description ?: '—' }}</td>
                                            <td class="text-end">{{ $group->records_count }}</td>
                                            <td class="text-end text-nowrap">
                                                <a href="{{ route('expense-groups.edit', $group) }}" class="btn btn-sm btn-outline-warning">Badili</a>
                                                <form action="{{ route('expense-groups.destroy', $group) }}" method="POST" class="d-inline" onsubmit="return confirm('Futa kundi hili?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">Futa</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-muted text-center py-4">Bado hakuna makundi. Anza kwa kuandika jina, mfano Umeme.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
