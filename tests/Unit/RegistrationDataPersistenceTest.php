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
 * Feature: registration-system-refactor, Property 2: Registration data persistence round-trip
 * Validates: Requirements 2.5
 * 
 * Property: For any valid registration data, saving to the database and then retrieving should return 
 * equivalent data with all fields and relationships intact.
 */
test('property: registration data persistence round-trip - all fields', function () {
    // Create reference data
    $district = District::create(['name' => 'District ' . uniqid()]);
    $township = Township::create(['name' => 'Township ' . uniqid(), 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Village ' . uniqid(), 'township_id' => $township->id]);
    $ethnic = Ethnic::create(['name' => 'Ethnic ' . uniqid()]);
    $religion = Religion::create(['name' => 'Religion ' . uniqid()]);
    $education = Education::create(['name' => 'Education ' . uniqid()]);
    $position = Position::create(['name' => 'Position ' . uniqid()]);
    
    // Generate random registration data
    $originalData = [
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
    
    // Save to database
    $registration = Registration::create($originalData);
    
    // Retrieve from database
    $retrieved = Registration::find($registration->id);
    
    // Property verification: All fields should match
    expect($retrieved)->not->toBeNull('Registration should be retrievable from database');
    expect($retrieved->name)->toBe($originalData['name']);
    expect($retrieved->age)->toBe($originalData['age']);
    expect($retrieved->registration_date->format('Y-m-d'))->toBe($originalData['registration_date']);
    expect($retrieved->father_name)->toBe($originalData['father_name']);
    expect($retrieved->village_id)->toBe($originalData['village_id']);
    expect($retrieved->ethnic_id)->toBe($originalData['ethnic_id']);
    expect($retrieved->religion_id)->toBe($originalData['religion_id']);
    expect($retrieved->education_id)->toBe($originalData['education_id']);
    expect($retrieved->position_id)->toBe($originalData['position_id']);
    expect($retrieved->previous_occupation)->toBe($originalData['previous_occupation']);
    expect($retrieved->height_feet)->toBe($originalData['height_feet']);
    expect($retrieved->height_inches)->toBe($originalData['height_inches']);
    expect($retrieved->tawai_number)->toBe($originalData['tawai_number']);
    expect($retrieved->birthmark)->toBe($originalData['birthmark']);
    
    // Verify relationships are intact
    expect($retrieved->village)->not->toBeNull();
    expect($retrieved->village->id)->toBe($village->id);
    expect($retrieved->ethnic)->not->toBeNull();
    expect($retrieved->ethnic->id)->toBe($ethnic->id);
    expect($retrieved->religion)->not->toBeNull();
    expect($retrieved->religion->id)->toBe($religion->id);
    expect($retrieved->education)->not->toBeNull();
    expect($retrieved->education->id)->toBe($education->id);
    expect($retrieved->position)->not->toBeNull();
    expect($retrieved->position->id)->toBe($position->id);
})->repeat(100);

test('property: registration data persistence round-trip - minimal required fields', function () {
    // Create minimal reference data (only village is required)
    $district = District::create(['name' => 'District ' . uniqid()]);
    $township = Township::create(['name' => 'Township ' . uniqid(), 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Village ' . uniqid(), 'township_id' => $township->id]);
    
    // Generate minimal registration data (only required fields)
    $originalData = [
        'name' => 'Person ' . uniqid(),
        'village_id' => $village->id,
    ];
    
    // Save to database
    $registration = Registration::create($originalData);
    
    // Retrieve from database
    $retrieved = Registration::find($registration->id);
    
    // Property verification: Required fields should match, optional fields should be null
    expect($retrieved)->not->toBeNull('Registration should be retrievable from database');
    expect($retrieved->name)->toBe($originalData['name']);
    expect($retrieved->village_id)->toBe($originalData['village_id']);
    
    // Optional fields should be null
    expect($retrieved->age)->toBeNull();
    expect($retrieved->registration_date)->toBeNull();
    expect($retrieved->father_name)->toBeNull();
    expect($retrieved->ethnic_id)->toBeNull();
    expect($retrieved->religion_id)->toBeNull();
    expect($retrieved->education_id)->toBeNull();
    expect($retrieved->position_id)->toBeNull();
    expect($retrieved->previous_occupation)->toBeNull();
    expect($retrieved->height_feet)->toBeNull();
    expect($retrieved->height_inches)->toBeNull();
    expect($retrieved->tawai_number)->toBeNull();
    expect($retrieved->birthmark)->toBeNull();
    
    // Village relationship should be intact
    expect($retrieved->village)->not->toBeNull();
    expect($retrieved->village->id)->toBe($village->id);
})->repeat(100);

test('property: registration data persistence round-trip - partial optional fields', function () {
    // Create reference data
    $district = District::create(['name' => 'District ' . uniqid()]);
    $township = Township::create(['name' => 'Township ' . uniqid(), 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Village ' . uniqid(), 'township_id' => $township->id]);
    
    // Randomly decide which optional fields to include
    $optionalFields = [
        'age' => rand(0, 1) ? rand(0, 150) : null,
        'registration_date' => rand(0, 1) ? now()->subDays(rand(0, 365))->format('Y-m-d') : null,
        'father_name' => rand(0, 1) ? 'Father ' . uniqid() : null,
        'ethnic_id' => null,
        'religion_id' => null,
        'education_id' => null,
        'position_id' => null,
        'previous_occupation' => rand(0, 1) ? 'Occupation ' . uniqid() : null,
        'height_feet' => rand(0, 1) ? rand(4, 7) : null,
        'height_inches' => rand(0, 1) ? rand(0, 11) : null,
        'tawai_number' => rand(0, 1) ? 'TW' . rand(1000, 9999) : null,
        'birthmark' => rand(0, 1) ? 'Birthmark ' . uniqid() : null,
    ];
    
    // Randomly create some reference data
    if (rand(0, 1)) {
        $ethnic = Ethnic::create(['name' => 'Ethnic ' . uniqid()]);
        $optionalFields['ethnic_id'] = $ethnic->id;
    }
    if (rand(0, 1)) {
        $religion = Religion::create(['name' => 'Religion ' . uniqid()]);
        $optionalFields['religion_id'] = $religion->id;
    }
    if (rand(0, 1)) {
        $education = Education::create(['name' => 'Education ' . uniqid()]);
        $optionalFields['education_id'] = $education->id;
    }
    if (rand(0, 1)) {
        $position = Position::create(['name' => 'Position ' . uniqid()]);
        $optionalFields['position_id'] = $position->id;
    }
    
    $originalData = array_merge([
        'name' => 'Person ' . uniqid(),
        'village_id' => $village->id,
    ], $optionalFields);
    
    // Save to database
    $registration = Registration::create($originalData);
    
    // Retrieve from database
    $retrieved = Registration::find($registration->id);
    
    // Property verification: All fields should match
    expect($retrieved)->not->toBeNull('Registration should be retrievable from database');
    expect($retrieved->name)->toBe($originalData['name']);
    expect($retrieved->village_id)->toBe($originalData['village_id']);
    
    // Check each optional field
    if ($originalData['age'] !== null) {
        expect($retrieved->age)->toBe($originalData['age']);
    } else {
        expect($retrieved->age)->toBeNull();
    }
    
    if ($originalData['registration_date'] !== null) {
        expect($retrieved->registration_date->format('Y-m-d'))->toBe($originalData['registration_date']);
    } else {
        expect($retrieved->registration_date)->toBeNull();
    }
    
    if ($originalData['father_name'] !== null) {
        expect($retrieved->father_name)->toBe($originalData['father_name']);
    } else {
        expect($retrieved->father_name)->toBeNull();
    }
    
    if ($originalData['ethnic_id'] !== null) {
        expect($retrieved->ethnic_id)->toBe($originalData['ethnic_id']);
        expect($retrieved->ethnic)->not->toBeNull();
    } else {
        expect($retrieved->ethnic_id)->toBeNull();
    }
    
    if ($originalData['religion_id'] !== null) {
        expect($retrieved->religion_id)->toBe($originalData['religion_id']);
        expect($retrieved->religion)->not->toBeNull();
    } else {
        expect($retrieved->religion_id)->toBeNull();
    }
    
    if ($originalData['education_id'] !== null) {
        expect($retrieved->education_id)->toBe($originalData['education_id']);
        expect($retrieved->education)->not->toBeNull();
    } else {
        expect($retrieved->education_id)->toBeNull();
    }
    
    if ($originalData['position_id'] !== null) {
        expect($retrieved->position_id)->toBe($originalData['position_id']);
        expect($retrieved->position)->not->toBeNull();
    } else {
        expect($retrieved->position_id)->toBeNull();
    }
    
    if ($originalData['previous_occupation'] !== null) {
        expect($retrieved->previous_occupation)->toBe($originalData['previous_occupation']);
    } else {
        expect($retrieved->previous_occupation)->toBeNull();
    }
    
    if ($originalData['height_feet'] !== null) {
        expect($retrieved->height_feet)->toBe($originalData['height_feet']);
    } else {
        expect($retrieved->height_feet)->toBeNull();
    }
    
    if ($originalData['height_inches'] !== null) {
        expect($retrieved->height_inches)->toBe($originalData['height_inches']);
    } else {
        expect($retrieved->height_inches)->toBeNull();
    }
    
    if ($originalData['tawai_number'] !== null) {
        expect($retrieved->tawai_number)->toBe($originalData['tawai_number']);
    } else {
        expect($retrieved->tawai_number)->toBeNull();
    }
    
    if ($originalData['birthmark'] !== null) {
        expect($retrieved->birthmark)->toBe($originalData['birthmark']);
    } else {
        expect($retrieved->birthmark)->toBeNull();
    }
})->repeat(100);

test('property: registration data persistence round-trip - update existing record', function () {
    // Create initial registration
    $district = District::create(['name' => 'District ' . uniqid()]);
    $township = Township::create(['name' => 'Township ' . uniqid(), 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Village ' . uniqid(), 'township_id' => $township->id]);
    
    $initialData = [
        'name' => 'Person ' . uniqid(),
        'age' => rand(0, 150),
        'village_id' => $village->id,
    ];
    
    $registration = Registration::create($initialData);
    
    // Update with new data
    $updatedData = [
        'name' => 'Updated Person ' . uniqid(),
        'age' => rand(0, 150),
        'father_name' => 'Father ' . uniqid(),
        'tawai_number' => 'TW' . rand(1000, 9999),
    ];
    
    $registration->update($updatedData);
    
    // Retrieve from database
    $retrieved = Registration::find($registration->id);
    
    // Property verification: Updated fields should match
    expect($retrieved)->not->toBeNull('Registration should be retrievable from database');
    expect($retrieved->name)->toBe($updatedData['name']);
    expect($retrieved->age)->toBe($updatedData['age']);
    expect($retrieved->father_name)->toBe($updatedData['father_name']);
    expect($retrieved->tawai_number)->toBe($updatedData['tawai_number']);
    expect($retrieved->village_id)->toBe($village->id); // Should remain unchanged
})->repeat(100);
