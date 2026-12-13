@extends('layouts.app')
@section('title', 'Керування дисциплінами')
@section('content')
<section class="panel">
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-line bg-sand px-10 py-8">
        <div><p class="label-mono">Адміністративна панель</p><h1 class="mt-2 text-3xl font-bold">Реєстр дисциплін (керування)</h1></div>
        <a href="{{ route('admin.courses.create') }}" class="btn-dark">+ Створити дисципліну</a>
    </div>
    <div class="overflow-x-auto"><table class="tbl">
        <thead><tr><th>Шифр</th><th>Назва</th><th>Напрям</th><th>Статус</th><th>Період</th><th>Квота</th><th>Заявки</th><th>Дії</th></tr></thead>
        <tbody>
        @foreach ($courses as $course)
            <tr>
                <td class="font-mono font-bold">{{ $course->code }}</td>
                <td class="font-semibold">{{ $course->title }}</td>
                <td>{{ $course->direction->name }}</td>
                <td><span class="rounded px-2 py-0.5 font-mono text-xs {{ ['published' => 'bg-emerald-100 text-emerald-900', 'draft' => 'bg-amber-100 text-amber-900', 'archived' => 'bg-stone-200 text-stone-700'][$course->status] }}">{{ $course->status }}</span></td>
                <td class="font-mono text-xs">{{ $course->starts_at->format('d.m.Y') }}<br>{{ $course->ends_at->format('d.m.Y') }}</td>
                <td class="font-mono">{{ $course->capacity }}</td>
                <td class="font-mono">{{ $course->active_enrollments_count }} / {{ $course->enrollments_count }}</td>
                <td class="space-y-1 text-xs font-bold uppercase">
                    <a href="{{ route('admin.courses.show', $course) }}" class="block underline">Переглянути</a>
                    <a href="{{ route('admin.courses.edit', $course) }}" class="block underline">Редагувати</a>
                    <a href="{{ route('admin.courses.enrollments', $course) }}" class="block underline">Заявки</a>
                    <form method="POST" action="{{ route('admin.courses.destroy', $course) }}"
                          data-confirm="Видалити або архівувати дисципліну {{ $course->code }}?">
                        @csrf @method('DELETE')
                        <button type="submit" class="uppercase text-red-800 underline">Видалити</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table></div>
    <div class="px-10 py-6">{{ $courses->links() }}</div>
</section>
@endsection
