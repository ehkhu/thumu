# Design Document

## Overview

This design document outlines the architecture and implementation approach for refactoring a FilamentPHP v4 application from a "people" management system to a "registration" management system. The refactoring involves renaming models, updating database schema, creating Filament Resources with proper form builders and table configurations, implementing Excel import/export functionality, and building dashboard widgets.

The system follows Laravel and FilamentPHP conventions, using Eloquent ORM for database operations, Filament's form and table builders for UI, and Spatie's SimpleExcel for import/export operations.

## Architecture

### Technology Stack

- **Framework**: Laravel 12.x
- **Admin Panel**: FilamentPHP v4.x
- **Database**: SQLite
- **Excel Processing**: Spatie SimpleExcel v3.8
- **Testing**: Pest PHP v4.x

### Application Structure

```
app/
├── Models/
│   ├── Registration.php (renamed from Person.php)
│   ├── District.php
│   ├── Township.php
│   ├── Village.php
│   ├── Ethnic.php
│   ├── Religion.php
│   ├── Education.php
│   ├── Position.php
│   └── User.php
├── Filament/
│   ├── Resources/
│   │   ├── RegistrationResource.php
│   │   ├── DistrictResource.php
│   │   ├── TownshipResource.php
│   │   ├── VillageResource.php
│   │   ├── EthnicResource.php
│   │   ├── ReligionResource.php
│   │   ├── EducationResource.php
│   │   ├── PositionResource.php
│   │   └── UserResource.php
│   └── Widgets/
│       └── RegistrationStatsWidget.php
├── Imports/
│   └── RegistrationImport.php
└── Exports/
    └── RegistrationExport.php
```

### Data Flow

1. **User Input** → Filament Form → Validation → Eloquent Model → SQLite Database
2. **Excel Import** → File Upload → Row Validation → Bulk Insert → Database
3. **Excel Export** → Query Builder → Data Transformation → Excel Generation → Download
4. **Dashboard** → Eloquent Queries → Aggregation → Widget Rendering

## Components and Interfaces

### 1. Registration Model

**Purpose**: Eloquent model representing a registration record with relationships to geographic and demographic entities.

**Key Methods**:
- `village()`: BelongsTo relationship to Village model
- `ethnic()`: BelongsTo relationship to Ethnic model
- `religion()`: BelongsTo relationship to Religion model
- `education()`: BelongsTo relationship to Education model
- `position()`: BelongsTo relationship to Position model

**Fillable Attributes**:
```php
[
    'name', 'age', 'registration_date', 'father_name',
    'village_id', 'ethnic_id', 'religion_id', 'education_id', 'position_id',
    'previous_occupation', 'height_feet', 'height_inches', 'tawai_number', 'birthmark'
]
```

### 2. RegistrationResource (Filament)

**Purpose**: Filament Resource providing CRUD interface for Registration model.

**Form Schema**:
- Text input for name (required)
- Number input for age (optional, 0-150)
- Date picker for registration_date (optional)
- Text input for father_name (optional)
- Cascading selects: District → Township → Village (village_id required)
- Select for ethnic_id (searchable, optional)
- Select for religion_id (searchable, optional)
- Select for education_id (searchable, optional)
- Select for position_id (searchable, optional)
- Text input for previous_occupation (optional)
- Number inputs for height_feet and height_inches (optional)
- Text input for tawai_number (optional)
- Textarea for birthmark (optional)

**Table Schema**:
- Columns: name, age, registration_date, village (relationship), ethnic (relationship)
- Filters: village, ethnic, religion, education, position
- Search: name, father_name, tawai_number
- Actions: View, Edit, Delete, Import, Export

**Cascading Select Implementation**:
```php
Select::make('district_id')
    ->relationship('village.township.district', 'name')
    ->live()
    ->afterStateUpdated(fn (Set $set) => $set('township_id', null)),

Select::make('township_id')
    ->relationship('village.township', 'name')
    ->options(fn (Get $get) => Township::where('district_id', $get('district_id'))->pluck('name', 'id'))
    ->live()
    ->afterStateUpdated(fn (Set $set) => $set('village_id', null)),

Select::make('village_id')
    ->relationship('village', 'name')
    ->options(fn (Get $get) => Village::where('township_id', $get('township_id'))->pluck('name', 'id'))
    ->required()
```

### 3. RegistrationImport

**Purpose**: Handle bulk import of registration data from Excel files.

**Key Methods**:
- `import($file)`: Main import method that processes Excel file
- Row validation using Laravel Validator
- Error collection and reporting

