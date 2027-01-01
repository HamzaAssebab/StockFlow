<?php

namespace App\Enums;

enum UserSex: string
{
    case Male = 'm';
    case Female = 'f';

    public function label(): string
    {
        return match ($this) {
            self::Male => 'Homme',
            self::Female => 'Femme',
        };
    }
}
