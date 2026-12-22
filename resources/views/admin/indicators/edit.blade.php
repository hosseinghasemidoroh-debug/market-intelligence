@extends('layouts.market-admin')
@section('title', 'ویرایش شاخص')
@section('content')
<h1 class="h3 mb-3">ویرایش شاخص: {{ $indicator->name }}</h1><div class="card border-0 shadow-sm"><div class="card-body">
<form method="POST" action="{{ route('admin.indicators.update', $indicator) }}">@csrf @method('PUT')
@include('admin.indicators.form')
<div class="d-flex gap-2"><button class="btn btn-primary">ذخیره تغییرات</button><a class="btn btn-light" href="{{ route('admin.indicators.index') }}">انصراف</a></div>
</form></div></div>
@endsection
