<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Налаштування сайту, які адміністратор змінює з адмін-панелі.
 * Зберігаються в БД, тому переживають перезбирання контейнерів.
 */
class SiteSetting extends Model
{
    protected $fillable = ['key', 'value', 'updated_by'];

    protected $casts = ['value' => 'array'];

    public const ABOUT = 'about_page';

    /** Вміст сторінки «Про мене» за замовчуванням (до першого збереження). */
    public static function aboutDefaults(): array
    {
        return [
            'name' => 'Антонець Аліна',
            'tagline' => 'Розробниця та кураторка навчального порталу EduPortal',
            'status' => 'Курсантка / студентка IT-напряму',
            'specialization' => 'Вебпрограмування, бази даних та інформаційна безпека',
            'group' => 'С-54',
            'goal' => 'Цей вебзастосунок розроблено як єдиний структурований простір для систематизації навчальних дисциплін, методичних матеріалів і практичних занять. Основна ідея полягає у поєднанні академічної лаконічності з повноцінним серверним механізмом обліку слухачів та контролю місткості навчальних потоків.',
            'directions' => [
                ['title' => 'Серверна веброзробка', 'text' => 'Проєктування MVC-застосунків на Laravel, побудова маршрутів, серверна валідація даних та розмежування прав доступу.'],
                ['title' => 'Бази даних', 'text' => 'Реляційні схеми, міграції, зв’язки Eloquent і транзакції в MySQL.'],
                ['title' => 'Інформаційна безпека', 'text' => 'Захист від SQL-ін’єкцій, XSS, CSRF та порушень контролю доступу за OWASP Top 10.'],
            ],
        ];
    }

    public static function about(): array
    {
        $stored = Cache::rememberForever('site_setting.'.self::ABOUT, function () {
            return static::where('key', self::ABOUT)->value('value');
        });
        $stored = is_string($stored) ? json_decode($stored, true) : $stored;

        return array_merge(self::aboutDefaults(), $stored ?? []);
    }

    public static function saveAbout(array $data, ?int $userId): void
    {
        static::updateOrCreate(['key' => self::ABOUT], ['value' => $data, 'updated_by' => $userId]);
        Cache::forget('site_setting.'.self::ABOUT);
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
