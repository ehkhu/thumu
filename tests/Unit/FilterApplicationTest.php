<?php

use App\Models\District;
use App\Models\Education;
use App\Models\Ethnic;
use App\Models\Registration;
use App\Models\Position;
use App\Models\Religion;
use App\Models\Township;
use App\Models\Village;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

/**
 * Feature: filament-admin-enhancements, Property 6: Filter application correctness
 * Validates: Requirements 4.6
 * 
 * Property: For any applied filter on a table, all returned results should match
 * the filter criteria.
 */
test('property: filter application correctness - People table village filter', function () {
    // Create test data structure
    $district = District::create(['name' => 'Test District']);
    $township = Township::create(['name' => 'Test Township', 'district_id' => $district->id]);
    
    // Create multiple villages
    $targetVillage = Village::create(['name' => 'Target Village', 'township_id' => $township->id]);
    $otherVillages = [];
    for ($i = 0; $i < rand(3, 5); $i++) {
        $otherVillages[] = Village::create([
            'name' => 'Other Village ' . uniqid(),
            'township_id' => $township->id,
        ]);
    }
    
    // Create people in target village
    $targetPeopleCount = rand(5, 10);
    for ($i = 0; $i < $targetPeopleCount; $i++) {
        Registration::create([
            'name' => 'Person in Target ' . uniqid(),
            'age' => rand(18, 80),
            'father_name' => 'Father ' . uniqid(),
            'village_id' => $targetVillage->id,
            'tawai_number' => 'TW' . rand(1000, 9999),
        ]);
    }
    
    // Create people in other villages
    foreach ($otherVillages as $village) {
        for ($i = 0; $i < rand(2, 5); $i++) {
            Registration::create([
                'name' => 'Person in Other ' . uniqid(),
                'age' => rand(18, 80),
                'father_name' => 'Father ' . uniqid(),
                'village_id' => $village->id,
                'tawai_number' => 'TW' . rand(1000, 9999),
            ]);
        }
    }
    
    // Apply filter: Get people from target village only
    $filteredResults = Registration::query()
        ->where('village_id', $targetVillage->id)
        ->get();
    
    // Property verification: All results must match the filter criteria
    expect($filteredResults->count())
        ->toBe($targetPeopleCount, "Filter should return exactly {$targetPeopleCount} people from target village");
    
    foreach ($filteredResults as $registration) {
        expect($registration->village_id)
            ->toBe($targetVillage->id, "Person ID {$registration->id} should belong to target village {$targetVillage->id}");
    }
    
    // Verify no people from other villages are included
    $otherVillageIds = array_map(fn($v) => $v->id, $otherVillages);
    foreach ($filteredResults as $registration) {
        expect(in_array($registration->village_id, $otherVillageIds))
            ->toBeFalse("Person ID {$registration->id} should NOT belong to other villages");
    }
})->repeat(100);

