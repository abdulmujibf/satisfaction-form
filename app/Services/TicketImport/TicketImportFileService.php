<?php

namespace App\Services\TicketImport;

use Illuminate\Support\Str;
use JsonException;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Reader\Exception as ReaderException;
use Throwable;

class TicketImportFileService
{
    /**
     * Baca lembar aktif Excel: baris pertama = header, kolom dinormalisasi ke snake_case.
     *
     * @return list<array<string, mixed>>
     */
    public function parseExcel(string $absolutePath): array
    {
        $this->assertReadable($absolutePath, 'excelFile');

        try {
            $spreadsheet = IOFactory::load($absolutePath);
        } catch (ReaderException|Throwable $e) {
            throw InvalidImportFileException::excelReadFailed($e->getMessage());
        }

        $sheet = $spreadsheet->getActiveSheet();
        $matrix = $sheet->toArray(null, true, true, false);

        if ($matrix === [] || $matrix[0] === [] || $matrix[0] === null) {
            throw InvalidImportFileException::emptyWorkbook();
        }

        $headerRow = array_shift($matrix);
        $keys = $this->normalizeHeaderKeys($headerRow);

        $rows = [];
        foreach ($matrix as $line) {
            if (! is_array($line) || $this->rowIsEmpty($line)) {
                continue;
            }
            $assoc = [];
            foreach ($keys as $i => $key) {
                $assoc[$key] = $line[$i] ?? null;
            }
            $rows[] = $assoc;
        }

        return $rows;
    }

    /**
     * Baca JSON dari path; hasil dinormalisakan menjadi daftar baris (array asosiatif).
     *
     * Mendukung: array of objects, satu object, atau object dengan kunci tickets|data|items|rows.
     *
     * @return list<array<string, mixed>>
     */
    public function parseJson(string $absolutePath): array
    {
        $this->assertReadable($absolutePath, 'jsonFile');

        $raw = file_get_contents($absolutePath);
        if ($raw === false) {
            throw InvalidImportFileException::unreadable($absolutePath, 'jsonFile');
        }

        try {
            $decoded = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            throw InvalidImportFileException::invalidJson('JSON tidak valid: '.$e->getMessage());
        }

        return ['tickets' => $this->normalizeJsonRows($decoded), 'users' => $this->normalizeUsersRows($decoded)];
    }

    /**
     * @param  list<string|null>  $headerRow
     * @return list<string>
     */
    protected function normalizeHeaderKeys(array $headerRow): array
    {
        $keys = [];
        $counts = [];

        foreach ($headerRow as $cell) {
            $base = Str::slug(trim((string) $cell), '_');
            if ($base === '') {
                $base = 'column';
            }
            $n = ($counts[$base] ?? 0) + 1;
            $counts[$base] = $n;
            $keys[] = $n > 1 ? "{$base}_{$n}" : $base;
        }

        return $keys;
    }

    /**
     * @param  list<mixed>  $line
     */
    protected function rowIsEmpty(array $line): bool
    {
        foreach ($line as $value) {
            if ($value !== null && $value !== '') {
                return false;
            }
        }

        return true;
    }

    protected function assertReadable(string $absolutePath, string $field): void
    {
        if (! is_readable($absolutePath)) {
            throw InvalidImportFileException::unreadable($absolutePath, $field);
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    protected function normalizeJsonRows(mixed $decoded): array
    {
        if (! is_array($decoded)) {
            throw InvalidImportFileException::invalidJson('JSON harus berisi objek atau array.');
        }

        if ($decoded === []) {
            return [];
        }

        if ($this->isList($decoded)) {
            return array_map(fn ($row) => $this->assertAssocRow($row), $decoded);
        }

        foreach (['tickets'] as $key) {
            if (isset($decoded[$key]) && $this->isList($decoded[$key])) {
                return array_map(fn ($row) => $this->assertAssocRow($row), $decoded[$key]);
            }
        }

        return [$this->assertAssocRow($decoded)];
    }

    protected function normalizeUsersRows(mixed $decoded): array
    {
        if (! is_array($decoded)) {
            throw InvalidImportFileException::invalidJson('JSON harus berisi objek atau array.');
        }
        
        
        if ($decoded === []) {
            return [];
        }

        if ($this->isList($decoded)) {
            return array_map(fn ($row) => $this->assertAssocRow($row), $decoded);
        }

        foreach (['users'] as $key) {
            if (isset($decoded[$key]) && $this->isList($decoded[$key])) {
                return array_map(fn ($row) => $this->assertAssocRow($row), $decoded[$key]);
            }
        }

        return [$this->assertAssocRow($decoded)];
    }

    /**
     * @param  array<mixed>  $array
     */
    protected function isList(array $array): bool
    {
        return array_is_list($array);
    }

    /**
     * @return array<string, mixed>
     */
    protected function assertAssocRow(mixed $row): array
    {
        if (is_object($row)) {
            try {
                $asArray = json_decode(json_encode($row, JSON_THROW_ON_ERROR), true, 512, JSON_THROW_ON_ERROR);
            } catch (JsonException) {
                throw InvalidImportFileException::invalidJson('Setiap baris JSON harus berupa objek.');
            }

            if (! is_array($asArray)) {
                throw InvalidImportFileException::invalidJson('Setiap baris JSON harus berupa objek.');
            }

            $row = $asArray;
        }

        if (! is_array($row)) {
            throw InvalidImportFileException::invalidJson('Setiap baris JSON harus berupa objek.');
        }

        if ($row === []) {
            return [];
        }

        if ($this->isList($row)) {
            throw InvalidImportFileException::invalidJson('Setiap baris impor JSON harus berupa objek, bukan array indeks.');
        }

        return $row;
    }
}
