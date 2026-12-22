@extends('layouts.market-admin')
@section('title', 'ویرایش رابطه')
@section('content')
<h1 class="h3 mb-3">ویرایش رابطه</h1><div class="card border-0 shadow-sm"><div class="card-body">
<form method="POST" action="{{ route('admin.relationships.update', $relationship) }}">@csrf @method('PUT')
@include('admin.relationships.form')
<div class="d-flex gap-2"><button class="btn btn-primary">ذخیره تغییرات</button><a class="btn btn-light" href="{{ route('admin.relationships.index') }}">انصراف</a></div>
</form></div></div>
@endsection
