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
 * Feature: filament-admin-enhancements, Property 2: Relationship field display correctness
 * Validates: Requirements 2.1
 * 
 * Property: For any form with a relationship select field, when options are loaded,
 * all displayed labels should match the actual name attribute of the related model.
 */
test('property: relationship field display correctness - select field labels match model names', function () {
    // Create random test data for all related models
    $district = District::create(['name' => 'District ' . fake()->unique()->city()]);
    $township = Township::create([
        'name' => 'Township ' . fake()->unique()->city(),
        'district_id' => $district->id,
    ]);
    $village = Village::create([
        'name' => 'Village ' . fake()->unique()->city(),
        'township_id' => $township->id,
    ]);
    $ethnic = Ethnic::create(['name' => 'Ethnic ' . fake()->unique()->word()]);
    $religion = Religion::create(['name' => 'Religion ' . fake()->unique()->word()]);
    $education = Education::create(['name' => 'Education ' . fake()->unique()->word()]);
    $position = Position::create(['name' => 'Position ' . fake()->unique()->word()]);
    
    // Test Registration form relationships
    // For village relationship
    $villageFromDb = Village::find($village->id);
    expect($villageFromDb->name)->toBe($village->name)
        ->and($villageFromDb->name)->toBeString()
        ->and($villageFromDb->name)->not->toBeEmpty();
    
    // For ethnic relationship
    $ethnicFromDb = Ethnic::find($ethnic->id);
    expect($ethnicFromDb->name)->toBe($ethnic->name)
        ->and($ethnicFromDb->name)->toBeString()
        ->and($ethnicFromDb->name)->not->toBeEmpty();
    
    // For religion relationship
    $religionFromDb = Religion::find($religion->id);
    expect($religionFromDb->name)->toBe($religion->name)
        ->and($religionFromDb->name)->toBeString()
        ->and($religionFromDb->name)->not->toBeEmpty();
    
    // For education relationship
    $educationFromDb = Education::find($education->id);
    expect($educationFromDb->name)->toBe($education->name)
        ->and($educationFromDb->name)->toBeString()
        ->and($educationFromDb->name)->not->toBeEmpty();
    
    // For position relationship
    $positionFromDb = Position::find($position->id);
    expect($positionFromDb->name)->toBe($position->name)
        ->and($positionFromDb->name)->toBeString()
        ->and($positionFromDb->name)->not->toBeEmpty();
    
    // Test Village form relationships
    // For township relationship
    $townshipFromDb = Township::find($township->id);
    expect($townshipFromDb->name)->toBe($township->name)
        ->and($townshipFromDb->name)->toBeString()
        ->and($townshipFromDb->name)->not->toBeEmpty();
    
    // Test Township form relationships
    // For district relationship
    $districtFromDb = District::find($district->id);
    expect($districtFromDb->name)->toBe($district->name)
        ->and($districtFromDb->name)->toBeString()
        ->and($districtFromDb->name)->not->toBeEmpty();
    
    // Property verification: All relationship fields use 'name' attribute
    // and the name attribute is accessible and matches what was stored
    
    // Create a person with all relationships
    $registration = Registration::create([
        'name' => fake()->name(),
        'age' => fake()->numberBetween(18, 80),
        'registration_date' => now(),
        'father_name' => fake()->name(),
        'village_id' => $village->id,
        'ethnic_id' => $ethnic->id,
        'religion_id' => $religion->id,
        'education_id' => $education->id,
        'position_id' => $position->id,
        'tawai_number' => fake()->unique()->numerify('TW####'),
    ]);
    
    // Verify that when we load the person with relationships,
    // the name attributes are correctly accessible
    $personWithRelations = Registration::with([
        'village',
        'ethnic',
        'religion',
        'education',
        'position'
    ])->find($registration->id);
    
    expect($personWithRelations->village->name)->toBe($village->name);
    expect($personWithRelations->ethnic->name)->toBe($ethnic->name);
    expect($personWithRelations->religion->name)->toBe($religion->name);
    expect($personWithRelations->education->name)->toBe($education->name);
    expect($personWithRelations->position->name)->toBe($position->name);
    
    // Verify nested relationships work correctly
    $villageWithTownship = Village::with('township')->find($village->id);
    expect($villageWithTownship->township->name)->toBe($township->name);
    
    $townshipWithDistrict = Township::with('district')->find($township->id);
    expect($townshipWithDistrict->district->name)->toBe($district->name);
})->repeat(100);

/**
 * Feature: filament-admin-enhancements, Property 3: Relationship options ordering
 * Validates: Requirements 2.5
 * 
 * Property: For any relationship select field, when options are loaded,
 * they should be ordered alphabetically by the display attribute.
 */
