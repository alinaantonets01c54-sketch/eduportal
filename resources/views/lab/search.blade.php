@extends('layouts.app')
@section('title', 'Пошук нотаток')
@section('content')
<section class="panel">
    <div class="panel-head">
        <p><a href="{{ url('/lab') }}" class="underline">← До полігону</a></p>
        <h1 class="mt-2 text-3xl font-bold {{ $unsafe ? 'text-red-800' : 'text-emerald-800' }}">{{ $unsafe ? 'VULNERABLE search' : 'PROTECTED search' }}</h1>
        <p class="mt-2">Запит: <code class="bg-white px-2 font-mono">{{ $q }}</code></p>
    </div>
    <div class="p-10">
        <table class="tbl border border-line">
            <thead><tr><th>ID нотатки</th><th>Заголовок</th><th>ID власника</th></tr></thead>
            <tbody>
            @forelse ($rows as $row)
                <tr><td class="font-mono">{{ $row->id }}</td><td>{{ $row->title }}</td><td class="font-mono">{{ $row->user_id }}</td></tr>
            @empty
                <tr><td colspan="3">Нічого не знайдено.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
