<?php

namespace App\Imports;

use App\Models\Registration;
use Illuminate\Support\Facades\Validator;
use Spatie\SimpleExcel\SimpleExcelReader;

class RegistrationImport
{
    protected array $errors = [];
    protected int $successCount = 0;
    protected int $failedCount = 0;

    public function import($file)
    {
        $this->errors = [];
        $this->successCount = 0;
        $this->failedCount = 0;
        
        $validRows = [];
        $rowNumber = 1; // Start from 1 for header, actual data starts at 2
        
        SimpleExcelReader::create($file)
            ->getRows()
            ->each(function ($row) use (&$validRows, &$rowNumber) {
                $rowNumber++;
                
                // Validate each row
                $validator = Validator::make($row, [
                    'name' => 'required|string|max:255',
                    'age' => 'nullable|integer|min:0|max:150',
                    'registration_date' => 'nullable|date',
                    'father_name' => 'nullable|string|max:255',
                    'village_id' => 'required|exists:villages,id',
                    'ethnic_id' => 'nullable|exists:ethnics,id',
                    'religion_id' => 'nullable|exists:religions,id',
                    'education_id' => 'nullable|exists:education,id',
                    'position_id' => 'nullable|exists:positions,id',
                    'previous_occupation' => 'nullable|string|max:255',
                    'height_feet' => 'nullable|integer|min:0|max:10',
                    'height_inches' => 'nullable|integer|min:0|max:11',
                    'tawai_number' => 'nullable|string|max:255',
                    'birthmark' => 'nullable|string',
                ], [
                    'name.required' => 'The name field is required.',
                    'village_id.required' => 'The village field is required.',
                    'village_id.exists' => 'The selected village does not exist.',
                    'ethnic_id.exists' => 'The selected ethnic does not exist.',
                    'religion_id.exists' => 'The selected religion does not exist.',
                    'education_id.exists' => 'The selected education does not exist.',
                    'position_id.exists' => 'The selected position does not exist.',
                    'age.integer' => 'The age must be a valid number.',
                    'age.min' => 'The age must be at least 0.',
                    'age.max' => 'The age must not exceed 150.',
                ]);

                if ($validator->fails()) {
                    $this->failedCount++;
                    $this->errors[] = [
                        'row' => $rowNumber,
                        'errors' => $validator->errors()->all(),
                    ];
                } else {
                    // Collect valid rows for batch insert
                    $validRows[] = $row;
                }
            });
        
        // Batch insert successful rows
        if (!empty($validRows)) {
            foreach (array_chunk($validRows, 1000) as $chunk) {
                // Add timestamps to each row
                $chunkWithTimestamps = array_map(function ($row) {
                    $row['created_at'] = now();
                    $row['updated_at'] = now();
                    return $row;
                }, $chunk);
                
                Registration::insert($chunkWithTimestamps);
                $this->successCount += count($chunk);
            }
        }
        
        return [
            'success' => $this->successCount,
            'failed' => $this->failedCount,
            'errors' => $this->errors,
        ];
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    public function getSuccessCount(): int
    {
        return $this->successCount;
    }

    public function getFailedCount(): int
    {
        return $this->failedCount;
    }
}
