<?php

use App\Imports\RegistrationImport;
use App\Models\District;
use App\Models\Registration;
use App\Models\Township;
use App\Models\Village;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;

uses(RefreshDatabase::class);

/**
 * Feature: registration-system-refactor, Property 5: Import summary accuracy
 * Validates: Requirements 3.5
 * 
 * Property: For any import operation with N total rows, the count of successful imports 
 * plus failed imports should equal N.
 */
test('property: import summary accuracy - all valid rows', function () {
    // Create reference data
    $district = District::create(['name' => 'District ' . uniqid()]);
    $township = Township::create(['name' => 'Township ' . uniqid(), 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Village ' . uniqid(), 'township_id' => $township->id]);
    
    // Generate random number of valid rows (1-20)
    $numRows = rand(1, 20);
    $rows = [];
    
    for ($i = 0; $i < $numRows; $i++) {
        $rows[] = [
            'name' => 'Person ' . uniqid(),
            'age' => rand(0, 150),
            'registration_date' => now()->subDays(rand(0, 365))->format('Y-m-d'),
            'father_name' => 'Father ' . uniqid(),
            'village_id' => $village->id,
            'ethnic_id' => null,
            'religion_id' => null,
            'education_id' => null,
            'position_id' => null,
            'previous_occupation' => null,
            'height_feet' => null,
            'height_inches' => null,
            'tawai_number' => null,
            'birthmark' => null,
        ];
    }
    
    // Create CSV file
    $filename = 'test_import_' . uniqid() . '.csv';
    $filepath = storage_path('app/public/' . $filename);
    
    File::ensureDirectoryExists(storage_path('app/public'));
    
    $fp = fopen($filepath, 'w');
    fputcsv($fp, array_keys($rows[0])); // Header
    foreach ($rows as $row) {
        fputcsv($fp, array_values($row));
    }
    fclose($fp);
    
    // Import
    $import = new RegistrationImport();
    $result = $import->import($filepath);
    
    // Clean up
    File::delete($filepath);
    
    // Property verification: success + failed = total rows
    $totalProcessed = $result['success'] + $result['failed'];
    expect($totalProcessed)->toBe($numRows, "Success ({$result['success']}) + Failed ({$result['failed']}) should equal total rows ({$numRows})");
    expect($result['success'])->toBe($numRows, 'All rows should be successful');
    expect($result['failed'])->toBe(0, 'No rows should fail');
})->repeat(100);

test('property: import summary accuracy - all invalid rows', function () {
    // Generate random number of invalid rows (1-20) - missing required fields
    $numRows = rand(1, 20);
    $rows = [];
    
    for ($i = 0; $i < $numRows; $i++) {
        $rows[] = [
            'name' => '', // Invalid: empty name
            'age' => rand(0, 150),
            'registration_date' => null,
            'father_name' => null,
            'village_id' => 99999, // Invalid: non-existent village
            'ethnic_id' => null,
            'religion_id' => null,
            'education_id' => null,
            'position_id' => null,
            'previous_occupation' => null,
            'height_feet' => null,
            'height_inches' => null,
            'tawai_number' => null,
            'birthmark' => null,
        ];
    }
    
    // Create CSV file
    $filename = 'test_import_' . uniqid() . '.csv';
    $filepath = storage_path('app/public/' . $filename);
    
    File::ensureDirectoryExists(storage_path('app/public'));
    
    $fp = fopen($filepath, 'w');
    fputcsv($fp, array_keys($rows[0])); // Header
    foreach ($rows as $row) {
        fputcsv($fp, array_values($row));
    }
    fclose($fp);
    
    // Import
    $import = new RegistrationImport();
    $result = $import->import($filepath);
    
    // Clean up
    File::delete($filepath);
    
    // Property verification: success + failed = total rows
    $totalProcessed = $result['success'] + $result['failed'];
    expect($totalProcessed)->toBe($numRows, "Success ({$result['success']}) + Failed ({$result['failed']}) should equal total rows ({$numRows})");
    expect($result['success'])->toBe(0, 'No rows should be successful');
    expect($result['failed'])->toBe($numRows, 'All rows should fail');
    expect($result['errors'])->toHaveCount($numRows, 'Should have error details for each failed row');
})->repeat(100);

test('property: import summary accuracy - mixed valid and invalid rows', function () {
    // Create reference data
    $district = District::create(['name' => 'District ' . uniqid()]);
    $township = Township::create(['name' => 'Township ' . uniqid(), 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Village ' . uniqid(), 'township_id' => $township->id]);
    
    // Generate random number of valid rows (1-10)
    $numValidRows = rand(1, 10);
    // Generate random number of invalid rows (1-10)
    $numInvalidRows = rand(1, 10);
    $totalRows = $numValidRows + $numInvalidRows;
    
    $rows = [];
    
    // Add valid rows
    for ($i = 0; $i < $numValidRows; $i++) {
        $rows[] = [
            'name' => 'Person ' . uniqid(),
            'age' => rand(0, 150),
            'registration_date' => now()->subDays(rand(0, 365))->format('Y-m-d'),
            'father_name' => 'Father ' . uniqid(),
            'village_id' => $village->id,
            'ethnic_id' => null,
            'religion_id' => null,
            'education_id' => null,
            'position_id' => null,
            'previous_occupation' => null,
            'height_feet' => null,
            'height_inches' => null,
            'tawai_number' => null,
            'birthmark' => null,
        ];
    }
    
    // Add invalid rows (missing required name)
    for ($i = 0; $i < $numInvalidRows; $i++) {
        $rows[] = [
            'name' => '', // Invalid: empty name
            'age' => rand(0, 150),
            'registration_date' => null,
            'father_name' => null,
            'village_id' => $village->id,
            'ethnic_id' => null,
            'religion_id' => null,
            'education_id' => null,
            'position_id' => null,
            'previous_occupation' => null,
            'height_feet' => null,
            'height_inches' => null,
            'tawai_number' => null,
            'birthmark' => null,
        ];
    }
    
    // Shuffle rows to mix valid and invalid
    shuffle($rows);
    
    // Create CSV file
    $filename = 'test_import_' . uniqid() . '.csv';
    $filepath = storage_path('app/public/' . $filename);
    
    File::ensureDirectoryExists(storage_path('app/public'));
    
    $fp = fopen($filepath, 'w');
    fputcsv($fp, array_keys($rows[0])); // Header
    foreach ($rows as $row) {
        fputcsv($fp, array_values($row));
    }
    fclose($fp);
    
    // Import
    $import = new RegistrationImport();
    $result = $import->import($filepath);
    
    // Clean up
    File::delete($filepath);
    
    // Property verification: success + failed = total rows
    $totalProcessed = $result['success'] + $result['failed'];
    expect($totalProcessed)->toBe($totalRows, "Success ({$result['success']}) + Failed ({$result['failed']}) should equal total rows ({$totalRows})");
    expect($result['success'])->toBe($numValidRows, "Should have {$numValidRows} successful imports");
    expect($result['failed'])->toBe($numInvalidRows, "Should have {$numInvalidRows} failed imports");
    expect($result['errors'])->toHaveCount($numInvalidRows, 'Should have error details for each failed row');
})->repeat(100);


