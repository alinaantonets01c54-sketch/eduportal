@extends('layouts.app')
@section('title', 'Адмін-панель')
@section('content')
<section class="panel">
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-line bg-sand px-10 py-8">
        <div><p class="label-mono">Керування системою • Адміністратор: {{ auth()->user()->name }}</p><h1 class="mt-2 text-3xl font-bold">Адміністративна панель та статистика</h1></div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.courses.index') }}" class="btn-light">Реєстр дисциплін</a>
            <a href="{{ route('admin.statistics') }}" class="btn-light">Статистика</a>
            <a href="{{ route('planner') }}" class="btn-light">План підготовки</a>
            <a href="{{ route('admin.about.edit') }}" class="btn-light">Сторінка «Про мене»</a>
            <a href="{{ route('admin.courses.create') }}" class="btn-dark">+ Створити дисципліну</a>
        </div>
    </div>
    @include('admin.partials.stats')
    @include('admin.partials.top')
</section>
@endsection
