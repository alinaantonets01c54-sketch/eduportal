@extends('layouts.app')
@section('title', 'Реєстр дисциплін')
@section('content')
<section class="overflow-hidden rounded-[28px] border border-line bg-white">
    <div class="flex flex-wrap items-end justify-between gap-4 bg-ink px-12 py-10 text-white">
        <div>
            <p class="font-mono text-xs uppercase tracking-[0.2em] text-stone-400">Академічний індекс • Навчальний план</p>
            <h1 class="mt-2 font-serif text-4xl font-bold">Реєстр навчальних дисциплін</h1>
        </div>
        <span class="rounded-full bg-stone-800 px-5 py-2 font-mono text-sm">Курсів у реєстрі: <b>{{ $courses->total() }}</b></span>
    </div>
    <form method="GET" action="{{ route('courses.index') }}" class="grid items-end gap-4 border-b border-stone-300 bg-sand px-10 py-8 md:grid-cols-2 lg:grid-cols-[2fr_1.4fr_1fr_1fr_auto]">
        <label class="label-mono text-ink">Пошук за назвою
            <input class="field font-sans normal-case tracking-normal" name="q" value="{{ request('q') }}" placeholder="Laravel, MySQL, мережі...">
        </label>
        <label class="label-mono text-ink">Напрям підготовки
            <select name="direction" class="field font-sans normal-case tracking-normal">
                <option value="">Усі напрями</option>
                @foreach ($directions as $direction)
                    <option value="{{ $direction->id }}" @selected(request('direction') == $direction->id)>{{ $direction->name }}</option>
                @endforeach
            </select>
        </label>
        <label class="label-mono text-ink">Початок від
            <input type="date" name="from" value="{{ request('from') }}" class="field font-sans">
        </label>
        <label class="label-mono text-ink">Початок до
            <input type="date" name="to" value="{{ request('to') }}" class="field font-sans">
        </label>
        <div class="flex gap-2">
            <button class="btn-dark">Знайти</button>
            <a href="{{ route('courses.index') }}" class="btn-light">Скинути</a>
        </div>
    </form>
    <div class="grid gap-6 p-8 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($courses as $course)
            @include('courses.card', ['course' => $course])
        @empty
            <p class="col-span-full py-10 text-center text-stone-600">За заданими параметрами нічого не знайдено.</p>
        @endforelse
    </div>
    <div class="px-10 py-6">{{ $courses->links() }}</div>
</section>
@endsection
