<?php

use App\Models\District;
use App\Models\Township;
use App\Models\Village;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

/**
 * Feature: registration-system-refactor, Property 1: Cascading select filtering
 * Validates: Requirements 2.2
 * 
 * Property: For any district selection, the available townships should only include those belonging to the selected district,
 * and for any township selection, the available villages should only include those belonging to the selected township.
 */
test('property: cascading select filtering - townships filtered by district', function () {
    // Create random number of districts
    $districtCount = rand(2, 5);
    $districts = [];
    
    for ($i = 0; $i < $districtCount; $i++) {
        $districts[] = District::create(['name' => 'District ' . uniqid()]);
    }
    
    // Pick a random district to test
    $selectedDistrict = $districts[array_rand($districts)];
    
    // Create random townships for the selected district
    $selectedDistrictTownshipCount = rand(3, 8);
    $selectedDistrictTownshipIds = [];
    
    for ($i = 0; $i < $selectedDistrictTownshipCount; $i++) {
        $township = Township::create([
            'name' => 'Township ' . uniqid(),
            'district_id' => $selectedDistrict->id,
        ]);
        $selectedDistrictTownshipIds[] = $township->id;
    }
    
    // Create random townships for other districts
    $otherTownshipIds = [];
    foreach ($districts as $district) {
        if ($district->id === $selectedDistrict->id) {
            continue;
        }
        
        $otherTownshipCount = rand(1, 5);
        for ($i = 0; $i < $otherTownshipCount; $i++) {
            $township = Township::create([
                'name' => 'Township ' . uniqid(),
                'district_id' => $district->id,
            ]);
            $otherTownshipIds[] = $township->id;
        }
    }
    
    // Property verification: Query townships for selected district
    $filteredTownships = Township::where('district_id', $selectedDistrict->id)->pluck('id')->toArray();
    
    // All townships in filtered result should belong to selected district
    expect(count($filteredTownships))
        ->toBe($selectedDistrictTownshipCount, "Filtered townships count should match selected district's township count");
    
    foreach ($filteredTownships as $townshipId) {
        expect(in_array($townshipId, $selectedDistrictTownshipIds))
            ->toBeTrue("Township ID {$townshipId} should belong to selected district");
    }
    
    // No townships from other districts should be in the filtered result
    foreach ($otherTownshipIds as $townshipId) {
        expect(in_array($townshipId, $filteredTownships))
            ->toBeFalse("Township ID {$townshipId} from other district should not be in filtered result");
    }
})->repeat(100);

test('property: cascading select filtering - villages filtered by township', function () {
    // Create district and townships
    $district = District::create(['name' => 'District ' . uniqid()]);
    
    $townshipCount = rand(2, 5);
    $townships = [];
    
    for ($i = 0; $i < $townshipCount; $i++) {
        $townships[] = Township::create([
            'name' => 'Township ' . uniqid(),
            'district_id' => $district->id,
        ]);
    }
    
    // Pick a random township to test
    $selectedTownship = $townships[array_rand($townships)];
    
    // Create random villages for the selected township
    $selectedTownshipVillageCount = rand(3, 8);
    $selectedTownshipVillageIds = [];
    
    for ($i = 0; $i < $selectedTownshipVillageCount; $i++) {
        $village = Village::create([
            'name' => 'Village ' . uniqid(),
            'township_id' => $selectedTownship->id,
        ]);
        $selectedTownshipVillageIds[] = $village->id;
    }
    
    // Create random villages for other townships
    $otherVillageIds = [];
    foreach ($townships as $township) {
        if ($township->id === $selectedTownship->id) {
            continue;
        }
        
        $otherVillageCount = rand(1, 5);
        for ($i = 0; $i < $otherVillageCount; $i++) {
            $village = Village::create([
                'name' => 'Village ' . uniqid(),
                'township_id' => $township->id,
            ]);
            $otherVillageIds[] = $village->id;
        }
    }
    
    // Property verification: Query villages for selected township
    $filteredVillages = Village::where('township_id', $selectedTownship->id)->pluck('id')->toArray();
    
    // All villages in filtered result should belong to selected township
    expect(count($filteredVillages))
        ->toBe($selectedTownshipVillageCount, "Filtered villages count should match selected township's village count");
    
    foreach ($filteredVillages as $villageId) {
        expect(in_array($villageId, $selectedTownshipVillageIds))
            ->toBeTrue("Village ID {$villageId} should belong to selected township");
    }
    
    // No villages from other townships should be in the filtered result
    foreach ($otherVillageIds as $villageId) {
        expect(in_array($villageId, $filteredVillages))
            ->toBeFalse("Village ID {$villageId} from other township should not be in filtered result");
    }
})->repeat(100);

test('property: cascading select filtering - complete chain district to township to village', function () {
    // Create multiple districts with townships and villages
    $districtCount = rand(2, 4);
    $allData = [];
    
    for ($d = 0; $d < $districtCount; $d++) {
        $district = District::create(['name' => 'District ' . uniqid()]);
        $townshipCount = rand(2, 4);
        $districtData = [
            'district' => $district,
            'townships' => [],
        ];
        
        for ($t = 0; $t < $townshipCount; $t++) {
            $township = Township::create([
                'name' => 'Township ' . uniqid(),
                'district_id' => $district->id,
            ]);
            
            $villageCount = rand(2, 4);
            $townshipData = [
                'township' => $township,
                'villages' => [],
            ];
            
            for ($v = 0; $v < $villageCount; $v++) {
                $village = Village::create([
                    'name' => 'Village ' . uniqid(),
                    'township_id' => $township->id,
                ]);
                $townshipData['villages'][] = $village;
            }
            
            $districtData['townships'][] = $townshipData;
        }
        
        $allData[] = $districtData;
    }
    
    // Pick a random district
    $selectedDistrictData = $allData[array_rand($allData)];
    $selectedDistrict = $selectedDistrictData['district'];
    
    // Pick a random township from that district
    $selectedTownshipData = $selectedDistrictData['townships'][array_rand($selectedDistrictData['townships'])];
    $selectedTownship = $selectedTownshipData['township'];
    
    // Property verification: Complete cascading chain
    // 1. Townships should be filtered by district
    $filteredTownships = Township::where('district_id', $selectedDistrict->id)->get();
    
    foreach ($filteredTownships as $township) {
        expect($township->district_id)
            ->toBe($selectedDistrict->id, "Township {$township->id} should belong to selected district");
    }
    
    // 2. Villages should be filtered by township
    $filteredVillages = Village::where('township_id', $selectedTownship->id)->get();
    
    foreach ($filteredVillages as $village) {
        expect($village->township_id)
            ->toBe($selectedTownship->id, "Village {$village->id} should belong to selected township");
        
        // 3. Village's township should belong to selected district
        expect($village->township->district_id)
            ->toBe($selectedDistrict->id, "Village {$village->id}'s township should belong to selected district");
    }
})->repeat(100);
