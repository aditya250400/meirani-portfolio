<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum CatalogActionType: string implements HasLabel, HasColor
{
    case WhatsApp = 'whatsapp';
    case External = 'external';

    public static function fromState(mixed $state): ?self
    {
        return $state instanceof self ? $state : self::tryFrom((string) $state);
    }

    public function getLabel(): ?string
    {
        return match ($this) {
            self::WhatsApp => 'WhatsApp',
            self::External => 'Link eksternal',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::WhatsApp => 'success',
            self::External => 'gray',
        };
    }
}
