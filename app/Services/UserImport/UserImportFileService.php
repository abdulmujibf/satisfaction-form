<?php

namespace App\Services\UserImport;

use App\Services\TicketImport\TicketImportFileService;
use JsonException;

class UserImportFileService
{
    public function __construct(
        private readonly TicketImportFileService $spreadsheetParser,
    ) {}

    /**
     * @return list<array<string, mixed>>
     */
    public function parseExcel(string $absolutePath): array
    {
        return $this->spreadsheetParser->parseExcel($absolutePath);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function parseJson(string $absolutePath): array
    {
        if (! is_readable($absolutePath)) {
            throw InvalidUserImportException::unreadable($absolutePath, 'jsonFile');
        }

        $raw = file_get_contents($absolutePath);
        if ($raw === false) {
            throw InvalidUserImportException::unreadable($absolutePath, 'jsonFile');
        }

        try {
            $decoded = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            throw InvalidUserImportException::invalidJson('JSON tidak valid: '.$e->getMessage());
        }

        if (! is_array($decoded)) {
            throw InvalidUserImportException::invalidJson('JSON harus berisi objek atau array.');
        }

        if ($decoded === []) {
            return [];
        }

        if (array_is_list($decoded)) {
            return array_map(fn ($row) => $this->assertAssocRow($row), $decoded);
        }

        foreach (['users', 'data', 'items', 'rows'] as $key) {
            if (isset($decoded[$key]) && is_array($decoded[$key]) && array_is_list($decoded[$key])) {
                return array_map(fn ($row) => $this->assertAssocRow($row), $decoded[$key]);
            }
        }

        return [$this->assertAssocRow($decoded)];
    }

    /**
     * @return array<string, mixed>
     */
    protected function assertAssocRow(mixed $row): array
    {
        if (! is_array($row) || $row === [] || array_is_list($row)) {
            throw InvalidUserImportException::invalidJson('Setiap baris impor harus berupa objek.');
        }

        return $row;
    }
}
