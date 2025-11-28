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
 * Feature: registration-system-refactor, Property 7: Export count matches query
 * Validates: Requirements 4.1, 4.4
 * 
 * Property: For any set of registrations (filtered or unfiltered), the number of rows in the 
 * exported Excel file should equal the number of registrations in the query result.
 */
test('property: export count matches total registrations', function () {
    // Create reference data
    $district = District::create(['name' => 'District ' . uniqid()]);
    $township = Township::create(['name' => 'Township ' . uniqid(), 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Village ' . uniqid(), 'township_id' => $township->id]);
    
    // Create random number of registrations (1-20)
    $numRecords = rand(1, 20);
    
    for ($i = 0; $i < $numRecords; $i++) {
        Registration::create([
            'name' => 'Person ' . uniqid(),
            'age' => rand(0, 150),
            'registration_date' => now()->subDays(rand(0, 365)),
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
        ]);
    }
    
    // Get query count
    $query = Registration::query();
    $expectedCount = $query->count();
    
    // Export to file
    $filename = 'test_export_' . uniqid() . '.xlsx';
    $filepath = storage_path('app/public/' . $filename);
    
    File::ensureDirectoryExists(storage_path('app/public'));
    
    $export = new RegistrationExport($query);
    $actualCount = $export->getCount();
    $export->export($filepath);
    
    // Read exported file
    $rows = SimpleExcelReader::create($filepath)->getRows()->toArray();
    
    // Clean up
    File::delete($filepath);
    
    // Property verification: Export count should match query count
    expect($actualCount)->toBe($expectedCount, 'Export getCount() should match query count');
    expect($actualCount)->toBe($numRecords, 'Export getCount() should match created records');
    expect(count($rows))->toBe($expectedCount, 'Exported rows should match query count');
    expect(count($rows))->toBe($numRecords, 'Exported rows should match created records');
})->repeat(100);

test('property: export count matches filtered query', function () {
    // Create reference data with multiple villages
    $district = District::create(['name' => 'District ' . uniqid()]);
    $township = Township::create(['name' => 'Township ' . uniqid(), 'district_id' => $district->id]);
    $village1 = Village::create(['name' => 'Village1 ' . uniqid(), 'township_id' => $township->id]);
    $village2 = Village::create(['name' => 'Village2 ' . uniqid(), 'township_id' => $township->id]);
    
    // Create registrations in village1 (random 5-10)
    $village1Count = rand(5, 10);
    for ($i = 0; $i < $village1Count; $i++) {
        Registration::create([
            'name' => 'Person V1 ' . uniqid(),
            'age' => rand(0, 150),
            'registration_date' => now()->subDays(rand(0, 365)),
            'father_name' => 'Father ' . uniqid(),
            'village_id' => $village1->id,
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
    }
    
    // Create registrations in village2 (random 3-8)
    $village2Count = rand(3, 8);
    for ($i = 0; $i < $village2Count; $i++) {
        Registration::create([
            'name' => 'Person V2 ' . uniqid(),
            'age' => rand(0, 150),
            'registration_date' => now()->subDays(rand(0, 365)),
            'father_name' => 'Father ' . uniqid(),
            'village_id' => $village2->id,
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
    }
    
    // Create filtered query (only village1)
    $filteredQuery = Registration::where('village_id', $village1->id);
    $expectedCount = $filteredQuery->count();
    
    // Export filtered data
    $filename = 'test_export_' . uniqid() . '.xlsx';
    $filepath = storage_path('app/public/' . $filename);
    
    File::ensureDirectoryExists(storage_path('app/public'));
    
    $export = new RegistrationExport($filteredQuery);
    $actualCount = $export->getCount();
    $export->export($filepath);
    
    // Read exported file
    $rows = SimpleExcelReader::create($filepath)->getRows()->toArray();
    
    // Clean up
    File::delete($filepath);
    
    // Property verification: Export should only include filtered records
    expect($actualCount)->toBe($expectedCount, 'Export getCount() should match filtered query count');
    expect($actualCount)->toBe($village1Count, 'Export getCount() should match village1 records only');
    expect(count($rows))->toBe($expectedCount, 'Exported rows should match filtered query count');
    expect(count($rows))->toBe($village1Count, 'Exported rows should match village1 records only');
    
    // Verify all exported rows are from village1
    foreach ($rows as $row) {
        expect($row['Village'])->toBe($village1->name, 'All exported rows should be from village1');
    }
})->repeat(100);

test('property: export count matches search query', function () {
    // Create reference data
    $district = District::create(['name' => 'District ' . uniqid()]);
    $township = Township::create(['name' => 'Township ' . uniqid(), 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Village ' . uniqid(), 'township_id' => $township->id]);
    
    // Create a unique search term
    $searchTerm = 'SearchTerm' . uniqid();
    
    // Create registrations with the search term (random 3-7)
    $matchingCount = rand(3, 7);
    for ($i = 0; $i < $matchingCount; $i++) {
        Registration::create([
            'name' => $searchTerm . ' Person ' . $i,
            'age' => rand(0, 150),
            'registration_date' => now()->subDays(rand(0, 365)),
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
        ]);
    }
    
    // Create registrations without the search term (random 2-5)
    $nonMatchingCount = rand(2, 5);
    for ($i = 0; $i < $nonMatchingCount; $i++) {
        Registration::create([
            'name' => 'Other Person ' . uniqid(),
            'age' => rand(0, 150),
            'registration_date' => now()->subDays(rand(0, 365)),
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
        ]);
    }
    
    // Create search query
    $searchQuery = Registration::where('name', 'like', "%{$searchTerm}%");
    $expectedCount = $searchQuery->count();
    
    // Export searched data
    $filename = 'test_export_' . uniqid() . '.xlsx';
    $filepath = storage_path('app/public/' . $filename);
    
    File::ensureDirectoryExists(storage_path('app/public'));
    
    $export = new RegistrationExport($searchQuery);
    $actualCount = $export->getCount();
    $export->export($filepath);
    
    // Read exported file
    $rows = SimpleExcelReader::create($filepath)->getRows()->toArray();
    
    // Clean up
    File::delete($filepath);
    
    // Property verification: Export should only include matching records
    expect($actualCount)->toBe($expectedCount, 'Export getCount() should match search query count');
    expect($actualCount)->toBe($matchingCount, 'Export getCount() should match records with search term');
    expect(count($rows))->toBe($expectedCount, 'Exported rows should match search query count');
    expect(count($rows))->toBe($matchingCount, 'Exported rows should match records with search term');
    
    // Verify all exported rows contain the search term
    foreach ($rows as $row) {
        expect(str_contains($row['Name'], $searchTerm))->toBeTrue('All exported rows should contain search term');
    }
})->repeat(100);

test('property: export count is zero for empty query', function () {
    // Don't create any registrations
    
    // Create query
    $query = Registration::query();
    $expectedCount = $query->count();
    
    // Export to file
    $filename = 'test_export_' . uniqid() . '.xlsx';
    $filepath = storage_path('app/public/' . $filename);
    
    File::ensureDirectoryExists(storage_path('app/public'));
    
    $export = new RegistrationExport($query);
    $actualCount = $export->getCount();
    $export->export($filepath);
    
    // Read exported file
    $rows = SimpleExcelReader::create($filepath)->getRows()->toArray();
    
    // Clean up
    File::delete($filepath);
    
    // Property verification: Export should be empty
    expect($actualCount)->toBe(0, 'Export getCount() should be 0 for empty query');
    expect($expectedCount)->toBe(0, 'Query count should be 0');
    expect(count($rows))->toBe(0, 'Exported rows should be 0 for empty query');
})->repeat(100);