test('property: filter application correctness - People table ethnic filter', function () {
    // Create test data
    $district = District::create(['name' => 'Test District']);
    $township = Township::create(['name' => 'Test Township', 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Test Village', 'township_id' => $township->id]);
    
    // Create multiple ethnics
    $targetEthnic = Ethnic::create(['name' => 'Target Ethnic ' . uniqid()]);
    $otherEthnics = [];
    for ($i = 0; $i < rand(3, 5); $i++) {
        $otherEthnics[] = Ethnic::create(['name' => 'Other Ethnic ' . uniqid()]);
    }
    
    // Create people with target ethnic
    $targetPeopleCount = rand(5, 10);
    for ($i = 0; $i < $targetPeopleCount; $i++) {
        Registration::create([
            'name' => 'Person ' . uniqid(),
            'age' => rand(18, 80),
            'father_name' => 'Father ' . uniqid(),
            'village_id' => $village->id,
            'ethnic_id' => $targetEthnic->id,
            'tawai_number' => 'TW' . rand(1000, 9999),
        ]);
    }
    
    // Create people with other ethnics
    foreach ($otherEthnics as $ethnic) {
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
    
    // Apply filter
    $filteredResults = Registration::query()
        ->where('ethnic_id', $targetEthnic->id)
        ->get();
    
    // Property verification
    expect($filteredResults->count())
        ->toBe($targetPeopleCount, "Filter should return exactly {$targetPeopleCount} people with target ethnic");
    
    foreach ($filteredResults as $registration) {
        expect($registration->ethnic_id)
            ->toBe($targetEthnic->id, "Person ID {$registration->id} should have target ethnic {$targetEthnic->id}");
    }
})->repeat(100);

test('property: filter application correctness - People table religion filter', function () {
    // Create test data
    $district = District::create(['name' => 'Test District']);
    $township = Township::create(['name' => 'Test Township', 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Test Village', 'township_id' => $township->id]);
    
    // Create multiple religions
    $targetReligion = Religion::create(['name' => 'Target Religion ' . uniqid()]);
    $otherReligions = [];
    for ($i = 0; $i < rand(3, 5); $i++) {
        $otherReligions[] = Religion::create(['name' => 'Other Religion ' . uniqid()]);
    }
    
    // Create people with target religion
    $targetPeopleCount = rand(5, 10);
    for ($i = 0; $i < $targetPeopleCount; $i++) {
        Registration::create([
            'name' => 'Person ' . uniqid(),
            'age' => rand(18, 80),
            'father_name' => 'Father ' . uniqid(),
            'village_id' => $village->id,
            'religion_id' => $targetReligion->id,
            'tawai_number' => 'TW' . rand(1000, 9999),
        ]);
    }
    
    // Create people with other religions
    foreach ($otherReligions as $religion) {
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
    
    // Apply filter
    $filteredResults = Registration::query()
        ->where('religion_id', $targetReligion->id)
        ->get();
    
    // Property verification
    expect($filteredResults->count())
        ->toBe($targetPeopleCount, "Filter should return exactly {$targetPeopleCount} people with target religion");
    
    foreach ($filteredResults as $registration) {
        expect($registration->religion_id)
            ->toBe($targetReligion->id, "Person ID {$registration->id} should have target religion {$targetReligion->id}");
    }
})->repeat(100);

test('property: filter application correctness - People table education filter', function () {
    // Create test data
    $district = District::create(['name' => 'Test District']);
    $township = Township::create(['name' => 'Test Township', 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Test Village', 'township_id' => $township->id]);
    
    // Create multiple education levels
    $targetEducation = Education::create(['name' => 'Target Education ' . uniqid()]);
    $otherEducations = [];
    for ($i = 0; $i < rand(3, 5); $i++) {
        $otherEducations[] = Education::create(['name' => 'Other Education ' . uniqid()]);
    }
    
    // Create people with target education
    $targetPeopleCount = rand(5, 10);
    for ($i = 0; $i < $targetPeopleCount; $i++) {
        Registration::create([
            'name' => 'Person ' . uniqid(),
            'age' => rand(18, 80),
            'father_name' => 'Father ' . uniqid(),
            'village_id' => $village->id,
            'education_id' => $targetEducation->id,
            'tawai_number' => 'TW' . rand(1000, 9999),
        ]);
    }
    
    // Create people with other education levels
    foreach ($otherEducations as $education) {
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
    
    // Apply filter
    $filteredResults = Registration::query()
        ->where('education_id', $targetEducation->id)
        ->get();
    
    // Property verification
    expect($filteredResults->count())
        ->toBe($targetPeopleCount, "Filter should return exactly {$targetPeopleCount} people with target education");
    
    foreach ($filteredResults as $registration) {
        expect($registration->education_id)
            ->toBe($targetEducation->id, "Person ID {$registration->id} should have target education {$targetEducation->id}");
    }
})->repeat(100);

test('property: filter application correctness - People table position filter', function () {
    // Create test data
    $district = District::create(['name' => 'Test District']);
    $township = Township::create(['name' => 'Test Township', 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Test Village', 'township_id' => $township->id]);
    
    // Create multiple positions
    $targetPosition = Position::create(['name' => 'Target Position ' . uniqid()]);
    $otherPositions = [];
    for ($i = 0; $i < rand(3, 5); $i++) {
        $otherPositions[] = Position::create(['name' => 'Other Position ' . uniqid()]);
    }
    
    // Create people with target position
    $targetPeopleCount = rand(5, 10);
    for ($i = 0; $i < $targetPeopleCount; $i++) {
        Registration::create([
            'name' => 'Person ' . uniqid(),
            'age' => rand(18, 80),
            'father_name' => 'Father ' . uniqid(),
            'village_id' => $village->id,
            'position_id' => $targetPosition->id,
            'tawai_number' => 'TW' . rand(1000, 9999),
        ]);
    }
    
    // Create people with other positions
    foreach ($otherPositions as $position) {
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
    
    // Apply filter
    $filteredResults = Registration::query()
        ->where('position_id', $targetPosition->id)
        ->get();
    
    // Property verification
    expect($filteredResults->count())
        ->toBe($targetPeopleCount, "Filter should return exactly {$targetPeopleCount} people with target position");
    
    foreach ($filteredResults as $registration) {
        expect($registration->position_id)
            ->toBe($targetPosition->id, "Person ID {$registration->id} should have target position {$targetPosition->id}");
    }
})->repeat(100);

test('property: filter application correctness - Villages table township filter', function () {
    // Create test data
    $district = District::create(['name' => 'Test District']);
    
    // Create multiple townships
    $targetTownship = Township::create(['name' => 'Target Township', 'district_id' => $district->id]);
    $otherTownships = [];
    for ($i = 0; $i < rand(3, 5); $i++) {
        $otherTownships[] = Township::create([
            'name' => 'Other Township ' . uniqid(),
            'district_id' => $district->id,
        ]);
    }
    
    // Create villages in target township
    $targetVillageCount = rand(5, 10);
    for ($i = 0; $i < $targetVillageCount; $i++) {
        Village::create([
            'name' => 'Village in Target ' . uniqid(),
            'township_id' => $targetTownship->id,
        ]);
    }
    
    // Create villages in other townships
    foreach ($otherTownships as $township) {
        for ($i = 0; $i < rand(2, 5); $i++) {
            Village::create([
                'name' => 'Village in Other ' . uniqid(),
                'township_id' => $township->id,
            ]);
        }
    }
    
    // Apply filter
    $filteredResults = Village::query()
        ->where('township_id', $targetTownship->id)
        ->get();
    
    // Property verification
    expect($filteredResults->count())
        ->toBe($targetVillageCount, "Filter should return exactly {$targetVillageCount} villages in target township");
    
    foreach ($filteredResults as $village) {
        expect($village->township_id)
            ->toBe($targetTownship->id, "Village ID {$village->id} should belong to target township {$targetTownship->id}");
    }
})->repeat(100);

test('property: filter application correctness - Villages table district filter via township', function () {
    // Create multiple districts
    $targetDistrict = District::create(['name' => 'Target District']);
    $otherDistricts = [];
    for ($i = 0; $i < rand(2, 4); $i++) {
        $otherDistricts[] = District::create(['name' => 'Other District ' . uniqid()]);
    }
    
    // Create townships in target district
    $targetTownships = [];
    for ($i = 0; $i < rand(2, 4); $i++) {
        $targetTownships[] = Township::create([
            'name' => 'Township in Target ' . uniqid(),
            'district_id' => $targetDistrict->id,
        ]);
    }
    
    // Create townships in other districts
    $otherTownships = [];
    foreach ($otherDistricts as $district) {
        for ($i = 0; $i < rand(1, 3); $i++) {
            $otherTownships[] = Township::create([
                'name' => 'Township in Other ' . uniqid(),
                'district_id' => $district->id,
            ]);
        }
    }
    
    // Create villages in target district's townships
    $targetVillageCount = 0;
    foreach ($targetTownships as $township) {
        $villageCount = rand(2, 4);
        $targetVillageCount += $villageCount;
        for ($i = 0; $i < $villageCount; $i++) {
            Village::create([
                'name' => 'Village ' . uniqid(),
                'township_id' => $township->id,
            ]);
        }
    }
    
    // Create villages in other districts' townships
    foreach ($otherTownships as $township) {
        for ($i = 0; $i < rand(1, 3); $i++) {
            Village::create([
                'name' => 'Village ' . uniqid(),
                'township_id' => $township->id,
            ]);
        }
    }
    
    // Apply filter: Get villages whose township belongs to target district
    $targetTownshipIds = array_map(fn($t) => $t->id, $targetTownships);
    $filteredResults = Village::query()
        ->whereIn('township_id', $targetTownshipIds)
        ->get();
    
    // Property verification
    expect($filteredResults->count())
        ->toBe($targetVillageCount, "Filter should return exactly {$targetVillageCount} villages in target district");
    
    foreach ($filteredResults as $village) {
        expect(in_array($village->township_id, $targetTownshipIds))
            ->toBeTrue("Village ID {$village->id} should belong to a township in target district");
        
        // Verify the township actually belongs to target district
        $township = Township::find($village->township_id);
        expect($township->district_id)
            ->toBe($targetDistrict->id, "Village's township should belong to target district");
    }
})->repeat(100);

test('property: filter application correctness - Townships table district filter', function () {
    // Create multiple districts
    $targetDistrict = District::create(['name' => 'Target District']);
    $otherDistricts = [];
    for ($i = 0; $i < rand(3, 5); $i++) {
        $otherDistricts[] = District::create(['name' => 'Other District ' . uniqid()]);
    }
    
    // Create townships in target district
    $targetTownshipCount = rand(5, 10);
    for ($i = 0; $i < $targetTownshipCount; $i++) {
        Township::create([
            'name' => 'Township in Target ' . uniqid(),
            'district_id' => $targetDistrict->id,
        ]);
    }
    
    // Create townships in other districts
    foreach ($otherDistricts as $district) {
        for ($i = 0; $i < rand(2, 5); $i++) {
            Township::create([
                'name' => 'Township in Other ' . uniqid(),
                'district_id' => $district->id,
            ]);
        }
    }
    
    // Apply filter
    $filteredResults = Township::query()
        ->where('district_id', $targetDistrict->id)
        ->get();
    
    // Property verification
    expect($filteredResults->count())
        ->toBe($targetTownshipCount, "Filter should return exactly {$targetTownshipCount} townships in target district");
    
    foreach ($filteredResults as $township) {
        expect($township->district_id)
            ->toBe($targetDistrict->id, "Township ID {$township->id} should belong to target district {$targetDistrict->id}");
    }
})->repeat(100);

test('property: filter application correctness - multiple filters combined on People table', function () {
    // Create test data
    $district = District::create(['name' => 'Test District']);
    $township = Township::create(['name' => 'Test Township', 'district_id' => $district->id]);
    
    // Create multiple villages
    $targetVillage = Village::create(['name' => 'Target Village', 'township_id' => $township->id]);
    $otherVillage = Village::create(['name' => 'Other Village', 'township_id' => $township->id]);
    
    // Create multiple ethnics
    $targetEthnic = Ethnic::create(['name' => 'Target Ethnic']);
    $otherEthnic = Ethnic::create(['name' => 'Other Ethnic']);
    
    // Create people matching BOTH filters (target village AND target ethnic)
    $matchingPeopleCount = rand(3, 7);
    for ($i = 0; $i < $matchingPeopleCount; $i++) {
        Registration::create([
            'name' => 'Matching Person ' . uniqid(),
            'age' => rand(18, 80),
            'father_name' => 'Father ' . uniqid(),
            'village_id' => $targetVillage->id,
            'ethnic_id' => $targetEthnic->id,
            'tawai_number' => 'TW' . rand(1000, 9999),
        ]);
    }
    
    // Create people matching only village filter
    for ($i = 0; $i < rand(2, 4); $i++) {
        Registration::create([
            'name' => 'Village Only ' . uniqid(),
            'age' => rand(18, 80),
            'father_name' => 'Father ' . uniqid(),
            'village_id' => $targetVillage->id,
            'ethnic_id' => $otherEthnic->id,
            'tawai_number' => 'TW' . rand(1000, 9999),
        ]);
    }
    
    // Create people matching only ethnic filter
    for ($i = 0; $i < rand(2, 4); $i++) {
        Registration::create([
            'name' => 'Ethnic Only ' . uniqid(),
            'age' => rand(18, 80),
            'father_name' => 'Father ' . uniqid(),
            'village_id' => $otherVillage->id,
            'ethnic_id' => $targetEthnic->id,
            'tawai_number' => 'TW' . rand(1000, 9999),
        ]);
    }
    
    // Create people matching neither filter
    for ($i = 0; $i < rand(2, 4); $i++) {
        Registration::create([
            'name' => 'Neither ' . uniqid(),
            'age' => rand(18, 80),
            'father_name' => 'Father ' . uniqid(),
            'village_id' => $otherVillage->id,
            'ethnic_id' => $otherEthnic->id,
            'tawai_number' => 'TW' . rand(1000, 9999),
        ]);
    }
    
    // Apply multiple filters (AND condition)
    $filteredResults = Registration::query()
        ->where('village_id', $targetVillage->id)
        ->where('ethnic_id', $targetEthnic->id)
        ->get();
    
    // Property verification: All results must match BOTH filter criteria
    expect($filteredResults->count())
        ->toBe($matchingPeopleCount, "Filter should return exactly {$matchingPeopleCount} people matching both filters");
    
    foreach ($filteredResults as $registration) {
        expect($registration->village_id)
            ->toBe($targetVillage->id, "Person ID {$registration->id} should belong to target village")
            ->and($registration->ethnic_id)
            ->toBe($targetEthnic->id, "Person ID {$registration->id} should have target ethnic");
    }
})->repeat(100);

test('property: filter application correctness - empty filter returns all records', function () {
    // Create test data
    $district = District::create(['name' => 'Test District']);
    $township = Township::create(['name' => 'Test Township', 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Test Village', 'township_id' => $township->id]);
    
    // Create random number of people
    $totalPeopleCount = rand(10, 20);
    for ($i = 0; $i < $totalPeopleCount; $i++) {
        Registration::create([
            'name' => 'Person ' . uniqid(),
            'age' => rand(18, 80),
            'father_name' => 'Father ' . uniqid(),
            'village_id' => $village->id,
            'tawai_number' => 'TW' . rand(1000, 9999),
        ]);
    }
    
    // Query without any filters
    $allResults = Registration::all();
    
    // Property verification: No filter should return all records
    expect($allResults->count())
        ->toBe($totalPeopleCount, "No filter should return all {$totalPeopleCount} people");
})->repeat(100);

test('property: filter application correctness - filter with no matches returns empty', function () {
    // Create test data
    $district = District::create(['name' => 'Test District']);
    $township = Township::create(['name' => 'Test Township', 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Test Village', 'township_id' => $township->id]);
    
    // Create people
    for ($i = 0; $i < rand(5, 10); $i++) {
        Registration::create([
            'name' => 'Person ' . uniqid(),
            'age' => rand(18, 80),
            'father_name' => 'Father ' . uniqid(),
            'village_id' => $village->id,
            'tawai_number' => 'TW' . rand(1000, 9999),
        ]);
    }
    
    // Create a village with no people
    $emptyVillage = Village::create(['name' => 'Empty Village', 'township_id' => $township->id]);
    
    // Apply filter for village with no people
    $filteredResults = Registration::query()
        ->where('village_id', $emptyVillage->id)
        ->get();
    
    // Property verification: Filter with no matches should return empty
    expect($filteredResults->count())
        ->toBe(0, "Filter for empty village should return no results");
})->repeat(100);

