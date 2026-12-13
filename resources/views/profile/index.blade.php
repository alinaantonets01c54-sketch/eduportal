@extends('layouts.app')
@section('title', 'Особистий кабінет')
@section('content')
<section class="panel">
    <div class="panel-head"><p class="label-mono">Особистий кабінет слухача</p><h1 class="mt-2 text-3xl font-bold">{{ $user->name }}</h1><p class="mt-1 font-mono text-sm">{{ $user->email }}</p></div>
    <div class="p-10">
        <h2 class="text-lg font-bold uppercase">Мої заявки на потоки</h2>
        <div class="mt-4 overflow-x-auto"><table class="tbl">
            <thead><tr><th>Шифр</th><th>Дисципліна</th><th>Дата подання</th><th>Статус</th><th>Дія</th></tr></thead>
            <tbody>
            @forelse ($enrollments as $enrollment)
                <tr>
                    <td><span class="pill-code">{{ $enrollment->course->code }}</span></td>
                    <td>@if ($enrollment->course->status === 'published')
                            <a href="{{ route('courses.show', $enrollment->course) }}" class="font-semibold underline">{{ $enrollment->course->title }}</a>
                        @else {{ $enrollment->course->title }} <span class="text-stone-500">(архів)</span> @endif</td>
                    <td class="font-mono text-xs">{{ $enrollment->created_at->format('d.m.Y H:i') }}</td>
                    <td>{{ $enrollment->status === 'active' ? 'активна' : 'скасована' }}</td>
                    <td>@if ($enrollment->status === 'active')
                        <form method="POST" action="{{ route('enrollments.destroy', $enrollment->course) }}">
                            @csrf @method('DELETE') <button class="btn-light px-3 py-1 text-xs">Скасувати</button>
                        </form>
                    @endif</td>
                </tr>
            @empty
                <tr><td colspan="5">Заявок поки немає.</td></tr>
            @endforelse
            </tbody>
        </table></div>
        {{ $enrollments->links() }}

        <h2 class="mt-10 text-lg font-bold uppercase">Мої звернення</h2>
        <ul class="mt-4 list-disc pl-6">
            @forelse ($appeals as $appeal)
                <li><a href="{{ route('appeals.show', $appeal) }}" class="underline">#{{ $appeal->id }} {{ $appeal->title }}</a></li>
            @empty
                <li class="list-none">Звернень немає.</li>
            @endforelse
        </ul>
    </div>
</section>
@endsection
