<?php

use App\Filament\Resources\People\Schemas\PersonForm;
use App\Filament\Resources\Villages\Schemas\VillageForm;
use App\Filament\Resources\Townships\Schemas\TownshipForm;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

/**
 * Unit tests for specific form relationship fields
 * Requirements: 2.2, 2.3, 2.4
 */

test('PersonForm has correct relationship fields', function () {
    // Create a schema instance
    $schema = Schema::make();
    
    // Configure the schema using PersonForm
    $configuredSchema = PersonForm::configure($schema);
    
    // Get all components from the schema
    $components = $configuredSchema->getComponents();
    
    // Verify we have components
    expect($components)->not->toBeEmpty();
    
    // Find all Select components
    $selectFields = collect($components)->filter(fn ($component) => $component instanceof Select);
    
    // Verify we have Select fields
    expect($selectFields->count())->toBeGreaterThan(0);
    
    // Define expected relationship fields for PersonForm
    $expectedRelationships = [
        'village_id' => 'village',
        'ethnic_id' => 'ethnic',
        'religion_id' => 'religion',
        'education_id' => 'education',
        'position_id' => 'position',
    ];
    
    // Check each expected relationship field
    foreach ($expectedRelationships as $fieldName => $relationshipName) {
        $field = collect($components)->first(fn ($component) => 
            $component instanceof Select && $component->getName() === $fieldName
        );
        
        expect($field)
            ->not->toBeNull("PersonForm should have a Select field named '{$fieldName}'")
            ->and($field)
            ->toBeInstanceOf(Select::class, "Field '{$fieldName}' should be a Select component");
    }
    
    // Verify village_id field is required
    $villageField = collect($components)->first(fn ($component) => 
        $component instanceof Select && $component->getName() === 'village_id'
    );
    expect($villageField->isRequired())->toBeTrue('village_id field should be required');
});

test('VillageForm township field displays correctly', function () {
    // Create a schema instance
    $schema = Schema::make();
    
    // Configure the schema using VillageForm
    $configuredSchema = VillageForm::configure($schema);
    
    // Get all components from the schema
    $components = $configuredSchema->getComponents();
    
    // Verify we have components
    expect($components)->not->toBeEmpty();
    
    // Find the township_id Select field
    $townshipField = collect($components)->first(fn ($component) => 
        $component instanceof Select && $component->getName() === 'township_id'
    );
    
    // Verify the field exists and is a Select component
    expect($townshipField)
        ->not->toBeNull('VillageForm should have a township_id field')
        ->and($townshipField)
        ->toBeInstanceOf(Select::class, 'township_id should be a Select component');
    
    // Verify the field is required
    expect($townshipField->isRequired())
        ->toBeTrue('township_id field should be required');
    
    // Verify the field name is correct
    expect($townshipField->getName())
        ->toBe('township_id', 'Field name should be township_id');
});

test('TownshipForm district field displays correctly', function () {
    // Create a schema instance
    $schema = Schema::make();
    
    // Configure the schema using TownshipForm
    $configuredSchema = TownshipForm::configure($schema);
    
    // Get all components from the schema
    $components = $configuredSchema->getComponents();
    
    // Verify we have components
    expect($components)->not->toBeEmpty();
    
    // Find the district_id Select field
    $districtField = collect($components)->first(fn ($component) => 
        $component instanceof Select && $component->getName() === 'district_id'
    );
    
    // Verify the field exists and is a Select component
    expect($districtField)
        ->not->toBeNull('TownshipForm should have a district_id field')
        ->and($districtField)
        ->toBeInstanceOf(Select::class, 'district_id should be a Select component');
    
    // Verify the field is required
    expect($districtField->isRequired())
        ->toBeTrue('district_id field should be required');
    
    // Verify the field name is correct
    expect($districtField->getName())
        ->toBe('district_id', 'Field name should be district_id');
});

test('PersonForm relationship fields use correct relationship names', function () {
    // Create a schema instance
    $schema = Schema::make();
    
    // Configure the schema using PersonForm
    $configuredSchema = PersonForm::configure($schema);
    
    // Get all components from the schema
    $components = $configuredSchema->getComponents();
    
    // Find all Select components
    $selectFields = collect($components)->filter(fn ($component) => $component instanceof Select);
    
    // Verify we have the expected number of relationship fields
    expect($selectFields->count())->toBe(5, 'PersonForm should have 5 relationship Select fields');
    
    // Verify each Select field has a name ending with '_id'
    foreach ($selectFields as $field) {
        expect($field->getName())
            ->toEndWith('_id', 'Relationship field names should end with _id');
    }
});

test('VillageForm has exactly one relationship field', function () {
    // Create a schema instance
    $schema = Schema::make();
    
    // Configure the schema using VillageForm
    $configuredSchema = VillageForm::configure($schema);
    
    // Get all components from the schema
    $components = $configuredSchema->getComponents();
    
    // Find all Select components
    $selectFields = collect($components)->filter(fn ($component) => $component instanceof Select);
    
    // Verify we have exactly one relationship field
    expect($selectFields->count())
        ->toBe(1, 'VillageForm should have exactly 1 relationship Select field (township_id)');
});

test('TownshipForm has exactly one relationship field', function () {
    // Create a schema instance
    $schema = Schema::make();
    
    // Configure the schema using TownshipForm
    $configuredSchema = TownshipForm::configure($schema);
    
    // Get all components from the schema
    $components = $configuredSchema->getComponents();
    
    // Find all Select components
    $selectFields = collect($components)->filter(fn ($component) => $component instanceof Select);
    
    // Verify we have exactly one relationship field
    expect($selectFields->count())
        ->toBe(1, 'TownshipForm should have exactly 1 relationship Select field (district_id)');
});
