@extends('layouts.app')
@section('title', 'Редагування '.$course->code)
@section('content')
<section class="panel">
    <div class="panel-head"><p class="label-mono">Адміністративна панель</p><h1 class="mt-2 text-3xl font-bold">Редагування {{ $course->code }}</h1></div>
    <form method="POST" action="{{ route('admin.courses.update', $course) }}" enctype="multipart/form-data" class="space-y-5 p-10">
        @csrf @method('PUT')
        @include('admin.courses.form')
        <button type="submit" class="btn-dark">Зберегти</button>
    </form>
</section>
@endsection
