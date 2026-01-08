<?php

namespace UserDiscounts\Events;

class DiscountApplied
{
    public function __construct(
        public $user,
        public $discount
    ) {}
}
