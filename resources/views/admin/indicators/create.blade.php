@extends('layouts.market-admin')
@section('title', 'ثبت شاخص')
@section('content')
<h1 class="h3 mb-3">ثبت شاخص جدید</h1><div class="card border-0 shadow-sm"><div class="card-body">
<form method="POST" action="{{ route('admin.indicators.store') }}">@csrf
@include('admin.indicators.form')
<div class="d-flex gap-2"><button class="btn btn-primary">ذخیره</button><a class="btn btn-light" href="{{ route('admin.indicators.index') }}">انصراف</a></div>
</form></div></div>
@endsection
