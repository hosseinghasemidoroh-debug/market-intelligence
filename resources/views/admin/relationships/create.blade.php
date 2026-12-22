@extends('layouts.market-admin')
@section('title', 'تعریف رابطه')
@section('content')
<h1 class="h3 mb-3">تعریف رابطه شاخص و بازار</h1><div class="card border-0 shadow-sm"><div class="card-body">
<form method="POST" action="{{ route('admin.relationships.store') }}">@csrf
@include('admin.relationships.form')
<div class="d-flex gap-2"><button class="btn btn-primary">ثبت رابطه</button><a class="btn btn-light" href="{{ route('admin.relationships.index') }}">انصراف</a></div>
</form></div></div>
@endsection
