# Implementation Plan

- [x] 1. Rename Person model to Registration and update database schema





  - Rename `app/Models/Person.php` to `app/Models/Registration.php`
  - Update class name and namespace
  - Create migration to rename `people` table to `registrations`
  - Update all relationship methods in related models (Village, etc.)
  - _Requirements: 1.1, 1.2, 1.5_

- [x] 1.1 Write property test for foreign key cascade and null behaviors


  - **Property 16: Foreign key cascade and null behaviors**
  - **Validates: Requirements 8.2, 9.3**

- [x] 2. Create and configure RegistrationResource in Filament





  - Generate Filament Resource for Registration model
  - Configure form schema with all fields (name, age, registration_date, etc.)
  - Implement cascading select fields for District → Township → Village
  - Add searchable select fields for Ethnic, Religion, Education, Position
  - Configure validation rules on form fields
  - _Requirements: 2.1, 2.2, 2.3, 2.4_

- [x] 2.1 Write property test for cascading select filtering


  - **Property 1: Cascading select filtering**
  - **Validates: Requirements 2.2**

- [x] 2.2 Write property test for registration data persistence round-trip


  - **Property 2: Registration data persistence round-trip**
  - **Validates: Requirements 2.5**

- [x] 2.3 Write property test for validation rejects invalid data


  - **Property 3: Validation rejects invalid data**
  - **Validates: Requirements 2.4, 3.1, 3.3, 7.2, 9.2**

- [x] 3. Configure RegistrationResource table and filters





  - Define table columns (name, age, registration_date, village, ethnic)
  - Configure relationship columns to display names instead of IDs
  - Add filters for village, ethnic, religion, education, position
  - Configure search functionality for name, father_name, tawai_number
  - Add sorting capabilities for all columns
  - _Requirements: 6.1, 6.2, 6.3, 6.4, 6.5_

- [x] 3.1 Write property test for search filters correctly


  - **Property 10: Search filters correctly**
  - **Validates: Requirements 6.2**

- [x] 3.2 Write property test for table filters match criteria


  - **Property 11: Table filters match criteria**
  - **Validates: Requirements 6.3, 6.4**

- [x] 3.3 Write property test for sorting maintains order


  - **Property 12: Sorting maintains order**
  - **Validates: Requirements 6.5**

- [x] 4. Implement Excel import functionality



  - Rename `app/Imports/PersonImport.php` to `app/Imports/RegistrationImport.php`
  - Update import class to use Registration model
  - Implement row-by-row validation with error collection
  - Add batch insert for successful rows
  - Create Filament action for file upload and import
  - Display import summary (successful/failed counts) to user
  - _Requirements: 3.1, 3.2, 3.3, 3.4, 3.5_

- [x] 4.1 Write property test for import creates database records


  - **Property 4: Import creates database records**
  - **Validates: Requirements 3.2**

- [x] 4.2 Write property test for import summary accuracy



  - **Property 5: Import summary accuracy**
  - **Validates: Requirements 3.5**

- [x] 5. Implement Excel export functionality





  - Create `app/Exports/RegistrationExport.php` class
  - Implement collection method with eager loading of relationships
  - Define headings for Excel columns
  - Implement map method to transform data with relationship names
  - Create Filament action for export
  - Handle filtered exports (export only visible/filtered records)
  - _Requirements: 4.1, 4.2, 4.3, 4.4, 4.5_

- [x] 5.1 Write property test for export completeness


  - **Property 6: Export completeness**
  - **Validates: Requirements 4.2, 4.5**

- [x] 5.2 Write property test for export count matches query


  - **Property 7: Export count matches query**
  - **Validates: Requirements 4.1, 4.4**

- [x] 6. Update RegistrationStatsWidget for dashboard





  - Update widget to use Registration model instead of Person
  - Implement statistics: total registrations, by village, by ethnic group
  - Add recent registrations count (last 30 days)
  - Configure widget display with icons and colors
  - Implement caching for performance
  - _Requirements: 5.1, 5.2, 5.3_

- [x] 6.1 Write property test for dashboard statistics accuracy


  - **Property 8: Dashboard statistics accuracy**
  - **Validates: Requirements 5.1, 5.2**

- [x] 6.2 Write property test for dashboard reflects data changes

  - **Property 9: Dashboard reflects data changes**
  - **Validates: Requirements 5.3**

- [ ] 7. Create Filament Resources for reference data










  - Create DistrictResource with form and table configuration
  - Create TownshipResource with District relationship select
  - Create VillageResource with Township relationship select
  - Create EthnicResource with basic form and table
  - Create ReligionResource with basic form and table
  - Create EducationResource with basic form and table
  - Create PositionResource with basic form and table
  - Configure navigation groups for organization
  - _Requirements: 9.1, 9.2, 9.3, 9.4_

- [x] 7.1 Write property test for reference data relationship display




  - **Property 17: Reference data relationship display**
  - **Validates: Requirements 9.4**

- [ ] 8. Create UserResource for user management
  - Generate Filament Resource for User model
  - Configure form with name, email, password fields
  - Implement password hashing on create/update
  - Add email uniqueness validation
  - Configure table with user information columns
  - Add delete functionality with confirmation
  - _Requirements: 7.1, 7.2, 7.3, 7.4, 7.5_

- [ ] 8.1 Write property test for user update round-trip
  - **Property 13: User update round-trip**
  - **Validates: Requirements 7.3**

- [ ] 8.2 Write property test for user deletion removes record
  - **Property 14: User deletion removes record**
  - **Validates: Requirements 7.4**

- [ ] 8.3 Write property test for email uniqueness enforcement
  - **Property 15: Email uniqueness enforcement**
  - **Validates: Requirements 7.5**

- [ ] 9. Update navigation and panel configuration
  - Update AdminPanelProvider navigation groups
  - Change "People Management" to "Registration Management"
  - Organize resources into logical groups (Locations, Reference Data, Registration Management, User Management)
  - Configure appropriate icons for each resource
  - Set resource sort orders for menu display
  - _Requirements: 10.4_

- [ ] 10. Create model factories for testing



  - Create RegistrationFactory with realistic fake data
  - Create factories for District, Township, Village
  - Create factories for Ethnic, Religion, Education, Position
  - Ensure factories maintain referential integrity
  - Configure factory relationships (Village → Township → District)
  - _Requirements: Testing support_

- [ ] 11. Checkpoint - Ensure all tests pass
  - Ensure all tests pass, ask the user if questions arise.
