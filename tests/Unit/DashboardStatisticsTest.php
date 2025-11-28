<?php

use App\Filament\Widgets\RegistrationStatsWidget;
use App\Models\District;
use App\Models\Ethnic;
use App\Models\Registration;
use App\Models\Township;
use App\Models\Village;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

/**
 * Feature: registration-system-refactor, Property 8: Dashboard statistics accuracy
 * Validates: Requirements 5.1, 5.2
 * 
 * Property: For any point in time, the total registration count displayed on the dashboard
 * should equal the actual count in the database, and the sum of all grouped statistics
 * should equal the total count.
 */
test('property: dashboard statistics accuracy - total count and grouped statistics match database', function () {
    // Generate random counts for entities (0 to 30 records)
    $districtCount = rand(1, 5);
    $townshipCount = rand(1, 10);
    $villageCount = rand(1, 15);
    $ethnicCount = rand(1, 8);
    $registrationCount = rand(5, 30);
    
    // Create districts
    $districts = [];
    for ($i = 0; $i < $districtCount; $i++) {
        $districts[] = District::create(['name' => 'District ' . uniqid()]);
    }
    
    // Create townships
    $townships = [];
    for ($i = 0; $i < $townshipCount; $i++) {
        $townships[] = Township::create([
            'name' => 'Township ' . uniqid(),
            'district_id' => $districts[array_rand($districts)]->id,
        ]);
    }
    
    // Create villages
    $villages = [];
    for ($i = 0; $i < $villageCount; $i++) {
        $villages[] = Village::create([
            'name' => 'Village ' . uniqid(),
            'township_id' => $townships[array_rand($townships)]->id,
        ]);
    }
    
    // Create ethnics
    $ethnics = [];
    for ($i = 0; $i < $ethnicCount; $i++) {
        $ethnics[] = Ethnic::create(['name' => 'Ethnic ' . uniqid()]);
    }
    
    // Create registrations with random villages and ethnics
    for ($i = 0; $i < $registrationCount; $i++) {
        Registration::create([
            'name' => 'Person ' . uniqid(),
            'age' => rand(18, 80),
            'village_id' => $villages[array_rand($villages)]->id,
            'ethnic_id' => rand(0, 1) ? $ethnics[array_rand($ethnics)]->id : null, // Some may not have ethnic
        ]);
    }
    
    // Get actual database counts
    $actualTotalCount = Registration::count();
    $actualVillageGroups = Registration::select('village_id')
        ->selectRaw('count(*) as count')
        ->groupBy('village_id')
        ->get();
    $actualEthnicGroups = Registration::whereNotNull('ethnic_id')
        ->select('ethnic_id')
        ->selectRaw('count(*) as count')
        ->groupBy('ethnic_id')
        ->get();
    $actualRecentCount = Registration::where('created_at', '>=', now()->subDays(30))->count();
    
    // Create widget instance and get stats using reflection
    $widget = new RegistrationStatsWidget();
    $reflection = new \ReflectionClass($widget);
    $method = $reflection->getMethod('getStats');
    $method->setAccessible(true);
    $stats = $method->invoke($widget);
    
    // Extract the values from the stats
    $statValues = [];
    foreach ($stats as $stat) {
        $statValues[$stat->getLabel()] = $stat->getValue();
    }
    
    // Property 1: Total registration count must equal database count
    expect($statValues['Total Registrations'])
        ->toBe($actualTotalCount, "Total Registrations stat should match database count (expected: {$actualTotalCount})");
    
    // Property 2: Recent registrations count must be accurate
    expect($statValues['Recent Registrations (30 days)'])
        ->toBe($actualRecentCount, "Recent Registrations stat should match database count (expected: {$actualRecentCount})");
    
    // Property 3: Sum of village groups should equal total (if all registrations have villages)
    $sumVillageGroups = $actualVillageGroups->sum('count');
    expect($sumVillageGroups)
        ->toBe($actualTotalCount, "Sum of registrations by village should equal total count");
    
    // Property 4: Sum of ethnic groups should be <= total (some may not have ethnic)
    $sumEthnicGroups = $actualEthnicGroups->sum('count');
    expect($sumEthnicGroups)
        ->toBeLessThanOrEqual($actualTotalCount, "Sum of registrations by ethnic should be <= total count");
    
    // Property 5: All counts should be non-negative
    foreach ($statValues as $label => $value) {
        expect($value)
            ->toBeGreaterThanOrEqual(0, "{$label} count should never be negative");
    }
})->repeat(100);

