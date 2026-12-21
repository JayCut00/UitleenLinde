<?php

namespace App\Enums;

enum ToolStatus: string
{
    case InOrde = 'in_orde';
    case Kapot = 'kapot';
    case InReparatie = 'in_reparatie';

    public function label(): string
    {
        return match ($this) {
            self::InOrde => 'in orde',
            self::Kapot => 'kapot',
            self::InReparatie => 'in reparatie',
        };
    }
}
