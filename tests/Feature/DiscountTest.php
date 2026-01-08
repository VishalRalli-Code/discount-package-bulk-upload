<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use UserDiscounts\Models\Discount;
use UserDiscounts\Services\DiscountManager;

class DiscountTest extends TestCase
{
    use RefreshDatabase;

    public function test_discount_application_works()
    {
        $user = User::factory()->create();

        $discount = Discount::create([
            'code' => 'DISC10',
            'percentage' => 10,
            'active' => true
        ]);

        $manager = new DiscountManager();
        $manager->assign($user, $discount);

        $finalAmount = $manager->apply($user, 100);

        $this->assertEquals(90, $finalAmount);
    }
}
