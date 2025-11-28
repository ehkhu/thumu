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
 * Feature: registration-system-refactor, Property 16: Foreign key cascade and null behaviors
 * Validates: Requirements 8.2, 9.3
 * 
 * Property: For any registration with a village, deleting the village should cascade delete the registration.
 * For any registration with an ethnic/religion/education/position, deleting the reference data should set the foreign key to null.
 */
test('property: foreign key cascade delete - deleting village cascades to registrations', function () {
    // Create test data structure
    $district = District::create(['name' => 'Test District ' . uniqid()]);
    $township = Township::create(['name' => 'Test Township ' . uniqid(), 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Test Village ' . uniqid(), 'township_id' => $township->id]);
    
    // Create random number of registrations in this village
    $registrationCount = rand(3, 10);
    $registrationIds = [];
    
    for ($i = 0; $i < $registrationCount; $i++) {
        $registration = Registration::create([
            'name' => 'Person ' . uniqid(),
            'age' => rand(18, 80),
            'father_name' => 'Father ' . uniqid(),
            'village_id' => $village->id,
            'tawai_number' => 'TW' . rand(1000, 9999),
        ]);
        $registrationIds[] = $registration->id;
    }
    
    // Verify registrations exist before deletion
    expect(Registration::whereIn('id', $registrationIds)->count())
        ->toBe($registrationCount, "All {$registrationCount} registrations should exist before village deletion");
    
    // Delete the village
    $village->delete();
    
    // Property verification: All registrations should be cascade deleted
    $remainingRegistrations = Registration::whereIn('id', $registrationIds)->count();
    expect($remainingRegistrations)
        ->toBe(0, "All registrations should be cascade deleted when village is deleted");
    
    // Verify the village is actually deleted
    expect(Village::find($village->id))
        ->toBeNull("Village should be deleted");
})->repeat(100);

test('property: foreign key null on delete - deleting ethnic sets foreign key to null', function () {
    // Create test data
    $district = District::create(['name' => 'Test District ' . uniqid()]);
    $township = Township::create(['name' => 'Test Township ' . uniqid(), 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Test Village ' . uniqid(), 'township_id' => $township->id]);
    $ethnic = Ethnic::create(['name' => 'Test Ethnic ' . uniqid()]);
    
    // Create random number of registrations with this ethnic
    $registrationCount = rand(3, 10);
    $registrationIds = [];
    
    for ($i = 0; $i < $registrationCount; $i++) {
        $registration = Registration::create([
            'name' => 'Person ' . uniqid(),
            'age' => rand(18, 80),
            'father_name' => 'Father ' . uniqid(),
            'village_id' => $village->id,
            'ethnic_id' => $ethnic->id,
            'tawai_number' => 'TW' . rand(1000, 9999),
        ]);
        $registrationIds[] = $registration->id;
    }
    
    // Verify registrations have ethnic_id set before deletion
    $registrationsWithEthnic = Registration::whereIn('id', $registrationIds)
        ->whereNotNull('ethnic_id')
        ->count();
    expect($registrationsWithEthnic)
        ->toBe($registrationCount, "All registrations should have ethnic_id set before deletion");
    
    // Delete the ethnic
    $ethnic->delete();
    
    // Property verification: All registrations should still exist but with ethnic_id set to null
    $remainingRegistrations = Registration::whereIn('id', $registrationIds)->get();
    expect($remainingRegistrations->count())
        ->toBe($registrationCount, "All registrations should still exist after ethnic deletion");
    
    foreach ($remainingRegistrations as $registration) {
        expect($registration->ethnic_id)
            ->toBeNull("Registration ID {$registration->id} should have ethnic_id set to null after ethnic deletion");
    }
    
    // Verify the ethnic is actually deleted
    expect(Ethnic::find($ethnic->id))
        ->toBeNull("Ethnic should be deleted");
})->repeat(100);

test('property: foreign key null on delete - deleting religion sets foreign key to null', function () {
    // Create test data
    $district = District::create(['name' => 'Test District ' . uniqid()]);
    $township = Township::create(['name' => 'Test Township ' . uniqid(), 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Test Village ' . uniqid(), 'township_id' => $township->id]);
    $religion = Religion::create(['name' => 'Test Religion ' . uniqid()]);
    
    // Create random number of registrations with this religion
    $registrationCount = rand(3, 10);
    $registrationIds = [];
    
    for ($i = 0; $i < $registrationCount; $i++) {
        $registration = Registration::create([
            'name' => 'Person ' . uniqid(),
            'age' => rand(18, 80),
            'father_name' => 'Father ' . uniqid(),
            'village_id' => $village->id,
            'religion_id' => $religion->id,
            'tawai_number' => 'TW' . rand(1000, 9999),
        ]);
        $registrationIds[] = $registration->id;
    }
    
    // Verify registrations have religion_id set before deletion
    $registrationsWithReligion = Registration::whereIn('id', $registrationIds)
        ->whereNotNull('religion_id')
        ->count();
    expect($registrationsWithReligion)
        ->toBe($registrationCount, "All registrations should have religion_id set before deletion");
    
    // Delete the religion
    $religion->delete();
    
    // Property verification: All registrations should still exist but with religion_id set to null
    $remainingRegistrations = Registration::whereIn('id', $registrationIds)->get();
    expect($remainingRegistrations->count())
        ->toBe($registrationCount, "All registrations should still exist after religion deletion");
    
    foreach ($remainingRegistrations as $registration) {
        expect($registration->religion_id)
            ->toBeNull("Registration ID {$registration->id} should have religion_id set to null after religion deletion");
    }
    
    // Verify the religion is actually deleted
    expect(Religion::find($religion->id))
        ->toBeNull("Religion should be deleted");
})->repeat(100);

test('property: foreign key null on delete - deleting education sets foreign key to null', function () {
    // Create test data
    $district = District::create(['name' => 'Test District ' . uniqid()]);
    $township = Township::create(['name' => 'Test Township ' . uniqid(), 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Test Village ' . uniqid(), 'township_id' => $township->id]);
    $education = Education::create(['name' => 'Test Education ' . uniqid()]);
    
    // Create random number of registrations with this education
    $registrationCount = rand(3, 10);
    $registrationIds = [];
    
    for ($i = 0; $i < $registrationCount; $i++) {
        $registration = Registration::create([
            'name' => 'Person ' . uniqid(),
            'age' => rand(18, 80),
            'father_name' => 'Father ' . uniqid(),
            'village_id' => $village->id,
            'education_id' => $education->id,
            'tawai_number' => 'TW' . rand(1000, 9999),
        ]);
        $registrationIds[] = $registration->id;
    }
    
    // Verify registrations have education_id set before deletion
    $registrationsWithEducation = Registration::whereIn('id', $registrationIds)
        ->whereNotNull('education_id')
        ->count();
    expect($registrationsWithEducation)
        ->toBe($registrationCount, "All registrations should have education_id set before deletion");
    
    // Delete the education
    $education->delete();
    
    // Property verification: All registrations should still exist but with education_id set to null
    $remainingRegistrations = Registration::whereIn('id', $registrationIds)->get();
    expect($remainingRegistrations->count())
        ->toBe($registrationCount, "All registrations should still exist after education deletion");
    
    foreach ($remainingRegistrations as $registration) {
        expect($registration->education_id)
            ->toBeNull("Registration ID {$registration->id} should have education_id set to null after education deletion");
    }
    
    // Verify the education is actually deleted
    expect(Education::find($education->id))
        ->toBeNull("Education should be deleted");
})->repeat(100);

test('property: foreign key null on delete - deleting position sets foreign key to null', function () {
    // Create test data
    $district = District::create(['name' => 'Test District ' . uniqid()]);
    $township = Township::create(['name' => 'Test Township ' . uniqid(), 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Test Village ' . uniqid(), 'township_id' => $township->id]);
    $position = Position::create(['name' => 'Test Position ' . uniqid()]);
    
    // Create random number of registrations with this position
    $registrationCount = rand(3, 10);
    $registrationIds = [];
    
    for ($i = 0; $i < $registrationCount; $i++) {
        $registration = Registration::create([
            'name' => 'Person ' . uniqid(),
            'age' => rand(18, 80),
            'father_name' => 'Father ' . uniqid(),
            'village_id' => $village->id,
            'position_id' => $position->id,
            'tawai_number' => 'TW' . rand(1000, 9999),
        ]);
        $registrationIds[] = $registration->id;
    }
    
    // Verify registrations have position_id set before deletion
    $registrationsWithPosition = Registration::whereIn('id', $registrationIds)
        ->whereNotNull('position_id')
        ->count();
    expect($registrationsWithPosition)
        ->toBe($registrationCount, "All registrations should have position_id set before deletion");
    
    // Delete the position
    $position->delete();
    
    // Property verification: All registrations should still exist but with position_id set to null
    $remainingRegistrations = Registration::whereIn('id', $registrationIds)->get();
    expect($remainingRegistrations->count())
        ->toBe($registrationCount, "All registrations should still exist after position deletion");
    
    foreach ($remainingRegistrations as $registration) {
        expect($registration->position_id)
            ->toBeNull("Registration ID {$registration->id} should have position_id set to null after position deletion");
    }
    
    // Verify the position is actually deleted
    expect(Position::find($position->id))
        ->toBeNull("Position should be deleted");
})->repeat(100);

test('property: cascade delete preserves data integrity - multiple registrations in same village', function () {
    // Create test data
    $district = District::create(['name' => 'Test District ' . uniqid()]);
    $township = Township::create(['name' => 'Test Township ' . uniqid(), 'district_id' => $district->id]);
    
    // Create two villages
    $village1 = Village::create(['name' => 'Village 1 ' . uniqid(), 'township_id' => $township->id]);
    $village2 = Village::create(['name' => 'Village 2 ' . uniqid(), 'township_id' => $township->id]);
    
    // Create registrations in village 1
    $village1RegistrationCount = rand(3, 7);
    $village1RegistrationIds = [];
    for ($i = 0; $i < $village1RegistrationCount; $i++) {
        $registration = Registration::create([
            'name' => 'Person V1 ' . uniqid(),
            'age' => rand(18, 80),
            'village_id' => $village1->id,
        ]);
        $village1RegistrationIds[] = $registration->id;
    }
    
    // Create registrations in village 2
    $village2RegistrationCount = rand(3, 7);
    $village2RegistrationIds = [];
    for ($i = 0; $i < $village2RegistrationCount; $i++) {
        $registration = Registration::create([
            'name' => 'Person V2 ' . uniqid(),
            'age' => rand(18, 80),
            'village_id' => $village2->id,
        ]);
        $village2RegistrationIds[] = $registration->id;
    }
    
    // Delete village 1
    $village1->delete();
    
    // Property verification: Only village 1 registrations should be deleted
    expect(Registration::whereIn('id', $village1RegistrationIds)->count())
        ->toBe(0, "All village 1 registrations should be cascade deleted");
    
    expect(Registration::whereIn('id', $village2RegistrationIds)->count())
        ->toBe($village2RegistrationCount, "All village 2 registrations should still exist");
    
    // Verify village 2 still exists
    expect(Village::find($village2->id))
        ->not->toBeNull("Village 2 should still exist");
})->repeat(100);

test('property: null on delete preserves data integrity - multiple registrations with same reference data', function () {
    // Create test data
    $district = District::create(['name' => 'Test District ' . uniqid()]);
    $township = Township::create(['name' => 'Test Township ' . uniqid(), 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Test Village ' . uniqid(), 'township_id' => $township->id]);
    
    // Create two ethnics
    $ethnic1 = Ethnic::create(['name' => 'Ethnic 1 ' . uniqid()]);
    $ethnic2 = Ethnic::create(['name' => 'Ethnic 2 ' . uniqid()]);
    
    // Create registrations with ethnic 1
    $ethnic1RegistrationCount = rand(3, 7);
    $ethnic1RegistrationIds = [];
    for ($i = 0; $i < $ethnic1RegistrationCount; $i++) {
        $registration = Registration::create([
            'name' => 'Person E1 ' . uniqid(),
            'age' => rand(18, 80),
            'village_id' => $village->id,
            'ethnic_id' => $ethnic1->id,
        ]);
        $ethnic1RegistrationIds[] = $registration->id;
    }
    
    // Create registrations with ethnic 2
    $ethnic2RegistrationCount = rand(3, 7);
    $ethnic2RegistrationIds = [];
    for ($i = 0; $i < $ethnic2RegistrationCount; $i++) {
        $registration = Registration::create([
            'name' => 'Person E2 ' . uniqid(),
            'age' => rand(18, 80),
            'village_id' => $village->id,
            'ethnic_id' => $ethnic2->id,
        ]);
        $ethnic2RegistrationIds[] = $registration->id;
    }
    
    // Delete ethnic 1
    $ethnic1->delete();
    
    // Property verification: All registrations should still exist
    expect(Registration::whereIn('id', $ethnic1RegistrationIds)->count())
        ->toBe($ethnic1RegistrationCount, "All ethnic 1 registrations should still exist");
    
    expect(Registration::whereIn('id', $ethnic2RegistrationIds)->count())
        ->toBe($ethnic2RegistrationCount, "All ethnic 2 registrations should still exist");
    
    // Verify ethnic 1 registrations have null ethnic_id
    $ethnic1Registrations = Registration::whereIn('id', $ethnic1RegistrationIds)->get();
    foreach ($ethnic1Registrations as $registration) {
        expect($registration->ethnic_id)
            ->toBeNull("Ethnic 1 registration should have null ethnic_id");
    }
    
    // Verify ethnic 2 registrations still have ethnic_id set
    $ethnic2Registrations = Registration::whereIn('id', $ethnic2RegistrationIds)->get();
    foreach ($ethnic2Registrations as $registration) {
        expect($registration->ethnic_id)
            ->toBe($ethnic2->id, "Ethnic 2 registration should still have ethnic_id set");
    }
})->repeat(100);
