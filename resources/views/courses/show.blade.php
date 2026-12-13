@extends('layouts.app')
@section('title', $course->title)
@section('content')
<a href="{{ route('courses.index') }}" class="mb-6 inline-block font-semibold hover:underline">← Повернутися до реєстру</a>
<article class="panel">
    <div class="panel-head">
        <p class="label-mono">Паспорт дисципліни • {{ $course->direction->name }}</p>
        <h1 class="mt-2 flex flex-wrap items-center gap-4 text-3xl font-bold"><span class="pill-code text-sm">{{ $course->code }}</span>{{ $course->title }}</h1>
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
                    'Початок потоку' => $course->starts_at->format('d.m.Y H:i'),
                    'Завершення' => $course->ends_at->format('d.m.Y H:i'),
                    'Квота місць' => $course->capacity,
                    'Активні заявки' => $course->active_enrollments_count,
                    'Вільних місць' => $course->available_places,
                ] as $label => $value)
                    <div class="grid grid-cols-2"><dt class="bg-sand px-4 py-3 text-sm font-bold uppercase">{{ $label }}</dt><dd class="px-4 py-3 font-mono">{{ $value }}</dd></div>
                @endforeach
            </dl>
            <div class="mt-8">
                @guest
                    <a href="{{ route('login') }}" class="btn-dark">Увійти, щоб подати заявку</a>
                @else
                    @if ($ownActive)
                        <p class="mb-3 font-semibold text-emerald-800">Ви записані на цей потік.</p>
                        <form method="POST" action="{{ route('enrollments.destroy', $course) }}">
                            @csrf @method('DELETE') <button class="btn-light">Скасувати заявку</button>
                        </form>
                    @elseif ($course->starts_at->isFuture() && $course->available_places > 0)
                        <form method="POST" action="{{ route('enrollments.store', $course) }}">
                            @csrf <button class="btn-dark">Подати заявку на потік</button>
                        </form>
                    @else
                        <p class="font-semibold text-red-800">Подання заявок закрито або немає вільних місць.</p>
                    @endif
                @endguest
            </div>
        </div>
    </div>
</article>
@endsection
