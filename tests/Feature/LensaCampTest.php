<?php

namespace Tests\Feature;

use App\Models\Equipment;
use App\Models\Rental;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LensaCampTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_dashboard(): void
    {
        $this->get('/')->assertRedirect('/login');
    }

    public function test_login_and_register_views_are_standalone_calibrated_heritage_split_screens(): void
    {
        $loginResponse = $this->get('/login');
        $loginResponse->assertOk()
            ->assertSee('LensaCamp')
            ->assertSee('Fraunces')
            ->assertSee('Plus Jakarta Sans')
            ->assertSee('#231815')
            ->assertSee('#8B1E24')
            ->assertSee('#8EB4D6')
            ->assertSee('#F5EFC6')
            ->assertSee('#F8F3D4')
            ->assertDontSee('bg-white')
            ->assertDontSee('#FFFFFF')
            ->assertDontSee('Data Penyewaan')
            ->assertDontSee('@yield');

        $registerResponse = $this->get('/register');
        $registerResponse->assertOk()
            ->assertSee('LensaCamp')
            ->assertSee('Fraunces')
            ->assertSee('Plus Jakarta Sans')
            ->assertSee('#231815')
            ->assertSee('#8B1E24')
            ->assertSee('#8EB4D6')
            ->assertSee('#F5EFC6')
            ->assertSee('#F8F3D4')
            ->assertDontSee('bg-white')
            ->assertDontSee('#FFFFFF')
            ->assertDontSee('Data Penyewaan')
            ->assertDontSee('@yield');
    }

    public function test_user_can_register_logout_and_login_without_500_error(): void
    {
        $registerResponse = $this->post('/register', [
            'name' => 'Budi Santoso',
            'email' => 'budi@lensacamp.test',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $registerResponse->assertRedirect('/');
        $this->assertAuthenticated();

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();

        $failedLogin = $this->post('/login', [
            'email' => 'budi@lensacamp.test',
            'password' => 'wrong-password',
        ]);
        $failedLogin->assertSessionHasErrors('email');
        $this->assertGuest();

        $loginResponse = $this->post('/login', [
            'email' => 'budi@lensacamp.test',
            'password' => 'secret123',
        ]);
        $loginResponse->assertRedirect('/');
        $this->assertAuthenticated();
    }

    public function test_database_seeder_populates_twelve_catalog_items(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('equipments', 12);
        $this->assertDatabaseHas('equipments', [
            'code' => 'CAM-01',
            'name' => 'Sony Alpha A7 IV Mirrorless Body',
            'category' => 'Kamera',
            'price_per_day' => 250000,
            'stock' => 4,
        ]);
        $this->assertDatabaseHas('equipments', [
            'code' => 'AKS-02',
            'name' => 'DJI Ronin RS 3 Pro Gimbal Stabilizer',
            'category' => 'Aksesoris Outdoor',
            'price_per_day' => 140000,
            'stock' => 3,
        ]);
    }

    public function test_authenticated_user_can_view_dashboard_and_manage_equipments(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/')
            ->assertOk()
            ->assertSee('Abadikan Setiap')
            ->assertSee('Kategori Unggulan LensaCamp')
            ->assertSee('+ Booking Alat')
            ->assertSee('#8B1E24')
            ->assertSee('#3E2721')
            ->assertSee('#D4E4F2')
            ->assertSee('#EFE6B8')
            ->assertSee('#F8F3D4')
            ->assertSee('#8EB4D6')
            ->assertDontSee('bg-white')
            ->assertDontSee('#FFFFFF');

        $this->actingAs($user)
            ->get('/equipments/create')
            ->assertOk()
            ->assertSee('Tambah Alat Baru')
            ->assertSee('#EFE6B8')
            ->assertSee('#F8F3D4')
            ->assertDontSee('bg-white');

        $storeResponse = $this->actingAs($user)->post('/equipments', [
            'code' => 'CAM-09',
            'category' => 'Kamera',
            'name' => 'Sony Alpha A7S III',
            'price_per_day' => 320000,
            'stock' => 3,
        ]);

        $storeResponse->assertRedirect('/equipments');
        $this->assertDatabaseHas('equipments', [
            'code' => 'CAM-09',
            'name' => 'Sony Alpha A7S III',
            'stock' => 3,
        ]);

        $equipment = Equipment::where('code', 'CAM-09')->firstOrFail();

        $this->actingAs($user)
            ->get('/equipments?category=Kamera&search=A7S')
            ->assertOk()
            ->assertSee('Sony Alpha A7S III')
            ->assertSee('Sewa Unit')
            ->assertSee('#F8F3D4')
            ->assertSee('#8B1E24')
            ->assertSee('#8EB4D6')
            ->assertDontSee('bg-white');

        $this->actingAs($user)
            ->get("/equipments/{$equipment->id}/edit")
            ->assertOk()
            ->assertSee('Edit Peralatan')
            ->assertDontSee('bg-white');

        $this->actingAs($user)
            ->put("/equipments/{$equipment->id}", [
                'code' => 'CAM-09',
                'category' => 'Kamera',
                'name' => 'Sony Alpha A7 IV',
                'price_per_day' => 300000,
                'stock' => 4,
            ])
            ->assertRedirect('/equipments');

        $this->assertDatabaseHas('equipments', [
            'id' => $equipment->id,
            'name' => 'Sony Alpha A7 IV',
            'price_per_day' => 300000,
            'stock' => 4,
        ]);

        $this->actingAs($user)
            ->delete("/equipments/{$equipment->id}")
            ->assertRedirect('/equipments');

        $this->assertDatabaseMissing('equipments', ['id' => $equipment->id]);
    }

    public function test_rental_lifecycle_updates_stock_and_calculates_total_price(): void
    {
        $user = User::factory()->create();
        $equipment = Equipment::factory()->create([
            'price_per_day' => 150000,
            'stock' => 2,
        ]);

        $this->actingAs($user)
            ->get('/rentals/create?equipment_id='.$equipment->id)
            ->assertOk()
            ->assertSee('Live Interactive Calculator')
            ->assertSee($equipment->name)
            ->assertSee('#F8F3D4')
            ->assertSee('#8B1E24')
            ->assertSee('#8EB4D6')
            ->assertDontSee('bg-white');

        $rentalDate = '2026-12-16';
        $returnDate = '2026-12-19';

        $this->actingAs($user)
            ->post('/rentals', [
                'equipment_id' => $equipment->id,
                'rental_date' => $rentalDate,
                'return_date' => $returnDate,
            ])
            ->assertRedirect('/rentals');

        $this->assertDatabaseHas('rentals', [
            'user_id' => $user->id,
            'equipment_id' => $equipment->id,
            'total_price' => 450000,
            'status' => 'dipinjam',
        ]);
        $this->assertSame(1, $equipment->fresh()->stock);

        $rental = Rental::firstOrFail();

        $this->actingAs($user)
            ->get('/rentals?status=dipinjam')
            ->assertOk()
            ->assertSee($equipment->name)
            ->assertSee('Tandai Kembali')
            ->assertSee('#F8F3D4')
            ->assertDontSee('bg-white');

        $this->actingAs($user)
            ->patch("/rentals/{$rental->id}/return")
            ->assertRedirect('/rentals');

        $this->assertSame('dikembalikan', $rental->fresh()->status);
        $this->assertSame(2, $equipment->fresh()->stock);

        $this->actingAs($user)
            ->delete("/rentals/{$rental->id}")
            ->assertRedirect('/rentals');

        $this->assertDatabaseMissing('rentals', ['id' => $rental->id]);
    }
}
