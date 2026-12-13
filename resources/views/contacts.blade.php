@extends('layouts.app')
@section('title', 'Контакти')
@section('content')
<section class="panel">
    <div class="panel-head"><p class="label-mono">Розділ 04 • Зворотний зв’язок</p><h1 class="mt-2 text-4xl font-bold">Контакти</h1></div>
    <div class="grid lg:grid-cols-2">
        <div class="border-b border-line bg-[#faf8f3] p-10 lg:border-r lg:border-b-0">
            <h2 class="text-lg font-bold uppercase tracking-wider">Реквізити авторки</h2>
            <p class="mt-3 text-stone-700">З питань організації навчальних потоків, методичних матеріалів або роботи порталу звертайтеся за наведеними контактами.</p>
            <dl class="mt-6 divide-y divide-stone-300 border border-line bg-white text-sm">
                <div class="grid grid-cols-[10rem_1fr]"><dt class="bg-sand px-4 py-3 font-bold uppercase">Авторка</dt><dd class="px-4 py-3">Антонець Аліна</dd></div>
                <div class="grid grid-cols-[10rem_1fr]"><dt class="bg-sand px-4 py-3 font-bold uppercase">Email</dt><dd class="px-4 py-3 font-mono">alina@eduportal.test</dd></div>
                <div class="grid grid-cols-[10rem_1fr]"><dt class="bg-sand px-4 py-3 font-bold uppercase">Локація</dt><dd class="px-4 py-3">м. Київ, Україна</dd></div>
                <div class="grid grid-cols-[10rem_1fr]"><dt class="bg-sand px-4 py-3 font-bold uppercase">Години</dt><dd class="px-4 py-3">Пн-Пт, 09:00-18:00</dd></div>
            </dl>
        </div>
        <div class="p-10">
            <h2 class="text-lg font-bold uppercase tracking-wider">Форма звернення</h2>
            @auth
                <form method="POST" action="{{ route('contacts.store') }}" class="mt-6 space-y-5">
                    @csrf
                    <label class="block text-sm font-bold uppercase">Тема звернення
                        <input name="title" value="{{ old('title') }}" class="field font-normal normal-case">
                        @error('title') <span class="text-sm font-normal normal-case text-red-700">{{ $message }}</span> @enderror
                    </label>
                    <label class="block text-sm font-bold uppercase">Текст повідомлення
                        <textarea name="description" rows="6" class="field font-normal normal-case">{{ old('description') }}</textarea>
                        @error('description') <span class="text-sm font-normal normal-case text-red-700">{{ $message }}</span> @enderror
                    </label>
                    <button class="btn-dark">Надіслати звернення</button>
                </form>
            @else
                <p class="mt-6">Звернення надсилають авторизовані слухачі, щоб відповідь і статус були доступні в особистому кабінеті.</p>
                <a href="{{ route('login') }}" class="btn-dark mt-6">Увійти, щоб написати</a>
            @endauth
        </div>
    </div>
</section>
@endsection
