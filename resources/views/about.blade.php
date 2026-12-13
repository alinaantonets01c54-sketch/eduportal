@extends('layouts.app')
@section('title', 'Про мене')
@section('content')
<section class="panel">
    <div class="panel-head flex flex-wrap items-end justify-between gap-4">
        <div><p class="label-mono">Розділ 01 • Персональний профіль</p><h1 class="mt-2 text-4xl font-bold">Про мене</h1></div>
        @can('admin')
            <a href="{{ route('admin.about.edit') }}" class="btn-light">Редагувати сторінку</a>
        @endcan
    </div>
    <div class="grid lg:grid-cols-[1fr_2fr]">
        <div class="space-y-6 border-b border-line p-10 lg:border-r lg:border-b-0">
            <div class="border border-line p-6">
                <p class="label-mono">Авторка навчальної сторінки</p>
                <p class="mt-2 text-2xl font-bold">{{ $about['name'] }}</p>
                <p class="mt-2 text-sm text-stone-600">{{ $about['tagline'] }}</p>
            </div>
            <dl class="divide-y divide-stone-300 border border-line text-sm">
                <div class="grid grid-cols-[9rem_1fr]"><dt class="bg-sand px-4 py-3 font-bold uppercase">Статус</dt><dd class="px-4 py-3">{{ $about['status'] }}</dd></div>
                <div class="grid grid-cols-[9rem_1fr]"><dt class="bg-sand px-4 py-3 font-bold uppercase">Спеціалізація</dt><dd class="px-4 py-3">{{ $about['specialization'] }}</dd></div>
                <div class="grid grid-cols-[9rem_1fr]"><dt class="bg-sand px-4 py-3 font-bold uppercase">Група</dt><dd class="px-4 py-3">{{ $about['group'] }}</dd></div>
            </dl>
        </div>
        <div class="p-10">
            <h2 class="border-b border-line pb-3 text-xl font-bold uppercase">Мета створення навчальної вебсторінки</h2>
            @foreach (preg_split('/\R{2,}/', trim($about['goal'])) as $paragraph)
                <p class="mt-4 leading-relaxed">{{ $paragraph }}</p>
            @endforeach
            <h2 class="mt-10 border-b border-line pb-3 text-xl font-bold uppercase">Ключові напрями навчальної діяльності</h2>
            <dl class="mt-4 divide-y divide-stone-300 border border-line">
                @foreach ($about['directions'] as $direction)
                    <div class="grid sm:grid-cols-[14rem_1fr]"><dt class="bg-sand p-4 font-bold">{{ $direction['title'] }}</dt><dd class="p-4">{{ $direction['text'] }}</dd></div>
                @endforeach
            </dl>
        </div>
    </div>
</section>
@endsection
