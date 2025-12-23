<?php

namespace App\Emun;

enum TaskStatus: string
{
    case Active = 'active';
    case Inactive = 'inactive';
    /**
     * @return array
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * @return string
     */
    public function label(): string
    {
        return match ($this) {
            self::Active => 'Активный',
            self::Inactive => 'Неактивный',
        };
    }

    /**
     * @return TaskStatus
     */
    public static function randomForFactory()
    {
        return self::cases()[array_rand(self::cases())];
    }
}
