<?php

namespace App\Enums;

/**
 * Estados de um pedido de proposta.
 */
enum QuotationStatus: string
{
    case Received = 'received';
    case Analysis = 'analysis';
    case Negotiation = 'negotiation';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Received => 'Recebido',
            self::Analysis => 'Em análise',
            self::Negotiation => 'Em negociação',
            self::Completed => 'Concluído',
            self::Cancelled => 'Cancelado',
        };
    }

    /** Cor do distintivo no painel (classes Bootstrap). */
    public function color(): string
    {
        return match ($this) {
            self::Received => 'primary',
            self::Analysis => 'info',
            self::Negotiation => 'warning',
            self::Completed => 'success',
            self::Cancelled => 'secondary',
        };
    }

    public function isOpen(): bool
    {
        return in_array($this, [self::Received, self::Analysis, self::Negotiation], true);
    }

    /** @return array<string, string> valor => etiqueta */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $case) => [$case->value => $case->label()])->all();
    }
}
