<?php

namespace App\Models;

use App\Enums\QuotationStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Observação interna ou mudança de estado de um pedido de proposta.
 */
class QuotationNote extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['quotation_request_id', 'user_id', 'body', 'status_from', 'status_to'];

    protected function casts(): array
    {
        return [
            'status_from' => QuotationStatus::class,
            'status_to' => QuotationStatus::class,
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
