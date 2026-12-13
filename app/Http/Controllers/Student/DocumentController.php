<?php

declare(strict_types=1);

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    /** @var array<string, array{path: string, name: string}> */
    private const array DOCUMENTS = [
        'reglamento' => [
            'path' => 'docs/Reglamento.pdf',
            'name' => 'Reglamento-Practica-Profesional.pdf',
        ],
        'formato' => [
            'path' => 'docs/Ejemplo.pdf',
            'name' => 'Formato-Informe-Practica.pdf',
        ],
    ];

    public function download(string $document): StreamedResponse
    {
        abort_unless(array_key_exists($document, self::DOCUMENTS), 404, 'Documento no encontrado.');

        $meta = self::DOCUMENTS[$document];
        $disk = Storage::disk('local');

        abort_unless($disk->exists($meta['path']), 404, 'El documento solicitado no está disponible.');

        return $disk->download($meta['path'], $meta['name']);
    }
}
