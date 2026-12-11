@extends('layouts.main')

@section('title', 'Badili Kundi la Matumizi')

@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <x-breadcrumbs-with-icons :links="[
            ['label' => 'Dashibodi', 'url' => route('dashboard'), 'icon' => 'bx bx-home'],
            ['label' => 'Makundi ya Matumizi', 'url' => route('expense-groups.index'), 'icon' => 'bx bx-category'],
            ['label' => 'Badili', 'url' => '#', 'icon' => 'bx bx-edit']
        ]" />

        <h6 class="mb-3 text-uppercase">Badili kundi la matumizi</h6>

        <div class="card border-0 shadow-sm">
            <div class="card-body" style="max-width: 640px">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('expense-groups.update', $expenseGroup) }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="name" class="form-label">Jina la kundi <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $expenseGroup->name) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Maelezo</label>
                        <textarea name="description" id="description" class="form-control" rows="3">{{ old('description', $expenseGroup->description) }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Hifadhi mabadiliko</button>
                    <a href="{{ route('expense-groups.index') }}" class="btn btn-light">Rudi</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
