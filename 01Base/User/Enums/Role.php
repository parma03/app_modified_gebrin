<?php

declare(strict_types=1);

namespace Base\User\Enums;

enum Role: string
{
    case AdminTU      = 'admin_tu';
    case KepalaSekolah = 'kepala_sekolah';
    case Guru         = 'guru';
    case Staff        = 'staff';

    public function label(): string
    {
        return match ($this) {
            Role::AdminTU       => 'Admin TU',
            Role::KepalaSekolah => 'Kepala Sekolah',
            Role::Guru          => 'Guru',
            Role::Staff         => 'Staff TU',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function labels(): array
    {
        return array_map(fn($r) => ['value' => $r->value, 'label' => $r->label()], self::cases());
    }

    public function isAdmin(): bool
    {
        return $this === Role::AdminTU;
    }

    public function isKepala(): bool
    {
        return $this === Role::KepalaSekolah;
    }

    public function isPegawai(): bool
    {
        return in_array($this, [Role::Guru, Role::Staff]);
    }
}
