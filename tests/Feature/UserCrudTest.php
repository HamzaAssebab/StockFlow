<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function validData(array $overrides = []): array
    {
        return array_merge([
            'first_name' => 'Sara',
            'last_name' => 'Alami',
            'birth_date' => '1995-04-12',
            'sex' => 'f',
            'email' => 'sara@example.com',
            'phone' => '0612345678',
        ], $overrides);
    }

    public function test_pages_are_displayed(): void
    {
        $this->get(route('users.index'))->assertOk()->assertSee('Aucun utilisateur trouvé');

        $user = User::factory()->create();

        $this->get(route('users.index'))->assertOk()->assertSee($user->email);
        $this->get(route('users.create'))->assertOk();
        $this->get(route('users.show', $user))->assertOk()->assertSee('Magasinier')->assertSee('Inactif');
        $this->get(route('users.edit', $user))->assertOk()->assertSee($user->email);
    }

    public function test_age_is_calculated_from_the_birth_date(): void
    {
        $this->travelTo('2027-01-02');

        $hadBirthday = User::factory()->create(['birth_date' => '1997-01-02']);
        $beforeBirthday = User::factory()->create(['birth_date' => '1997-01-03']);

        $this->assertSame(30, $hadBirthday->age);
        $this->assertSame(29, $beforeBirthday->age);
        $this->get(route('users.show', $hadBirthday))->assertSee('30 ans');
    }

    public function test_index_is_paginated(): void
    {
        User::factory(11)->create();

        $this->get(route('users.index'))->assertViewHas('users', fn ($users) => $users->count() === 10);
        $this->get(route('users.index', ['page' => 2]))->assertViewHas('users', fn ($users) => $users->count() === 1);
    }

    public function test_store_forces_role_and_inactive_status_and_saves_the_password(): void
    {
        $response = $this->post(route('users.store'), $this->validData([
            'role' => 'admin',
            'is_active' => '1',
        ]));

        $response->assertRedirect(route('users.create'))->assertSessionHas('success');

        $user = User::firstOrFail();
        $this->assertSame(UserRole::Worker, $user->role);
        $this->assertFalse($user->is_active);
        $this->assertTrue(Hash::check(session('employee-credentials')['password'], $user->password));
    }

    public function test_store_rejects_invalid_data(): void
    {
        $this->post(route('users.store'), [])
            ->assertSessionHasErrors(['first_name', 'last_name', 'birth_date', 'sex', 'email', 'phone']);

        $this->assertDatabaseEmpty('users');
    }

    public function test_update_keeps_own_email_and_ignores_role_and_status(): void
    {
        $user = User::factory()->create(['email' => 'sara@example.com', 'phone' => '0612345678']);

        $this->put(route('users.update', $user), $this->validData([
            'first_name' => 'Salma',
            'role' => 'admin',
            'is_active' => '1',
        ]))->assertRedirect(route('users.index'))->assertSessionHas('success');

        $user->refresh();
        $this->assertSame('Salma', $user->first_name);
        $this->assertSame(UserRole::Worker, $user->role);
        $this->assertFalse($user->is_active);
    }

    public function test_update_rejects_email_and_phone_of_another_user(): void
    {
        $other = User::factory()->create();
        $user = User::factory()->create();

        $this->put(route('users.update', $user), $this->validData([
            'email' => $other->email,
            'phone' => $other->phone,
        ]))->assertSessionHasErrors(['email', 'phone']);
    }

    public function test_destroy_soft_deletes_the_user(): void
    {
        $user = User::factory()->create();

        $this->delete(route('users.destroy', $user))->assertRedirect(route('users.index'));

        $this->assertSoftDeleted($user);
        $this->get(route('users.show', $user))->assertNotFound();
    }

    public function test_trashed_page_only_lists_deleted_users(): void
    {
        $this->get(route('users.trashed'))->assertOk()->assertSee('Aucun utilisateur supprimé');

        $active = User::factory()->create();
        $deleted = User::factory()->create();
        $deleted->delete();

        $this->get(route('users.trashed'))
            ->assertOk()
            ->assertSee($deleted->email)
            ->assertDontSee($active->email);
    }

    public function test_deleted_user_can_be_restored(): void
    {
        $user = User::factory()->create();
        $user->delete();

        $this->patch(route('users.restore', $user))
            ->assertRedirect(route('users.trashed'))
            ->assertSessionHas('success');

        $this->assertNotSoftDeleted($user);
    }

    public function test_deleted_user_can_be_permanently_deleted(): void
    {
        $user = User::factory()->create();
        $user->delete();

        $this->delete(route('users.force-delete', $user))
            ->assertRedirect(route('users.trashed'))
            ->assertSessionHas('success');

        $this->assertModelMissing($user);
    }

    public function test_active_user_cannot_be_permanently_deleted(): void
    {
        $user = User::factory()->create();

        $this->delete(route('users.force-delete', $user))->assertNotFound();

        $this->assertModelExists($user);
    }

    public function test_user_with_orders_cannot_be_permanently_deleted(): void
    {
        $user = User::factory()->create();
        $supplier = Supplier::create(['name' => 'Fournisseur']);
        DB::table('orders')->insert([
            'supplier_id' => $supplier->id,
            'user_id' => $user->id,
            'order_number' => 'CMD-1',
            'order_date' => '2027-01-02',
        ]);
        $user->delete();

        $this->get(route('users.trashed'))->assertOk()->assertSee('Suppression définitive impossible');
        $this->delete(route('users.force-delete', $user))
            ->assertRedirect(route('users.trashed'))
            ->assertSessionHas('failure');

        $this->assertSoftDeleted($user);
    }

    public function test_role_can_be_changed(): void
    {
        $user = User::factory()->create();

        $this->patch(route('users.update-role', $user), ['role' => 'stock_manager'])
            ->assertRedirect(route('users.show', $user))
            ->assertSessionHas('success');

        $this->assertSame(UserRole::StockManager, $user->refresh()->role);
    }

    public function test_invalid_role_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->from(route('users.show', $user))
            ->followingRedirects()
            ->patch(route('users.update-role', $user), ['role' => 'boss'])
            ->assertSee('Le rôle choisi est invalide.')
            ->assertSee('data-show-on-load');

        $this->assertSame(UserRole::Worker, $user->refresh()->role);
    }

    public function test_status_can_be_toggled(): void
    {
        $user = User::factory()->create();

        $this->patch(route('users.toggle-status', $user))
            ->assertRedirect(route('users.show', $user))
            ->assertSessionHas('success', "L'utilisateur a été activé avec succès.");
        $this->assertTrue($user->refresh()->is_active);

        $this->patch(route('users.toggle-status', $user))
            ->assertSessionHas('success', "L'utilisateur a été désactivé avec succès.");
        $this->assertFalse($user->refresh()->is_active);
    }
}