**Validation Rules**:
- name: required, string, max 255
- age: nullable, integer, 0-150
- registration_date: nullable, date
- village_id: required, exists in villages table
- ethnic_id, religion_id, education_id, position_id: nullable, exists in respective tables

### 4. RegistrationExport

**Purpose**: Generate Excel files containing registration data.

**Key Methods**:
- `collection()`: Returns collection of registrations with relationships loaded
- `headings()`: Defines Excel column headers
- `map()`: Transforms model data to array format with relationship names

**Export Columns**:
- ID, Name, Age, Registration Date, Father Name
- Village, Township, District
- Ethnic, Religion, Education, Position
- Previous Occupation, Height, Tawai Number, Birthmark

### 5. RegistrationStatsWidget

**Purpose**: Display registration statistics on dashboard.

**Statistics Displayed**:
- Total Registrations count
- Registrations by Village (top 5)
- Registrations by Ethnic Group
- Recent Registrations (last 30 days)

### 6. Reference Data Resources

**Purpose**: Filament Resources for managing lookup tables.

**Resources**:
- DistrictResource: Manage districts
- TownshipResource: Manage townships (with district relationship)
- VillageResource: Manage villages (with township relationship)
- EthnicResource: Manage ethnic groups
- ReligionResource: Manage religions
- EducationResource: Manage education levels
- PositionResource: Manage positions

### 7. UserResource

**Purpose**: Manage system users and authentication.

**Form Fields**:
- name (required)
- email (required, unique)
- password (required on create, optional on edit)
- email_verified_at (optional)

## Data Models

### Registration (Primary Entity)

```
registrations
├── id (primary key)
├── name (string, required)
├── age (integer, nullable)
├── registration_date (date, nullable)
├── father_name (string, nullable)
├── village_id (foreign key, required) → villages.id
├── ethnic_id (foreign key, nullable) → ethnics.id
├── religion_id (foreign key, nullable) → religions.id
├── education_id (foreign key, nullable) → education.id
├── position_id (foreign key, nullable) → positions.id
├── previous_occupation (string, nullable)
├── height_feet (integer, nullable)
├── height_inches (integer, nullable)
├── tawai_number (string, nullable)
├── birthmark (text, nullable)
├── created_at (timestamp)
└── updated_at (timestamp)
```

### Geographic Hierarchy

```
districts
├── id
├── name
└── timestamps

townships
├── id
├── name
├── district_id → districts.id
└── timestamps

villages
├── id
├── name
├── township_id → townships.id
└── timestamps
```

### Demographic Reference Data

```
ethnics, religions, education, positions
├── id
├── name
└── timestamps
```

### Relationships

- Registration belongsTo Village
- Village belongsTo Township
- Township belongsTo District
- Registration belongsTo Ethnic, Religion, Education, Position
- Village hasMany Registration
- Township hasMany Village
- District hasMany Township

## Correctness Properties

*A property is a characteristic or behavior that should hold true across all valid executions of a system-essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees.*


### Property Reflection

After reviewing the prework analysis, several properties can be consolidated to eliminate redundancy:

**Consolidations**:
1. Properties 2.4, 3.1, 3.3, 7.2, and 9.2 all test validation behavior - these can be combined into comprehensive validation properties
2. Properties 4.2 and 4.5 both test export data completeness - can be combined
3. Properties 6.3 and 6.4 both test table filtering/display - can be combined with 6.2
4. Properties 8.2 and 9.3 both test foreign key constraint behavior - can be combined
5. Properties 5.1 and 5.2 both test dashboard statistics accuracy - can be combined

### Core Properties

**Property 1: Cascading select filtering**
*For any* district selection, the available townships should only include those belonging to the selected district, and *for any* township selection, the available villages should only include those belonging to the selected township.
**Validates: Requirements 2.2**

**Property 2: Registration data persistence round-trip**
*For any* valid registration data, saving to the database and then retrieving should return equivalent data with all fields and relationships intact.
**Validates: Requirements 2.5**

**Property 3: Validation rejects invalid data**
*For any* registration data that violates validation rules (missing required fields, out-of-range values, invalid foreign keys), the system should reject the data and provide specific error messages indicating which fields are invalid.
**Validates: Requirements 2.4, 3.1, 3.3, 7.2, 9.2**

**Property 4: Import creates database records**
*For any* valid Excel row, importing should result in a corresponding database record with all fields correctly populated.
**Validates: Requirements 3.2**

