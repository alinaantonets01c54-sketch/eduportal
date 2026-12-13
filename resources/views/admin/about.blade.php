@extends('layouts.app')
@section('title', 'Редагування «Про мене»')
@section('content')
@php
    $directions = old('directions', $about['directions']);
@endphp
<section class="panel">
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-line bg-sand px-10 py-8">
        <div>
            <p class="label-mono">Адмін-панель • Конфігурація сайту</p>
            <h1 class="mt-2 text-3xl font-bold">Сторінка «Про мене»</h1>
            <p class="mt-2 text-sm text-stone-600">
                @if ($setting)
                    Останнє збереження: {{ $setting->updated_at->format('d.m.Y H:i') }}@if ($setting->editor), {{ $setting->editor->name }}@endif
                @else
                    Зараз показано типовий вміст, змін ще не збережено.
                @endif
            </p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('about') }}" class="btn-light" target="_blank" rel="noopener">Переглянути сторінку</a>
            <a href="{{ route('admin.index') }}" class="btn-light">До адмін-панелі</a>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.about.update') }}" class="space-y-8 p-10">
        @csrf
        @method('PUT')

        @if ($errors->any())
            <p class="border-l-4 border-red-700 bg-red-50 px-4 py-3 text-red-900" role="alert">Перевірте поля, позначені нижче.</p>
        @endif

        <fieldset class="space-y-5">
            <legend class="label-mono mb-3">Картка авторки</legend>
            <div class="grid gap-5 md:grid-cols-2">
                <label class="block text-sm font-bold uppercase">Ім’я
                    <input name="name" required maxlength="80" value="{{ old('name', $about['name']) }}" class="field font-normal normal-case">
                    @error('name') <span class="text-sm font-normal normal-case text-red-700">{{ $message }}</span> @enderror
                </label>
                <label class="block text-sm font-bold uppercase">Підпис під іменем
                    <input name="tagline" required maxlength="150" value="{{ old('tagline', $about['tagline']) }}" class="field font-normal normal-case">
                    @error('tagline') <span class="text-sm font-normal normal-case text-red-700">{{ $message }}</span> @enderror
                </label>
            </div>
            <div class="grid gap-5 md:grid-cols-[1fr_1fr_10rem]">
                <label class="block text-sm font-bold uppercase">Статус
                    <input name="status" required maxlength="100" value="{{ old('status', $about['status']) }}" class="field font-normal normal-case">
                    @error('status') <span class="text-sm font-normal normal-case text-red-700">{{ $message }}</span> @enderror
                </label>
                <label class="block text-sm font-bold uppercase">Спеціалізація
                    <input name="specialization" required maxlength="150" value="{{ old('specialization', $about['specialization']) }}" class="field font-normal normal-case">
                    @error('specialization') <span class="text-sm font-normal normal-case text-red-700">{{ $message }}</span> @enderror
                </label>
                <label class="block text-sm font-bold uppercase">Група
                    <input name="group" required maxlength="20" value="{{ old('group', $about['group']) }}" class="field font-normal">
                    @error('group') <span class="text-sm font-normal normal-case text-red-700">{{ $message }}</span> @enderror
                </label>
            </div>
        </fieldset>

        <fieldset>
            <legend class="label-mono mb-3">Мета створення навчальної вебсторінки</legend>
            <label class="block text-sm font-bold uppercase">Текст (абзаци розділяйте порожнім рядком)
                <textarea name="goal" rows="6" required maxlength="3000" class="field font-normal normal-case">{{ old('goal', $about['goal']) }}</textarea>
                @error('goal') <span class="text-sm font-normal normal-case text-red-700">{{ $message }}</span> @enderror
            </label>
        </fieldset>

        <fieldset>
            <legend class="label-mono mb-3">Ключові напрями навчальної діяльності (до 8)</legend>
            @error('directions') <p class="mb-3 text-sm text-red-700">{{ $message }}</p> @enderror
            <div class="space-y-4" id="direction-rows">
                @foreach (array_values($directions) as $i => $row)
                    <div class="direction-row grid gap-4 border border-line p-4 md:grid-cols-[14rem_1fr_auto]">
                        <label class="block text-sm font-bold uppercase">Назва
                            <input name="directions[{{ $i }}][title]" value="{{ $row['title'] ?? '' }}" maxlength="60" class="field font-normal normal-case">
                        </label>
                        <label class="block text-sm font-bold uppercase">Опис
                            <textarea name="directions[{{ $i }}][text]" rows="2" maxlength="400" class="field font-normal normal-case">{{ $row['text'] ?? '' }}</textarea>
                        </label>
                        <button type="button" class="btn-light self-end" data-remove-row>Видалити</button>
                    </div>
                @endforeach
            </div>
            @foreach ($errors->get('directions.*') as $messages)
                <p class="mt-2 text-sm text-red-700">{{ $messages[0] }}</p>
            @endforeach
            <button type="button" class="btn-light mt-4" id="add-direction">+ Додати напрям</button>
            <p class="mt-2 text-sm text-stone-600">Рядок з порожніми полями не зберігається.</p>
        </fieldset>

        <div class="flex flex-wrap gap-3 border-t border-line pt-6">
            <button type="submit" class="btn-dark">Зберегти зміни</button>
            <a href="{{ route('admin.about.edit') }}" class="btn-light">Скасувати</a>
        </div>
    </form>
</section>
@endsection

@push('scripts')
<script>
(() => {
    const box = document.getElementById('direction-rows');
    const add = document.getElementById('add-direction');
    const MAX = 8;
    // Після додавання чи видалення рядка перенумеровуємо name="directions[i][...]".
    const renumber = () => {
        const rows = box.querySelectorAll('.direction-row');
        rows.forEach((row, i) => row.querySelectorAll('[name]').forEach(el => {
            el.name = el.name.replace(/directions\[\d+\]/, `directions[${i}]`);
        }));
        rows.forEach(row => row.querySelector('[data-remove-row]').hidden = rows.length === 1);
        add.hidden = rows.length >= MAX;
    };
    add.addEventListener('click', () => {
        const row = box.querySelector('.direction-row').cloneNode(true);
        row.querySelectorAll('input, textarea').forEach(el => el.value = '');
        box.appendChild(row);
        renumber();
        row.querySelector('input').focus();
    });
    box.addEventListener('click', e => {
        const btn = e.target.closest('[data-remove-row]');
        if (btn) { btn.closest('.direction-row').remove(); renumber(); }
    });
    renumber();
})();
</script>
@endpush
