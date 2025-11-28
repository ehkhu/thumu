<?php

use App\Exports\RegistrationExport;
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
use Spatie\SimpleExcel\SimpleExcelReader;

uses(RefreshDatabase::class);

/**
 * Feature: registration-system-refactor, Property 6: Export completeness
 * Validates: Requirements 4.2, 4.5
 * 
 * Property: For any registration record, the exported Excel row should contain all registration 
 * fields and human-readable relationship names (not IDs).
 */
test('property: export contains all fields with relationship names', function () {
    // Create reference data
    $district = District::create(['name' => 'District ' . uniqid()]);
    $township = Township::create(['name' => 'Township ' . uniqid(), 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Village ' . uniqid(), 'township_id' => $township->id]);
    $ethnic = Ethnic::create(['name' => 'Ethnic ' . uniqid()]);
    $religion = Religion::create(['name' => 'Religion ' . uniqid()]);
    $education = Education::create(['name' => 'Education ' . uniqid()]);
    $position = Position::create(['name' => 'Position ' . uniqid()]);
    
    // Create registration with all fields populated
    $registration = Registration::create([
        'name' => 'Person ' . uniqid(),
        'age' => rand(0, 150),
        'registration_date' => now()->subDays(rand(0, 365)),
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
    ]);
    
    // Export to file
    $filename = 'test_export_' . uniqid() . '.xlsx';
    $filepath = storage_path('app/public/' . $filename);
    
    File::ensureDirectoryExists(storage_path('app/public'));
    
    $export = new RegistrationExport(Registration::query());
    $export->export($filepath);
    
    // Read exported file
    $rows = SimpleExcelReader::create($filepath)->getRows()->toArray();
    
    // Clean up
    File::delete($filepath);
    
    // Property verification: Should have exactly 1 data row (plus header)
    expect($rows)->toHaveCount(1, 'Export should contain exactly 1 data row');
    
    $exportedRow = $rows[0];
    
    // Verify all fields are present
    expect($exportedRow)->toHaveKey('ID');
    expect($exportedRow)->toHaveKey('Name');
    expect($exportedRow)->toHaveKey('Age');
    expect($exportedRow)->toHaveKey('Registration Date');
    expect($exportedRow)->toHaveKey('Father Name');
    expect($exportedRow)->toHaveKey('Village');
    expect($exportedRow)->toHaveKey('Township');
    expect($exportedRow)->toHaveKey('District');
    expect($exportedRow)->toHaveKey('Ethnic');
    expect($exportedRow)->toHaveKey('Religion');
    expect($exportedRow)->toHaveKey('Education');
    expect($exportedRow)->toHaveKey('Position');
    expect($exportedRow)->toHaveKey('Previous Occupation');
    expect($exportedRow)->toHaveKey('Height (Feet)');
    expect($exportedRow)->toHaveKey('Height (Inches)');
    expect($exportedRow)->toHaveKey('Tawai Number');
    expect($exportedRow)->toHaveKey('Birthmark');
    
    // Verify field values match
    expect($exportedRow['ID'])->toBe($registration->id);
    expect($exportedRow['Name'])->toBe($registration->name);
    expect($exportedRow['Age'])->toBe($registration->age);
    expect($exportedRow['Registration Date'])->toBe($registration->registration_date->format('Y-m-d'));
    expect($exportedRow['Father Name'])->toBe($registration->father_name);
    
    // Verify relationship names (not IDs)
    expect($exportedRow['Village'])->toBe($village->name);
    expect($exportedRow['Township'])->toBe($township->name);
    expect($exportedRow['District'])->toBe($district->name);
    expect($exportedRow['Ethnic'])->toBe($ethnic->name);
    expect($exportedRow['Religion'])->toBe($religion->name);
    expect($exportedRow['Education'])->toBe($education->name);
    expect($exportedRow['Position'])->toBe($position->name);
    
    // Verify other fields
    expect($exportedRow['Previous Occupation'])->toBe($registration->previous_occupation);
    expect($exportedRow['Height (Feet)'])->toBe($registration->height_feet);
    expect($exportedRow['Height (Inches)'])->toBe($registration->height_inches);
    expect($exportedRow['Tawai Number'])->toBe($registration->tawai_number);
    expect($exportedRow['Birthmark'])->toBe($registration->birthmark);
})->repeat(100);

test('property: export handles null relationships correctly', function () {
    // Create minimal reference data (only village is required)
    $district = District::create(['name' => 'District ' . uniqid()]);
    $township = Township::create(['name' => 'Township ' . uniqid(), 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Village ' . uniqid(), 'township_id' => $township->id]);
    
    // Create registration with minimal data (null optional relationships)
    $registration = Registration::create([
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
    ]);
    
    // Export to file
    $filename = 'test_export_' . uniqid() . '.xlsx';
    $filepath = storage_path('app/public/' . $filename);
    
    File::ensureDirectoryExists(storage_path('app/public'));
    
    $export = new RegistrationExport(Registration::query());
    $export->export($filepath);
    
    // Read exported file
    $rows = SimpleExcelReader::create($filepath)->getRows()->toArray();
    
    // Clean up
    File::delete($filepath);
    
    // Property verification
    expect($rows)->toHaveCount(1);
    
    $exportedRow = $rows[0];
    
    // Verify required fields
    expect($exportedRow['ID'])->toBe($registration->id);
    expect($exportedRow['Name'])->toBe($registration->name);
    expect($exportedRow['Village'])->toBe($village->name);
    expect($exportedRow['Township'])->toBe($township->name);
    expect($exportedRow['District'])->toBe($district->name);
    
    // Verify null relationships are handled (should be null or empty string, not IDs)
    // CSV files represent null as empty strings
    expect($exportedRow['Ethnic'] ?? '')->toBe('');
    expect($exportedRow['Religion'] ?? '')->toBe('');
    expect($exportedRow['Education'] ?? '')->toBe('');
    expect($exportedRow['Position'] ?? '')->toBe('');
})->repeat(100);

test('property: export includes all registration fields for multiple records', function () {
    // Create reference data
    $district = District::create(['name' => 'District ' . uniqid()]);
    $township = Township::create(['name' => 'Township ' . uniqid(), 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Village ' . uniqid(), 'township_id' => $township->id]);
    
    // Create random number of registrations (2-5)
    $numRecords = rand(2, 5);
    $registrations = [];
    
    for ($i = 0; $i < $numRecords; $i++) {
        $registrations[] = Registration::create([
            'name' => 'Person ' . uniqid(),
            'age' => rand(0, 150),
            'registration_date' => now()->subDays(rand(0, 365)),
            'father_name' => 'Father ' . uniqid(),
            'village_id' => $village->id,
            'ethnic_id' => null,
            'religion_id' => null,
            'education_id' => null,
            'position_id' => null,
            'previous_occupation' => 'Occupation ' . uniqid(),
            'height_feet' => rand(4, 7),
            'height_inches' => rand(0, 11),
            'tawai_number' => 'TW' . rand(1000, 9999),
            'birthmark' => 'Birthmark ' . uniqid(),
        ]);
    }
    
    // Export to file
    $filename = 'test_export_' . uniqid() . '.xlsx';
    $filepath = storage_path('app/public/' . $filename);
    
    File::ensureDirectoryExists(storage_path('app/public'));
    
    $export = new RegistrationExport(Registration::query());
    $export->export($filepath);
    
    // Read exported file
    $rows = SimpleExcelReader::create($filepath)->getRows()->toArray();
    
    // Clean up
    File::delete($filepath);
    
    // Property verification: All records should be exported
    expect($rows)->toHaveCount($numRecords, "Export should contain {$numRecords} data rows");
    
    // Verify each row has all required fields
    foreach ($rows as $index => $exportedRow) {
        expect($exportedRow)->toHaveKey('ID');
        expect($exportedRow)->toHaveKey('Name');
        expect($exportedRow)->toHaveKey('Village');
        expect($exportedRow)->toHaveKey('Township');
        expect($exportedRow)->toHaveKey('District');
        
        // Verify relationship names are present (not IDs)
        expect($exportedRow['Village'])->toBe($village->name);
        expect($exportedRow['Township'])->toBe($township->name);
        expect($exportedRow['District'])->toBe($district->name);
        
        // Verify the exported data matches one of the created registrations
        $matchingRegistration = collect($registrations)->first(fn($r) => $r->id === $exportedRow['ID']);
        expect($matchingRegistration)->not->toBeNull("Exported row should match a created registration");
        expect($exportedRow['Name'])->toBe($matchingRegistration->name);
    }
})->repeat(100);
