<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use RuntimeException;
use Smalot\PdfParser\Config;
use Smalot\PdfParser\Parser;

class TextExtractor
{
    /**
     * Create a new class instance.
     */
    private const MAX_CHARS = 200000;

    public function extract(UploadedFile $file): string
    {
        $path = (string) $file->getRealPath();
        $extension = strtolower($file->getClientOriginalExtension());

        $text = match ($extension) {
            'pdf' => $this->fromPdf($path),
            'txt', 'md' => (string) file_get_contents($path),
            default => throw new RuntimeException('Filtypen støttes ikke.'),
        };

        $text = $this->clean($text);

        if ($text === '') {
            throw new RuntimeException('Fant ingen tekst i filen. Skannede PDF-er støttes ikke.');
        }

        if (mb_strlen($text) > self::MAX_CHARS) {
            throw new RuntimeException('Teksten er for lang (maks 200 000 tegn).');
        }

        return $text;
    }

    private function fromPdf(string $path): string
    {
        $config = new Config;
        $config->setRetainImageContent(false);

        return (new Parser([], $config))->parseFile($path)->getText();
    }

    private function clean(string $text): string
    {
        $text = str_replace("\0", '', $text);
        $text = (string) preg_replace('/^\xEF\xBB\xBF/', '', $text);

        if (! mb_check_encoding($text, 'UTF-8')) {
            $text = mb_convert_encoding($text, 'UTF-8', 'Windows-1252');
        }

        $text = str_replace(["\r\n", "\r"], "\n", mb_scrub($text));
        $text = (string) preg_replace('/\n{3,}/', "\n\n", $text);

        return trim($text);
    }
}
