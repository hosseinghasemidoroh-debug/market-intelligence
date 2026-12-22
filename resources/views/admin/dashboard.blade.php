@extends('layouts.market-admin')
@section('title', 'داشبورد مدیریت')
@section('content')
<h1 class="h3 mb-4">داشبورد</h1>
<div class="row g-3">
    @foreach([
        ['بازارها', $marketsCount, $activeMarketsCount, route('admin.markets.index')],
        ['شاخص‌ها', $indicatorsCount, $activeIndicatorsCount, route('admin.indicators.index')],
        ['روابط', $relationshipsCount, $activeRelationshipsCount, route('admin.relationships.index')],
    ] as [$label, $total, $active, $url])
    <div class="col-md-4">
        <a href="{{ $url }}" class="text-decoration-none">
            <div class="card border-0 shadow-sm h-100"><div class="card-body">
                <div class="text-secondary">{{ $label }}</div>
                <div class="display-6 text-dark">{{ $total }}</div>
                <div class="small text-success">{{ $active }} فعال</div>
            </div></div>
        </a>
    </div>
    @endforeach
</div>
<div class="card border-0 shadow-sm mt-4"><div class="card-body">
    <h2 class="h5">شروع کار</h2>
    <p class="mb-0">ابتدا بازارها و شاخص‌ها را تعریف کنید؛ سپس از بخش روابط، اثر هر شاخص بر بازار موردنظر را ثبت کنید.</p>
</div></div>
@endsection
