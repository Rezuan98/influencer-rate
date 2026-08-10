<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\IOFactory;
use RuntimeException;

/**
 * Reads CSV / XLSX / XLS uploads into normalised header => value rows.
 */
class SpreadsheetReader
{
    public const SUPPORTED_EXTENSIONS = ['csv', 'txt', 'xlsx', 'xls'];

    /** @var array<int, array<int, string>> row index => column index => hyperlink target */
    private array $hyperlinks = [];

    /**
     * @return array{headers: list<string>, rows: list<array{line: int, values: array<string, string|null>, links: array<string, string>}>}
     */
    public function read(string $path, string $extension): array
    {
        $extension = strtolower($extension);
        $this->hyperlinks = [];

        if (! in_array($extension, self::SUPPORTED_EXTENSIONS, true)) {
            throw new RuntimeException("Unsupported file type: .{$extension}");
        }

        $grid = in_array($extension, ['csv', 'txt'], true)
            ? $this->readCsv($path)
            : $this->readSpreadsheet($path);

        return $this->toRows($grid);
    }

    /**
     * @return list<list<string|null>>
     */
    private function readCsv(string $path): array
    {
        $handle = fopen($path, 'r');

        if ($handle === false) {
            throw new RuntimeException('Could not open the uploaded file.');
        }

        $delimiter = $this->detectDelimiter($path);
        $grid = [];

        while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
            $grid[] = $row;
        }

        fclose($handle);

        // Strip a UTF-8 BOM from the first cell if present.
        if (isset($grid[0][0]) && is_string($grid[0][0])) {
            $grid[0][0] = preg_replace('/^\xEF\xBB\xBF/', '', $grid[0][0]);
        }

        return $grid;
    }

    /**
     * @return list<list<string|null>>
     */
    private function readSpreadsheet(string $path): array
    {
        // Hyperlinks are not loaded in data-only mode, and agencies routinely paste a
        // post link behind the word "link" — so the URL only exists as a hyperlink.
        $sheet = IOFactory::createReaderForFile($path)->load($path)->getActiveSheet();

        foreach ($sheet->getHyperlinkCollection() as $coordinate => $hyperlink) {
            $url = trim($hyperlink->getUrl());

            if ($url === '') {
                continue;
            }

            [$column, $row] = Coordinate::coordinateFromString($coordinate);
            $this->hyperlinks[(int) $row - 1][Coordinate::columnIndexFromString($column) - 1] = $url;
        }

        // formatData = true so dates and percentages arrive as displayed, not as serial numbers.
        return $sheet->toArray(null, true, true, false);
    }

    private function detectDelimiter(string $path): string
    {
        $line = (string) fgets(fopen($path, 'r'), 8192);

        $counts = [
            ',' => substr_count($line, ','),
            ';' => substr_count($line, ';'),
            "\t" => substr_count($line, "\t"),
            '|' => substr_count($line, '|'),
        ];

        arsort($counts);

        return array_key_first($counts) ?: ',';
    }

    /**
     * Turns a raw grid into header-keyed rows, skipping leading blank lines.
     *
     * @param  list<list<string|null>>  $grid
     * @return array{headers: list<string>, rows: list<array{line: int, values: array<string, string|null>}>}
     */
    private function toRows(array $grid): array
    {
        $headerIndex = null;

        foreach ($grid as $index => $row) {
            if ($this->rowHasContent($row)) {
                $headerIndex = $index;
                break;
            }
        }

        if ($headerIndex === null) {
            return ['headers' => [], 'rows' => []];
        }

        // Repeated header names (agency exports love a "Total Eng" per platform block)
        // get a numeric suffix so no column silently overwrites another.
        $headers = [];
        $seen = [];
        foreach ($grid[$headerIndex] as $column => $value) {
            $header = static::normaliseHeader((string) $value);

            if ($header !== '') {
                $seen[$header] = ($seen[$header] ?? 0) + 1;

                if ($seen[$header] > 1) {
                    $header .= $seen[$header];
                }
            }

            $headers[$column] = $header;
        }

        $rows = [];
        foreach (array_slice($grid, $headerIndex + 1, null, true) as $index => $row) {
            if (! $this->rowHasContent($row)) {
                continue;
            }

            $values = [];
            $links = [];
            foreach ($headers as $column => $header) {
                if ($header === '') {
                    continue;
                }

                $value = $row[$column] ?? null;
                $value = is_string($value) ? trim($value) : $value;
                $values[$header] = ($value === '' ? null : $value);

                if (isset($this->hyperlinks[$index][$column])) {
                    $links[$header] = $this->hyperlinks[$index][$column];
                }
            }

            $rows[] = [
                'line' => $index + 1, // 1-based, matches what the user sees in Excel
                'values' => $values,
                'links' => $links,
            ];
        }

        return [
            'headers' => array_values(array_filter($headers)),
            'rows' => $rows,
        ];
    }

    /**
     * @param  list<string|null>  $row
     */
    private function rowHasContent(array $row): bool
    {
        foreach ($row as $value) {
            if (is_string($value) ? trim($value) !== '' : $value !== null) {
                return true;
            }
        }

        return false;
    }

    /**
     * "Total Amount (BDT)" => "totalamountbdt"
     */
    public static function normaliseHeader(string $header): string
    {
        return strtolower(preg_replace('/[^a-z0-9]/i', '', $header) ?? '');
    }
}
