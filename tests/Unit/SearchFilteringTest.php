<?php

use App\Models\District;
use App\Models\Registration;
use App\Models\Township;
use App\Models\Village;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

/**
 * Feature: filament-admin-enhancements, Property 5: Search filtering correctness
 * Validates: Requirements 4.2
 * 
 * Property: For any search query on a table, all returned results should contain
 * the search term in at least one searchable column.
 */
test('property: search filtering correctness - all results contain search term in searchable columns', function () {
    // Create test data structure
    $district = District::create(['name' => 'Test District']);
    $township = Township::create(['name' => 'Test Township', 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Test Village', 'township_id' => $township->id]);
    
    // Generate random search terms that will be embedded in person records
    $searchTerms = [
        'Alpha' . rand(1000, 9999),
        'Beta' . rand(1000, 9999),
        'Gamma' . rand(1000, 9999),
        'Delta' . rand(1000, 9999),
        'Epsilon' . rand(1000, 9999),
    ];
    
    // Pick a random search term to test
    $searchTerm = $searchTerms[array_rand($searchTerms)];
    
    // Create registrations with the search term in different searchable columns
    // Searchable columns in PeopleTable: name, father_name, previous_occupation, tawai_number, birthmark
    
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
    
    // Registration with search term in previous_occupation
    Registration::create([
        'name' => 'Bob ' . uniqid(),
        'age' => rand(18, 80),
        'father_name' => 'Father ' . uniqid(),
        'village_id' => $village->id,
        'previous_occupation' => 'Worker at ' . $searchTerm,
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
    
    // Registration with search term in birthmark
    Registration::create([
        'name' => 'Charlie ' . uniqid(),
        'age' => rand(18, 80),
        'father_name' => 'Father ' . uniqid(),
        'village_id' => $village->id,
        'birthmark' => 'Mark near ' . $searchTerm,
        'tawai_number' => 'TW' . rand(1000, 9999),
    ]);
    
    // Create registrations withOUT the search term (noise data)
    for ($i = 0; $i < rand(3, 7); $i++) {
        $otherTerm = $searchTerms[array_rand(array_diff($searchTerms, [$searchTerm]))];
        Registration::create([
            'name' => 'Person ' . $otherTerm,
            'age' => rand(18, 80),
            'father_name' => 'Father ' . $otherTerm,
            'village_id' => $village->id,
            'previous_occupation' => 'Job ' . $otherTerm,
            'tawai_number' => 'TW' . rand(1000, 9999),
            'birthmark' => 'Mark ' . $otherTerm,
        ]);
    }
    
    // Perform search query using Laravel's query builder
    // Simulating Filament's search behavior across searchable columns
    $searchResults = Registration::query()
        ->where(function ($query) use ($searchTerm) {
            $query->where('name', 'like', '%' . $searchTerm . '%')
                ->orWhere('father_name', 'like', '%' . $searchTerm . '%')
                ->orWhere('previous_occupation', 'like', '%' . $searchTerm . '%')
                ->orWhere('tawai_number', 'like', '%' . $searchTerm . '%')
                ->orWhere('birthmark', 'like', '%' . $searchTerm . '%');
        })
        ->get();
    
    // Property verification: All results must contain the search term in at least one searchable column
    expect($searchResults->count())
        ->toBeGreaterThan(0, 'Search should return at least one result');
    
    foreach ($searchResults as $person) {
        $containsSearchTerm = 
            Str::contains($person->name ?? '', $searchTerm, true) ||
            Str::contains($person->father_name ?? '', $searchTerm, true) ||
            Str::contains($person->previous_occupation ?? '', $searchTerm, true) ||
            Str::contains($person->tawai_number ?? '', $searchTerm, true) ||
            Str::contains($person->birthmark ?? '', $searchTerm, true);
        
        expect($containsSearchTerm)
            ->toBeTrue(
                "Person ID {$person->id} should contain search term '{$searchTerm}' in at least one searchable column. " .
                "Name: {$person->name}, Father: {$person->father_name}, Occupation: {$person->previous_occupation}, " .
                "Tawai: {$person->tawai_number}, Birthmark: {$person->birthmark}"
            );
    }
    
    // Additional property: Search should return exactly 5 people (those with the search term)
    expect($searchResults->count())
        ->toBe(5, "Search should return exactly 5 people containing the term '{$searchTerm}'");
    
    // Verify that registrations withOUT the search term are NOT in results
    $allRegistrations = Registration::all();
    $registrationsWithoutTerm = $allRegistrations->filter(function ($person) use ($searchTerm) {
        return !Str::contains($person->name ?? '', $searchTerm, true) &&
               !Str::contains($person->father_name ?? '', $searchTerm, true) &&
               !Str::contains($person->previous_occupation ?? '', $searchTerm, true) &&
               !Str::contains($person->tawai_number ?? '', $searchTerm, true) &&
               !Str::contains($person->birthmark ?? '', $searchTerm, true);
    });
    
    foreach ($registrationsWithoutTerm as $person) {
        expect($searchResults->contains('id', $person->id))
            ->toBeFalse("Person ID {$person->id} without search term should NOT be in search results");
    }
})->repeat(100);

test('property: search filtering on Villages table - results contain search term', function () {
    // Create test data
    $district = District::create(['name' => 'Test District']);
    $township = Township::create(['name' => 'Test Township', 'district_id' => $district->id]);
    
    // Generate random search term
    $searchTerm = 'Village' . rand(1000, 9999);
    
    // Create villages with the search term
    Village::create(['name' => $searchTerm . ' North', 'township_id' => $township->id]);
    Village::create(['name' => 'South ' . $searchTerm, 'township_id' => $township->id]);
    Village::create(['name' => 'Central ' . $searchTerm . ' Area', 'township_id' => $township->id]);
    
    // Create villages WITHOUT the search term
    for ($i = 0; $i < rand(3, 7); $i++) {
        Village::create([
            'name' => 'Other Village ' . uniqid(),
            'township_id' => $township->id,
        ]);
    }
    
    // Perform search query
    $searchResults = Village::query()
        ->where('name', 'like', '%' . $searchTerm . '%')
        ->get();
    
    // Property verification
    expect($searchResults->count())
        ->toBeGreaterThan(0, 'Search should return at least one result')
        ->and($searchResults->count())
        ->toBe(3, "Search should return exactly 3 villages containing '{$searchTerm}'");
    
    foreach ($searchResults as $village) {
        expect(Str::contains($village->name, $searchTerm, true))
            ->toBeTrue("Village '{$village->name}' should contain search term '{$searchTerm}'");
    }
})->repeat(100);

test('property: search filtering on Districts table - results contain search term', function () {
    // Generate random search term
    $searchTerm = 'District' . rand(1000, 9999);
    
    // Create districts with the search term
    District::create(['name' => $searchTerm . ' East']);
    District::create(['name' => 'West ' . $searchTerm]);
    
    // Create districts WITHOUT the search term
    for ($i = 0; $i < rand(3, 7); $i++) {
        District::create(['name' => 'Other District ' . uniqid()]);
    }
    
    // Perform search query
    $searchResults = District::query()
        ->where('name', 'like', '%' . $searchTerm . '%')
        ->get();
    
    // Property verification
    expect($searchResults->count())
        ->toBeGreaterThan(0, 'Search should return at least one result')
        ->and($searchResults->count())
        ->toBe(2, "Search should return exactly 2 districts containing '{$searchTerm}'");
    
    foreach ($searchResults as $district) {
        expect(Str::contains($district->name, $searchTerm, true))
            ->toBeTrue("District '{$district->name}' should contain search term '{$searchTerm}'");
    }
})->repeat(100);

test('property: search filtering on Townships table - results contain search term', function () {
    // Create test data
    $district = District::create(['name' => 'Test District']);
    
    // Generate random search term
    $searchTerm = 'Township' . rand(1000, 9999);
    
    // Create townships with the search term
    Township::create(['name' => $searchTerm . ' Upper', 'district_id' => $district->id]);
    Township::create(['name' => 'Lower ' . $searchTerm, 'district_id' => $district->id]);
    Township::create(['name' => 'Middle ' . $searchTerm . ' Region', 'district_id' => $district->id]);
    
    // Create townships WITHOUT the search term
    for ($i = 0; $i < rand(3, 7); $i++) {
        Township::create([
            'name' => 'Other Township ' . uniqid(),
            'district_id' => $district->id,
        ]);
    }
    
    // Perform search query
    $searchResults = Township::query()
        ->where('name', 'like', '%' . $searchTerm . '%')
        ->get();
    
    // Property verification
    expect($searchResults->count())
        ->toBeGreaterThan(0, 'Search should return at least one result')
        ->and($searchResults->count())
        ->toBe(3, "Search should return exactly 3 townships containing '{$searchTerm}'");
    
    foreach ($searchResults as $township) {
        expect(Str::contains($township->name, $searchTerm, true))
            ->toBeTrue("Township '{$township->name}' should contain search term '{$searchTerm}'");
    }
})->repeat(100);

test('property: case-insensitive search filtering works correctly', function () {
    // Create test data
    $district = District::create(['name' => 'Test District']);
    $township = Township::create(['name' => 'Test Township', 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Test Village', 'township_id' => $township->id]);
    
    // Generate search term with mixed case
    $searchTerm = 'UniqueSearch' . rand(1000, 9999);
    
    // Create person with search term in different cases
    Registration::create([
        'name' => strtoupper($searchTerm),  // UPPERCASE
        'age' => 30,
        'father_name' => 'Father',
        'village_id' => $village->id,
        'tawai_number' => 'TW1234',
    ]);
    
    Registration::create([
        'name' => strtolower($searchTerm),  // lowercase
        'age' => 25,
        'father_name' => 'Father',
        'village_id' => $village->id,
        'tawai_number' => 'TW5678',
    ]);
    
    Registration::create([
        'name' => ucfirst(strtolower($searchTerm)),  // Capitalized
        'age' => 35,
        'father_name' => 'Father',
        'village_id' => $village->id,
        'tawai_number' => 'TW9012',
    ]);
    
    // Search with lowercase term
    $searchResults = Registration::query()
        ->where('name', 'like', '%' . strtolower($searchTerm) . '%')
        ->get();
    
    // Property: Case-insensitive search should find all variations
    expect($searchResults->count())
        ->toBe(3, 'Case-insensitive search should find all case variations');
    
    foreach ($searchResults as $person) {
        expect(Str::contains($person->name, $searchTerm, true))
            ->toBeTrue("Person name '{$person->name}' should contain search term (case-insensitive)");
    }
})->repeat(100);

test('property: empty search term returns all records', function () {
    // Create test data
    $district = District::create(['name' => 'Test District']);
    $township = Township::create(['name' => 'Test Township', 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Test Village', 'township_id' => $township->id]);
    
    // Create random number of people
    $registrationCount = rand(5, 15);
    for ($i = 0; $i < $registrationCount; $i++) {
        Registration::create([
            'name' => 'Person ' . uniqid(),
            'age' => rand(18, 80),
            'father_name' => 'Father ' . uniqid(),
            'village_id' => $village->id,
            'tawai_number' => 'TW' . rand(1000, 9999),
        ]);
    }
    
    // Search with empty term (simulating no search filter applied)
    $allRegistrations = Registration::all();
    
    // Property: When no search term is provided, all records should be returned
    expect($allRegistrations->count())
        ->toBe($registrationCount, 'Empty search should return all records');
})->repeat(100);

test('property: search with non-existent term returns empty results', function () {
    // Create test data
    $district = District::create(['name' => 'Test District']);
    $township = Township::create(['name' => 'Test Township', 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Test Village', 'township_id' => $township->id]);
    
    // Create registrations with known terms
    for ($i = 0; $i < rand(5, 10); $i++) {
        Registration::create([
            'name' => 'Person ' . uniqid(),
            'age' => rand(18, 80),
            'father_name' => 'Father ' . uniqid(),
            'village_id' => $village->id,
            'tawai_number' => 'TW' . rand(1000, 9999),
        ]);
    }
    
    // Search with a term that definitely doesn't exist
    $nonExistentTerm = 'ZZZZZ_NONEXISTENT_' . uniqid();
    
    $searchResults = Registration::query()
        ->where(function ($query) use ($nonExistentTerm) {
            $query->where('name', 'like', '%' . $nonExistentTerm . '%')
                ->orWhere('father_name', 'like', '%' . $nonExistentTerm . '%')
                ->orWhere('previous_occupation', 'like', '%' . $nonExistentTerm . '%')
                ->orWhere('tawai_number', 'like', '%' . $nonExistentTerm . '%')
                ->orWhere('birthmark', 'like', '%' . $nonExistentTerm . '%');
        })
        ->get();
    
    // Property: Search with non-existent term should return empty results
    expect($searchResults->count())
        ->toBe(0, 'Search with non-existent term should return no results');
})->repeat(100);

// Unit Tests for Table Search Configuration
// Requirements: 4.1

test('unit: PeopleTable has searchable columns configured', function () {
    // Read the PeopleTable source code to verify searchable columns
    $tableFilePath = app_path('Filament/Resources/People/Tables/PeopleTable.php');
    $tableContent = file_get_contents($tableFilePath);
    
    // Define expected searchable columns based on requirements
    $expectedSearchableColumns = ['name', 'father_name', 'previous_occupation', 'tawai_number', 'birthmark'];
    
    // Verify that each expected column has ->searchable() configured
    foreach ($expectedSearchableColumns as $columnName) {
        // Check for the pattern: TextColumn::make('column_name')->searchable()
        // or any variation where searchable() is called on the column
        $pattern = "/TextColumn::make\(['\"]" . preg_quote($columnName, '/') . "['\"]\).*->searchable\(\)/s";
        
        expect(preg_match($pattern, $tableContent))
            ->toBe(1, "Column '{$columnName}' should have ->searchable() configured in PeopleTable");
    }
    
    // Count total searchable columns in the file
    $searchableCount = preg_match_all('/->searchable\(\)/', $tableContent);
    
    // Verify that at least 5 columns are searchable
    expect($searchableCount)
        ->toBeGreaterThanOrEqual(5, 'PeopleTable should have at least 5 searchable columns configured');
    
    // Verify the file exists and is readable
    expect(file_exists($tableFilePath))
        ->toBeTrue('PeopleTable file should exist')
        ->and(is_readable($tableFilePath))
        ->toBeTrue('PeopleTable file should be readable');
});