// Unit tests for specific dashboard stats

test('unit: Total registrations stat displays correct count', function () {
    // Create specific number of registrations
    $district = District::create(['name' => 'Test District']);
    $township = Township::create(['name' => 'Test Township', 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Test Village', 'township_id' => $township->id]);
    
    Registration::create([
        'name' => 'John Doe',
        'age' => 30,
        'village_id' => $village->id,
    ]);
    
    Registration::create([
        'name' => 'Jane Doe',
        'age' => 28,
        'village_id' => $village->id,
    ]);
    
    Registration::create([
        'name' => 'Bob Smith',
        'age' => 35,
        'village_id' => $village->id,
    ]);
    
    // Get widget stats
    $widget = new RegistrationStatsWidget();
    $reflection = new \ReflectionClass($widget);
    $method = $reflection->getMethod('getStats');
    $method->setAccessible(true);
    $stats = $method->invoke($widget);
    
    // Find the Registrations stat
    $registrationsStat = collect($stats)->first(fn($stat) => $stat->getLabel() === 'Total Registrations');
    
    expect($registrationsStat)->not->toBeNull();
    expect($registrationsStat->getValue())->toBe(3);
    expect(Registration::count())->toBe(3);
});

test('unit: Recent registrations stat displays correct count', function () {
    // Create registrations at different times
    $district = District::create(['name' => 'Test District']);
    $township = Township::create(['name' => 'Test Township', 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Test Village', 'township_id' => $township->id]);
    
    // Create old registration (40 days ago)
    $oldRegistration = Registration::create([
        'name' => 'Old Person',
        'age' => 30,
        'village_id' => $village->id,
    ]);
    $oldRegistration->created_at = now()->subDays(40);
    $oldRegistration->save();
    
    // Create recent registrations (within 30 days)
    Registration::create([
        'name' => 'Recent Person 1',
        'age' => 28,
        'village_id' => $village->id,
    ]);
    
    Registration::create([
        'name' => 'Recent Person 2',
        'age' => 35,
        'village_id' => $village->id,
    ]);
    
    // Get widget stats
    $widget = new RegistrationStatsWidget();
    $reflection = new \ReflectionClass($widget);
    $method = $reflection->getMethod('getStats');
    $method->setAccessible(true);
    $stats = $method->invoke($widget);
    
    // Find the Recent Registrations stat
    $recentStat = collect($stats)->first(fn($stat) => $stat->getLabel() === 'Recent Registrations (30 days)');
    
    expect($recentStat)->not->toBeNull();
    expect($recentStat->getValue())->toBe(2);
    expect(Registration::where('created_at', '>=', now()->subDays(30))->count())->toBe(2);
});

test('unit: Registrations by village stat displays top villages', function () {
    // Create villages with different registration counts
    $district = District::create(['name' => 'Test District']);
    $township = Township::create(['name' => 'Test Township', 'district_id' => $district->id]);
    
    $village1 = Village::create(['name' => 'Village 1', 'township_id' => $township->id]);
    $village2 = Village::create(['name' => 'Village 2', 'township_id' => $township->id]);
    $village3 = Village::create(['name' => 'Village 3', 'township_id' => $township->id]);
    
    // Village 1: 5 registrations
    for ($i = 0; $i < 5; $i++) {
        Registration::create([
            'name' => "Person V1-{$i}",
            'age' => 30,
            'village_id' => $village1->id,
        ]);
    }
    
    // Village 2: 3 registrations
    for ($i = 0; $i < 3; $i++) {
        Registration::create([
            'name' => "Person V2-{$i}",
            'age' => 30,
            'village_id' => $village2->id,
        ]);
    }
    
    // Village 3: 1 registration
    Registration::create([
        'name' => 'Person V3-0',
        'age' => 30,
        'village_id' => $village3->id,
    ]);
    
    // Get widget stats
    $widget = new RegistrationStatsWidget();
    $reflection = new \ReflectionClass($widget);
    $method = $reflection->getMethod('getStats');
    $method->setAccessible(true);
    $stats = $method->invoke($widget);
    
    // Find the By Village stat
    $byVillageStat = collect($stats)->first(fn($stat) => str_contains($stat->getLabel(), 'By Village'));
    
    expect($byVillageStat)->not->toBeNull();
    // The description should contain the top village
    expect($byVillageStat->getDescription())->toContain('Village 1');
});

test('unit: Registrations by ethnic stat displays top ethnic groups', function () {
    // Create ethnic groups with different registration counts
    $district = District::create(['name' => 'Test District']);
    $township = Township::create(['name' => 'Test Township', 'district_id' => $district->id]);
    $village = Village::create(['name' => 'Test Village', 'township_id' => $township->id]);
    
    $ethnic1 = Ethnic::create(['name' => 'Ethnic 1']);
    $ethnic2 = Ethnic::create(['name' => 'Ethnic 2']);
    $ethnic3 = Ethnic::create(['name' => 'Ethnic 3']);
    
    // Ethnic 1: 4 registrations
    for ($i = 0; $i < 4; $i++) {
        Registration::create([
            'name' => "Person E1-{$i}",
            'age' => 30,
            'village_id' => $village->id,
            'ethnic_id' => $ethnic1->id,
        ]);
    }
    
    // Ethnic 2: 2 registrations
    for ($i = 0; $i < 2; $i++) {
        Registration::create([
            'name' => "Person E2-{$i}",
            'age' => 30,
            'village_id' => $village->id,
            'ethnic_id' => $ethnic2->id,
        ]);
    }
    
    // Ethnic 3: 1 registration
    Registration::create([
        'name' => 'Person E3-0',
        'age' => 30,
        'village_id' => $village->id,
        'ethnic_id' => $ethnic3->id,
    ]);
    
    // Get widget stats
    $widget = new RegistrationStatsWidget();
    $reflection = new \ReflectionClass($widget);
    $method = $reflection->getMethod('getStats');
    $method->setAccessible(true);
    $stats = $method->invoke($widget);
    
    // Find the By Ethnic stat
    $byEthnicStat = collect($stats)->first(fn($stat) => str_contains($stat->getLabel(), 'By Ethnic'));
    
    expect($byEthnicStat)->not->toBeNull();
    // The description should contain the top ethnic group
    expect($byEthnicStat->getDescription())->toContain('Ethnic 1');
});



/**
 * Feature: registration-system-refactor, Property 9: Dashboard reflects data changes
 * Validates: Requirements 5.3
 * 
 * Property: For any registration creation or deletion, the dashboard statistics should
 * update to reflect the change (count increases by 1 after creation, decreases by 1 after deletion).
 */
test('property: dashboard reflects data changes - counts update after creation and deletion', function () {
    // Create initial setup
    $district = District::create(['name' => 'District ' . uniqid()]);
    $township = Township::create([
        'name' => 'Township ' . uniqid(),
        'district_id' => $district->id,
    ]);
    $village = Village::create([
        'name' => 'Village ' . uniqid(),
        'township_id' => $township->id,
    ]);
    $ethnic = Ethnic::create(['name' => 'Ethnic ' . uniqid()]);
    
    // Create random initial registrations (0 to 20)
    $initialCount = rand(0, 20);
    for ($i = 0; $i < $initialCount; $i++) {
        Registration::create([
            'name' => 'Person ' . uniqid(),
            'age' => rand(18, 80),
            'village_id' => $village->id,
            'ethnic_id' => rand(0, 1) ? $ethnic->id : null,
        ]);
    }
    
    // Get initial widget stats
    $widget = new RegistrationStatsWidget();
    $reflection = new \ReflectionClass($widget);
    $method = $reflection->getMethod('getStats');
    $method->setAccessible(true);
    
    $initialStats = $method->invoke($widget);
    $initialStatValues = [];
    foreach ($initialStats as $stat) {
        $initialStatValues[$stat->getLabel()] = $stat->getValue();
    }
    
    $initialTotal = $initialStatValues['Total Registrations'];
    $initialRecent = $initialStatValues['Recent Registrations (30 days)'];
    
    // Property 1: After creating a registration, total count should increase by 1
    $newRegistration = Registration::create([
        'name' => 'New Person ' . uniqid(),
        'age' => rand(18, 80),
        'village_id' => $village->id,
        'ethnic_id' => $ethnic->id,
    ]);
    
    // Clear cache to get fresh values
    \Illuminate\Support\Facades\Cache::flush();
    
    $afterCreateStats = $method->invoke($widget);
    $afterCreateStatValues = [];
    foreach ($afterCreateStats as $stat) {
        $afterCreateStatValues[$stat->getLabel()] = $stat->getValue();
    }
    
    expect($afterCreateStatValues['Total Registrations'])
        ->toBe($initialTotal + 1, "Total count should increase by 1 after creation");
    
    expect($afterCreateStatValues['Recent Registrations (30 days)'])
        ->toBe($initialRecent + 1, "Recent count should increase by 1 after creation");
    
    // Property 2: After deleting a registration, total count should decrease by 1
    $newRegistration->delete();
    
    // Clear cache to get fresh values
    \Illuminate\Support\Facades\Cache::flush();
    
    $afterDeleteStats = $method->invoke($widget);
    $afterDeleteStatValues = [];
    foreach ($afterDeleteStats as $stat) {
        $afterDeleteStatValues[$stat->getLabel()] = $stat->getValue();
    }
    
    expect($afterDeleteStatValues['Total Registrations'])
        ->toBe($initialTotal, "Total count should return to initial value after deletion");
    
    expect($afterDeleteStatValues['Recent Registrations (30 days)'])
        ->toBe($initialRecent, "Recent count should return to initial value after deletion");
    
    // Property 3: Multiple creates and deletes should maintain accuracy
    $createdIds = [];
    $numToCreate = rand(3, 8);
    
    for ($i = 0; $i < $numToCreate; $i++) {
        $reg = Registration::create([
            'name' => 'Batch Person ' . uniqid(),
            'age' => rand(18, 80),
            'village_id' => $village->id,
        ]);
        $createdIds[] = $reg->id;
    }
    
    // Clear cache to get fresh values
    \Illuminate\Support\Facades\Cache::flush();
    
    $afterBatchCreateStats = $method->invoke($widget);
    $afterBatchCreateStatValues = [];
    foreach ($afterBatchCreateStats as $stat) {
        $afterBatchCreateStatValues[$stat->getLabel()] = $stat->getValue();
    }
    
    expect($afterBatchCreateStatValues['Total Registrations'])
        ->toBe($initialTotal + $numToCreate, "Total count should increase by {$numToCreate} after batch creation");
    
    // Delete half of the created registrations
    $numToDelete = (int)($numToCreate / 2);
    for ($i = 0; $i < $numToDelete; $i++) {
        Registration::find($createdIds[$i])->delete();
    }
    
    // Clear cache to get fresh values
    \Illuminate\Support\Facades\Cache::flush();
    
    $afterPartialDeleteStats = $method->invoke($widget);
    $afterPartialDeleteStatValues = [];
    foreach ($afterPartialDeleteStats as $stat) {
        $afterPartialDeleteStatValues[$stat->getLabel()] = $stat->getValue();
    }
    
    $expectedAfterPartialDelete = $initialTotal + $numToCreate - $numToDelete;
    expect($afterPartialDeleteStatValues['Total Registrations'])
        ->toBe($expectedAfterPartialDelete, "Total count should be {$expectedAfterPartialDelete} after partial deletion");
})->repeat(100);
