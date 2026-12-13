@extends('layouts.app')
@section('title', 'Нотатка #'.$note->id)
@section('content')
<section class="panel">
    <div class="panel-head">
        <p><a href="{{ url('/lab') }}" class="underline">← До полігону</a></p>
        <h1 class="mt-2 text-3xl font-bold">{{ $note->title }}</h1>
        <p class="mt-1">Нотатка #{{ $note->id }}; ID власника: {{ $note->user_id }}</p>
        <p class="mt-2 font-bold {{ $unsafe ? 'text-red-800' : 'text-emerald-800' }}">{{ $unsafe ? 'VULNERABLE version' : 'PROTECTED version' }}</p>
    </div>
    <div class="p-10">
        <h2 class="text-lg font-bold uppercase">Вміст</h2>
        <div class="mt-3 border border-stone-400 p-4">
            @if ($unsafe)
                {!! $note->body !!} {{-- UNESCAPED OUTPUT: intentionally vulnerable! --}}
            @else
                {{ $note->body }} {{-- Escaped by Blade --}}
            @endif
        </div>
    </div>
</section>
@endsection
