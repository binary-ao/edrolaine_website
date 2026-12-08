<?php

namespace App\Services;

use App\Models\QuotationAttachment;
use App\Models\QuotationRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Anexos dos pedidos de proposta.
 *
 * - guardados no disco privado "quotations" (fora de public/), nunca servidos directamente
 * - nome aleatório (UUID); o nome original fica apenas na base de dados
 * - validação da extensão, do MIME real (fileinfo) e da assinatura binária do ficheiro
 */
class AttachmentService
{
    public const DISK = 'quotations';

    /** extensão => [MIME aceites, assinatura binária inicial] */
    public const TYPES = [
        'pdf' => [['application/pdf'], '%PDF-'],
        'jpg' => [['image/jpeg'], "\xFF\xD8\xFF"],
        'jpeg' => [['image/jpeg'], "\xFF\xD8\xFF"],
        'png' => [['image/png'], "\x89PNG"],
        'webp' => [['image/webp'], 'RIFF'],
        // Formatos OOXML (sem macros): contentores ZIP.
        'docx' => [['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip', 'application/octet-stream'], "PK\x03\x04"],
        'xlsx' => [['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/zip', 'application/octet-stream'], "PK\x03\x04"],
    ];

    public static function maxKb(): int
    {
        return (int) config('site.quotation.max_kb', 10240);
    }

    public static function maxFiles(): int
    {
        return (int) config('site.quotation.max_files', 3);
    }

    /** Regras de validação Laravel para cada anexo. */
    public static function rules(): array
    {
        return ['file', 'max:'.self::maxKb(), 'extensions:'.implode(',', array_keys(self::TYPES))];
    }

    public static function acceptAttribute(): string
    {
        return collect(array_keys(self::TYPES))->map(fn ($e) => '.'.$e)->implode(',');
    }

    public function store(QuotationRequest $quotation, UploadedFile $file): QuotationAttachment
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $type = self::TYPES[$extension] ?? null;
        $mime = (string) $file->getMimeType();
        $name = Str::limit(basename($file->getClientOriginalName()), 200, '');

        if (! $type || ! in_array($mime, $type[0], true)) {
            throw new RuntimeException("O ficheiro «{$name}» não é de um tipo permitido.");
        }

        $handle = fopen($file->getRealPath(), 'rb');
        $head = $handle ? (string) fread($handle, 8) : '';
        if ($handle) {
            fclose($handle);
        }
        if (! str_starts_with($head, $type[1])) {
            throw new RuntimeException("O conteúdo do ficheiro «{$name}» não corresponde à sua extensão.");
        }
        // Documentos Office: recusar versões com macros (vbaProject.bin dentro do ZIP).
        if (in_array($extension, ['docx', 'xlsx'], true) && $this->containsMacros($file->getRealPath())) {
            throw new RuntimeException("O ficheiro «{$name}» contém macros e não pode ser aceite.");
        }

        $path = $quotation->id.'/'.Str::uuid().'.'.$extension;
        Storage::disk(self::DISK)->putFileAs(dirname($path), $file, basename($path));

        return $quotation->attachments()->create([
            'disk' => self::DISK,
            'path' => $path,
            'original_name' => $name,
            'mime_type' => $mime === 'application/octet-stream' || $mime === 'application/zip'
                ? ($extension === 'docx' ? self::TYPES['docx'][0][0] : self::TYPES['xlsx'][0][0])
                : $mime,
            'size' => $file->getSize(),
        ]);
    }

    /** Remove todos os ficheiros de um pedido (ao eliminar o pedido). */
    public function deleteAll(QuotationRequest $quotation): void
    {
        Storage::disk(self::DISK)->deleteDirectory((string) $quotation->id);
    }

    private function containsMacros(string $path): bool
    {
        if (! class_exists(\ZipArchive::class)) {
            return false;
        }
        $zip = new \ZipArchive;
        if ($zip->open($path) !== true) {
            return true; // ZIP inválido: tratar como suspeito
        }
        $found = false;
        for ($i = 0; $i < $zip->numFiles; $i++) {
            if (str_contains(strtolower((string) $zip->getNameIndex($i)), 'vbaproject')) {
                $found = true;
                break;
            }
        }
        $zip->close();

        return $found;
    }
}
