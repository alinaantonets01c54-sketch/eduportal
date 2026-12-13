@extends('layouts.app')
@section('title', 'Нова дисципліна')
@section('content')
<section class="panel">
    <div class="panel-head"><p class="label-mono">Адміністративна панель</p><h1 class="mt-2 text-3xl font-bold">Створення дисципліни</h1></div>
    <form method="POST" action="{{ route('admin.courses.store') }}" enctype="multipart/form-data" class="space-y-5 p-10">
        @csrf
        @include('admin.courses.form')
        <button type="submit" class="btn-dark">Створити</button>
    </form>
</section>
@endsection
