@extends('layouts.main')

@section('title', 'Purchase Management')

@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <x-breadcrumbs-with-icons :links="[
            ['label' => 'Dashboard', 'url' => route('dashboard'), 'icon' => 'bx bx-home'],
            ['label' => 'Purchase Management', 'url' => '#', 'icon' => 'bx bx-purchase-tag']
        ]" />
        <h6 class="mb-0 text-uppercase">PURCHASE MANAGEMENT</h6>
        <hr />

        {{-- Purchase Statistics (hidden — uncomment when needed)
        <div class="row">
            <div class="col-12 col-lg-8">
                <div class="card border-top border-0 border-4 border-primary">
                    <div class="card-body p-5">
                        <div class="card-title d-flex align-items-center">
                            <div><i class="bx bx-purchase-tag me-1 font-22 text-primary"></i></div>
                            <h5 class="mb-0 text-primary">Purchase Statistics</h5>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="card radius-10 bg-primary">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="">
                                                <p class="mb-1 text-white">Total Quotations</p>
                                                <h4 class="text-white">{{ \App\Models\Purchase\PurchaseQuotation::when(auth()->user()->branch_id, fn($q) => $q->where('branch_id', auth()->user()->branch_id))->count() }}</h4>
                                                <small class="text-white-50">Branch: {{ auth()->user()->branch->name ?? 'N/A' }}</small>
                                            </div>
                                            <div class="ms-auto fs-1 text-white"><i class="bx bx-file-blank"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card radius-10 bg-success">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="">
                                                <p class="mb-1 text-white">Accepted</p>
                                                <h4 class="text-white">{{ \App\Models\Purchase\PurchaseQuotation::when(auth()->user()->branch_id, fn($q) => $q->where('branch_id', auth()->user()->branch_id))->where('status', 'approved')->count() }}</h4>
                                            </div>
                                            <div class="ms-auto fs-1 text-white"><i class="bx bx-check-circle"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card radius-10 bg-warning">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="">
                                                <p class="mb-1 text-white">Draft</p>
                                                <h4 class="text-white">{{ \App\Models\Purchase\PurchaseQuotation::when(auth()->user()->branch_id, fn($q) => $q->where('branch_id', auth()->user()->branch_id))->where('status', 'draft')->count() }}</h4>
                                                <small class="text-white-50">Branch: {{ auth()->user()->branch->name ?? 'N/A' }}</small>
                                            </div>
                                            <div class="ms-auto fs-1 text-white"><i class="bx bx-edit"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="card radius-10 bg-info">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="">
                                                <p class="mb-1 text-white">This Month</p>
                                                <h4 class="text-white">{{ \App\Models\Purchase\PurchaseQuotation::when(auth()->user()->branch_id, fn($q) => $q->where('branch_id', auth()->user()->branch_id))->whereMonth('start_date', now()->month)->whereYear('start_date', now()->year)->count() }}</h4>
                                            </div>
                                            <div class="ms-auto fs-1 text-white"><i class="bx bx-calendar"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-4">
                <div class="card border-top border-0 border-4 border-success">
                    <div class="card-body p-5">
                        <div class="card-title d-flex align-items-center">
                            <div><i class="bx bx-trending-up me-1 font-22 text-success"></i></div>
                            <h5 class="mb-0 text-success">Purchase Analytics</h5>
                        </div>
                        <hr>
                        <div class="d-grid gap-2">
                            <div class="row text-center mb-3">
                                <div class="col-6">
                                    <h4 class="text-success mb-1">{{ \App\Models\Bill::whereMonth('created_at', now()->month)->count() }}</h4>
                                    <small class="text-muted">Bills</small>
                                </div>
                                <div class="col-6">
                                    <h4 class="text-primary mb-1">{{ \App\Models\Purchase\PurchaseOrder::when(auth()->user()->branch_id, fn($q) => $q->where('branch_id', auth()->user()->branch_id))->whereMonth('order_date', now()->month)->whereYear('order_date', now()->year)->count() }}</h4>
                                    <small class="text-muted">Orders</small>
                                </div>
                            </div>
                            <div class="row text-center mb-3">
                                <div class="col-6">
                                    @php
                                        $cashPurchaseBranchId = session('branch_id') ?? auth()->user()->branch_id;
                                    @endphp
                                    <h4 class="text-success mb-1">{{ \App\Models\Purchase\CashPurchase::where('company_id', auth()->user()->company_id)->when($cashPurchaseBranchId, fn($q) => $q->where('branch_id', $cashPurchaseBranchId))->count() }}</h4>
                                    <small class="text-muted">Cash Purchases</small>
                                </div>
                                <div class="col-6">
                                    <h4 class="text-info mb-1">{{ \App\Models\Purchase\GoodsReceipt::when(auth()->user()->branch_id, fn($q) => $q->where('branch_id', auth()->user()->branch_id))->count() }}</h4>
                                    <small class="text-muted">Goods Receipts</small>
                                </div>
                            </div>
                            <div class="row text-center mb-3">
                                <div class="col-6">
                                    <h4 class="text-warning mb-1">{{ \App\Models\Purchase\DebitNote::when(auth()->user()->branch_id, fn($q) => $q->where('branch_id', auth()->user()->branch_id))->count() }}</h4>
                                    <small class="text-muted">Debit Notes</small>
                                </div>
                                <div class="col-6">
                                    <h4 class="text-purple mb-1">{{ \App\Models\Bill::count() }}</h4>
                                    <small class="text-muted">Bills</small>
                                </div>
                            </div>
                            <div class="text-center mb-3">
                                <h4 class="text-warning mb-1">{{ \App\Models\Purchase\PurchaseQuotation::when(auth()->user()->branch_id, fn($q) => $q->where('branch_id', auth()->user()->branch_id))->whereMonth('start_date', now()->month)->count() }}</h4>
                                <small class="text-muted">Quotations This Month</small>
                            </div>
                            <hr>
                            @can('view purchases')
                            <a href="{{ route('purchases.reports.index') }}" class="btn btn-primary">
                                <i class="bx bx-bar-chart me-1"></i> View Purchase Reports
                            </a>
                            @endcan
                            <a href="{{ route('accounting.bill-purchases') }}" class="btn btn-success">
                                <i class="bx bx-bar-chart me-1"></i> View Bill Reports
                            </a>
                            <a href="{{ route('accounting.suppliers.index') }}" class="btn btn-outline-success">
                                <i class="bx bx-group me-1"></i> Supplier Analytics
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        --}}

        <!-- Purchase Flow Modules -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title d-flex align-items-center">
                            <div><i class="bx bx-grid me-1 font-22 text-primary"></i></div>
                            <h5 class="mb-0 text-primary">Usimamizi wa Mtiririko wa Ununuzi</h5>
                        </div>
                        <hr>
                        @php
                            $purchaseIndexUser = auth()->user();
                            $isMdPurchaseRole = $purchaseIndexUser->hasRole('Md');
                            $canSeePurchasesHub = user_can_view_wamachinga_purchases($purchaseIndexUser);
                            $canSeeAnyPurchaseModule = $canSeePurchasesHub
                                || $purchaseIndexUser->can('view suppliers')
                                || $purchaseIndexUser->can('view cash purchases')
                                || $purchaseIndexUser->can('view purchase invoices')
                                || $purchaseIndexUser->can('create purchase invoices');
                        @endphp
                        @unless($canSeeAnyPurchaseModule)
                            <p class="text-muted text-center py-4 mb-0">Huna ruhusa ya kuona moduli za ununuzi. Wasiliana na msimamizi.</p>
                        @else
                        <div class="row">
                            @if(!$isMdPurchaseRole)
                            @can('view suppliers')
                            <!-- 1. Supplier Master Data -->
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card border-primary position-relative">
                                    <div class="card-body text-center">
                                        <!-- Count Badge -->
                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary">
                                            {{ \App\Models\Supplier::when(auth()->user()->branch_id, fn($q) => $q->where('branch_id', auth()->user()->branch_id))->count() }}
                                            <span class="visually-hidden">suppliers count</span>
                                        </span>
                                        <div class="mb-3">
                                            <i class="bx bx-group fs-1 text-primary"></i>
                                        </div>
                                        <h5 class="card-title">Wasambazaji - Wamachinga <small class="text-muted">(Suppliers)</small></h5>
                                        <p class="card-text">Usajili na usimamizi wa taarifa za msambazaji, mawasiliano, na masharti ya malipo.</p>
                                        <a href="{{ route('accounting.suppliers.index') }}" class="btn btn-primary">
                                            <i class="bx bx-list-ul me-1"></i> Simamia wasambazaji
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endcan
                            @endif

                            @if($canSeePurchasesHub)
                            <!-- Advance Payments -->
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card border-teal position-relative" style="border-color: #0d9488 !important;">
                                    <div class="card-body text-center">
                                        @php
                                            $sadvBranch = session('branch_id') ?? auth()->user()->branch_id;
                                            $sadvCompany = auth()->user()->company_id;
                                            $supplierAdvanceCount = \App\Models\Purchase\SupplierAdvance::where('company_id', $sadvCompany)
                                                ->when($sadvBranch, fn ($q) => $q->where('branch_id', $sadvBranch))
                                                ->count();
                                        @endphp
                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-teal text-white" style="background-color: #0d9488;">
                                            {{ $supplierAdvanceCount }}
                                            <span class="visually-hidden">supplier advances count</span>
                                        </span>
                                        <div class="mb-3">
                                            <i class="bx bx-wallet-alt fs-1" style="color: #0d9488;"></i>
                                        </div>
                                        <h5 class="card-title">Malipo ya Awali - Wamachinga <small class="text-muted">(Advance Payments)</small></h5>
                                        <p class="card-text">Rekodi malipo ya awali kwa wasambazaji, fuatilia matumizi na salio, na chapisha taarifa.</p>
                                        <a href="{{ route('purchases.supplier-advances.index') }}" class="btn text-white" style="background-color: #0d9488;">
                                            <i class="bx bx-list-ul me-1"></i> Fungua malipo ya awali
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Supplier Advance Statement (Hesabu) -->
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card border-info position-relative h-100">
                                    <div class="card-body text-center d-flex flex-column">
                                        <div class="mb-3">
                                            <i class="bx bx-file fs-1 text-info"></i>
                                        </div>
                                        <h5 class="card-title">Hesabu za Machinga</h5>
                                        <p class="card-text flex-grow-1">Chagua msambazaji/mfanyakazi na tarehe: salio la kufungua, malipo yote ya awali, matumizi yote, na salio la kufunga.</p>
                                        <button type="button" class="btn btn-info text-white mt-auto" data-bs-toggle="modal" data-bs-target="#supplierAdvanceStatementModal">
                                            <i class="bx bx-search-alt me-1"></i> Fungua hesabu
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Hesabu za Kila Siku (Wafanyakazi) -->
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card border-warning position-relative h-100" style="border-color: #f59e0b !important;">
                                    <div class="card-body text-center d-flex flex-column">
                                        @php
                                            $dailyAccountsBranch = session('branch_id') ?? auth()->user()->branch_id;
                                            $dailyAccountsCount = \App\Models\Purchase\SupplierAdvance::where('company_id', auth()->user()->company_id)
                                                ->when($dailyAccountsBranch, fn ($q) => $q->where('branch_id', $dailyAccountsBranch))
                                                ->count();
                                        @endphp
                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill text-dark" style="background-color: #f59e0b;">
                                            {{ $dailyAccountsCount }}
                                            <span class="visually-hidden">hesabu za kila siku count</span>
                                        </span>
                                        <div class="mb-3">
                                            <i class="bx bx-calendar-check fs-1" style="color: #f59e0b;"></i>
                                        </div>
                                        <h5 class="card-title">Hesabu za Kila Siku (Wafanyakazi)</h5>
                                        <p class="card-text flex-grow-1">Malipo ya awali, matumizi, stoo, na salio la wasambazaji — rekodi na fuatilia kila siku.</p>
                                        <a href="{{ route('purchases.daily-accounts.index') }}" class="btn text-dark mt-auto" style="background-color: #f59e0b;">
                                            <i class="bx bx-list-ul me-1"></i> Fungua hesabu za kila siku (wafanyakazi)
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Hesabu za Wateja/Wakulima -->
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card border-success position-relative h-100">
                                    <div class="card-body text-center d-flex flex-column">
                                        @php
                                            $customerAccountsBranch = session('branch_id') ?? auth()->user()->branch_id;
                                            $customerAccountsCount = \App\Models\Customer::where('company_id', auth()->user()->company_id)
                                                ->when($customerAccountsBranch, fn ($q) => $q->where('branch_id', $customerAccountsBranch))
                                                ->count();
                                        @endphp
                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success">
                                            {{ $customerAccountsCount }}
                                            <span class="visually-hidden">wateja count</span>
                                        </span>
                                        <div class="mb-3">
                                            <i class="bx bx-user-circle fs-1 text-success"></i>
                                        </div>
                                        <h5 class="card-title">Hesabu za Wateja/Wakulima</h5>
                                        <p class="card-text flex-grow-1">Chagua mteja na tarehe: mauzo, mikopo, salio, na zao lililobaki stoo mpaka siku hiyo.</p>
                                        <a href="{{ route('purchases.customer-accounts.index') }}" class="btn btn-success mt-auto">
                                            <i class="bx bx-search-alt me-1"></i> Fungua hesabu za wateja
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <!-- Safari na Madereva -->
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card border-primary position-relative h-100">
                                    <div class="card-body text-center d-flex flex-column">
                                        @php
                                            $driverTripsBranch = session('branch_id') ?? auth()->user()->branch_id;
                                            $driverTripsCount = \Illuminate\Support\Facades\Schema::hasTable('driver_trips')
                                                ? \App\Models\Purchase\DriverTrip::where('company_id', auth()->user()->company_id)
                                                    ->when($driverTripsBranch, fn ($q) => $q->where('branch_id', $driverTripsBranch))
                                                    ->count()
                                                : 0;
                                        @endphp
                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary">
                                            {{ $driverTripsCount }}
                                            <span class="visually-hidden">safari count</span>
                                        </span>
                                        <div class="mb-3">
                                            <i class="bx bx-car fs-1 text-primary"></i>
                                        </div>
                                        <h5 class="card-title">Safari na Madereva</h5>
                                        <p class="card-text flex-grow-1">Sajili safari za madereva, rekodi mapato na matumizi, na angalia ripoti ya faida kwa kila safari.</p>
                                        <a href="{{ route('purchases.driver-trips.index') }}" class="btn btn-primary mt-auto">
                                            <i class="bx bx-list-ul me-1"></i> Fungua safari na madereva
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card border-danger position-relative h-100">
                                    <div class="card-body text-center d-flex flex-column">
                                        <div class="mb-3">
                                            <i class="bx bx-receipt fs-1 text-danger"></i>
                                        </div>
                                        <h5 class="card-title">Taarifa ya Matumizi</h5>
                                        <p class="card-text flex-grow-1">Chagua tarehe ya kuanzia na ya mwisho, kisha vuta matumizi ya muda huo na uyapakue kwa PDF.</p>
                                        <a href="{{ route('expense-records.report') }}" class="btn btn-danger mt-auto">
                                            <i class="bx bx-calendar me-1"></i> Chagua tarehe
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endif

                            {{-- 2. Purchase Requisitions (hidden — uncomment when needed)
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card border-dark position-relative">
                                    <div class="card-body text-center">
                                        <!-- Count Badge -->
                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-dark">
                                            {{ \App\Models\Purchase\PurchaseRequisition::when(auth()->user()->branch_id, fn($q) => $q->where('branch_id', auth()->user()->branch_id))->count() }}
                                            <span class="visually-hidden">requisitions count</span>
                                        </span>
                                        <div class="mb-3">
                                            <i class="bx bx-file fs-1 text-dark"></i>
                                        </div>
                                        <h5 class="card-title">Purchase Requisitions</h5>
                                        <p class="card-text">Create internal requests for inventory, fixed assets and intangible assets with approvals and budget checks.</p>
                                        <a href="{{ route('purchases.requisitions.index') }}" class="btn btn-dark">
                                            <i class="bx bx-file me-1"></i> Manage Requisitions
                                        </a>
                                    </div>
                                </div>
                            </div>
                            --}}

                            {{-- 3. Purchase Quotation (hidden — uncomment when needed)
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card border-success position-relative">
                                    <div class="card-body text-center">
                                        <!-- Count Badge -->
                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success">
                                            {{ \App\Models\Purchase\PurchaseQuotation::when(auth()->user()->branch_id, fn($q) => $q->where('branch_id', auth()->user()->branch_id))->count() }}
                                            <span class="visually-hidden">quotations count</span>
                                        </span>
                                        <div class="mb-3">
                                            <i class="bx bx-file-blank fs-1 text-success"></i>
                                        </div>
                                        <h5 class="card-title">Purchase Quotation</h5>
                                        <p class="card-text">Request quotations from suppliers with specifications and terms.</p>
                                        @can('view purchase quotations')
                                        <a href="{{ route('purchases.quotations.index') }}" class="btn btn-success">
                                            <i class="bx bx-list-ul me-1"></i> View Quotations
                                        </a>
                                        @endcan
                                    </div>
                                </div>
                            </div>
                            --}}

                            {{-- 4. Purchase Order (hidden — uncomment when needed)
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card border-warning position-relative">
                                    <div class="card-body text-center">
                                        <!-- Count Badge -->
                                        @php
                                            $poBranchId = session('branch_id') ?? auth()->user()->branch_id;
                                        @endphp
                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark">
                                             {{ \App\Models\Purchase\PurchaseOrder::when($poBranchId, fn($q) => $q->where('branch_id', $poBranchId))->count() }}
                                            <span class="visually-hidden">orders count</span>
                                        </span>
                                        <div class="mb-3">
                                            <i class="bx bx-shopping-bag fs-1 text-warning"></i>
                                        </div>
                                        <h5 class="card-title">Purchase Order</h5>
                                        <p class="card-text">Convert accepted quotations into binding orders with inventory planning.</p>
                                        @can('view purchase orders')
                                        <a href="{{ route('purchases.orders.index') }}" class="btn btn-warning">
                                            <i class="bx bx-shopping-bag me-1"></i> Manage Orders
                                        </a>
                                        @endcan
                                    </div>
                                </div>
                            </div>

                            <!-- 5. Goods Receipt -->
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card border-info position-relative">
                                    <div class="card-body text-center">
                                        <!-- Count Badge -->
                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-info">
                                            {{ \App\Models\Purchase\GoodsReceipt::when(auth()->user()->branch_id, fn($q) => $q->where('branch_id', auth()->user()->branch_id))->count() }}
                                            <span class="visually-hidden">receipts count</span>
                                        </span>
                                        <div class="mb-3">
                                            <i class="bx bx-package fs-1 text-info"></i>
                                        </div>
                                        <h5 class="card-title">Goods Receipt</h5>
                                        <p class="card-text">Receive and verify goods with quality checks and stock updates.</p>
                                        @can('view purchase orders')
                                        <a href="{{ route('purchases.grn.index') }}" class="btn btn-info">
                                            <i class="bx bx-package me-1"></i> Manage GRN
                                        </a>
                                        @endcan
                                    </div>
                                </div>
                            </div>
                            --}}

                            @if(!$isMdPurchaseRole)
                            @can('view cash purchases')
                            <!-- Cash Purchase -->
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card border-success position-relative">
                                    <div class="card-body text-center">
                                        <!-- Count Badge -->
                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-success">
                                            @php
                                                $branchId = session('branch_id') ?? auth()->user()->branch_id;
                                            @endphp
                                            {{ \App\Models\Purchase\CashPurchase::where('company_id', auth()->user()->company_id)->when($branchId, fn($q) => $q->where('branch_id', $branchId))->count() }}
                                            <span class="visually-hidden">cash purchases count</span>
                                        </span>
                                        <div class="mb-3">
                                            <i class="bx bx-dollar-circle fs-1 text-success"></i>
                                        </div>
                                        <h5 class="card-title">Ununuzi wa Taslimu <small class="text-muted">(Cash Purchase)</small></h5>
                                        <p class="card-text">Fanya ununuzi unaolipwa kwa malipo ya awali ya msambazaji na kuandikwa kwenye jarida.</p>
                                        <a href="{{ route('purchases.cash-purchases.index') }}" class="btn btn-success">
                                            <i class="bx bx-list-ul me-1"></i> Simamia ununuzi wa taslimu
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endcan

                            @canany(['view purchase invoices', 'create purchase invoices'])
                            <!-- Purchase Invoice -->
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card border-danger position-relative">
                                    <div class="card-body text-center">
                                        <!-- Count Badge -->
                                        @php
                                            $piBranchId = session('branch_id') ?? auth()->user()->branch_id;
                                        @endphp
                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                            {{ \App\Models\Purchase\PurchaseInvoice::when($piBranchId, fn($q) => $q->where('branch_id', $piBranchId))->count() }}
                                            <span class="visually-hidden">invoices count</span>
                                        </span>
                                        <div class="mb-3">
                                            <i class="bx bx-receipt fs-1 text-danger"></i>
                                        </div>
                                        <h5 class="card-title">Manunuzi ya Mkopo <small class="text-muted">(Purchase Invoice)</small></h5>
                                        <p class="card-text">Tengeneza ankara za ununuzi zenye kodi, posti kwa deni la wasambazaji, na simamia malipo.</p>
                                        @can('view purchase invoices')
                                        <a href="{{ route('purchases.purchase-invoices.index') }}" class="btn btn-danger">
                                            <i class="bx bx-receipt me-1"></i> Simamia ankara
                                        </a>
                                        @endcan
                                        @can('create purchase invoices')
                                        <a href="{{ route('purchases.opening-balances.index') }}" class="btn btn-outline-secondary ms-2">
                                            <i class="bx bx-book-open me-1"></i> Salio la kufungulia msambazaji
                                        </a>
                                        @endcan
                                    </div>
                                </div>
                            </div>
                            @endcanany
                            @endif

                            {{-- 7. Debit Notes (hidden — uncomment when needed)
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card border-secondary position-relative">
                                    <div class="card-body text-center">
                                        <!-- Count Badge -->
                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-secondary">
                                            {{ \App\Models\Purchase\DebitNote::when(auth()->user()->branch_id, fn($q) => $q->where('branch_id', auth()->user()->branch_id))->count() }}
                                            <span class="visually-hidden">debit notes count</span>
                                        </span>
                                        <div class="mb-3">
                                            <i class="bx bx-minus-circle fs-1 text-secondary"></i>
                                        </div>
                                        <h5 class="card-title">Debit Notes</h5>
                                        <p class="card-text">Process returns, corrections, and adjustments for purchase transactions.</p>
                                        @can('view debit notes')
                                        <a href="{{ route('purchases.debit-notes.index') }}" class="btn btn-secondary">
                                            <i class="bx bx-minus-circle me-1"></i> Manage Debit Notes
                                        </a>
                                        @endcan
                                    </div>
                                </div>
                            </div>

                            <!-- 8. Bill Management -->
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card border-purple position-relative">
                                    <div class="card-body text-center">
                                        <!-- Count Badge -->
                                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-purple">
                                            {{ \App\Models\Bill::when(auth()->user()->branch_id, fn($q) => $q->where('branch_id', auth()->user()->branch_id))->count() }}
                                            <span class="visually-hidden">bills count</span>
                                        </span>
                                        <div class="mb-3">
                                            <i class="bx bx-receipt fs-1 text-purple"></i>
                                        </div>
                                        <h5 class="card-title">Bill Management</h5>
                                        <p class="card-text">Manage supplier bills and accounts payable transactions.</p>
                                        <a href="{{ route('accounting.bill-purchases') }}" class="btn btn-purple">
                                            <i class="bx bx-list-ul me-1"></i> Manage Bills
                                        </a>
                                    </div>
                                </div>
                            </div>
                            --}}

                        </div>
                        @endunless
                    </div>
                </div>
            </div>
        </div>

        {{-- Recent Quotations (hidden — uncomment when needed)
        <!-- Recent Quotations -->
        @php
            $recentQuotations = \App\Models\Purchase\PurchaseQuotation::with('supplier')
                ->when(auth()->user()->branch_id, fn($q) => $q->where('branch_id', auth()->user()->branch_id))
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();
        @endphp

        @if($recentQuotations->count() > 0)
            <div class="card">
                <div class="card-body">
                    <div class="card-title d-flex align-items-center justify-content-between">
                        <div>
                            <i class="bx bx-time-five me-1 font-22 text-primary"></i>
                            <h5 class="mb-0 text-primary">Recent Quotations</h5>
                        </div>
                        @can('view purchase quotations')
                        <a href="{{ route('purchases.quotations.index') }}" class="btn btn-primary btn-sm">
                            <i class="bx bx-list-ul me-1"></i> View All
                        </a>
                        @endcan
                    </div>
                    <hr>
                    <div class="table-responsive">
                        <table id="recent-quotations-table" class="table table-striped table-bordered" style="width:100%">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Quotation #</th>
                                    <th>Supplier</th>
                                    <th>Date</th>
                                    <th>Total Amount</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentQuotations as $index => $quotation)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <span class="text-primary fw-bold">
                                                {{ $quotation->reference }}
                                            </span>
                                        </td>
                                        <td>{{ $quotation->supplier->name ?? 'N/A' }}</td>
                                        <td>{{ $quotation->start_date->format('M d, Y') }}</td>
                                        <td class="text-end">TZS {{ number_format($quotation->total_amount, 2) }}</td>
                                        <td>
                                            <span class="badge bg-{{ $quotation->status === 'approved' ? 'success' : ($quotation->status === 'draft' ? 'warning' : 'secondary') }}">
                                                {{ ucfirst($quotation->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                @can('view purchase quotations')
                                                <a href="{{ route('purchases.quotations.show', $quotation->id) }}" class="btn btn-sm btn-outline-primary" title="View">
                                                    <i class="bx bx-show"></i>
                                                </a>
                                                @endcan
                                                @if($quotation->status === 'draft')
                                                @can('edit purchase quotations')
                                                <a href="{{ route('purchases.quotations.edit', $quotation->id) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                                    <i class="bx bx-edit"></i>
                                                </a>
                                                @endcan
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @else
            <div class="card">
                <div class="card-body text-center py-5">
                    <div class="text-muted">
                        <i class="bx bx-file-blank fs-1"></i>
                        <h5 class="mt-3">No Quotations Found</h5>
                        <p class="mb-4">Get started by creating your first purchase quotation</p>
                        @can('create purchase quotations')
                        <a href="{{ route('purchases.quotations.create') }}" class="btn btn-primary">
                            <i class="bx bx-plus me-1"></i> Create Quotation
                        </a>
                        @endcan
                    </div>
                </div>
            </div>
        @endif
        --}}
    </div>
</div>

@if($canSeePurchasesHub ?? auth()->user()->can('view purchases'))
<div class="modal fade" id="supplierAdvanceStatementModal" tabindex="-1" aria-labelledby="supplierAdvanceStatementModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title text-white" id="supplierAdvanceStatementModalLabel">
                    <i class="bx bx-file me-1"></i> Hesabu za Machinga
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small">Chagua msambazaji/mfanyakazi na kipindi cha tarehe. Hesabu: <strong>salio la kufungua</strong>, kisha malipo yote ya awali, kisha matumizi yote, na <strong>salio la kufunga</strong>.</p>
                <div class="mb-3">
                    <label for="sadv_statement_supplier_id" class="form-label fw-bold">Msambazaji / Mfanyakazi <span class="text-danger">*</span></label>
                    <select id="sadv_statement_supplier_id" class="form-select sadv-statement-supplier-select" required>
                        <option value=""></option>
                        @foreach($suppliers as $s)
                            <option value="{{ $s->id }}" data-encoded="{{ \Vinkla\Hashids\Facades\Hashids::encode($s->id) }}">{{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="sadv_statement_from_date" class="form-label fw-bold">Kutoka tarehe <span class="text-danger">*</span></label>
                        <input type="date" id="sadv_statement_from_date" class="form-control" value="{{ date('Y-m-01') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="sadv_statement_to_date" class="form-label fw-bold">Hadi tarehe <span class="text-danger">*</span></label>
                        <input type="date" id="sadv_statement_to_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Funga</button>
                <button type="button" class="btn btn-info text-white" id="btnOpenSupplierAdvanceStatement">
                    <i class="bx bx-show me-1"></i> Angalia hesabu
                </button>
            </div>
        </div>
    </div>
</div>
@endif

@endsection

@push('styles')
<style>
    .card {
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    }

    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .badge {
        font-size: 0.75rem;
        padding: 0.5em 0.75em;
    }

    .fs-1 {
        font-size: 3rem !important;
    }

    /* Notification badge positioning */
    .position-relative .badge {
        z-index: 10;
        font-size: 0.7rem;
        min-width: 1.5rem;
        height: 1.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid white;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
    }

    .border-primary { border-color: #0d6efd !important; }
    .border-success { border-color: #198754 !important; }
    .border-warning { border-color: #ffc107 !important; }
    .border-info { border-color: #0dcaf0 !important; }
    .border-danger { border-color: #dc3545 !important; }
    .border-secondary { border-color: #6c757d !important; }
    .border-dark { border-color: #212529 !important; }
    .border-purple { border-color: #6f42c1 !important; }
    .text-purple { color: #6f42c1 !important; }
    .bg-purple { background-color: #6f42c1 !important; }
</style>
@endpush

@push('scripts')
<script nonce="{{ $cspNonce ?? '' }}">
    $(document).ready(function() {
    @if($canSeePurchasesHub ?? false)
    var supplierAdvanceStatementBaseUrl = @json(url('purchases/supplier-advances/statement'));

    function initSupplierAdvanceStatementSelect() {
        var $sel = $('#sadv_statement_supplier_id');
        if (!$sel.length || !$.fn.select2) {
            return;
        }
        if ($sel.hasClass('select2-hidden-accessible')) {
            $sel.select2('destroy');
        }
        $sel.select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: 'Tafuta msambazaji au mfanyakazi…',
            allowClear: true,
            dropdownParent: $('#supplierAdvanceStatementModal')
        });
    }

    $('#supplierAdvanceStatementModal').on('shown.bs.modal', initSupplierAdvanceStatementSelect);

    $('#btnOpenSupplierAdvanceStatement').on('click', function () {
        var $sel = $('#sadv_statement_supplier_id');
        var supplierId = $sel.val();
        var fromDate = $('#sadv_statement_from_date').val();
        var toDate = $('#sadv_statement_to_date').val();
        if (!supplierId) {
            alert('Chagua msambazaji / mfanyakazi.');
            return;
        }
        if (!fromDate || !toDate) {
            alert('Chagua tarehe za kuanzia na mwisho.');
            return;
        }
        if (fromDate > toDate) {
            alert('Tarehe ya kuanzia haiwezi kuwa baada ya tarehe ya mwisho.');
            return;
        }
        var enc = $sel.find('option:selected').data('encoded');
        if (!enc) {
            alert('Msambazaji / mfanyakazi hajapatikana.');
            return;
        }
        var url = supplierAdvanceStatementBaseUrl + '/' + encodeURIComponent(enc)
            + '?from_date=' + encodeURIComponent(fromDate)
            + '&to_date=' + encodeURIComponent(toDate);
        window.open(url, '_blank');
    });
    @endif


        // Initialize DataTable for recent quotations
        if ($('#recent-quotations-table').length) {
            $('#recent-quotations-table').DataTable({
                responsive: true,
                order: [[3, 'desc']], // Sort by date descending
                pageLength: 5,
                searching: false,
                lengthChange: false,
                info: false,
                language: {
                    paginate: {
                        first: "First",
                        last: "Last",
                        next: "Next",
                        previous: "Previous"
                    }
                }
            });
        }
    });
</script>
@endpush
