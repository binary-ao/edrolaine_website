<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Substitui sequências UTF-8 inválidas nos dados recebidos, para que um cliente mal
 * configurado (ou malicioso) não provoque erros de base de dados ao gravar formulários.
 */
class ScrubInvalidUtf8
{
    public function handle(Request $request, Closure $next): Response
    {
        $clean = function ($value) use (&$clean) {
            if (is_array($value)) {
                return array_map($clean, $value);
            }

            return is_string($value) && ! mb_check_encoding($value, 'UTF-8') ? mb_scrub($value, 'UTF-8') : $value;
        };

        $request->query->replace($clean($request->query->all()));
        $request->request->replace($clean($request->request->all()));

        return $next($request);
    }
}
