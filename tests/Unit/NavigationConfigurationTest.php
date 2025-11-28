<?php

use App\Filament\Resources\Districts\DistrictResource;
use App\Filament\Resources\Education\EducationResource;
use App\Filament\Resources\Ethnics\EthnicResource;
use App\Filament\Resources\People\PersonResource;
use App\Filament\Resources\Positions\PositionResource;
use App\Filament\Resources\Religions\ReligionResource;
use App\Filament\Resources\Townships\TownshipResource;
use App\Filament\Resources\Villages\VillageResource;

test('each resource has a navigation group assigned', function () {
    $resources = [
        DistrictResource::class,
        TownshipResource::class,
        VillageResource::class,
        EthnicResource::class,
        ReligionResource::class,
        EducationResource::class,
        PositionResource::class,
        PersonResource::class,
    ];

    foreach ($resources as $resource) {
        $navigationGroup = $resource::getNavigationGroup();
        expect($navigationGroup)
            ->not->toBeNull()
            ->and($navigationGroup)
            ->not->toBeEmpty();
    }
});

test('District resource is in Locations group', function () {
    expect(DistrictResource::getNavigationGroup())->toBe('Locations');
});

test('Township resource is in Locations group', function () {
    expect(TownshipResource::getNavigationGroup())->toBe('Locations');
});

test('Village resource is in Locations group', function () {
    expect(VillageResource::getNavigationGroup())->toBe('Locations');
});

test('Ethnic resource is in Reference Data group', function () {
    expect(EthnicResource::getNavigationGroup())->toBe('Reference Data');
});

test('Religion resource is in Reference Data group', function () {
    expect(ReligionResource::getNavigationGroup())->toBe('Reference Data');
});

test('Education resource is in Reference Data group', function () {
    expect(EducationResource::getNavigationGroup())->toBe('Reference Data');
});

test('Position resource is in Reference Data group', function () {
    expect(PositionResource::getNavigationGroup())->toBe('Reference Data');
});

test('Person resource is in People Management group', function () {
    expect(PersonResource::getNavigationGroup())->toBe('People Management');
});

test('all Locations resources are grouped correctly', function () {
    $locationsResources = [
        DistrictResource::class,
        TownshipResource::class,
        VillageResource::class,
    ];

    foreach ($locationsResources as $resource) {
        expect($resource::getNavigationGroup())->toBe('Locations');
    }
});

test('all Reference Data resources are grouped correctly', function () {
    $referenceDataResources = [
        EthnicResource::class,
        ReligionResource::class,
        EducationResource::class,
        PositionResource::class,
    ];

    foreach ($referenceDataResources as $resource) {
        expect($resource::getNavigationGroup())->toBe('Reference Data');
    }
});

/**
 * Feature: filament-admin-enhancements, Property 1: Navigation grouping consistency
 * Validates: Requirements 1.2
 * 
 * Property: For any resource in the Filament panel, when the navigation is rendered,
 * that resource should appear under exactly one navigation group.
 */
test('property: navigation grouping consistency - each resource appears in exactly one group', function () {
    // Define all resources in the system
    $allResources = [
        DistrictResource::class,
        TownshipResource::class,
        VillageResource::class,
        EthnicResource::class,
        ReligionResource::class,
        EducationResource::class,
        PositionResource::class,
        PersonResource::class,
    ];

    // Define all valid navigation groups
    $validGroups = [
        'Locations',
        'Reference Data',
        'People Management',
    ];

    // For each resource, verify it has exactly one navigation group
    foreach ($allResources as $resource) {
        $navigationGroup = $resource::getNavigationGroup();
        
        // Property 1: Resource must have a navigation group (not null or empty)
        expect($navigationGroup)
            ->not->toBeNull('Resource ' . $resource . ' must have a navigation group')
            ->and($navigationGroup)
            ->not->toBeEmpty('Resource ' . $resource . ' navigation group must not be empty');
        
        // Property 2: Navigation group must be one of the valid groups
        expect($navigationGroup)
            ->toBeIn($validGroups, 'Resource ' . $resource . ' must be in a valid navigation group');
        
        // Property 3: Count occurrences - each resource should map to exactly one group
        $groupCount = 0;
        foreach ($validGroups as $group) {
            if ($navigationGroup === $group) {
                $groupCount++;
            }
        }
        
        expect($groupCount)
            ->toBe(1, 'Resource ' . $resource . ' must appear in exactly one navigation group');
    }
    
    // Additional property: Verify no resource appears in multiple groups by checking uniqueness
    $resourceGroupMappings = [];
    foreach ($allResources as $resource) {
        $group = $resource::getNavigationGroup();
        $resourceGroupMappings[$resource] = $group;
    }
    
    // Each resource should have exactly one entry in the mapping
    expect(count($resourceGroupMappings))
        ->toBe(count($allResources), 'Each resource must have exactly one navigation group mapping');
})->repeat(100);
