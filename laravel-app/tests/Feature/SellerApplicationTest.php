<?php

namespace Tests\Feature;

use App\Filament\Pages\SellerApplications;
use App\Models\SellerApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SellerApplicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_submit_one_application_and_cannot_resubmit_while_pending(): void
    {
        $customer = User::factory()->create();
        $this->actingAs($customer)->get('/seller-application')->assertOk();

        $this->actingAs($customer)->post('/seller-application', $this->applicationData())
            ->assertRedirect('/seller-application')
            ->assertSessionHas('status');

        $application = SellerApplication::query()->sole();
        $this->assertSame('pending', $application->status);
        $this->assertSame(15.3694, $application->latitude);
        $this->assertSame(44.191, $application->longitude);
        $this->assertFalse($customer->fresh()->is_seller);

        $this->actingAs($customer)->from('/seller-application')->post('/seller-application', $this->applicationData([
            'shop_name' => 'متجر مختلف',
        ]))->assertRedirect('/seller-application')->assertSessionHasErrors('application');

        $this->assertSame(1, SellerApplication::query()->count());
        $this->assertSame('مشغل ريم', $application->fresh()->shop_name);
    }

    public function test_application_requires_valid_map_coordinates(): void
    {
        $customer = User::factory()->create();

        $this->actingAs($customer)->post('/seller-application', $this->applicationData([
            'latitude' => '91',
            'longitude' => '44.191',
        ]))->assertSessionHasErrors('latitude');

        $this->assertDatabaseCount('seller_applications', 0);
    }

    public function test_seller_can_submit_a_second_store_for_review(): void
    {
        $seller = User::factory()->create(['is_seller' => true]);
        $seller->sellerApplications()->create([
            ...$this->applicationData(),
            'store_slug' => 'first-workshop',
            'status' => 'approved',
        ]);

        $this->actingAs($seller)->get('/seller/stores/create')
            ->assertOk()
            ->assertSee('متجرًا جديدًا');

        $this->post('/seller/stores', $this->applicationData([
            'shop_name' => 'متجر ثان',
            'store_slug' => 'second-workshop',
        ]))->assertRedirect('/seller')
            ->assertSessionHas('status');

        $this->assertDatabaseCount('seller_applications', 2);
        $this->assertDatabaseHas('seller_applications', [
            'user_id' => $seller->id,
            'store_slug' => 'second-workshop',
            'status' => 'pending',
        ]);

        $this->from('/seller/stores/create')->post('/seller/stores', $this->applicationData([
            'shop_name' => 'متجر ثالث',
            'store_slug' => 'third-workshop',
        ]))->assertRedirect('/seller/stores/create')
            ->assertSessionHasErrors('application');

        $this->assertDatabaseCount('seller_applications', 2);
    }

    public function test_rejecting_an_additional_store_keeps_the_existing_seller_role(): void
    {
        $seller = User::factory()->create(['is_seller' => true]);
        $seller->sellerApplications()->create([
            ...$this->applicationData(),
            'store_slug' => 'approved-workshop',
            'status' => 'approved',
        ]);
        $additionalStore = $seller->sellerApplications()->create([
            ...$this->applicationData(['shop_name' => 'متجر ثان']),
            'store_slug' => 'pending-workshop',
            'status' => 'pending',
        ]);
        $admin = User::factory()->create(['is_admin' => true]);

        Livewire::actingAs($admin)
            ->test(SellerApplications::class)
            ->set('reason', 'البيانات غير مكتملة')
            ->call('reject', $additionalStore->id)
            ->assertHasNoErrors();

        $this->assertSame('rejected', $additionalStore->fresh()->status);
        $this->assertTrue($seller->fresh()->is_seller);
    }

    // يجهز بيانات طلب متجر موحدة للاختبارات ويقبل تعديلات الاختبار.
    private function applicationData(array $overrides = []): array
    {
        return array_merge([
            'shop_name' => 'مشغل ريم',
            'craft' => 'نسيج يدوي',
            'governorate' => 'أمانة العاصمة',
            'city' => 'صنعاء القديمة',
            'latitude' => '15.3694',
            'longitude' => '44.191',
            'about' => 'مشروع عائلي يصنع منتجات نسيجية يدوية بجودة محلية.',
            'phone' => '+967 700000000',
        ], $overrides);
    }
}
