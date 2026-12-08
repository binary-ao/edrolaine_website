<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuotationAttachment extends Model
{
    protected $fillable = ['quotation_request_id', 'disk', 'path', 'original_name', 'mime_type', 'size'];

    public function quotation(): BelongsTo
    {
        return $this->belongsTo(QuotationRequest::class, 'quotation_request_id');
    }

    public function humanSize(): string
    {
        return $this->size >= 1048576 ? round($this->size / 1048576, 1).' MB' : max(1, round($this->size / 1024)).' KB';
    }

    public function icon(): string
    {
        return match (true) {
            $this->mime_type === 'application/pdf' => 'fa-regular fa-file-pdf',
            str_starts_with($this->mime_type, 'image/') => 'fa-regular fa-file-image',
            str_contains($this->mime_type, 'word') => 'fa-regular fa-file-word',
            str_contains($this->mime_type, 'sheet') || str_contains($this->mime_type, 'excel') => 'fa-regular fa-file-excel',
            default => 'fa-regular fa-file',
        };
    }
}
