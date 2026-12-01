<?php

namespace Tests\Feature;

use App\Models\Address;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AddressLocationTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_save_an_address_with_precise_coordinates(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)->get('/account/addresses')
            ->assertOk()
            ->assertSee('data-location-picker', false);

        $this->actingAs($customer)->post('/account/addresses', [
            'label' => 'المنزل',
            'governorate' => 'أمانة العاصمة',
            'city' => 'معين',
            'district' => 'حدة',
            'landmark' => 'بجوار السوق',
            'phone' => '+967 700000000',
            'latitude' => '15.3694',
            'longitude' => '44.191',
        ])->assertRedirect('/account/addresses')->assertSessionHasNoErrors();

        $address = Address::query()->sole();
        $this->assertSame(15.3694, $address->latitude);
        $this->assertSame(44.191, $address->longitude);
    }

    public function test_customer_cannot_save_an_address_without_map_coordinates(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)->post('/account/addresses', [
            'label' => 'المنزل',
            'governorate' => 'أمانة العاصمة',
            'city' => 'معين',
            'district' => 'حدة',
            'landmark' => 'بجوار السوق',
            'phone' => '+967 700000000',
        ])->assertSessionHasErrors(['latitude', 'longitude']);

        $this->assertDatabaseCount('addresses', 0);
    }
}
