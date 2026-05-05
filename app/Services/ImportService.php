<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ImportService
{
    /**
     * Import records from file, skipping duplicates
     *
     * @param array $uniqueFields Fields to check for duplicates (e.g., ['brand_name', 'company_name'])
     * @param array $transformers Column transformers: ['column' => callable($value, $record)]
     */
    public function importFromFile(Request $request, Model $model, array $columnMap, string $identifier = 'file', array $uniqueFields = [], array $transformers = []): int
    {
        $request->validate([
            $identifier => 'required|file|mimes:csv,xlsx,xls,txt|max:51200',
        ]);

        $file = $request->file($identifier);
        $path = $file->getRealPath();
        $extension = $file->getClientOriginalExtension();

        $rows = $this->parseFile($path, $extension);

        if (empty($rows)) {
            return 0;
        }

        $rows = $this->removeHeaderRow($rows, $columnMap);

        return $this->batchInsert($model, $rows, $columnMap, $uniqueFields, $transformers);
    }

    private function parseFile(string $path, string $extension): array
    {
        $rows = [];

        if (in_array($extension, ['xlsx', 'xls'])) {
            $spreadsheet = IOFactory::load($path);
            $worksheet = $spreadsheet->getActiveSheet();
            $rows = $worksheet->toArray();
        } else {
            if (($handle = fopen($path, 'r')) !== false) {
                $delimiters = [',', ';', "\t", '|'];
                $firstLine = fgets($handle);
                rewind($handle);

                $delimiter = ',';
                if ($firstLine) {
                    $maxCount = 0;
                    foreach ($delimiters as $delim) {
                        $count = count(str_getcsv($firstLine, $delim));
                        if ($count > $maxCount) {
                            $maxCount = $count;
                            $delimiter = $delim;
                        }
                    }
                }

                $bom = fread($handle, 3);
                if ($bom !== "\xEF\xBB\xBF") {
                    rewind($handle);
                }

                while (($data = fgetcsv($handle, 0, $delimiter)) !== false) {
                    $rows[] = $data;
                }
                fclose($handle);
            }
        }

        return $rows;
    }

    private function removeHeaderRow(array $rows, array $columnMap): array
    {
        if (count($rows) > 0) {
            $firstRow = $rows[0];
            $headerIndicators = array_values($columnMap);

            $isHeader = false;
            foreach ($headerIndicators as $indicator) {
                foreach ($firstRow as $cell) {
                    if (is_string($cell) && stripos(trim($cell), $indicator) !== false) {
                        $isHeader = true;
                        break 2;
                    }
                }
            }

            if ($isHeader) {
                array_shift($rows);
            }
        }

        return $rows;
    }

    private function batchInsert(Model $model, array $rows, array $columnMap, array $uniqueFields = [], array $transformers = []): int
    {
        $batchSize = 500;
        $batches = array_chunk($rows, $batchSize);
        $totalImported = 0;

        // Pre-load existing records if unique fields provided
        $existingRecords = [];
        if (! empty($uniqueFields)) {
            $existingRecords = $this->getExistingRecords($model, $uniqueFields);
        }

        foreach ($batches as $batch) {
            $records = [];
            foreach ($batch as $data) {
                if (empty($data) || ! is_array($data)) {
                    continue;
                }

                $record = [];
                foreach ($columnMap as $dbColumn => $csvIndex) {
                    if (is_string($csvIndex) && isset($data[$csvIndex])) {
                        $record[$dbColumn] = trim($data[$csvIndex] ?? '');
                    } elseif (is_numeric($csvIndex) && isset($data[$csvIndex])) {
                        $record[$dbColumn] = trim($data[$csvIndex] ?? '');
                    }
                }

                // Apply transformers if any
                foreach ($transformers as $column => $transformer) {
                    if (isset($record[$column])) {
                        $record[$column] = $transformer($record[$column], $record);
                    }
                }

                if (! empty($record)) {
                    // Skip duplicate if unique fields provided
                    if (! empty($uniqueFields) && $this->isDuplicate($record, $existingRecords, $uniqueFields)) {
                        continue;
                    }

                    $record['created_at'] = now();
                    $record['updated_at'] = now();
                    $records[] = $record;
                }
            }

            if (! empty($records)) {
                try {
                    $model->insert($records);
                    $totalImported += count($records);
                } catch (\Exception $e) {
                    foreach ($records as $record) {
                        try {
                            if (empty($uniqueFields) || ! $this->isDuplicate($record, $existingRecords, $uniqueFields)) {
                                $model->create($record);
                                $totalImported++;
                            }
                        } catch (\Exception $e2) {
                            // Skip failed record
                        }
                    }
                }
            }
        }

        return $totalImported;
    }

    private function getExistingRecords(Model $model, array $uniqueFields): array
    {
        $results = $model->select($uniqueFields)->get();
        $existing = [];

        foreach ($results as $row) {
            $key = $this->buildUniqueKey($row->toArray(), $uniqueFields);
            $existing[$key] = true;
        }

        return $existing;
    }

    private function isDuplicate(array $record, array $existingRecords, array $uniqueFields): bool
    {
        $key = $this->buildUniqueKey($record, $uniqueFields);
        return isset($existingRecords[$key]);
    }

    private function buildUniqueKey(array $record, array $uniqueFields): string
    {
        $parts = [];
        foreach ($uniqueFields as $field) {
            $parts[] = strtolower(trim($record[$field] ?? ''));
        }
        return implode('|', $parts);
    }
}
