@extends('layouts.market-admin')
@section('title', 'روابط شاخص و بازار')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h1 class="h3 mb-0">روابط شاخص و بازار</h1><a class="btn btn-primary" href="{{ route('admin.relationships.create') }}">تعریف رابطه</a></div>
<div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
<thead><tr><th>شاخص</th><th>بازار</th><th>ضریب</th><th>جهت</th><th>قدرت</th><th>افق</th><th>وضعیت</th><th>عملیات</th></tr></thead><tbody>
@forelse($relationships as $r)
<tr><td>{{ $r->indicator?->name }}</td><td>{{ $r->market?->name }}</td><td dir="ltr">{{ $r->coefficient }}</td>
<td>{{ ['direct'=>'مستقیم','inverse'=>'معکوس','neutral'=>'خنثی'][$r->direction] ?? $r->direction }}</td>
<td>{{ ['weak'=>'ضعیف','medium'=>'متوسط','strong'=>'قوی'][$r->strength] ?? $r->strength }}</td>
<td>{{ ['short'=>'کوتاه‌مدت','medium'=>'میان‌مدت','long'=>'بلندمدت'][$r->time_horizon] ?? $r->time_horizon }}</td>
<td>{{ ['draft'=>'پیش‌نویس','active'=>'فعال','inactive'=>'غیرفعال'][$r->status] ?? $r->status }}</td>
<td class="d-flex gap-2"><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.relationships.edit', $r) }}">ویرایش</a>
@if($r->status !== 'inactive')<form method="POST" action="{{ route('admin.relationships.deactivate', $r) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-danger" onclick="return confirm('رابطه غیرفعال شود؟')">غیرفعال‌سازی</button></form>@endif</td></tr>
@empty<tr><td colspan="8" class="text-center text-secondary py-4">رابطه‌ای ثبت نشده است.</td></tr>@endforelse
</tbody></table></div></div><div class="mt-3">{{ $relationships->links() }}</div>
@endsection
