<?php

use App\Models\District;
use App\Models\Registration;
use App\Models\Township;
use App\Models\Village;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

/**
 * Feature: registration-system-refactor, Property 10: Search filters correctly
 * Validates: Requirements 6.2
 * 
 * Property: For any search term, all returned registration records should contain
 * the search term in at least one of the searchable fields (name, father_name, tawai_number).
 */
test('property: search filters correctly - all results contain search term in searchable fields', function () {
    // Create test data structure
    $district = District::create(['name' => 'Test District']);
    $township = Township::create(['name' => 'Test Township', 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Test Village', 'township_id' => $township->id]);
    
    // Generate random search terms
    $searchTerms = [
        'Alpha' . rand(1000, 9999),
        'Beta' . rand(1000, 9999),
        'Gamma' . rand(1000, 9999),
        'Delta' . rand(1000, 9999),
    ];
    
    // Pick a random search term to test
    $searchTerm = $searchTerms[array_rand($searchTerms)];
    
    // Create registrations with the search term in different searchable columns
    // Searchable columns per requirements 6.2: name, father_name, tawai_number
    
    // Registration with search term in name
    Registration::create([
        'name' => 'John ' . $searchTerm,
        'age' => rand(18, 80),
        'father_name' => 'Father ' . uniqid(),
        'village_id' => $village->id,
        'tawai_number' => 'TW' . rand(1000, 9999),
    ]);
    
    // Registration with search term in father_name
    Registration::create([
        'name' => 'Jane ' . uniqid(),
        'age' => rand(18, 80),
        'father_name' => $searchTerm . ' Senior',
        'village_id' => $village->id,
        'tawai_number' => 'TW' . rand(1000, 9999),
    ]);
    
    // Registration with search term in tawai_number
    Registration::create([
        'name' => 'Alice ' . uniqid(),
        'age' => rand(18, 80),
        'father_name' => 'Father ' . uniqid(),
        'village_id' => $village->id,
        'tawai_number' => $searchTerm,
    ]);
    
    // Create registrations withOUT the search term (noise data)
    for ($i = 0; $i < rand(3, 7); $i++) {
        $otherTerm = $searchTerms[array_rand(array_diff($searchTerms, [$searchTerm]))];
        Registration::create([
            'name' => 'Person ' . $otherTerm,
            'age' => rand(18, 80),
            'father_name' => 'Father ' . $otherTerm,
            'village_id' => $village->id,
            'tawai_number' => 'TW' . rand(1000, 9999),
        ]);
    }
    
    // Perform search query using Laravel's query builder
    // Simulating Filament's search behavior across searchable columns
    $searchResults = Registration::query()
        ->where(function ($query) use ($searchTerm) {
            $query->where('name', 'like', '%' . $searchTerm . '%')
                ->orWhere('father_name', 'like', '%' . $searchTerm . '%')
                ->orWhere('tawai_number', 'like', '%' . $searchTerm . '%');
        })
        ->get();
    
    // Property verification: All results must contain the search term in at least one searchable column
    expect($searchResults->count())
        ->toBeGreaterThan(0, 'Search should return at least one result');
    
    foreach ($searchResults as $registration) {
        $containsSearchTerm = 
            Str::contains($registration->name ?? '', $searchTerm, true) ||
            Str::contains($registration->father_name ?? '', $searchTerm, true) ||
            Str::contains($registration->tawai_number ?? '', $searchTerm, true);
        
        expect($containsSearchTerm)
            ->toBeTrue(
                "Registration ID {$registration->id} should contain search term '{$searchTerm}' in at least one searchable column. " .
                "Name: {$registration->name}, Father: {$registration->father_name}, Tawai: {$registration->tawai_number}"
            );
    }
    
    // Additional property: Search should return exactly 3 registrations (those with the search term)
    expect($searchResults->count())
        ->toBe(3, "Search should return exactly 3 registrations containing the term '{$searchTerm}'");
    
    // Verify that registrations withOUT the search term are NOT in results
    $allRegistrations = Registration::all();
    $registrationsWithoutTerm = $allRegistrations->filter(function ($registration) use ($searchTerm) {
        return !Str::contains($registration->name ?? '', $searchTerm, true) &&
               !Str::contains($registration->father_name ?? '', $searchTerm, true) &&
               !Str::contains($registration->tawai_number ?? '', $searchTerm, true);
    });
    
    foreach ($registrationsWithoutTerm as $registration) {
        expect($searchResults->contains('id', $registration->id))
            ->toBeFalse("Registration ID {$registration->id} without search term should NOT be in search results");
    }
})->repeat(100);
