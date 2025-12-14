<?php

namespace Tests\Feature\Admin;

use App\Models\Athlete;
use App\Models\Belt;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BeltManagementTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function coach(): User
    {
        return User::factory()->create(['role' => 'pelatih']);
    }

    public function test_non_admin_cannot_access_belts(): void
    {
        $user = $this->coach();

        $this->actingAs($user)
            ->get(route('admin.belts.index'))
            ->assertStatus(403);
    }

    public function test_admin_can_view_index_page(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->get(route('admin.belts.index'))
            ->assertOk()
            ->assertSee('Data Tingkatan Sabuk');
    }

    public function test_admin_can_list_belts_as_datatables_json(): void
    {
        $admin = $this->admin();
        $belts = Belt::factory()->count(3)->create();

        $response = $this->actingAs($admin)
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->get(route('admin.belts.index'))
            ->assertOk();

        $data = $response->json('data');
        $this->assertIsArray($data);
        // Assert at least the created belts are represented
        $names = array_map(fn ($row) => $row['name'] ?? null, $data);
        foreach ($belts as $belt) {
            $this->assertContains($belt->name, $names);
        }
    }

    public function test_admin_can_create_belt(): void
    {
        $admin = $this->admin();

        $payload = [
            'name' => 'Sabuk Putih',
            'level_order' => 1,
        ];

        $this->actingAs($admin)
            ->post(route('admin.belts.store'), $payload)
            ->assertRedirect(route('admin.belts.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('belts', $payload);
    }

    public function test_store_validates_unique_constraints(): void
    {
        $admin = $this->admin();
        Belt::factory()->create(['name' => 'Sabuk Kuning', 'level_order' => 2]);

        $this->actingAs($admin)
            ->from(route('admin.belts.create'))
            ->post(route('admin.belts.store'), [
                'name' => 'Sabuk Kuning',
                'level_order' => 2,
            ])
            ->assertSessionHasErrors(['name', 'level_order']);
    }

    public function test_admin_can_update_belt(): void
    {
        $admin = $this->admin();
        $belt = Belt::factory()->create([
            'name' => 'Sabuk Hijau',
            'level_order' => 3,
        ]);

        $this->actingAs($admin)
            ->put(route('admin.belts.update', $belt), [
                'name' => 'Sabuk Hijau Polos',
                'level_order' => 4,
            ])
            ->assertRedirect(route('admin.belts.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('belts', [
            'id' => $belt->id,
            'name' => 'Sabuk Hijau Polos',
            'level_order' => 4,
        ]);
    }

    public function test_update_validates_uniques_against_others(): void
    {
        $admin = $this->admin();
        $beltA = Belt::factory()->create(['name' => 'Sabuk Merah', 'level_order' => 5]);
        $beltB = Belt::factory()->create(['name' => 'Sabuk Biru', 'level_order' => 6]);

        $this->actingAs($admin)
            ->from(route('admin.belts.edit', $beltB))
            ->put(route('admin.belts.update', $beltB), [
                'name' => $beltA->name, // duplicate name
                'level_order' => $beltA->level_order, // duplicate order
            ])
            ->assertSessionHasErrors(['name', 'level_order']);
    }

    public function test_admin_can_delete_unused_belt(): void
    {
        $admin = $this->admin();
        $belt = Belt::factory()->create();

        $this->actingAs($admin)
            ->delete(route('admin.belts.destroy', $belt))
            ->assertRedirect(route('admin.belts.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('belts', ['id' => $belt->id]);
    }

    public function test_delete_is_blocked_when_belt_is_in_use_by_athlete(): void
    {
        $admin = $this->admin();
        $belt = Belt::factory()->create();

        // Create an athlete using this belt
        $athleteUser = User::factory()->create(['role' => 'atlet']);
        Athlete::query()->create([
            'user_id' => $athleteUser->id,
            'current_belt_id' => $belt->id,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->from(route('admin.belts.index'))
            ->delete(route('admin.belts.destroy', $belt))
            ->assertRedirect() // back to previous
            ->assertSessionHas('error');

        // Belt should still exist
        $this->assertDatabaseHas('belts', ['id' => $belt->id]);
    }
}
