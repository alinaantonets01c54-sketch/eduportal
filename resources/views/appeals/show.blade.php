@extends('layouts.app')
@section('title', 'Звернення #'.$appeal->id)
@section('content')
<section class="panel">
    <div class="panel-head">
        <p class="label-mono">Звернення до кураторки • {{ ($unsafe ?? false) ? 'VULNERABLE version' : 'PROTECTED version (AppealPolicy)' }}</p>
        <h1 class="mt-2 text-3xl font-bold">#{{ $appeal->id }} {{ $appeal->title }}</h1>
        <p class="mt-1">Автор: {{ $appeal->user->name }} (ID {{ $appeal->user_id }}) • {{ $appeal->created_at->format('d.m.Y H:i') }}</p>
    </div>
    <div class="p-10"><p class="leading-relaxed">{{ $appeal->description }}</p></div>
</section>
@endsection
