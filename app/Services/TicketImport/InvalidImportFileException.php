<?php

namespace App\Services\TicketImport;

use RuntimeException;
use Throwable;

class InvalidImportFileException extends RuntimeException
{
    public function __construct(
        string $message,
        public readonly ?string $field = null,
        int $code = 0,
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, $code, $previous);
    }

    public static function unreadable(string $path, ?string $field = null): self
    {
        return new self("Berkas tidak dapat dibaca: {$path}", $field);
    }

    public static function invalidJson(string $message, ?string $field = 'jsonFile'): self
    {
        return new self($message, $field);
    }

    public static function excelReadFailed(string $message, ?string $field = 'excelFile'): self
    {
        return new self('Gagal membaca Excel: '.$message, $field);
    }

    public static function emptyWorkbook(?string $field = 'excelFile'): self
    {
        return new self('Lembar kerja Excel kosong atau tidak memiliki header.', $field);
    }
}
