<?php

namespace UserDiscounts\Services;

use Illuminate\Support\Facades\DB;
use UserDiscounts\Models\{
    Discount,
    UserDiscount,
    DiscountAudit
};
use UserDiscounts\Events\{
    DiscountAssigned,
    DiscountRevoked,
    DiscountApplied
};

class DiscountManager
{
    public function assign($user, Discount $discount)
    {
        UserDiscount::firstOrCreate([
            'user_id' => $user->id,
            'discount_id' => $discount->id
        ]);

        DiscountAudit::create([
            'user_id' => $user->id,
            'discount_id' => $discount->id,
            'action' => 'assigned'
        ]);

        event(new DiscountAssigned($user, $discount));
    }

    public function revoke($user, Discount $discount)
    {
        UserDiscount::where([
            'user_id' => $user->id,
            'discount_id' => $discount->id
        ])->delete();

        DiscountAudit::create([
            'user_id' => $user->id,
            'discount_id' => $discount->id,
            'action' => 'revoked'
        ]);

        event(new DiscountRevoked($user, $discount));
    }

    public function eligibleFor($user)
    {
        return Discount::where('active', true)
            ->where(function ($q) {
                $q->whereNull('expires_at')
                  ->orWhere('expires_at', '>', now());
            })
            ->get();
    }

    public function apply($user, int $amount)
    {
        return DB::transaction(function () use ($user, $amount) {

            $totalPercentage = 0;

            foreach ($this->eligibleFor($user) as $discount) {

                $pivot = UserDiscount::where([
                    'user_id' => $user->id,
                    'discount_id' => $discount->id
                ])->lockForUpdate()->first();

                if (!$pivot) continue;
                if ($pivot->usage_cap && $pivot->used >= $pivot->usage_cap) continue;

                $totalPercentage += $discount->percentage;
                $pivot->increment('used');

                DiscountAudit::create([
                    'user_id' => $user->id,
                    'discount_id' => $discount->id,
                    'action' => 'applied'
                ]);

                event(new DiscountApplied($user, $discount));
            }

            $totalPercentage = min(
                $totalPercentage,
                config('discounts.max_percentage_cap')
            );

            $discountAmount = ($amount * $totalPercentage) / 100;

            return match (config('discounts.rounding')) {
                'floor' => floor($amount - $discountAmount),
                'ceil'  => ceil($amount - $discountAmount),
                default => round($amount - $discountAmount),
            };
        });
    }
}
