@extends('layouts.app')
@section('title', 'План підготовки: API')
@section('content')
<section class="panel">
    <div class="panel-head">
        <p class="label-mono">Адміністративна панель • Серверний API /tasks/data</p>
        <h1 class="mt-2 text-3xl font-bold">Список завдань</h1>
        <p class="mt-2 text-stone-600">Сторінка працює через Fetch API. Сервер перевіряє дані та повертає JSON.</p>
    </div>
    <div class="grid lg:grid-cols-[1fr_1.3fr]">
        <form id="task-form" class="space-y-4 border-b border-line p-10 lg:border-r lg:border-b-0">
            <label for="title" class="block text-sm font-bold uppercase">Назва завдання</label>
            <input id="title" type="text" class="field">
            <label for="description" class="block text-sm font-bold uppercase">Опис (необов’язково)</label>
            <textarea id="description" rows="3" class="field"></textarea>
            <button type="submit" class="btn-dark">Додати</button>
            <p id="status" role="status" class="min-h-6 text-sm"></p>
        </form>
        <div class="p-10">
            <h2 class="text-lg font-bold uppercase">Збережені завдання</h2>
            <ul id="tasks" class="mt-4 divide-y divide-stone-300 border-y border-stone-300"></ul>
        </div>
    </div>
</section>
@endsection

@push('scripts')
    <script src="{{ asset('js/tasks.js') }}" defer></script>
@endpush
