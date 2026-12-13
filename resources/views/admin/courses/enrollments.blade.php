@extends('layouts.app')
@section('title', 'Слухачі '.$course->code)
@section('content')
<section class="panel">
    <div class="panel-head"><p class="label-mono">Відомість слухачів • {{ $course->code }}</p><h1 class="mt-2 text-3xl font-bold">{{ $course->title }}</h1></div>
    <div class="overflow-x-auto"><table class="tbl">
        <thead><tr><th>№</th><th>Слухач</th><th>Email</th><th>Дата подання</th><th>Статус</th></tr></thead>
        <tbody>
        @forelse ($enrollments as $enrollment)
            <tr><td class="font-mono">{{ $enrollments->firstItem() + $loop->index }}</td><td>{{ $enrollment->user->name }}</td><td class="font-mono text-xs">{{ $enrollment->user->email }}</td>
                <td class="font-mono text-xs">{{ $enrollment->created_at->format('d.m.Y H:i') }}</td><td>{{ $enrollment->status }}</td></tr>
        @empty
            <tr><td colspan="5">Заявок немає.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    <div class="px-10 py-6">{{ $enrollments->links() }}</div>
</section>
@endsection
