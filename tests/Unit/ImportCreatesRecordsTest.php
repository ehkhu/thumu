<?php

use App\Imports\RegistrationImport;
use App\Models\District;
use App\Models\Education;
use App\Models\Ethnic;
use App\Models\Position;
use App\Models\Registration;
use App\Models\Religion;
use App\Models\Township;
use App\Models\Village;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;

uses(RefreshDatabase::class);

/**
 * Feature: registration-system-refactor, Property 4: Import creates database records
 * Validates: Requirements 3.2
 * 
 * Property: For any valid Excel row, importing should result in a corresponding database record 
 * with all fields correctly populated.
 */
test('property: import creates database records - single valid row', function () {
    // Create reference data
    $district = District::create(['name' => 'District ' . uniqid()]);
    $township = Township::create(['name' => 'Township ' . uniqid(), 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Village ' . uniqid(), 'township_id' => $township->id]);
    $ethnic = Ethnic::create(['name' => 'Ethnic ' . uniqid()]);
    $religion = Religion::create(['name' => 'Religion ' . uniqid()]);
    $education = Education::create(['name' => 'Education ' . uniqid()]);
    $position = Position::create(['name' => 'Position ' . uniqid()]);
    
    // Generate random registration data
    $rowData = [
        'name' => 'Person ' . uniqid(),
        'age' => rand(0, 150),
        'registration_date' => now()->subDays(rand(0, 365))->format('Y-m-d'),
        'father_name' => 'Father ' . uniqid(),
        'village_id' => $village->id,
        'ethnic_id' => $ethnic->id,
        'religion_id' => $religion->id,
        'education_id' => $education->id,
        'position_id' => $position->id,
        'previous_occupation' => 'Occupation ' . uniqid(),
        'height_feet' => rand(4, 7),
        'height_inches' => rand(0, 11),
        'tawai_number' => 'TW' . rand(1000, 9999),
        'birthmark' => 'Birthmark ' . uniqid(),
    ];
    
    // Create CSV file
    $filename = 'test_import_' . uniqid() . '.csv';
    $filepath = storage_path('app/public/' . $filename);
    
    // Ensure directory exists
    File::ensureDirectoryExists(storage_path('app/public'));
    
    // Write CSV
    $fp = fopen($filepath, 'w');
    fputcsv($fp, array_keys($rowData)); // Header
    fputcsv($fp, array_values($rowData)); // Data
    fclose($fp);
    
    // Count before import
    $countBefore = Registration::count();
    
    // Import
    $import = new RegistrationImport();
    $result = $import->import($filepath);
    
    // Clean up
    File::delete($filepath);
    
    // Property verification: Record should be created
    expect($result['success'])->toBe(1, 'Import should report 1 successful record');
    expect($result['failed'])->toBe(0, 'Import should report 0 failed records');
    expect(Registration::count())->toBe($countBefore + 1, 'Database should have 1 more record');
    
    // Verify the created record has correct data
    $created = Registration::latest()->first();
    expect($created->name)->toBe($rowData['name']);
    expect($created->age)->toBe($rowData['age']);
    expect($created->registration_date->format('Y-m-d'))->toBe($rowData['registration_date']);
    expect($created->father_name)->toBe($rowData['father_name']);
    expect($created->village_id)->toBe($rowData['village_id']);
    expect($created->ethnic_id)->toBe($rowData['ethnic_id']);
    expect($created->religion_id)->toBe($rowData['religion_id']);
    expect($created->education_id)->toBe($rowData['education_id']);
    expect($created->position_id)->toBe($rowData['position_id']);
    expect($created->previous_occupation)->toBe($rowData['previous_occupation']);
    expect($created->height_feet)->toBe($rowData['height_feet']);
    expect($created->height_inches)->toBe($rowData['height_inches']);
    expect($created->tawai_number)->toBe($rowData['tawai_number']);
    expect($created->birthmark)->toBe($rowData['birthmark']);
})->repeat(100);

test('property: import creates database records - multiple valid rows', function () {
    // Create reference data
    $district = District::create(['name' => 'District ' . uniqid()]);
    $township = Township::create(['name' => 'Township ' . uniqid(), 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Village ' . uniqid(), 'township_id' => $township->id]);
    
    // Generate random number of rows (2-10)
    $numRows = rand(2, 10);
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
            'tawai_number' => 'TW' . rand(1000, 9999),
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
    
    // Count before import
    $countBefore = Registration::count();
    
    // Import
    $import = new RegistrationImport();
    $result = $import->import($filepath);
    
    // Clean up
    File::delete($filepath);
    
    // Property verification: All records should be created
    expect($result['success'])->toBe($numRows, "Import should report {$numRows} successful records");
    expect($result['failed'])->toBe(0, 'Import should report 0 failed records');
    expect(Registration::count())->toBe($countBefore + $numRows, "Database should have {$numRows} more records");
})->repeat(100);

test('property: import creates database records - minimal required fields', function () {
    // Create reference data (only village is required)
    $district = District::create(['name' => 'District ' . uniqid()]);
    $township = Township::create(['name' => 'Township ' . uniqid(), 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Village ' . uniqid(), 'township_id' => $township->id]);
    
    // Generate minimal registration data
    $rowData = [
        'name' => 'Person ' . uniqid(),
        'age' => null,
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
    
    // Create CSV file
    $filename = 'test_import_' . uniqid() . '.csv';
    $filepath = storage_path('app/public/' . $filename);
    
    File::ensureDirectoryExists(storage_path('app/public'));
    
    $fp = fopen($filepath, 'w');
    fputcsv($fp, array_keys($rowData)); // Header
    fputcsv($fp, array_values($rowData)); // Data
    fclose($fp);
    
    // Count before import
    $countBefore = Registration::count();
    
    // Import
    $import = new RegistrationImport();
    $result = $import->import($filepath);
    
    // Clean up
    File::delete($filepath);
    
    // Property verification: Record should be created with minimal data
    expect($result['success'])->toBe(1, 'Import should report 1 successful record');
    expect($result['failed'])->toBe(0, 'Import should report 0 failed records');
    expect(Registration::count())->toBe($countBefore + 1, 'Database should have 1 more record');
    
    // Verify the created record
    $created = Registration::latest()->first();
    expect($created->name)->toBe($rowData['name']);
    expect($created->village_id)->toBe($rowData['village_id']);
    expect($created->age)->toBeNull();
    expect($created->ethnic_id)->toBeNull();
})->repeat(100);