**Property 5: Import summary accuracy**
*For any* import operation with N total rows, the count of successful imports plus failed imports should equal N.
**Validates: Requirements 3.5**

**Property 6: Export completeness**
*For any* registration record, the exported Excel row should contain all registration fields and human-readable relationship names (not IDs).
**Validates: Requirements 4.2, 4.5**

**Property 7: Export count matches query**
*For any* set of registrations (filtered or unfiltered), the number of rows in the exported Excel file should equal the number of registrations in the query result.
**Validates: Requirements 4.1, 4.4**

**Property 8: Dashboard statistics accuracy**
*For any* point in time, the total registration count displayed on the dashboard should equal the actual count in the database, and the sum of all grouped statistics should equal the total count.
**Validates: Requirements 5.1, 5.2**

**Property 9: Dashboard reflects data changes**
*For any* registration creation or deletion, the dashboard statistics should update to reflect the change (count increases by 1 after creation, decreases by 1 after deletion).
**Validates: Requirements 5.3**

**Property 10: Search filters correctly**
*For any* search term, all returned registration records should contain the search term in at least one of the searchable fields (name, father_name, tawai_number).
**Validates: Requirements 6.2**

**Property 11: Table filters match criteria**
*For any* filter applied (village, ethnic, religion, education, position), all returned registration records should match the filter criteria, and the table should display relationship names instead of IDs.
**Validates: Requirements 6.3, 6.4**

**Property 12: Sorting maintains order**
*For any* column used for sorting, the returned registration records should be ordered according to that column in the specified direction (ascending or descending).
**Validates: Requirements 6.5**

**Property 13: User update round-trip**
*For any* user, updating user information should persist the changes, and retrieving the user should return the updated data.
**Validates: Requirements 7.3**

**Property 14: User deletion removes record**
*For any* user, after deletion, querying for that user by ID should return null or throw a not found exception.
**Validates: Requirements 7.4**

**Property 15: Email uniqueness enforcement**
*For any* two user creation attempts with the same email address, the second attempt should fail with a validation error.
**Validates: Requirements 7.5**

**Property 16: Foreign key cascade and null behaviors**
*For any* registration with a village, deleting the village should cascade delete the registration. *For any* registration with an ethnic/religion/education/position, deleting the reference data should set the foreign key to null.
**Validates: Requirements 8.2, 9.3**

**Property 17: Reference data relationship display**
*For any* reference data record with relationships (e.g., Township with District), the table display should show the related entity name.
**Validates: Requirements 9.4**

## Error Handling

### Validation Errors

**Form Validation**:
- Required field violations: Display field-level error messages
- Data type mismatches: Show clear type expectations
- Range violations: Indicate acceptable ranges
- Foreign key violations: Explain which reference data is missing

**Import Validation**:
- Row-level errors: Collect all errors per row
- Batch error reporting: Provide summary with row numbers and error details
- Partial success handling: Complete successful imports, report failures

### Database Errors

**Foreign Key Constraints**:
- Cascade deletes: Warn users before deleting referenced entities
- Null-on-delete: Handle gracefully without user intervention
- Invalid references: Prevent creation with clear error messages

**Unique Constraints**:
- Email uniqueness: Display "Email already exists" message
- Provide suggestion to use different email or recover existing account

### File Processing Errors

**Excel Import**:
- Invalid file format: Reject with format requirements
- Missing columns: Specify required column names
- Encoding issues: Attempt UTF-8 conversion, report if fails

**Excel Export**:
- Large dataset handling: Implement chunking for memory efficiency
- File generation failures: Log error, display user-friendly message

## Testing Strategy

### Unit Testing

The system will use Pest PHP for unit testing. Unit tests will cover:

**Model Tests**:
- Relationship definitions (belongsTo, hasMany)
- Fillable attributes configuration
- Date casting behavior

**Validation Tests**:
- Specific edge cases (age = 0, age = 150, age = 151)
- Empty string vs null handling
- Special characters in text fields

**Import/Export Tests**:
- File format handling
- Error message formatting
- Summary calculation accuracy

### Property-Based Testing

The system will use Pest PHP with a property-based testing approach for comprehensive coverage. Property-based tests will:

**Configuration**:
- Use Pest's built-in dataset features for generating test data
- Run minimum 100 iterations per property test
- Generate random valid and invalid data for comprehensive coverage

**Test Tagging**:
- Each property-based test MUST include a comment with format: `// Feature: registration-system-refactor, Property {number}: {property_text}`
- Each correctness property MUST be implemented by a SINGLE property-based test

