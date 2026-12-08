<?php

namespace App\Models;

use App\Enums\QuotationStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class QuotationRequest extends Model
{
    protected $fillable = [
        'reference', 'name', 'organization', 'email', 'phone', 'service_id', 'service_label',
        'description', 'status', 'assigned_to', 'ip_address', 'user_agent',
    ];

    protected function casts(): array
    {
        return ['status' => QuotationStatus::class, 'read_at' => 'datetime'];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class)->withTrashed();
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(QuotationAttachment::class);
    }

    public function notes(): HasMany
    {
        return $this->hasMany(QuotationNote::class)->latest('created_at')->latest('id');
    }

    public function scopeUnread(Builder $query): Builder
    {
        return $query->whereNull('read_at');
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->whereIn('status', [QuotationStatus::Received->value, QuotationStatus::Analysis->value, QuotationStatus::Negotiation->value]);
    }

    /** Referência sequencial por ano: PP-2026-0001. Gerada dentro de uma transacção com bloqueio. */
    public static function nextReference(): string
    {
        $prefix = 'PP-'.now()->format('Y').'-';
        $last = DB::table('quotation_requests')->where('reference', 'like', $prefix.'%')
            ->lockForUpdate()->orderByDesc('reference')->value('reference');
        $number = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;

        return $prefix.str_pad((string) $number, 4, '0', STR_PAD_LEFT);
    }
}
