@extends('layouts.market-admin')
@section('title', 'مدیریت بازارها')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">بازارها</h1>
    <a class="btn btn-primary" href="{{ route('admin.markets.create') }}">ثبت بازار جدید</a>
</div>
<div class="card border-0 shadow-sm"><div class="table-responsive">
<table class="table table-hover align-middle mb-0">
<thead><tr><th>نام</th><th>کد</th><th>وضعیت</th><th>عملیات</th></tr></thead>
<tbody>
@forelse($markets as $market)
<tr>
<td>{{ $market->name }}</td><td><code>{{ $market->code }}</code></td>
<td><span class="badge {{ $market->status === 'active' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $market->status === 'active' ? 'فعال' : 'غیرفعال' }}</span></td>
<td class="d-flex gap-2">
<a class="btn btn-sm btn-outline-primary" href="{{ route('admin.markets.edit', $market) }}">ویرایش</a>
@if($market->status === 'active')
<form method="POST" action="{{ route('admin.markets.deactivate', $market) }}">@csrf @method('PATCH')
<button class="btn btn-sm btn-outline-danger" onclick="return confirm('بازار غیرفعال شود؟')">غیرفعال‌سازی</button></form>
@endif
</td></tr>
@empty<tr><td colspan="4" class="text-center text-secondary py-4">هنوز بازاری ثبت نشده است.</td></tr>@endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $markets->links() }}</div>
@endsection