**Property Test Coverage**:

1. **Cascading Select Tests** (Property 1):
   - Generate random districts, townships, villages
   - Verify filtering logic at each level

2. **Round-Trip Tests** (Properties 2, 13):
   - Generate random registration data
   - Test save → retrieve → compare cycle

3. **Validation Tests** (Property 3):
   - Generate invalid data (missing required fields, out-of-range values)
   - Verify rejection and error messages

4. **Import Tests** (Properties 4, 5):
   - Generate random Excel data (valid and invalid rows)
   - Verify database records created and summary accuracy

5. **Export Tests** (Properties 6, 7):
   - Generate random registrations with relationships
   - Verify exported data completeness and count

6. **Dashboard Tests** (Properties 8, 9):
   - Generate random registration sets
   - Verify statistics accuracy and update behavior

7. **Search/Filter Tests** (Properties 10, 11, 12):
   - Generate random search terms and filter criteria
   - Verify result accuracy and sorting

8. **User Management Tests** (Properties 14, 15):
   - Generate random user data
   - Test deletion and uniqueness constraints

9. **Foreign Key Tests** (Property 16):
   - Generate related data structures
   - Test cascade and null-on-delete behaviors

### Integration Testing

Integration tests will verify:
- Filament Resource registration and discovery
- Form submission end-to-end flow
- Import/export actions through Filament UI
- Dashboard widget rendering with real data
- Navigation and authorization

### Test Data Generation

**Factories**:
- Create factories for all models (Registration, District, Township, Village, etc.)
- Use realistic fake data (Faker library)
- Maintain referential integrity in generated data

**Seeders**:
- Provide sample data for manual testing
- Include edge cases (registrations with all optional fields null, registrations with all fields populated)

## Implementation Notes

### Migration Strategy

1. Create new migration to rename `people` table to `registrations`
2. Update all foreign key references in related tables
3. Maintain backward compatibility during transition if needed

### Filament Resource Generation

Use Filament's resource generation commands:
```bash
php artisan make:filament-resource Registration --generate
```

Customize generated resources with:
- Proper form layouts (sections, columns)
- Table column configurations
- Filters and search configuration
- Custom actions for import/export

### Excel Import/Export Implementation

**Import Flow**:
1. User uploads file through Filament action
2. File validated for format and structure
3. Rows processed in chunks for memory efficiency
4. Validation errors collected per row
5. Successful rows inserted in batch
6. Summary displayed to user

**Export Flow**:
1. User triggers export action (optionally with filters)
2. Query built based on current table state
3. Data loaded with relationships (eager loading)
4. Transformed to array format with relationship names
5. Excel file generated using Spatie SimpleExcel
6. File downloaded to user's browser

### Performance Considerations

**Database Queries**:
- Use eager loading for relationships (`with()`)
- Implement pagination for large datasets
- Add indexes on frequently searched/filtered columns

**Dashboard Widgets**:
- Cache statistics for configurable duration
- Use efficient aggregation queries
- Implement lazy loading for widgets

**Import/Export**:
- Process files in chunks (1000 rows per chunk)
- Use database transactions for import atomicity
- Queue large exports for background processing

## Security Considerations

**Authentication**:
- All Filament routes protected by authentication middleware
- Use Laravel's built-in authentication system

**Authorization**:
- Implement Filament policies for resource access control
- Define user roles if needed (admin, viewer, editor)

**Data Validation**:
- Server-side validation for all inputs
- Sanitize user inputs to prevent XSS
- Use parameterized queries (Eloquent ORM) to prevent SQL injection

**File Upload Security**:
- Validate file types (only Excel/CSV)
- Limit file size (e.g., 10MB max)
- Scan uploaded files for malware if possible
- Store uploaded files outside web root

## Deployment Considerations

**Database**:
- SQLite file location and permissions
- Backup strategy for SQLite database
- Migration execution in production

**Environment Configuration**:
- Set appropriate APP_ENV and APP_DEBUG values
- Configure file upload limits in php.ini
- Set proper file permissions for storage directories

**Monitoring**:
- Log import/export operations
- Monitor database size growth
- Track failed validation attempts for security

## Future Enhancements

**Potential Features**:
- Bulk edit functionality for registrations
- Advanced reporting with charts and graphs
- Email notifications for import completion
- API endpoints for external integrations
- Multi-language support
- Audit trail for data changes
- Advanced search with multiple criteria
- Custom field configuration per deployment
