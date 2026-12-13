@php
    $taken = $course->capacity - $course->available_places;
    $percent = $course->capacity ? round($taken / $course->capacity * 100) : 0;
@endphp
<tr>
    <td><span class="pill-code">{{ $course->code }}</span></td>
    <td class="max-w-md">
        <p class="text-base font-bold">{{ $course->title }}</p>
        <p class="mt-1 text-stone-600">{{ Str::limit($course->description, $compact ?? false ? 70 : 140) }}</p>
    </td>
    <td>{{ $course->direction->name }}</td>
    <td class="font-mono text-xs">
        @if ($compact ?? false)
            {{ $course->starts_at->format('d.m.Y H:i') }}
        @else
            Старт: <b>{{ $course->starts_at->format('d.m.Y') }}</b><br>Фініш: {{ $course->ends_at->format('d.m.Y') }}
        @endif
    </td>
    <td class="min-w-44">
        <p class="flex justify-between font-mono text-xs font-bold"><span>Вільно: {{ $course->available_places }}</span><span>/ {{ $course->capacity }}</span></p>
        <div class="mt-2 h-2 rounded-full bg-stone-200"><div class="h-2 rounded-full bg-ink" style="width: {{ $percent }}%"></div></div>
    </td>
    <td class="text-right"><a href="{{ route('courses.show', $course) }}" class="btn-dark whitespace-nowrap normal-case">{{ ($compact ?? false) ? 'Детальніше' : 'Відкрити →' }}</a></td>
</tr>
