<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum CatalogPriceType: string implements HasLabel, HasColor
{
    case Fixed = 'fixed';
    case StartingFrom = 'starting_from';
    case Custom = 'custom';
    case Free = 'free';

    public static function fromState(mixed $state): ?self
    {
        return $state instanceof self ? $state : self::tryFrom((string) $state);
    }

    /** Harga hanya diisi untuk fixed dan starting_from. */
    public function hasPrice(): bool
    {
        return in_array($this, [self::Fixed, self::StartingFrom], true);
    }

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Fixed => 'Fixed (harga tetap)',
            self::StartingFrom => 'Starting from (mulai dari)',
            self::Custom => 'Custom pricing',
            self::Free => 'Free (gratis)',
        };
    }

    /** Teks pendek untuk badge di kartu. */
    public function badge(): string
    {
        return match ($this) {
            self::Fixed => 'Harga tetap',
            self::StartingFrom => 'Mulai dari',
            self::Custom => 'Custom',
            self::Free => 'Free',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::Fixed => 'primary',
            self::StartingFrom => 'info',
            self::Custom => 'warning',
            self::Free => 'success',
        };
    }
}
