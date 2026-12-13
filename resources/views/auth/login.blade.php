@extends('layouts.app')
@section('title', 'Вхід')
@section('content')
<section class="panel mx-auto max-w-lg">
    <div class="panel-head"><p class="label-mono">Обліковий запис</p><h1 class="mt-2 text-3xl font-bold">Вхід до EduPortal</h1></div>
    <form method="POST" action="{{ route('login') }}" class="space-y-5 p-10">
        @csrf
        <label class="block text-sm font-bold uppercase">Email
            <input type="email" name="email" value="{{ old('email') }}" required class="field font-normal normal-case">
        </label>
        <label class="block text-sm font-bold uppercase">Пароль
            <input type="password" name="password" required class="field font-normal">
        </label>
        <button type="submit" class="btn-dark w-full justify-center">Увійти</button>
        <p class="text-center text-sm">Ще немає облікового запису? <a href="{{ route('register') }}" class="font-bold underline">Зареєструватися</a></p>
    </form>
</section>
@endsection
