<?php

namespace Database\Seeders;

use App\Models\{Appeal, Course, Direction, Enrollment, LabNote, Task, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Адміністратор (кураторка порталу). Паролі лише для локального навчання.
        $admin = User::firstOrNew(['email' => 'admin@eduportal.test']);
        $admin->forceFill(['name' => 'Антонець Аліна', 'role' => 'admin',
            'password' => Hash::make('DemoPass123!')])->save();

        $names = ['Аліса Ковальчук', 'Богдан Мельник', 'Вікторія Шевчук', 'Григорій Бондар',
            'Дарина Ткаченко', 'Євген Кравчук', 'Жанна Олійник', 'Захар Поліщук',
            'Ірина Лисенко', 'Кирило Савченко', 'Лілія Руденко', 'Максим Мороз',
            'Надія Гуменюк', 'Олег Павленко'];
        $emails = ['alisa', 'bohdan', 'viktoriia', 'hryhorii', 'daryna', 'yevhen', 'zhanna',
            'zakhar', 'iryna', 'kyrylo', 'liliia', 'maksym', 'nadiia', 'oleh'];

        $users = collect($names)->map(fn ($name, $i) => User::updateOrCreate(
            ['email' => $emails[$i].'@eduportal.test'],
            ['name' => $name, 'password' => Hash::make('DemoPass123!')]
        ));

        $directions = collect([
            'web-php' => 'Вебпрограмування та PHP',
            'databases' => 'Бази даних та SQL',
            'security' => 'Кібербезпека та захист',
            'networks' => 'Комп’ютерні мережі',
            'devops' => 'Архітектура ПЗ та DevOps',
            'frontend' => 'Інтерфейс та верстка',
        ])->map(fn ($name, $slug) => Direction::firstOrCreate(['slug' => $slug], ['name' => $name]));

        // [шифр, назва, напрям, квота, активні заявки, статус, анотація]
        $courses = [
            ['Д-001', 'Розроблення серверних вебзастосунків на Laravel', 'web-php', 16, 6, 'published',
                'Практичний курс із проєктування MVC-архітектури, маршрутизації, Eloquent ORM, серверної валідації Form Request та побудови захищених кабінетів.'],
            ['Д-002', 'Проєктування реляційних баз даних у MySQL 8', 'databases', 5, 5, 'published',
                'Нормалізація схем, індексування таблиць, зовнішні ключі, транзакції та рівні ізоляції на прикладі MySQL 8.'],
            ['Д-003', 'Захист вебзастосунків за стандартом OWASP Top 10', 'security', 12, 6, 'published',
                'Аналіз вразливостей вебсистем: протидія SQL-ін’єкціям, міжсайтовому скриптингу, порушенням контролю доступу.'],
            ['Д-004', 'Маршрутизація та комутація в корпоративних мережах', 'networks', 15, 3, 'published',
                'Побудова багаторівневої мережевої інфраструктури, налаштування VLAN, статичної та динамічної маршрутизації.'],
            ['Д-005', 'Проєктування REST API та мікросервісної взаємодії', 'devops', 18, 4, 'published',
                'Стандарти проєктування програмних інтерфейсів, версіонування контрактів, обмін JSON між сервісами.'],
            ['Д-006', 'Адаптивна верстка інтерфейсів на Tailwind CSS', 'frontend', 20, 3, 'published',
                'Утилітарні класи, адаптивні сітки, типографіка та доступність навчальних вебінтерфейсів.'],
            ['Д-007', 'Адміністрування, резервне копіювання та реплікація СУБД', 'databases', 10, 4, 'published',
                'Резервне копіювання, відновлення, налаштування реплікації та моніторинг продуктивності серверів баз даних.'],
            ['Д-008', 'Контейнеризація вебзастосунків із Docker', 'devops', 14, 2, 'published',
                'Образи, контейнери, docker compose і відтворюване розгортання Laravel-застосунку.'],
            ['Д-009', 'Криптографічний захист даних у вебсистемах', 'security', 12, 2, 'published',
                'Хешування паролів, TLS, керування секретами та захист персональних даних слухачів.'],
            ['Д-010', 'Асинхронна взаємодія: AJAX, Fetch API та Alpine.js', 'web-php', 16, 0, 'published',
                'Формування асинхронних HTTP-запитів, опрацювання JSON-відповідей і реактивне оновлення сторінки.'],
            ['Д-011', 'Безпека бездротових мереж', 'networks', 12, 0, 'published',
                'Стандарти WPA3, сегментація гостьових мереж і виявлення несанкціонованих точок доступу.'],
            ['Д-012', 'Тестування вебзастосунків із PHPUnit', 'web-php', 15, 0, 'published',
                'Feature- і unit-тести, тестові бази даних, фабрики та автоматизація перевірок у Laravel.'],
            ['Д-013', 'Моніторинг і журналювання серверної інфраструктури', 'devops', 10, 0, 'published',
                'Збирання журналів, метрики, сповіщення про інциденти та аналіз подій безпеки.'],
            ['Д-014', 'Основи UX для освітніх платформ', 'frontend', 20, 0, 'draft',
                'Дослідження потреб слухачів, прототипування сторінок і перевірка зручності навчальних сервісів.'],
            ['Д-015', 'Мережеві протоколи прикладного рівня', 'networks', 12, 0, 'archived',
                'HTTP, DNS, SMTP та інші протоколи прикладного рівня. Потік завершено, курс перенесено до архіву.'],
        ];

        $start = Carbon::create(2026, 12, 21, 10, 0);
        foreach ($courses as $i => [$code, $title, $dir, $capacity, $active, $status, $text]) {
            $startsAt = $start->copy()->addDays($i * 3);
            $course = Course::updateOrCreate(['code' => $code], [
                'title' => $title,
                'direction_id' => $directions[$dir]->id,
                'created_by' => $admin->id,
                'description' => $text,
                'starts_at' => $startsAt,
                'ends_at' => $startsAt->copy()->addDays(40)->setTime(18, 0),
                'capacity' => $capacity,
                'status' => $status,
            ]);

            for ($n = 0; $n < $active; $n++) {
                $user = $users[($i * 3 + $n) % $users->count()];
                Enrollment::updateOrCreate(
                    ['user_id' => $user->id, 'course_id' => $course->id],
                    ['status' => 'active']
                );
            }
        }

        // Скасовані заявки для перевірки повторної активації та архіву.
        $archived = Course::where('code', 'Д-015')->first();
        foreach ([$users[0], $users[1]] as $user) {
            Enrollment::updateOrCreate(['user_id' => $user->id, 'course_id' => $archived->id],
                ['status' => 'cancelled']);
        }
        Enrollment::updateOrCreate(['user_id' => $users[13]->id,
            'course_id' => Course::where('code', 'Д-004')->value('id')], ['status' => 'cancelled']);

        // ПР 3-10, 3-11: робочі завдання кураторки.
        Task::query()->delete();
        foreach (['Підготувати відомість слухачів потоку Д-001',
                  'Оновити анотацію дисципліни Д-003',
                  'Перевірити заповнення квоти потоку Д-002'] as $title) {
            $task = new Task;
            $task->title = $title;
            $task->save();
        }

        // ПР 3-17: навчальні нотатки двох слухачів для вправи з IDOR.
        $alisa = $users[0];
        $bohdan = $users[1];
        LabNote::query()->delete();
        LabNote::create(['user_id' => $alisa->id, 'title' => 'Конспект Аліси до Д-001',
            'body' => 'Навчальний запис слухачки Аліси: маршрути, контролери, Blade.']);
        LabNote::create(['user_id' => $bohdan->id, 'title' => 'Приватна нотатка Богдана',
            'body' => 'Особисті нотатки Богдана щодо підготовки до Д-003 (лише тестові дані).']);

        Appeal::query()->delete();
        Appeal::create(['user_id' => $alisa->id, 'title' => 'Перенесення дати потоку Д-001',
            'description' => 'Прошу повідомити, чи можливо перейти на пізніший потік.']);
        Appeal::create(['user_id' => $bohdan->id, 'title' => 'Доступ до матеріалів Д-003',
            'description' => 'Не відкривається архів із методичними матеріалами (тестове звернення).']);
    }
}
