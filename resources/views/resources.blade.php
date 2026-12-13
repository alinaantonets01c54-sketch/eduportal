@extends('layouts.app')
@section('title', 'Ресурси')
@section('content')
@php
$resources = [
    ['Офіційна документація фреймворку Laravel', 'Повний довідник з маршрутизації, Eloquent ORM, міграцій, валідації Form Request та тестування.', 'Вебпрограмування та PHP', 'Документація', 'https://laravel.com/docs'],
    ['Документація Tailwind CSS', 'Утилітарні класи для побудови адаптивних макетів, типографіки, таблиць і сіток.', 'Інтерфейс та верстка', 'Довідник', 'https://tailwindcss.com/docs'],
    ['MySQL 8.4 Reference Manual', 'Специфікація типів даних, індексів, зовнішніх ключів, транзакцій та рівнів ізоляції в MySQL.', 'Бази даних та SQL', 'Специфікація', 'https://dev.mysql.com/doc/refman/8.4/en/'],
    ['OWASP Top 10 Web Application Security Risks', 'Класифікація найпоширеніших вразливостей вебзастосунків і методи протидії SQL-ін’єкціям, XSS і CSRF.', 'Кібербезпека та захист', 'Стандарт безпеки', 'https://owasp.org/Top10/'],
];
@endphp
<section class="panel">
    <div class="panel-head"><p class="label-mono">Розділ 03 • Бібліотека посилань</p><h1 class="mt-2 text-4xl font-bold">Корисні навчальні ресурси</h1><p class="mt-2">Перевірена технічна документація, стандарти та освітні портали для самостійної підготовки.</p></div>
    <div class="overflow-x-auto"><table class="tbl">
        <thead><tr><th>№</th><th>Назва та опис ресурсу</th><th>Напрям</th><th>Тип</th><th class="text-right">Посилання</th></tr></thead>
        <tbody>
        @foreach ($resources as $i => [$title, $text, $dir, $type, $url])
            <tr><td class="font-mono">{{ sprintf('%02d', $i + 1) }}</td><td><p class="text-base font-bold">{{ $title }}</p><p class="text-stone-600">{{ $text }}</p></td><td class="font-semibold">{{ $dir }}</td><td class="uppercase">{{ $type }}</td><td class="text-right"><a href="{{ $url }}" target="_blank" rel="noopener" class="btn-light">Відкрити ↗</a></td></tr>
        @endforeach
        </tbody>
    </table></div>
</section>
@endsection
