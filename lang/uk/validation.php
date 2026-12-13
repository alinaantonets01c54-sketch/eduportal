<?php

// Українські повідомлення валідації EduPortal (решта ключів береться з lang/en).
return array_replace_recursive(require __DIR__.'/../en/validation.php', [
    'after' => 'Поле «:attribute» має містити дату пізнішу за :date.',
    'after_or_equal' => 'Поле «:attribute» має містити дату не ранішу за :date.',
    'confirmed' => 'Підтвердження поля «:attribute» не збігається.',
    'date_format' => 'Поле «:attribute» не відповідає формату :format.',
    'email' => 'Поле «:attribute» має містити коректну email-адресу.',
    'exists' => 'Вибране значення поля «:attribute» не існує.',
    'image' => 'Файл «:attribute» має бути зображенням.',
    'in' => 'Вибране значення поля «:attribute» некоректне.',
    'integer' => 'Поле «:attribute» має бути цілим числом.',
    'max' => [
        'file' => 'Файл «:attribute» не може бути більшим за :max КБ.',
        'numeric' => 'Поле «:attribute» не може бути більшим за :max.',
        'string' => 'Поле «:attribute» не може містити понад :max символів.',
    ],
    'mimes' => 'Файл «:attribute» має бути одного з типів: :values.',
    'min' => [
        'numeric' => 'Поле «:attribute» має бути не меншим за :min.',
        'string' => 'Поле «:attribute» має містити щонайменше :min символів.',
    ],
    'regex' => 'Поле «:attribute» має некоректний формат.',
    'required' => 'Поле «:attribute» є обов’язковим.',
    'string' => 'Поле «:attribute» має бути рядком.',
    'unique' => 'Значення поля «:attribute» уже використовується.',
    'uploaded' => 'Не вдалося завантажити файл «:attribute».',
    'attributes' => [
        'title' => 'назва', 'description' => 'опис', 'name' => 'ім’я', 'email' => 'email',
        'password' => 'пароль', 'q' => 'пошук', 'direction' => 'напрям', 'from' => 'початок від',
        'to' => 'початок до', 'body' => 'текст',
    ],
]);
