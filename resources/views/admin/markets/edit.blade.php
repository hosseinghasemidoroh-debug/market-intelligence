@extends('layouts.market-admin')
@section('title', 'ویرایش بازار')
@section('content')
<h1 class="h3 mb-3">ویرایش بازار: {{ $market->name }}</h1>
<div class="card border-0 shadow-sm"><div class="card-body">
<form method="POST" action="{{ route('admin.markets.update', $market) }}">@csrf @method('PUT')
@include('admin.markets.form')
<div class="d-flex gap-2"><button class="btn btn-primary">ذخیره تغییرات</button><a class="btn btn-light" href="{{ route('admin.markets.index') }}">انصراف</a></div>
</form></div></div>
@endsection
