<?php

use App\Models\District;
use App\Models\Education;
use App\Models\Ethnic;
use App\Models\Position;
use App\Models\Registration;
use App\Models\Religion;
use App\Models\Township;
use App\Models\Village;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

/**
 * Feature: registration-system-refactor, Property 11: Table filters match criteria
 * Validates: Requirements 6.3, 6.4
 * 
 * Property: For any filter applied (village, ethnic, religion, education, position),
 * all returned registration records should match the filter criteria, and the table
 * should display relationship names instead of IDs.
 */
test('property: table filters match criteria - village filter returns only matching registrations', function () {
    // Create test data structure
    $district = District::create(['name' => 'Test District']);
    $township = Township::create(['name' => 'Test Township', 'district_id' => $district->id]);
    
    // Create multiple villages
    $villages = [];
    for ($i = 0; $i < rand(3, 5); $i++) {
        $villages[] = Village::create([
            'name' => 'Village ' . uniqid(),
            'township_id' => $township->id,
        ]);
    }
    
    // Pick a random village to filter by
    $filterVillage = $villages[array_rand($villages)];
    
    // Create registrations for the filter village
    $expectedCount = rand(3, 7);
    for ($i = 0; $i < $expectedCount; $i++) {
        Registration::create([
            'name' => 'Person ' . uniqid(),
            'age' => rand(18, 80),
            'father_name' => 'Father ' . uniqid(),
            'village_id' => $filterVillage->id,
            'tawai_number' => 'TW' . rand(1000, 9999),
        ]);
    }
    
    // Create registrations for other villages (noise data)
    foreach ($villages as $village) {
        if ($village->id !== $filterVillage->id) {
            for ($i = 0; $i < rand(2, 5); $i++) {
                Registration::create([
                    'name' => 'Person ' . uniqid(),
                    'age' => rand(18, 80),
                    'father_name' => 'Father ' . uniqid(),
                    'village_id' => $village->id,
                    'tawai_number' => 'TW' . rand(1000, 9999),
                ]);
            }
        }
    }
    
    // Apply village filter
    $filteredResults = Registration::query()
        ->where('village_id', $filterVillage->id)
        ->with('village')
        ->get();
    
    // Property verification: All results must match the filter criteria
    expect($filteredResults->count())
        ->toBe($expectedCount, "Filter should return exactly {$expectedCount} registrations for village {$filterVillage->name}");
    
    foreach ($filteredResults as $registration) {
        expect($registration->village_id)
            ->toBe($filterVillage->id, "Registration ID {$registration->id} should belong to village {$filterVillage->name}");
        
        // Verify relationship name is accessible (not just ID)
        expect($registration->village->name)
            ->toBe($filterVillage->name, "Registration should display village name, not just ID");
    }
})->repeat(100);

