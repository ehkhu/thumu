<?php

use App\Filament\Resources\People\Tables\PeopleTable;
use App\Filament\Resources\Villages\Tables\VillagesTable;
use App\Filament\Resources\Townships\Tables\TownshipsTable;

/**
 * Unit tests for table filter configurations
 * Requirements: 4.3, 4.4, 4.5
 */

test('PeopleTable has all required filters configured', function () {
    // Read the source code of PeopleTable to verify filter configuration
    $reflection = new ReflectionClass(PeopleTable::class);
    $method = $reflection->getMethod('configure');
    $filename = $method->getFileName();
    $source = file_get_contents($filename);
    
    // Verify all required filters exist in the source (checking for the pattern regardless of quote style)
    expect($source)->toMatch("/SelectFilter::make\(['\"]village_id['\"]\)/", 'PeopleTable should have village_id filter');
    expect($source)->toMatch("/SelectFilter::make\(['\"]ethnic_id['\"]\)/", 'PeopleTable should have ethnic_id filter');
    expect($source)->toMatch("/SelectFilter::make\(['\"]religion_id['\"]\)/", 'PeopleTable should have religion_id filter');
    expect($source)->toMatch("/SelectFilter::make\(['\"]education_id['\"]\)/", 'PeopleTable should have education_id filter');
    expect($source)->toMatch("/SelectFilter::make\(['\"]position_id['\"]\)/", 'PeopleTable should have position_id filter');
});

test('PeopleTable village filter uses relationship configuration', function () {
    $reflection = new ReflectionClass(PeopleTable::class);
    $method = $reflection->getMethod('configure');
    $filename = $method->getFileName();
    $source = file_get_contents($filename);
    
    // Verify village filter has relationship configuration
    expect($source)->toMatch("/->relationship\(['\"]village['\"]\s*,\s*['\"]name['\"]\)/", 'Village filter should use relationship configuration');
});

test('PeopleTable ethnic filter uses relationship configuration', function () {
    $reflection = new ReflectionClass(PeopleTable::class);
    $method = $reflection->getMethod('configure');
    $filename = $method->getFileName();
    $source = file_get_contents($filename);
    
    // Verify ethnic filter has relationship configuration
    expect($source)->toMatch("/->relationship\(['\"]ethnic['\"]\s*,\s*['\"]name['\"]\)/", 'Ethnic filter should use relationship configuration');
});

test('PeopleTable religion filter uses relationship configuration', function () {
    $reflection = new ReflectionClass(PeopleTable::class);
    $method = $reflection->getMethod('configure');
    $filename = $method->getFileName();
    $source = file_get_contents($filename);
    
    // Verify religion filter has relationship configuration
    expect($source)->toMatch("/->relationship\(['\"]religion['\"]\s*,\s*['\"]name['\"]\)/", 'Religion filter should use relationship configuration');
});

test('PeopleTable education filter uses relationship configuration', function () {
    $reflection = new ReflectionClass(PeopleTable::class);
    $method = $reflection->getMethod('configure');
    $filename = $method->getFileName();
    $source = file_get_contents($filename);
    
    // Verify education filter has relationship configuration
    expect($source)->toMatch("/->relationship\(['\"]education['\"]\s*,\s*['\"]name['\"]\)/", 'Education filter should use relationship configuration');
});

test('PeopleTable position filter uses relationship configuration', function () {
    $reflection = new ReflectionClass(PeopleTable::class);
    $method = $reflection->getMethod('configure');
    $filename = $method->getFileName();
    $source = file_get_contents($filename);
    
    // Verify position filter has relationship configuration
    expect($source)->toMatch("/->relationship\(['\"]position['\"]\s*,\s*['\"]name['\"]\)/", 'Position filter should use relationship configuration');
});

test('VillagesTable has township and district filters configured', function () {
    // Read the source code of VillagesTable to verify filter configuration
    $reflection = new ReflectionClass(VillagesTable::class);
    $method = $reflection->getMethod('configure');
    $filename = $method->getFileName();
    $source = file_get_contents($filename);
    
    // Verify required filters exist in the source
    expect($source)->toMatch("/SelectFilter::make\(['\"]township_id['\"]\)/", 'VillagesTable should have township_id filter');
    expect($source)->toMatch("/SelectFilter::make\(['\"]district_id['\"]\)/", 'VillagesTable should have district_id filter');
});

test('VillagesTable township filter uses relationship configuration', function () {
    $reflection = new ReflectionClass(VillagesTable::class);
    $method = $reflection->getMethod('configure');
    $filename = $method->getFileName();
    $source = file_get_contents($filename);
    
    // Verify township filter has relationship configuration
    expect($source)->toMatch("/->relationship\(['\"]township['\"]\s*,\s*['\"]name['\"]\)/", 'Township filter should use relationship configuration');
});

test('VillagesTable district filter uses nested relationship configuration', function () {
    $reflection = new ReflectionClass(VillagesTable::class);
    $method = $reflection->getMethod('configure');
    $filename = $method->getFileName();
    $source = file_get_contents($filename);
    
    // Verify district filter has nested relationship configuration
    expect($source)->toMatch("/->relationship\(['\"]township\.district['\"]\s*,\s*['\"]name['\"]\)/", 'District filter should use nested relationship configuration');
});

test('TownshipsTable has district filter configured', function () {
    // Read the source code of TownshipsTable to verify filter configuration
    $reflection = new ReflectionClass(TownshipsTable::class);
    $method = $reflection->getMethod('configure');
    $filename = $method->getFileName();
    $source = file_get_contents($filename);
    
    // Verify required filter exists in the source
    expect($source)->toMatch("/SelectFilter::make\(['\"]district_id['\"]\)/", 'TownshipsTable should have district_id filter');
});

test('TownshipsTable district filter uses relationship configuration', function () {
    $reflection = new ReflectionClass(TownshipsTable::class);
    $method = $reflection->getMethod('configure');
    $filename = $method->getFileName();
    $source = file_get_contents($filename);
    
    // Verify district filter has relationship configuration
    expect($source)->toMatch("/->relationship\(['\"]district['\"]\s*,\s*['\"]name['\"]\)/", 'District filter should use relationship configuration');
});
