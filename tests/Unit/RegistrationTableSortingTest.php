<?php

use App\Models\District;
use App\Models\Registration;
use App\Models\Township;
use App\Models\Village;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

/**
 * Feature: registration-system-refactor, Property 12: Sorting maintains order
 * Validates: Requirements 6.5
 * 
 * Property: For any column used for sorting, the returned registration records
 * should be ordered according to that column in the specified direction
 * (ascending or descending).
 */
test('property: sorting maintains order - name column ascending', function () {
    // Create test data structure
    $district = District::create(['name' => 'Test District']);
    $township = Township::create(['name' => 'Test Township', 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Test Village', 'township_id' => $township->id]);
    
    // Create registrations with random names
    $names = [];
    $registrationCount = rand(5, 10);
    for ($i = 0; $i < $registrationCount; $i++) {
        $name = 'Person ' . chr(65 + rand(0, 25)) . rand(1000, 9999);
        $names[] = $name;
        Registration::create([
            'name' => $name,
            'age' => rand(18, 80),
            'father_name' => 'Father ' . uniqid(),
            'village_id' => $village->id,
            'tawai_number' => 'TW' . rand(1000, 9999),
        ]);
    }
    
    // Sort by name ascending
    $sortedResults = Registration::query()
        ->orderBy('name', 'asc')
        ->get();
    
    // Property verification: Results should be in ascending order by name
    expect($sortedResults->count())
        ->toBe($registrationCount, "Should return all {$registrationCount} registrations");
    
    for ($i = 0; $i < $sortedResults->count() - 1; $i++) {
        $current = $sortedResults[$i]->name;
        $next = $sortedResults[$i + 1]->name;
        
        expect(strcasecmp($current, $next))
            ->toBeLessThanOrEqual(0, "Name '{$current}' should come before or equal to '{$next}' in ascending order");
    }
})->repeat(100);

test('property: sorting maintains order - name column descending', function () {
    // Create test data structure
    $district = District::create(['name' => 'Test District']);
    $township = Township::create(['name' => 'Test Township', 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Test Village', 'township_id' => $township->id]);
    
    // Create registrations with random names
    $registrationCount = rand(5, 10);
    for ($i = 0; $i < $registrationCount; $i++) {
        $name = 'Person ' . chr(65 + rand(0, 25)) . rand(1000, 9999);
        Registration::create([
            'name' => $name,
            'age' => rand(18, 80),
            'father_name' => 'Father ' . uniqid(),
            'village_id' => $village->id,
            'tawai_number' => 'TW' . rand(1000, 9999),
        ]);
    }
    
    // Sort by name descending
    $sortedResults = Registration::query()
        ->orderBy('name', 'desc')
        ->get();
    
    // Property verification: Results should be in descending order by name
    expect($sortedResults->count())
        ->toBe($registrationCount, "Should return all {$registrationCount} registrations");
    
    for ($i = 0; $i < $sortedResults->count() - 1; $i++) {
        $current = $sortedResults[$i]->name;
        $next = $sortedResults[$i + 1]->name;
        
        expect(strcasecmp($current, $next))
            ->toBeGreaterThanOrEqual(0, "Name '{$current}' should come after or equal to '{$next}' in descending order");
    }
})->repeat(100);

test('property: sorting maintains order - age column ascending', function () {
    // Create test data structure
    $district = District::create(['name' => 'Test District']);
    $township = Township::create(['name' => 'Test Township', 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Test Village', 'township_id' => $township->id]);
    
    // Create registrations with random ages
    $registrationCount = rand(5, 10);
    for ($i = 0; $i < $registrationCount; $i++) {
        Registration::create([
            'name' => 'Person ' . uniqid(),
            'age' => rand(18, 80),
            'father_name' => 'Father ' . uniqid(),
            'village_id' => $village->id,
            'tawai_number' => 'TW' . rand(1000, 9999),
        ]);
    }
    
    // Sort by age ascending
    $sortedResults = Registration::query()
        ->orderBy('age', 'asc')
        ->get();
    
    // Property verification: Results should be in ascending order by age
    expect($sortedResults->count())
        ->toBe($registrationCount, "Should return all {$registrationCount} registrations");
    
    for ($i = 0; $i < $sortedResults->count() - 1; $i++) {
        $currentAge = $sortedResults[$i]->age;
        $nextAge = $sortedResults[$i + 1]->age;
        
        expect($currentAge)
            ->toBeLessThanOrEqual($nextAge, "Age {$currentAge} should be less than or equal to {$nextAge} in ascending order");
    }
})->repeat(100);

test('property: sorting maintains order - age column descending', function () {
    // Create test data structure
    $district = District::create(['name' => 'Test District']);
    $township = Township::create(['name' => 'Test Township', 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Test Village', 'township_id' => $township->id]);
    
    // Create registrations with random ages
    $registrationCount = rand(5, 10);
    for ($i = 0; $i < $registrationCount; $i++) {
        Registration::create([
            'name' => 'Person ' . uniqid(),
            'age' => rand(18, 80),
            'father_name' => 'Father ' . uniqid(),
            'village_id' => $village->id,
            'tawai_number' => 'TW' . rand(1000, 9999),
        ]);
    }
    
    // Sort by age descending
    $sortedResults = Registration::query()
        ->orderBy('age', 'desc')
        ->get();
    
    // Property verification: Results should be in descending order by age
    expect($sortedResults->count())
        ->toBe($registrationCount, "Should return all {$registrationCount} registrations");
    
    for ($i = 0; $i < $sortedResults->count() - 1; $i++) {
        $currentAge = $sortedResults[$i]->age;
        $nextAge = $sortedResults[$i + 1]->age;
        
        expect($currentAge)
            ->toBeGreaterThanOrEqual($nextAge, "Age {$currentAge} should be greater than or equal to {$nextAge} in descending order");
    }
})->repeat(100);

test('property: sorting maintains order - registration_date column ascending', function () {
    // Create test data structure
    $district = District::create(['name' => 'Test District']);
    $township = Township::create(['name' => 'Test Township', 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Test Village', 'township_id' => $township->id]);
    
    // Create registrations with random dates
    $registrationCount = rand(5, 10);
    for ($i = 0; $i < $registrationCount; $i++) {
        Registration::create([
            'name' => 'Person ' . uniqid(),
            'age' => rand(18, 80),
            'father_name' => 'Father ' . uniqid(),
            'village_id' => $village->id,
            'registration_date' => now()->subDays(rand(1, 365))->format('Y-m-d'),
            'tawai_number' => 'TW' . rand(1000, 9999),
        ]);
    }
    
    // Sort by registration_date ascending
    $sortedResults = Registration::query()
        ->orderBy('registration_date', 'asc')
        ->get();
    
    // Property verification: Results should be in ascending order by registration_date
    expect($sortedResults->count())
        ->toBe($registrationCount, "Should return all {$registrationCount} registrations");
    
    for ($i = 0; $i < $sortedResults->count() - 1; $i++) {
        $currentDate = $sortedResults[$i]->registration_date;
        $nextDate = $sortedResults[$i + 1]->registration_date;
        
        if ($currentDate && $nextDate) {
            expect(strtotime($currentDate))
                ->toBeLessThanOrEqual(strtotime($nextDate), "Date {$currentDate} should come before or equal to {$nextDate} in ascending order");
        }
    }
})->repeat(100);

test('property: sorting maintains order - registration_date column descending', function () {
    // Create test data structure
    $district = District::create(['name' => 'Test District']);
    $township = Township::create(['name' => 'Test Township', 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Test Village', 'township_id' => $township->id]);
    
    // Create registrations with random dates
    $registrationCount = rand(5, 10);
    for ($i = 0; $i < $registrationCount; $i++) {
        Registration::create([
            'name' => 'Person ' . uniqid(),
            'age' => rand(18, 80),
            'father_name' => 'Father ' . uniqid(),
            'village_id' => $village->id,
            'registration_date' => now()->subDays(rand(1, 365))->format('Y-m-d'),
            'tawai_number' => 'TW' . rand(1000, 9999),
        ]);
    }
    
    // Sort by registration_date descending
    $sortedResults = Registration::query()
        ->orderBy('registration_date', 'desc')
        ->get();
    
    // Property verification: Results should be in descending order by registration_date
    expect($sortedResults->count())
        ->toBe($registrationCount, "Should return all {$registrationCount} registrations");
    
    for ($i = 0; $i < $sortedResults->count() - 1; $i++) {
        $currentDate = $sortedResults[$i]->registration_date;
        $nextDate = $sortedResults[$i + 1]->registration_date;
        
        if ($currentDate && $nextDate) {
            expect(strtotime($currentDate))
                ->toBeGreaterThanOrEqual(strtotime($nextDate), "Date {$currentDate} should come after or equal to {$nextDate} in descending order");
        }
    }
})->repeat(100);

test('property: sorting with null values - nulls are handled consistently', function () {
    // Create test data structure
    $district = District::create(['name' => 'Test District']);
    $township = Township::create(['name' => 'Test Township', 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Test Village', 'township_id' => $township->id]);
    
    // Create registrations with some null ages
    $withAgeCount = rand(3, 5);
    $withoutAgeCount = rand(2, 4);
    
    for ($i = 0; $i < $withAgeCount; $i++) {
        Registration::create([
            'name' => 'Person ' . uniqid(),
            'age' => rand(18, 80),
            'father_name' => 'Father ' . uniqid(),
            'village_id' => $village->id,
            'tawai_number' => 'TW' . rand(1000, 9999),
        ]);
    }
    
    for ($i = 0; $i < $withoutAgeCount; $i++) {
        Registration::create([
            'name' => 'Person ' . uniqid(),
            'age' => null,
            'father_name' => 'Father ' . uniqid(),
            'village_id' => $village->id,
            'tawai_number' => 'TW' . rand(1000, 9999),
        ]);
    }
    
    // Sort by age ascending
    $sortedResults = Registration::query()
        ->orderBy('age', 'asc')
        ->get();
    
    // Property verification: All registrations should be returned
    expect($sortedResults->count())
        ->toBe($withAgeCount + $withoutAgeCount, "Should return all registrations including those with null age");
    
    // Verify non-null ages are in ascending order
    $nonNullAges = $sortedResults->filter(fn($r) => $r->age !== null)->pluck('age')->toArray();
    $sortedNonNullAges = $nonNullAges;
    sort($sortedNonNullAges);
    
    expect($nonNullAges)
        ->toBe($sortedNonNullAges, "Non-null ages should be in ascending order");
})->repeat(100);
