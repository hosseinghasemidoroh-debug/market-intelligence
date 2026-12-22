@extends('layouts.market-admin')
@section('title', 'مدیریت شاخص‌ها')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h1 class="h3 mb-0">شاخص‌ها</h1><a class="btn btn-primary" href="{{ route('admin.indicators.create') }}">ثبت شاخص جدید</a></div>
<div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
<thead><tr><th>نام</th><th>کد</th><th>نوع داده</th><th>واحد</th><th>وضعیت</th><th>عملیات</th></tr></thead><tbody>
@forelse($indicators as $indicator)
<tr><td>{{ $indicator->name }}</td><td><code>{{ $indicator->code }}</code></td><td>{{ $indicator->data_type }}</td><td>{{ $indicator->unit ?: '—' }}</td>
<td>{{ $indicator->status === 'active' ? 'فعال' : 'غیرفعال' }}</td><td class="d-flex gap-2">
<a class="btn btn-sm btn-outline-primary" href="{{ route('admin.indicators.edit', $indicator) }}">ویرایش</a>
@if($indicator->status === 'active')<form method="POST" action="{{ route('admin.indicators.deactivate', $indicator) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-danger" onclick="return confirm('شاخص غیرفعال شود؟')">غیرفعال‌سازی</button></form>@endif
</td></tr>
@empty<tr><td colspan="6" class="text-center text-secondary py-4">شاخصی ثبت نشده است.</td></tr>@endforelse
</tbody></table></div></div><div class="mt-3">{{ $indicators->links() }}</div>
@endsection
