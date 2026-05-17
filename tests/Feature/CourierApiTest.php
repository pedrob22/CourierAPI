<?php

namespace Tests\Feature;

use App\Models\Courier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourierApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_paginated_couriers_sorted_by_name_by_default()
    {
        Courier::factory()->create(['name' => 'Zaki', 'registered_at' => '2024-01-03']);
        Courier::factory()->create(['name' => 'Andi', 'registered_at' => '2024-01-02']);
        Courier::factory()->create(['name' => 'Budi', 'registered_at' => '2024-01-01']);

        $response = $this->getJson('/api/couriers?per_page=2');

        $response->assertOk()
            ->assertJsonPath('data.0.name', 'Andi')
            ->assertJsonPath('data.1.name', 'Budi')
            ->assertJsonPath('per_page', 2)
            ->assertJsonPath('total', 3);
    }

    public function test_index_supports_search_level_filter_and_sort_by_registered_date()
    {
        Courier::factory()->create([
            'name' => 'Budiono Hadi Agung',
            'level' => 2,
            'registered_at' => '2024-02-15',
        ]);
        Courier::factory()->create([
            'name' => 'Budi Santoso Agung',
            'level' => 3,
            'registered_at' => '2024-03-01',
        ]);
        Courier::factory()->create([
            'name' => 'Budi Santoso',
            'level' => 4,
            'registered_at' => '2024-04-01',
        ]);

        $response = $this->getJson('/api/couriers?search=budi+agung&level=2,3&sort=registered_at');

        $response->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.name', 'Budi Santoso Agung')
            ->assertJsonPath('data.1.name', 'Budiono Hadi Agung');
    }

    public function test_show_returns_a_single_courier()
    {
        $courier = Courier::factory()->create();

        $response = $this->getJson('/api/couriers/' . $courier->id);

        $response->assertOk()
            ->assertJsonPath('id', $courier->id)
            ->assertJsonPath('code', $courier->code)
            ->assertJsonPath('name', $courier->name);
    }

    public function test_store_validates_and_persists_courier_data()
    {
        $payload = [
            'code' => 'CR001',
            'name' => 'Budi Agung',
            'level' => 3,
            'phone' => '08123456789',
            'email' => 'budi@example.com',
            'vehicle_type' => 'Motorcycle',
            'plate_number' => 'B 1234 XYZ',
            'address' => 'Jakarta',
            'registered_at' => '2024-05-20',
            'is_active' => true,
            'notes' => 'Kurir area barat',
        ];

        $response = $this->postJson('/api/couriers', $payload);

        $response->assertCreated()
            ->assertJsonPath('code', 'CR001')
            ->assertJsonPath('name', 'Budi Agung')
            ->assertJsonPath('level', 3);

        $this->assertDatabaseHas('couriers', [
            'code' => 'CR001',
            'name' => 'Budi Agung',
            'level' => 3,
            'email' => 'budi@example.com',
        ]);
    }

    public function test_store_returns_validation_errors_for_invalid_payload()
    {
        $response = $this->postJson('/api/couriers', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors([
                'code',
                'name',
                'level',
                'phone',
                'registered_at',
                'is_active',
            ]);
    }

    public function test_update_validates_and_persists_changes()
    {
        $courier = Courier::factory()->create([
            'code' => 'CR100',
            'email' => 'lama@example.com',
            'level' => 1,
        ]);

        $payload = [
            'code' => 'CR100-UPDATED',
            'name' => 'Kurir Update',
            'level' => 5,
            'phone' => '08999888777',
            'email' => 'baru@example.com',
            'vehicle_type' => 'Van',
            'plate_number' => 'B 9999 AAA',
            'address' => 'Bandung',
            'registered_at' => '2024-06-10',
            'is_active' => false,
            'notes' => 'Status diperbarui',
        ];

        $response = $this->putJson('/api/couriers/' . $courier->id, $payload);

        $response->assertOk()
            ->assertJsonPath('code', 'CR100-UPDATED')
            ->assertJsonPath('level', 5)
            ->assertJsonPath('is_active', false);

        $this->assertDatabaseHas('couriers', [
            'id' => $courier->id,
            'code' => 'CR100-UPDATED',
            'email' => 'baru@example.com',
            'level' => 5,
        ]);
    }

    public function test_update_returns_validation_errors_for_invalid_payload()
    {
        $courier = Courier::factory()->create();

        $response = $this->putJson('/api/couriers/' . $courier->id, [
            'code' => '',
            'name' => '',
            'level' => 9,
            'phone' => '',
            'email' => 'email-tidak-valid',
            'registered_at' => 'tanggal-salah',
            'is_active' => 'bukan-boolean',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors([
                'code',
                'name',
                'level',
                'phone',
                'email',
                'registered_at',
                'is_active',
            ]);
    }

    public function test_destroy_deletes_courier_from_database()
    {
        $courier = Courier::factory()->create();

        $response = $this->deleteJson('/api/couriers/' . $courier->id);

        $response->assertNoContent();
        $this->assertDatabaseMissing('couriers', [
            'id' => $courier->id,
        ]);
    }
}
