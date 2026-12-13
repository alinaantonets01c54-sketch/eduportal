@extends('layouts.app')
@section('title', 'Головна')
@section('content')
<section class="grid overflow-hidden rounded-[28px] bg-ink text-white lg:grid-cols-[1.4fr_1fr]">
    <div class="p-10 sm:p-14">
        <span class="inline-flex items-center gap-2 rounded-full bg-stone-800 px-4 py-1.5 font-mono text-xs">● Персональний портал • Антонець Аліна</span>
        <h1 class="mt-8 font-serif text-4xl font-bold leading-tight sm:text-5xl">Академічний реєстр дисциплін та запис на навчальні потоки</h1>
        <p class="mt-6 max-w-xl text-lg text-stone-300">Освітня система для ознайомлення з навчальними програмами, методичними матеріалами та онлайн-реєстрації слухачів із контролем квот і розкладу.</p>
        <div class="mt-10 flex flex-wrap gap-4">
            <a href="{{ route('courses.index') }}" class="rounded-full bg-paper px-8 py-4 text-sm font-bold uppercase tracking-wider text-ink">Перейти до дисциплін →</a>
            <a href="{{ route('register') }}" class="rounded-full border border-stone-500 px-8 py-4 text-sm font-bold uppercase tracking-wider">Реєстрація слухача</a>
        </div>
    </div>
    <div class="divide-y divide-stone-800 border-l border-stone-800">
        @foreach ([['01 / Профіль', 'Про мене та спеціалізація', 'about'], ['02 / Каталог', 'Реєстр навчальних дисциплін', 'courses.index'], ['03 / Бібліотека', 'Корисні навчальні ресурси', 'resources'], ['04 / Зв’язок', 'Контакти та консультації', 'contacts']] as [$tag, $title, $route])
            <a href="{{ route($route) }}" class="flex items-center justify-between px-10 py-8 hover:bg-stone-900">
                <span><span class="font-mono text-xs uppercase text-stone-400">{{ $tag }}</span><span class="mt-2 block font-serif text-xl font-bold">{{ $title }}</span></span>
                <span class="flex h-11 w-11 items-center justify-center rounded-full border border-stone-600">→</span>
            </a>
        @endforeach
    </div>
</section>

<section class="mt-10 overflow-hidden rounded-[28px] border border-line bg-white">
    <div class="flex flex-wrap items-center justify-between gap-4 bg-ink px-10 py-8 text-white">
        <div>
            <p class="font-mono text-xs uppercase tracking-[0.2em] text-stone-400">Відкриті потоки</p>
            <h2 class="mt-1 font-serif text-3xl font-bold">Найближчі навчальні дисципліни</h2>
        </div>
        <a href="{{ route('courses.index') }}" class="rounded-full bg-paper px-6 py-3 text-sm font-bold uppercase tracking-wider text-ink">Увесь реєстр ({{ $publishedCount }}) →</a>
    </div>
    <div class="overflow-x-auto">
        <table class="tbl">
            <thead class="bg-sand"><tr><th>Шифр</th><th>Дисципліна</th><th>Напрям</th><th>Початок</th><th>Квота місць</th><th class="text-right">Дія</th></tr></thead>
            <tbody>
            @forelse ($courses as $course)
                @include('courses.row', ['course' => $course, 'compact' => true])
            @empty
                <tr><td colspan="6">Найближчих потоків поки немає.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
