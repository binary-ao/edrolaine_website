<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Informação institucional e configurações do website (chave/valor).
 * As secções e os campos estão definidos em config/site.php.
 */
class CompanySetting extends Model
{
    protected $table = 'company_settings';

    protected $fillable = ['key', 'value'];

    /** Chaves de configuração cujo valor é o id de um ficheiro da biblioteca de media. */
    public static function mediaKeys(): array
    {
        return collect(config('site.settings'))
            ->flatMap(fn ($section) => $section['fields'])
            ->filter(fn ($field) => ($field['type'] ?? 'text') === 'media')
            ->keys()
            ->all();
    }
}