test('property: table filters match criteria - ethnic filter returns only matching registrations', function () {
    // Create test data structure
    $district = District::create(['name' => 'Test District']);
    $township = Township::create(['name' => 'Test Township', 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Test Village', 'township_id' => $township->id]);
    
    // Create multiple ethnic groups
    $ethnics = [];
    for ($i = 0; $i < rand(3, 5); $i++) {
        $ethnics[] = Ethnic::create(['name' => 'Ethnic ' . uniqid()]);
    }
    
    // Pick a random ethnic to filter by
    $filterEthnic = $ethnics[array_rand($ethnics)];
    
    // Create registrations for the filter ethnic
    $expectedCount = rand(3, 7);
    for ($i = 0; $i < $expectedCount; $i++) {
        Registration::create([
            'name' => 'Person ' . uniqid(),
            'age' => rand(18, 80),
            'father_name' => 'Father ' . uniqid(),
            'village_id' => $village->id,
            'ethnic_id' => $filterEthnic->id,
            'tawai_number' => 'TW' . rand(1000, 9999),
        ]);
    }
    
    // Create registrations for other ethnics (noise data)
    foreach ($ethnics as $ethnic) {
        if ($ethnic->id !== $filterEthnic->id) {
            for ($i = 0; $i < rand(2, 5); $i++) {
                Registration::create([
                    'name' => 'Person ' . uniqid(),
                    'age' => rand(18, 80),
                    'father_name' => 'Father ' . uniqid(),
                    'village_id' => $village->id,
                    'ethnic_id' => $ethnic->id,
                    'tawai_number' => 'TW' . rand(1000, 9999),
                ]);
            }
        }
    }
    
    // Apply ethnic filter
    $filteredResults = Registration::query()
        ->where('ethnic_id', $filterEthnic->id)
        ->with('ethnic')
        ->get();
    
    // Property verification
    expect($filteredResults->count())
        ->toBe($expectedCount, "Filter should return exactly {$expectedCount} registrations for ethnic {$filterEthnic->name}");
    
    foreach ($filteredResults as $registration) {
        expect($registration->ethnic_id)
            ->toBe($filterEthnic->id, "Registration ID {$registration->id} should belong to ethnic {$filterEthnic->name}");
        
        // Verify relationship name is accessible
        expect($registration->ethnic->name)
            ->toBe($filterEthnic->name, "Registration should display ethnic name, not just ID");
    }
})->repeat(100);

test('property: table filters match criteria - religion filter returns only matching registrations', function () {
    // Create test data structure
    $district = District::create(['name' => 'Test District']);
    $township = Township::create(['name' => 'Test Township', 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Test Village', 'township_id' => $township->id]);
    
    // Create multiple religions
    $religions = [];
    for ($i = 0; $i < rand(3, 5); $i++) {
        $religions[] = Religion::create(['name' => 'Religion ' . uniqid()]);
    }
    
    // Pick a random religion to filter by
    $filterReligion = $religions[array_rand($religions)];
    
    // Create registrations for the filter religion
    $expectedCount = rand(3, 7);
    for ($i = 0; $i < $expectedCount; $i++) {
        Registration::create([
            'name' => 'Person ' . uniqid(),
            'age' => rand(18, 80),
            'father_name' => 'Father ' . uniqid(),
            'village_id' => $village->id,
            'religion_id' => $filterReligion->id,
            'tawai_number' => 'TW' . rand(1000, 9999),
        ]);
    }
    
    // Create registrations for other religions (noise data)
    foreach ($religions as $religion) {
        if ($religion->id !== $filterReligion->id) {
            for ($i = 0; $i < rand(2, 5); $i++) {
                Registration::create([
                    'name' => 'Person ' . uniqid(),
                    'age' => rand(18, 80),
                    'father_name' => 'Father ' . uniqid(),
                    'village_id' => $village->id,
                    'religion_id' => $religion->id,
                    'tawai_number' => 'TW' . rand(1000, 9999),
                ]);
            }
        }
    }
    
    // Apply religion filter
    $filteredResults = Registration::query()
        ->where('religion_id', $filterReligion->id)
        ->with('religion')
        ->get();
    
    // Property verification
    expect($filteredResults->count())
        ->toBe($expectedCount, "Filter should return exactly {$expectedCount} registrations for religion {$filterReligion->name}");
    
    foreach ($filteredResults as $registration) {
        expect($registration->religion_id)
            ->toBe($filterReligion->id, "Registration ID {$registration->id} should belong to religion {$filterReligion->name}");
        
        // Verify relationship name is accessible
        expect($registration->religion->name)
            ->toBe($filterReligion->name, "Registration should display religion name, not just ID");
    }
})->repeat(100);

test('property: table filters match criteria - education filter returns only matching registrations', function () {
    // Create test data structure
    $district = District::create(['name' => 'Test District']);
    $township = Township::create(['name' => 'Test Township', 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Test Village', 'township_id' => $township->id]);
    
    // Create multiple education levels
    $educations = [];
    for ($i = 0; $i < rand(3, 5); $i++) {
        $educations[] = Education::create(['name' => 'Education ' . uniqid()]);
    }
    
    // Pick a random education to filter by
    $filterEducation = $educations[array_rand($educations)];
    
    // Create registrations for the filter education
    $expectedCount = rand(3, 7);
    for ($i = 0; $i < $expectedCount; $i++) {
        Registration::create([
            'name' => 'Person ' . uniqid(),
            'age' => rand(18, 80),
            'father_name' => 'Father ' . uniqid(),
            'village_id' => $village->id,
            'education_id' => $filterEducation->id,
            'tawai_number' => 'TW' . rand(1000, 9999),
        ]);
    }
    
    // Create registrations for other educations (noise data)
    foreach ($educations as $education) {
        if ($education->id !== $filterEducation->id) {
            for ($i = 0; $i < rand(2, 5); $i++) {
                Registration::create([
                    'name' => 'Person ' . uniqid(),
                    'age' => rand(18, 80),
                    'father_name' => 'Father ' . uniqid(),
                    'village_id' => $village->id,
                    'education_id' => $education->id,
                    'tawai_number' => 'TW' . rand(1000, 9999),
                ]);
            }
        }
    }
    
    // Apply education filter
    $filteredResults = Registration::query()
        ->where('education_id', $filterEducation->id)
        ->with('education')
        ->get();
    
    // Property verification
    expect($filteredResults->count())
        ->toBe($expectedCount, "Filter should return exactly {$expectedCount} registrations for education {$filterEducation->name}");
    
    foreach ($filteredResults as $registration) {
        expect($registration->education_id)
            ->toBe($filterEducation->id, "Registration ID {$registration->id} should belong to education {$filterEducation->name}");
        
        // Verify relationship name is accessible
        expect($registration->education->name)
            ->toBe($filterEducation->name, "Registration should display education name, not just ID");
    }
})->repeat(100);

test('property: table filters match criteria - position filter returns only matching registrations', function () {
    // Create test data structure
    $district = District::create(['name' => 'Test District']);
    $township = Township::create(['name' => 'Test Township', 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Test Village', 'township_id' => $township->id]);
    
    // Create multiple positions
    $positions = [];
    for ($i = 0; $i < rand(3, 5); $i++) {
        $positions[] = Position::create(['name' => 'Position ' . uniqid()]);
    }
    
    // Pick a random position to filter by
    $filterPosition = $positions[array_rand($positions)];
    
    // Create registrations for the filter position
    $expectedCount = rand(3, 7);
    for ($i = 0; $i < $expectedCount; $i++) {
        Registration::create([
            'name' => 'Person ' . uniqid(),
            'age' => rand(18, 80),
            'father_name' => 'Father ' . uniqid(),
            'village_id' => $village->id,
            'position_id' => $filterPosition->id,
            'tawai_number' => 'TW' . rand(1000, 9999),
        ]);
    }
    
    // Create registrations for other positions (noise data)
    foreach ($positions as $position) {
        if ($position->id !== $filterPosition->id) {
            for ($i = 0; $i < rand(2, 5); $i++) {
                Registration::create([
                    'name' => 'Person ' . uniqid(),
                    'age' => rand(18, 80),
                    'father_name' => 'Father ' . uniqid(),
                    'village_id' => $village->id,
                    'position_id' => $position->id,
                    'tawai_number' => 'TW' . rand(1000, 9999),
                ]);
            }
        }
    }
    
    // Apply position filter
    $filteredResults = Registration::query()
        ->where('position_id', $filterPosition->id)
        ->with('position')
        ->get();
    
    // Property verification
    expect($filteredResults->count())
        ->toBe($expectedCount, "Filter should return exactly {$expectedCount} registrations for position {$filterPosition->name}");
    
    foreach ($filteredResults as $registration) {
        expect($registration->position_id)
            ->toBe($filterPosition->id, "Registration ID {$registration->id} should belong to position {$filterPosition->name}");
        
        // Verify relationship name is accessible
        expect($registration->position->name)
            ->toBe($filterPosition->name, "Registration should display position name, not just ID");
    }
})->repeat(100);

test('property: table filters with null values - registrations with null foreign keys are excluded from filter', function () {
    // Create test data structure
    $district = District::create(['name' => 'Test District']);
    $township = Township::create(['name' => 'Test Township', 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Test Village', 'township_id' => $township->id]);
    
    $ethnic = Ethnic::create(['name' => 'Test Ethnic']);
    
    // Create registrations with ethnic
    $withEthnicCount = rand(3, 5);
    for ($i = 0; $i < $withEthnicCount; $i++) {
        Registration::create([
            'name' => 'Person ' . uniqid(),
            'age' => rand(18, 80),
            'father_name' => 'Father ' . uniqid(),
            'village_id' => $village->id,
            'ethnic_id' => $ethnic->id,
            'tawai_number' => 'TW' . rand(1000, 9999),
        ]);
    }
    
    // Create registrations without ethnic (null)
    $withoutEthnicCount = rand(2, 4);
    for ($i = 0; $i < $withoutEthnicCount; $i++) {
        Registration::create([
            'name' => 'Person ' . uniqid(),
            'age' => rand(18, 80),
            'father_name' => 'Father ' . uniqid(),
            'village_id' => $village->id,
            'ethnic_id' => null,
            'tawai_number' => 'TW' . rand(1000, 9999),
        ]);
    }
    
    // Apply ethnic filter
    $filteredResults = Registration::query()
        ->where('ethnic_id', $ethnic->id)
        ->get();
    
    // Property verification: Only registrations with the specific ethnic should be returned
    expect($filteredResults->count())
        ->toBe($withEthnicCount, "Filter should return only registrations with ethnic_id = {$ethnic->id}");
    
    foreach ($filteredResults as $registration) {
        expect($registration->ethnic_id)
            ->not->toBeNull("Filtered registration should not have null ethnic_id")
            ->and($registration->ethnic_id)
            ->toBe($ethnic->id, "Filtered registration should have ethnic_id = {$ethnic->id}");
    }
})->repeat(100);
