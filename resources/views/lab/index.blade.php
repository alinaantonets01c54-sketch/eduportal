@extends('layouts.app')
@section('title', 'OWASP-полігон')
@section('content')
<section class="panel">
    <div class="panel-head">
        <p class="label-mono">ПР 3-17 • Лише локальний навчальний полігон</p>
        <h1 class="mt-2 text-3xl font-bold">OWASP-полігон EduPortal</h1>
        <p class="mt-2">Ви увійшли як <strong>{{ auth()->user()->name }}</strong> (ID {{ auth()->id() }}).</p>
    </div>
    <div class="grid gap-10 p-10 lg:grid-cols-2">
        <div>
            <h2 class="text-lg font-bold uppercase">Мої нотатки</h2>
            <ul class="mt-3 space-y-2">
                @foreach ($notes as $note)
                    <li>#{{ $note->id }} {{ $note->title }}:
                        <a href="{{ url('/lab/unsafe/notes/'.$note->id) }}" class="text-red-800 underline">Unsafe view</a> |
                        <a href="{{ url('/lab/safe/notes/'.$note->id) }}" class="text-emerald-800 underline">Safe view</a>
                    </li>
                @endforeach
            </ul>
            <h2 class="mt-8 text-lg font-bold uppercase">Мої звернення</h2>
            <ul class="mt-3 space-y-2">
                @foreach ($appeals as $appeal)
                    <li>#{{ $appeal->id }} {{ $appeal->title }}:
                        <a href="{{ url('/lab/unsafe/appeals/'.$appeal->id) }}" class="text-red-800 underline">Unsafe view</a> |
                        <a href="{{ route('appeals.show', $appeal) }}" class="text-emerald-800 underline">Safe view (Policy)</a>
                    </li>
                @endforeach
            </ul>
        </div>
        <div>
            <h2 class="text-lg font-bold uppercase">Нова нотатка (вправа Stored XSS)</h2>
            <form method="POST" action="{{ url('/lab/notes') }}" class="mt-3 space-y-3">
                @csrf
                <label class="block text-sm font-bold">Заголовок <input name="title" value="{{ old('title') }}" maxlength="120" required class="field font-normal"></label>
                <label class="block text-sm font-bold">Текст <textarea name="body" rows="3" required class="field font-normal">{{ old('body') }}</textarea></label>
                <button type="submit" class="btn-dark">Зберегти нотатку</button>
            </form>
            <h2 class="mt-8 text-lg font-bold uppercase">Пошук (вправа SQL Injection)</h2>
            <form action="{{ url('/lab/unsafe/search') }}" method="GET" class="mt-3 flex gap-2">
                <input name="q" class="field mt-0" placeholder="Фраза пошуку">
                <button type="submit" class="btn-light whitespace-nowrap">Unsafe search</button>
            </form>
            <form action="{{ url('/lab/safe/search') }}" method="GET" class="mt-3 flex gap-2">
                <input name="q" class="field mt-0" placeholder="Фраза пошуку">
                <button type="submit" class="btn-dark whitespace-nowrap">Safe search</button>
            </form>
            <p class="mt-4 text-xs text-stone-500">Маршрути /lab/unsafe/* існують лише для демонстрації на 127.0.0.1.</p>
        </div>
    </div>
</section>
@endsection
