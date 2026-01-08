<?php

namespace UserDiscounts\Events;

class DiscountRevoked
{
    public function __construct(
        public $user,
        public $discount
    ) {}
}
