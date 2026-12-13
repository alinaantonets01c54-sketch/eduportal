@extends('layouts.app')
@section('title', 'Реєстрація')
@section('content')
<section class="panel mx-auto max-w-lg">
    <div class="panel-head"><p class="label-mono">Новий слухач</p><h1 class="mt-2 text-3xl font-bold">Реєстрація в EduPortal</h1></div>
    <form method="POST" action="{{ route('register') }}" class="space-y-5 p-10">
        @csrf
        <label class="block text-sm font-bold uppercase">Ім’я та прізвище
            <input name="name" value="{{ old('name') }}" required class="field font-normal normal-case">
        </label>
        <label class="block text-sm font-bold uppercase">Email
            <input type="email" name="email" value="{{ old('email') }}" required class="field font-normal normal-case">
        </label>
        <label class="block text-sm font-bold uppercase">Пароль
            <input type="password" name="password" required class="field font-normal">
        </label>
        <label class="block text-sm font-bold uppercase">Повторіть пароль
            <input type="password" name="password_confirmation" required class="field font-normal">
        </label>
        <button type="submit" class="btn-dark w-full justify-center">Зареєструватися</button>
    </form>
</section>
@endsection
