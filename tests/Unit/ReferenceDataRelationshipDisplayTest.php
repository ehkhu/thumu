<?php

use App\Models\District;
use App\Models\Township;
use App\Models\Village;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

/**
 * Feature: registration-system-refactor, Property 17: Reference data relationship display
 * Validates: Requirements 9.4
 * 
 * Property: For any reference data record with relationships (e.g., Township with District),
 * the table display should show the related entity name.
 */
test('property: reference data relationship display - township shows district name', function () {
    // Generate random district
    $districtName = 'District ' . fake()->unique()->city();
    $district = District::create(['name' => $districtName]);
    
    // Generate random township with district relationship
    $townshipName = 'Township ' . fake()->unique()->city();
    $township = Township::create([
        'name' => $townshipName,
        'district_id' => $district->id,
    ]);
    
    // Load township with district relationship
    $townshipWithDistrict = Township::with('district')->find($township->id);
    
    // Verify that the district relationship is loaded and name is accessible
    expect($townshipWithDistrict->district)->not->toBeNull()
        ->and($townshipWithDistrict->district->name)->toBe($districtName)
        ->and($townshipWithDistrict->district->name)->toBeString()
        ->and($townshipWithDistrict->district->name)->not->toBeEmpty();
    
    // Verify that accessing the relationship name works as expected for table display
    // This simulates what Filament's TextColumn::make('district.name') would access
    $displayedDistrictName = $townshipWithDistrict->district->name;
    expect($displayedDistrictName)->toBe($districtName);
})->repeat(100);

/**
 * Feature: registration-system-refactor, Property 17: Reference data relationship display
 * Validates: Requirements 9.4
 * 
 * Property: For any reference data record with relationships (e.g., Village with Township),
 * the table display should show the related entity name.
 */
test('property: reference data relationship display - village shows township name', function () {
    // Generate random district and township
    $district = District::create(['name' => 'District ' . fake()->unique()->city()]);
    $townshipName = 'Township ' . fake()->unique()->city();
    $township = Township::create([
        'name' => $townshipName,
        'district_id' => $district->id,
    ]);
    
    // Generate random village with township relationship
    $villageName = 'Village ' . fake()->unique()->city();
    $village = Village::create([
        'name' => $villageName,
        'township_id' => $township->id,
    ]);
    
    // Load village with township relationship
    $villageWithTownship = Village::with('township')->find($village->id);
    
    // Verify that the township relationship is loaded and name is accessible
    expect($villageWithTownship->township)->not->toBeNull()
        ->and($villageWithTownship->township->name)->toBe($townshipName)
        ->and($villageWithTownship->township->name)->toBeString()
        ->and($villageWithTownship->township->name)->not->toBeEmpty();
    
    // Verify that accessing the relationship name works as expected for table display
    // This simulates what Filament's TextColumn::make('township.name') would access
    $displayedTownshipName = $villageWithTownship->township->name;
    expect($displayedTownshipName)->toBe($townshipName);
})->repeat(100);

/**
 * Feature: registration-system-refactor, Property 17: Reference data relationship display
 * Validates: Requirements 9.4
 * 
 * Property: For any reference data record with nested relationships (e.g., Village with Township and District),
 * the table display should show the nested related entity names.
 */
test('property: reference data relationship display - village shows nested district name', function () {
    // Generate random district
    $districtName = 'District ' . fake()->unique()->city();
    $district = District::create(['name' => $districtName]);
    
    // Generate random township
    $township = Township::create([
        'name' => 'Township ' . fake()->unique()->city(),
        'district_id' => $district->id,
    ]);
    
    // Generate random village
    $village = Village::create([
        'name' => 'Village ' . fake()->unique()->city(),
        'township_id' => $township->id,
    ]);
    
    // Load village with nested relationships (township and district)
    $villageWithRelations = Village::with('township.district')->find($village->id);
    
    // Verify that the nested district relationship is accessible
    expect($villageWithRelations->township)->not->toBeNull()
        ->and($villageWithRelations->township->district)->not->toBeNull()
        ->and($villageWithRelations->township->district->name)->toBe($districtName)
        ->and($villageWithRelations->township->district->name)->toBeString()
        ->and($villageWithRelations->township->district->name)->not->toBeEmpty();
    
    // Verify that accessing the nested relationship name works as expected for table display
    // This simulates what Filament's TextColumn::make('township.district.name') would access
    $displayedDistrictName = $villageWithRelations->township->district->name;
    expect($displayedDistrictName)->toBe($districtName);
})->repeat(100);

/**
 * Feature: registration-system-refactor, Property 17: Reference data relationship display
 * Validates: Requirements 9.4
 * 
 * Property: For any set of reference data records with relationships,
 * all relationship names should be accessible and display correctly.
 */
test('property: reference data relationship display - multiple records show correct relationship names', function () {
    // Generate multiple districts
    $districtCount = fake()->numberBetween(2, 5);
    $districts = [];
    for ($i = 0; $i < $districtCount; $i++) {
        $districts[] = District::create(['name' => 'District ' . fake()->unique()->city()]);
    }
    
    // Generate multiple townships for each district
    $townships = [];
    foreach ($districts as $district) {
        $townshipCount = fake()->numberBetween(1, 3);
        for ($i = 0; $i < $townshipCount; $i++) {
            $townships[] = Township::create([
                'name' => 'Township ' . fake()->unique()->city(),
                'district_id' => $district->id,
            ]);
        }
    }
    
    // Generate multiple villages for each township
    $villages = [];
    foreach ($townships as $township) {
        $villageCount = fake()->numberBetween(1, 3);
        for ($i = 0; $i < $villageCount; $i++) {
            $villages[] = Village::create([
                'name' => 'Village ' . fake()->unique()->city(),
                'township_id' => $township->id,
            ]);
        }
    }
    
    // Load all townships with district relationships
    $townshipsWithDistricts = Township::with('district')->get();
    
    // Verify that all townships have accessible district names
    foreach ($townshipsWithDistricts as $township) {
        expect($township->district)->not->toBeNull()
            ->and($township->district->name)->toBeString()
            ->and($township->district->name)->not->toBeEmpty()
            ->and($township->district->name)->toStartWith('District ');
    }
    
    // Load all villages with township relationships
    $villagesWithTownships = Village::with('township')->get();
    
    // Verify that all villages have accessible township names
    foreach ($villagesWithTownships as $village) {
        expect($village->township)->not->toBeNull()
            ->and($village->township->name)->toBeString()
            ->and($village->township->name)->not->toBeEmpty()
            ->and($village->township->name)->toStartWith('Township ');
    }
    
    // Load all villages with nested relationships
    $villagesWithNestedRelations = Village::with('township.district')->get();
    
    // Verify that all villages have accessible nested district names
    foreach ($villagesWithNestedRelations as $village) {
        expect($village->township)->not->toBeNull()
            ->and($village->township->district)->not->toBeNull()
            ->and($village->township->district->name)->toBeString()
            ->and($village->township->district->name)->not->toBeEmpty()
            ->and($village->township->district->name)->toStartWith('District ');
    }
})->repeat(100);
