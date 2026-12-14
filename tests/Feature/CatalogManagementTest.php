<?php

namespace Tests\Feature;

use App\Models\Dentist;
use App\Models\Office;
use App\Models\Specialty;
use App\Models\Treatment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_authorized_roles_can_view_catalogs(): void
    {
        foreach ([
            User::ROLE_ADMIN,
            User::ROLE_RECEPTION,
            User::ROLE_DENTIST,
        ] as $role) {
            $user = $this->userWithRole($role);

            foreach ([
                'dentists.index',
                'specialties.index',
                'offices.index',
                'treatments.index',
            ] as $route) {
                $this->actingAs($user)
                    ->get(route($route))
                    ->assertOk();
            }
        }
    }

    public function test_admin_can_access_catalog_creation_forms(): void
    {
        $user = $this->userWithRole(User::ROLE_ADMIN);

        foreach ([
            'dentists.create',
            'specialties.create',
            'offices.create',
            'treatments.create',
        ] as $route) {
            $this->actingAs($user)
                ->get(route($route))
                ->assertOk();
        }
    }

    public function test_reception_can_access_catalog_creation_forms(): void
    {
        $user = $this->userWithRole(User::ROLE_RECEPTION);

        foreach ([
            'dentists.create',
            'specialties.create',
            'offices.create',
            'treatments.create',
        ] as $route) {
            $this->actingAs($user)
                ->get(route($route))
                ->assertOk();
        }
    }

    public function test_dentists_cannot_access_catalog_management_routes(): void
    {
        $user = $this->userWithRole(User::ROLE_DENTIST);

        $dentist = Dentist::query()->create([
            'first_name' => 'Ana',
            'last_name' => 'Prueba',
            'professional_license' => 'LIC-CATALOG-TEST',
        ]);

        $specialty = Specialty::query()->create([
            'name' => 'Ortodoncia',
        ]);

        $office = Office::query()->create([
            'number' => 'CONS-CATALOG-TEST',
        ]);

        $treatment = Treatment::query()->create([
            'name' => 'Limpieza de prueba',
            'base_price' => 50000,
        ]);

        $routes = [
            ['get', route('dentists.create')],
            ['get', route('dentists.edit', $dentist)],
            ['post', route('dentists.store')],
            ['put', route('dentists.update', $dentist)],
            ['delete', route('dentists.destroy', $dentist)],

            ['get', route('specialties.create')],
            ['get', route('specialties.edit', $specialty)],
            ['post', route('specialties.store')],
            ['put', route('specialties.update', $specialty)],
            ['delete', route('specialties.destroy', $specialty)],

            ['get', route('offices.create')],
            ['get', route('offices.edit', $office)],
            ['post', route('offices.store')],
            ['put', route('offices.update', $office)],
            ['delete', route('offices.destroy', $office)],

            ['get', route('treatments.create')],
            ['get', route('treatments.edit', $treatment)],
            ['post', route('treatments.store')],
            ['put', route('treatments.update', $treatment)],
            ['delete', route('treatments.destroy', $treatment)],
        ];

        foreach ($routes as [$method, $url]) {
            $this->actingAs($user)
                ->call($method, $url)
                ->assertForbidden();
        }
    }

    public function test_guests_cannot_access_catalogs(): void
    {
        foreach ([
            'dentists.index',
            'specialties.index',
            'offices.index',
            'treatments.index',
        ] as $route) {
            $this->get(route($route))
                ->assertRedirect(route('login'));
        }
    }

    public function test_reception_can_create_and_update_catalog_records(): void
    {
        $user = $this->userWithRole(User::ROLE_RECEPTION);

        $specialty = Specialty::query()->create([
            'name' => 'Ortodoncia',
        ]);

        $this->actingAs($user)
            ->post(route('dentists.store'), [
                'first_name' => 'Laura',
                'last_name' => 'Gomez',
                'professional_license' => 'LIC-CRUD-001',
                'email' => 'laura@example.com',
                'specialties' => [$specialty->id],
            ])
            ->assertRedirect(route('dentists.index'));

        $dentist = Dentist::query()
            ->where('professional_license', 'LIC-CRUD-001')
            ->firstOrFail();

        $this->assertDatabaseHas('dentist_specialty', [
            'dentist_id' => $dentist->id,
            'specialty_id' => $specialty->id,
        ]);

        $this->actingAs($user)
            ->put(route('dentists.update', $dentist), [
                'first_name' => 'Laura Maria',
                'last_name' => 'Gomez',
                'professional_license' => 'LIC-CRUD-001',
                'email' => 'laura@example.com',
                'specialties' => [$specialty->id],
                'is_active' => '1',
            ])
            ->assertRedirect(route('dentists.index'));

        $this->assertDatabaseHas('dentists', [
            'id' => $dentist->id,
            'first_name' => 'Laura Maria',
        ]);

        $this->actingAs($user)
            ->post(route('specialties.store'), [
                'name' => 'Endodoncia',
                'description' => 'Tratamientos de conductos.',
            ])
            ->assertRedirect(route('specialties.index'));

        $newSpecialty = Specialty::query()
            ->where('name', 'Endodoncia')
            ->firstOrFail();

        $this->actingAs($user)
            ->put(route('specialties.update', $newSpecialty), [
                'name' => 'Endodoncia avanzada',
                'description' => 'Tratamientos especializados.',
            ])
            ->assertRedirect(route('specialties.index'));

        $this->assertDatabaseHas('specialties', [
            'id' => $newSpecialty->id,
            'name' => 'Endodoncia avanzada',
        ]);

        $this->actingAs($user)
            ->post(route('offices.store'), [
                'number' => 'CONS-CRUD-001',
                'location' => 'Bloque A',
            ])
            ->assertRedirect(route('offices.index'));

        $office = Office::query()
            ->where('number', 'CONS-CRUD-001')
            ->firstOrFail();

        $this->actingAs($user)
            ->put(route('offices.update', $office), [
                'number' => 'CONS-CRUD-001',
                'location' => 'Bloque B',
                'is_active' => '1',
            ])
            ->assertRedirect(route('offices.index'));

        $this->assertDatabaseHas('offices', [
            'id' => $office->id,
            'location' => 'Bloque B',
        ]);

        $this->actingAs($user)
            ->post(route('treatments.store'), [
                'name' => 'Limpieza dental',
                'description' => 'Profilaxis dental.',
                'base_price' => '85000.00',
                'estimated_duration_minutes' => 45,
            ])
            ->assertRedirect(route('treatments.index'));

        $treatment = Treatment::query()
            ->where('name', 'Limpieza dental')
            ->firstOrFail();

        $this->actingAs($user)
            ->put(route('treatments.update', $treatment), [
                'name' => 'Limpieza dental',
                'description' => 'Profilaxis y control.',
                'base_price' => '95000.00',
                'estimated_duration_minutes' => 50,
                'is_active' => '1',
            ])
            ->assertRedirect(route('treatments.index'));

        $this->assertDatabaseHas('treatments', [
            'id' => $treatment->id,
            'base_price' => '95000.00',
            'estimated_duration_minutes' => 50,
        ]);
    }

    public function test_catalog_deactivation_preserves_records(): void
    {
        $user = $this->userWithRole(User::ROLE_RECEPTION);

        $dentist = Dentist::query()->create([
            'first_name' => 'Carlos',
            'last_name' => 'Perez',
            'professional_license' => 'LIC-DEACTIVATE-001',
        ]);

        $office = Office::query()->create([
            'number' => 'CONS-DEACTIVATE-001',
        ]);

        $treatment = Treatment::query()->create([
            'name' => 'Tratamiento de prueba',
            'base_price' => 50000,
        ]);

        $this->actingAs($user)
            ->delete(route('dentists.destroy', $dentist))
            ->assertRedirect(route('dentists.index'));

        $this->actingAs($user)
            ->delete(route('offices.destroy', $office))
            ->assertRedirect(route('offices.index'));

        $this->actingAs($user)
            ->delete(route('treatments.destroy', $treatment))
            ->assertRedirect(route('treatments.index'));

        $this->assertDatabaseHas('dentists', [
            'id' => $dentist->id,
            'is_active' => false,
        ]);

        $this->assertDatabaseHas('offices', [
            'id' => $office->id,
            'is_active' => false,
        ]);

        $this->assertDatabaseHas('treatments', [
            'id' => $treatment->id,
            'is_active' => false,
        ]);
    }

    public function test_specialty_cannot_be_deleted_while_dentists_are_associated(): void
    {
        $user = $this->userWithRole(User::ROLE_RECEPTION);

        $specialty = Specialty::query()->create([
            'name' => 'Periodoncia',
        ]);

        $dentist = Dentist::query()->create([
            'first_name' => 'Maria',
            'last_name' => 'Lopez',
            'professional_license' => 'LIC-SPECIALTY-001',
        ]);

        $dentist->specialties()->attach($specialty);

        $this->actingAs($user)
            ->delete(route('specialties.destroy', $specialty))
            ->assertRedirect(route('specialties.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('specialties', [
            'id' => $specialty->id,
        ]);

        $this->assertDatabaseHas('dentist_specialty', [
            'dentist_id' => $dentist->id,
            'specialty_id' => $specialty->id,
        ]);
    }

    public function test_specialty_without_dentists_can_be_deleted(): void
    {
        $user = $this->userWithRole(User::ROLE_ADMIN);

        $specialty = Specialty::query()->create([
            'name' => 'Radiología oral',
        ]);

        $this->actingAs($user)
            ->delete(route('specialties.destroy', $specialty))
            ->assertRedirect(route('specialties.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('specialties', [
            'id' => $specialty->id,
        ]);
    }

    private function userWithRole(string $role): User
    {
        $user = User::factory()->create();

        $user->forceFill([
            'role' => $role,
        ])->save();

        return $user;
    }
}
