@extends('layouts.app')
@section('title', 'Дисципліна '.$course->code)
@section('content')
<section class="panel">
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-line bg-sand px-10 py-8">
        <div><p class="label-mono">Адміністративна панель • Перегляд</p>
            <h1 class="mt-2 flex flex-wrap items-center gap-4 text-3xl font-bold"><span class="pill-code text-sm">{{ $course->code }}</span>{{ $course->title }}</h1></div>
        <div class="flex gap-2">
            <a href="{{ route('admin.courses.edit', $course) }}" class="btn-dark">Редагувати</a>
            <a href="{{ route('admin.courses.enrollments', $course) }}" class="btn-light">Заявки</a>
        </div>
    </div>
    <div class="grid gap-0 lg:grid-cols-[1.5fr_1fr]">
        <div class="border-b border-line p-10 lg:border-r lg:border-b-0">
            <img class="h-56 w-full object-cover" alt="{{ $course->title }}"
                 src="{{ $course->image_path ? asset('storage/'.$course->image_path) : asset('images/placeholder.png') }}">
            <h2 class="mt-8 text-lg font-bold uppercase tracking-wide">Анотація</h2>
            <p class="mt-3 leading-relaxed text-stone-700">{{ $course->description }}</p>
        </div>
        <div class="p-10">
            <dl class="divide-y divide-stone-300 border border-line">
                @foreach ([
                    'Статус' => $course->status,
                    'Напрям' => $course->direction->name,
                    'Автор' => $course->author?->name,
                    'Початок' => $course->starts_at->format('d.m.Y H:i'),
                    'Завершення' => $course->ends_at->format('d.m.Y H:i'),
                    'Квота місць' => $course->capacity,
                    'Активні заявки' => $course->active_enrollments_count,
                    'Усього заявок' => $course->enrollments_count,
                    'Вільних місць' => $course->available_places,
                ] as $label => $value)
                    <div class="grid grid-cols-2"><dt class="bg-sand px-4 py-3 text-sm font-bold uppercase">{{ $label }}</dt><dd class="px-4 py-3 font-mono">{{ $value }}</dd></div>
                @endforeach
            </dl>
        </div>
    </div>
</section>
@endsection
