<?php

namespace App\Enums;

enum UserPosition: string
{
    case PROGRAMMER = 'programmer';
    case QA = 'QA';
    case MANAGER = 'manager';

    public function label(): string
    {
        return match ($this) {
            self::PROGRAMMER => 'програміст',
            self::QA => 'тестувальник',
            self::MANAGER => 'менеджер',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function options(): array
    {
        $options = [];
        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }
        return $options;
    }

    public static function labelFor(string $value): string
    {
        $position = self::tryFrom($value);
        return $position?->label() ?? $value;
    }
}
