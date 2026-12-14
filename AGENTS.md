# Project Guidelines — Odontología Univalle

## 1. Project Context

This is a dental appointment management system built with Laravel 13.

- PHP requirement: ^8.3.
- Laravel requirement: ^13.17.
- Testing framework: PHPUnit ^12.5.
- Code formatter: Laravel Pint.
- Database: MariaDB.
- The application source code lives at the repository root.

Always verify installed package versions before relying on version-specific APIs.

## 2. Language and Naming Conventions

- Use English for PHP classes, methods, variables, database tables, columns, routes and migration filenames.
- Use Laravel naming conventions.
- Use descriptive names for variables and methods.
- Keep user-facing interface text in Spanish.
- Follow the existing naming and formatting conventions in sibling files.
- Do not introduce duplicate application directories or a second Laravel installation.

## 3. Laravel Architecture

- Follow Laravel 13 conventions and use existing application patterns.
- Prefer Eloquent relationships over manual queries when appropriate.
- Use Form Requests for complex input validation.
- Use named routes and the route() helper for URL generation.
- Keep controllers focused on HTTP responsibilities.
- Put reusable business logic in services when appropriate.
- Use database transactions when an operation requires multiple related writes.
- Do not introduce new dependencies without explicit approval.
- Do not change existing dependencies without explicit approval.

## 4. Dental Application Domain

The application manages:

- Patients.
- Dentists and specialties.
- Offices.
- Treatments.
- Appointments and their statuses.
- Clinical records.
- Supplies and treatment supplies.

Preserve the existing database schema and model relationships unless a change is explicitly required.

### Appointment Booking Rules

The AppointmentBookingService is the central component for appointment booking operations.

- Use the service for booking, rescheduling and cancellation.
- Do not duplicate appointment conflict detection in controllers.
- Appointments must not overlap for the same patient, dentist or office.
- Use interval overlap logic, not only matching start times.
- Preserve the existing half-open interval convention.
- Preserve the established resource-locking order: Patient, Dentist, Office.
- Respect appointment statuses and their releases_slot behavior.
- Do not bypass service validations with direct model updates.

When modifying appointment logic, review the service and its feature tests first.

## 5. Database and Migrations

- Create migrations using Artisan.
- Use English names for migrations, tables and columns.
- Follow existing foreign key and deletion conventions.
- Consider historical records before deleting patients, dentists, offices or treatments.
- Prefer deactivation over physical deletion when records are referenced by historical appointments.
- Do not rename or rewrite existing migrations that may already have been executed without explicit approval.
- Do not run destructive database commands without explicit approval.

## 6. Testing

This project uses PHPUnit, not Pest.

- Create tests using `php artisan make:test`.
- Prefer feature tests for application workflows.
- Use factories when available.
- Test successful operations, validation failures and relevant edge cases.
- Run the narrowest relevant test suite after each change.
- Run the complete test suite before considering a substantial integration complete.

## Commands

Run the test suite:

```bash
php artisan test
php artisan test tests/Feature/AppointmentBookingServiceTest.php
```

Do not delete existing tests without explicit approval.

## 7. Code Formatting

After modifying PHP files, run:

```bash
vendor/bin/pint --dirty
```

Also verify:

```bash
git diff --check
```

## 8. Frontend

- Follow the existing Blade, CSS and JavaScript structure.
- Reuse existing layouts and components.
- Keep the interface consistent across modules.
- Do not introduce another CSS framework or frontend stack without approval.
- Build frontend assets when a frontend change requires it.

## 9. Artisan and Development Workflow

Prefer Artisan commands for generating Laravel files.

Examples:
`php artisan make:model`
`php artisan make:controller`
`php artisan make:request`
`php artisan make:migration`
`php artisan make:test`

Use --no-interaction when appropriate.

Before modifying a module, inspect its existing models, migrations, controllers, requests, routes, views and tests.

## 10. Git and Collaboration

- Work only on the requested branch.
- Do not overwrite another contributor's work without reviewing it.
- Inspect diffs before merging or cherry-picking.
- Avoid unrelated changes in feature commits.
- Never commit .env, credentials, generated dependencies or local database files.
- Preserve existing backups and branches during integration.
- Keep commits focused and descriptive.

## 11. Documentation

- Update existing documentation when an implementation changes documented behavior.
- Create new documentation files only when explicitly requested.
- Keep technical documentation consistent with the actual implementation.

## 12. Verification Before Completion

Before declaring a change complete:
1. Review the modified files.
2. Run the relevant PHPUnit tests.
3. Run Pint if PHP files changed.
4. Run git diff --check.
5. Review git status and the final diff.
6. Report any tests that could not be executed.
