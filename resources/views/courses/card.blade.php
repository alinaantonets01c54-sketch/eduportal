@php
    $taken = $course->capacity - $course->available_places;
    $percent = $course->capacity ? round($taken / $course->capacity * 100) : 0;
@endphp
<article class="flex flex-col overflow-hidden border border-line bg-white" data-course-card>
    <img class="h-40 w-full object-cover" alt="{{ $course->title }}"
         src="{{ $course->image_path ? asset('storage/'.$course->image_path) : asset('images/placeholder.png') }}">
    <div class="flex flex-1 flex-col p-5">
        <div class="flex items-center justify-between gap-2">
            <span class="pill-code">{{ $course->code }}</span>
            <span class="label-mono text-right">{{ $course->direction->name }}</span>
        </div>
        <h2 class="mt-3 text-lg font-bold leading-snug">{{ $course->title }}</h2>
        <p class="mt-2 flex-1 text-sm text-stone-600">{{ Str::limit($course->description, 110) }}</p>
        <p class="mt-4 font-mono text-xs">Старт: <b>{{ $course->starts_at->format('d.m.Y H:i') }}</b></p>
        <p class="mt-2 flex justify-between font-mono text-xs font-bold"><span>Вільних місць: {{ $course->available_places }}</span><span>/ {{ $course->capacity }}</span></p>
        <div class="mt-2 h-2 rounded-full bg-stone-200"><div class="h-2 rounded-full bg-ink" style="width: {{ $percent }}%"></div></div>
        <a href="{{ route('courses.show', $course) }}" class="btn-dark mt-5 justify-center normal-case">Детальніше</a>
    </div>
</article>
