@extends('layouts.app')
@section('title', 'Статистика')
@section('content')
<section class="panel">
    <div class="panel-head"><p class="label-mono">Адміністративна панель</p><h1 class="mt-2 text-3xl font-bold">Статистика EduPortal</h1></div>
    @include('admin.partials.stats')
    @include('admin.partials.top')
    <div class="border-y border-line bg-sand px-10 py-6"><h2 class="text-xl font-bold">Користувачі</h2></div>
    <div class="overflow-x-auto"><table class="tbl">
        <thead><tr><th>ID</th><th>Ім’я</th><th>Email</th><th>Роль</th><th>Активні заявки</th></tr></thead>
        <tbody>
        @foreach ($users as $user)
            <tr><td class="font-mono">{{ $user->id }}</td><td>{{ $user->name }}</td><td class="font-mono text-xs">{{ $user->email }}</td><td>{{ $user->role }}</td><td class="font-mono">{{ $user->enrollments_count }}</td></tr>
        @endforeach
        </tbody>
    </table></div>
    <div class="px-10 py-6">{{ $users->links() }}</div>
</section>
@endsection
