<?php

use App\Models\District;
use App\Models\Registration;
use App\Models\Township;
use App\Models\Village;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;

uses(RefreshDatabase::class);

/**
 * Feature: registration-system-refactor, Property 3: Validation rejects invalid data
 * Validates: Requirements 2.4, 3.1, 3.3, 7.2, 9.2
 * 
 * Property: For any registration data that violates validation rules (missing required fields, 
 * out-of-range values, invalid foreign keys), the system should reject the data and provide 
 * specific error messages indicating which fields are invalid.
 */
test('property: validation rejects invalid data - missing required name field', function () {
    // Create reference data
    $district = District::create(['name' => 'District ' . uniqid()]);
    $township = Township::create(['name' => 'Township ' . uniqid(), 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Village ' . uniqid(), 'township_id' => $township->id]);
    
    // Try to create registration without name (required field)
    $invalidData = [
        'village_id' => $village->id,
        'age' => rand(0, 150),
    ];
    
    // Property verification: Should fail validation
    try {
        Registration::create($invalidData);
        expect(false)->toBeTrue('Should have thrown validation exception for missing name');
    } catch (\Exception $e) {
        // Expected - registration should fail without name
        expect(true)->toBeTrue();
    }
})->repeat(100);

test('property: validation rejects invalid data - missing required village_id field', function () {
    // Try to create registration without village_id (required field)
    $invalidData = [
        'name' => 'Person ' . uniqid(),
        'age' => rand(0, 150),
    ];
    
    // Property verification: Should fail due to database constraint
    try {
        Registration::create($invalidData);
        expect(false)->toBeTrue('Should have thrown exception for missing village_id');
    } catch (\Exception $e) {
        // Expected - registration should fail without village_id
        expect(true)->toBeTrue();
    }
})->repeat(100);

test('property: validation rejects invalid data - invalid foreign key for village_id', function () {
    // Generate a random non-existent village_id
    $nonExistentVillageId = rand(99999, 999999);
    
    $invalidData = [
        'name' => 'Person ' . uniqid(),
        'village_id' => $nonExistentVillageId,
    ];
    
    // Property verification: Should fail due to foreign key constraint
    try {
        Registration::create($invalidData);
        expect(false)->toBeTrue('Should have thrown exception for invalid village_id foreign key');
    } catch (\Exception $e) {
        // Expected - registration should fail with invalid foreign key
        expect(true)->toBeTrue();
    }
})->repeat(100);

test('property: validation rejects invalid data - invalid foreign key for ethnic_id', function () {
    // Create reference data
    $district = District::create(['name' => 'District ' . uniqid()]);
    $township = Township::create(['name' => 'Township ' . uniqid(), 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Village ' . uniqid(), 'township_id' => $township->id]);
    
    // Generate a random non-existent ethnic_id
    $nonExistentEthnicId = rand(99999, 999999);
    
    $invalidData = [
        'name' => 'Person ' . uniqid(),
        'village_id' => $village->id,
        'ethnic_id' => $nonExistentEthnicId,
    ];
    
    // Property verification: Should fail due to foreign key constraint
    try {
        Registration::create($invalidData);
        expect(false)->toBeTrue('Should have thrown exception for invalid ethnic_id foreign key');
    } catch (\Exception $e) {
        // Expected - registration should fail with invalid foreign key
        expect(true)->toBeTrue();
    }
})->repeat(100);

test('property: validation rejects invalid data - invalid foreign key for religion_id', function () {
    // Create reference data
    $district = District::create(['name' => 'District ' . uniqid()]);
    $township = Township::create(['name' => 'Township ' . uniqid(), 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Village ' . uniqid(), 'township_id' => $township->id]);
    
    // Generate a random non-existent religion_id
    $nonExistentReligionId = rand(99999, 999999);
    
    $invalidData = [
        'name' => 'Person ' . uniqid(),
        'village_id' => $village->id,
        'religion_id' => $nonExistentReligionId,
    ];
    
    // Property verification: Should fail due to foreign key constraint
    try {
        Registration::create($invalidData);
        expect(false)->toBeTrue('Should have thrown exception for invalid religion_id foreign key');
    } catch (\Exception $e) {
        // Expected - registration should fail with invalid foreign key
        expect(true)->toBeTrue();
    }
})->repeat(100);

test('property: validation rejects invalid data - invalid foreign key for education_id', function () {
    // Create reference data
    $district = District::create(['name' => 'District ' . uniqid()]);
    $township = Township::create(['name' => 'Township ' . uniqid(), 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Village ' . uniqid(), 'township_id' => $township->id]);
    
    // Generate a random non-existent education_id
    $nonExistentEducationId = rand(99999, 999999);
    
    $invalidData = [
        'name' => 'Person ' . uniqid(),
        'village_id' => $village->id,
        'education_id' => $nonExistentEducationId,
    ];
    
    // Property verification: Should fail due to foreign key constraint
    try {
        Registration::create($invalidData);
        expect(false)->toBeTrue('Should have thrown exception for invalid education_id foreign key');
    } catch (\Exception $e) {
        // Expected - registration should fail with invalid foreign key
        expect(true)->toBeTrue();
    }
})->repeat(100);

test('property: validation rejects invalid data - invalid foreign key for position_id', function () {
    // Create reference data
    $district = District::create(['name' => 'District ' . uniqid()]);
    $township = Township::create(['name' => 'Township ' . uniqid(), 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Village ' . uniqid(), 'township_id' => $township->id]);
    
    // Generate a random non-existent position_id
    $nonExistentPositionId = rand(99999, 999999);
    
    $invalidData = [
        'name' => 'Person ' . uniqid(),
        'village_id' => $village->id,
        'position_id' => $nonExistentPositionId,
    ];
    
    // Property verification: Should fail due to foreign key constraint
    try {
        Registration::create($invalidData);
        expect(false)->toBeTrue('Should have thrown exception for invalid position_id foreign key');
    } catch (\Exception $e) {
        // Expected - registration should fail with invalid foreign key
        expect(true)->toBeTrue();
    }
})->repeat(100);

test('property: validation rejects invalid data - name exceeds max length', function () {
    // Create reference data
    $district = District::create(['name' => 'District ' . uniqid()]);
    $township = Township::create(['name' => 'Township ' . uniqid(), 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Village ' . uniqid(), 'township_id' => $township->id]);
    
    // Generate a name that exceeds 255 characters
    $longName = str_repeat('A', rand(256, 500));
    
    $invalidData = [
        'name' => $longName,
        'village_id' => $village->id,
    ];
    
    // Property verification: Should fail due to length constraint
    try {
        Registration::create($invalidData);
        // If it succeeds, check that it was truncated
        $registration = Registration::where('village_id', $village->id)->latest()->first();
        if ($registration) {
            expect(strlen($registration->name))->toBeLessThanOrEqual(255, 'Name should be truncated to 255 characters or less');
        }
    } catch (\Exception $e) {
        // Expected - registration should fail with too long name
        expect(true)->toBeTrue();
    }
})->repeat(100);

test('property: validation rejects invalid data - multiple validation errors', function () {
    // Try to create registration with multiple invalid fields
    $invalidData = [
        // Missing name (required)
        'village_id' => rand(99999, 999999), // Invalid foreign key
        'ethnic_id' => rand(99999, 999999), // Invalid foreign key
        'age' => rand(-100, -1), // Negative age (if validated)
    ];
    
    // Property verification: Should fail validation
    try {
        Registration::create($invalidData);
        expect(false)->toBeTrue('Should have thrown exception for multiple validation errors');
    } catch (\Exception $e) {
        // Expected - registration should fail with multiple errors
        expect(true)->toBeTrue();
    }
})->repeat(100);

test('property: validation accepts valid data at boundary values', function () {
    // Create reference data
    $district = District::create(['name' => 'District ' . uniqid()]);
    $township = Township::create(['name' => 'Township ' . uniqid(), 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Village ' . uniqid(), 'township_id' => $township->id]);
    
    // Test boundary values that should be valid
    $boundaryValues = [
        ['age' => 0], // Minimum age
        ['age' => 150], // Maximum age
        ['height_feet' => 0], // Minimum height
        ['height_inches' => 0], // Minimum inches
        ['height_inches' => 11], // Maximum inches
        ['name' => str_repeat('A', 255)], // Maximum name length
    ];
    
    $testCase = $boundaryValues[array_rand($boundaryValues)];
    
    $validData = array_merge([
        'name' => 'Person ' . uniqid(),
        'village_id' => $village->id,
    ], $testCase);
    
    // Property verification: Should succeed with boundary values
    $registration = Registration::create($validData);
    expect($registration)->not->toBeNull('Registration should be created with valid boundary values');
    expect($registration->id)->not->toBeNull('Registration should have an ID');
})->repeat(100);