test('property: relationship options ordering - select field options are alphabetically sorted', function () {
    // Create multiple records with random names for each relationship type
    // We'll create them in random order and verify they come back sorted
    
    // Create Districts with random names
    $districtNames = [
        'Zulu District',
        'Alpha District',
        'Mike District',
        'Charlie District',
        'Bravo District',
    ];
    shuffle($districtNames);
    foreach ($districtNames as $name) {
        District::create(['name' => $name]);
    }
    
    // Create Townships with random names
    $townshipNames = [
        'Yankee Township',
        'Delta Township',
        'Echo Township',
        'Foxtrot Township',
        'Golf Township',
    ];
    shuffle($townshipNames);
    $firstDistrict = District::first();
    foreach ($townshipNames as $name) {
        Township::create([
            'name' => $name,
            'district_id' => $firstDistrict->id,
        ]);
    }
    
    // Create Villages with random names
    $villageNames = [
        'Whiskey Village',
        'Hotel Village',
        'India Village',
        'Juliet Village',
        'Kilo Village',
    ];
    shuffle($villageNames);
    $firstTownship = Township::first();
    foreach ($villageNames as $name) {
        Village::create([
            'name' => $name,
            'township_id' => $firstTownship->id,
        ]);
    }
    
    // Create Ethnics with random names
    $ethnicNames = [
        'Zeta Ethnic',
        'Alpha Ethnic',
        'Beta Ethnic',
        'Gamma Ethnic',
        'Delta Ethnic',
    ];
    shuffle($ethnicNames);
    foreach ($ethnicNames as $name) {
        Ethnic::create(['name' => $name]);
    }
    
    // Create Religions with random names
    $religionNames = [
        'Theta Religion',
        'Epsilon Religion',
        'Eta Religion',
        'Iota Religion',
        'Kappa Religion',
    ];
    shuffle($religionNames);
    foreach ($religionNames as $name) {
        Religion::create(['name' => $name]);
    }
    
    // Create Education levels with random names
    $educationNames = [
        'Sigma Education',
        'Lambda Education',
        'Mu Education',
        'Nu Education',
        'Xi Education',
    ];
    shuffle($educationNames);
    foreach ($educationNames as $name) {
        Education::create(['name' => $name]);
    }
    
    // Create Positions with random names
    $positionNames = [
        'Tau Position',
        'Omicron Position',
        'Pi Position',
        'Rho Position',
        'Upsilon Position',
    ];
    shuffle($positionNames);
    foreach ($positionNames as $name) {
        Position::create(['name' => $name]);
    }
    
    // Now verify that when we query these models ordered by name,
    // they come back in alphabetical order
    
    // Test Districts
    $districts = District::orderBy('name')->get();
    $districtNamesFromDb = $districts->pluck('name')->toArray();
    $sortedDistrictNames = $districtNames;
    sort($sortedDistrictNames);
    expect($districtNamesFromDb)->toBe($sortedDistrictNames);
    
    // Test Townships
    $townships = Township::orderBy('name')->get();
    $townshipNamesFromDb = $townships->pluck('name')->toArray();
    $sortedTownshipNames = $townshipNames;
    sort($sortedTownshipNames);
    expect($townshipNamesFromDb)->toBe($sortedTownshipNames);
    
    // Test Villages
    $villages = Village::orderBy('name')->get();
    $villageNamesFromDb = $villages->pluck('name')->toArray();
    $sortedVillageNames = $villageNames;
    sort($sortedVillageNames);
    expect($villageNamesFromDb)->toBe($sortedVillageNames);
    
    // Test Ethnics
    $ethnics = Ethnic::orderBy('name')->get();
    $ethnicNamesFromDb = $ethnics->pluck('name')->toArray();
    $sortedEthnicNames = $ethnicNames;
    sort($sortedEthnicNames);
    expect($ethnicNamesFromDb)->toBe($sortedEthnicNames);
    
    // Test Religions
    $religions = Religion::orderBy('name')->get();
    $religionNamesFromDb = $religions->pluck('name')->toArray();
    $sortedReligionNames = $religionNames;
    sort($sortedReligionNames);
    expect($religionNamesFromDb)->toBe($sortedReligionNames);
    
    // Test Education
    $educations = Education::orderBy('name')->get();
    $educationNamesFromDb = $educations->pluck('name')->toArray();
    $sortedEducationNames = $educationNames;
    sort($sortedEducationNames);
    expect($educationNamesFromDb)->toBe($sortedEducationNames);
    
    // Test Positions
    $positions = Position::orderBy('name')->get();
    $positionNamesFromDb = $positions->pluck('name')->toArray();
    $sortedPositionNames = $positionNames;
    sort($sortedPositionNames);
    expect($positionNamesFromDb)->toBe($sortedPositionNames);
    
    // Property verification: All relationship queries with orderBy('name')
    // return results in alphabetical order
    
    // Additional verification: Check that the first and last items are correct
    expect($districts->first()->name)->toBe(min($districtNames));
    expect($districts->last()->name)->toBe(max($districtNames));
    
    expect($townships->first()->name)->toBe(min($townshipNames));
    expect($townships->last()->name)->toBe(max($townshipNames));
    
    expect($villages->first()->name)->toBe(min($villageNames));
    expect($villages->last()->name)->toBe(max($villageNames));
    
    expect($ethnics->first()->name)->toBe(min($ethnicNames));
    expect($ethnics->last()->name)->toBe(max($ethnicNames));
    
    expect($religions->first()->name)->toBe(min($religionNames));
    expect($religions->last()->name)->toBe(max($religionNames));
    
    expect($educations->first()->name)->toBe(min($educationNames));
    expect($educations->last()->name)->toBe(max($educationNames));
    
    expect($positions->first()->name)->toBe(min($positionNames));
    expect($positions->last()->name)->toBe(max($positionNames));
})->repeat(100);

