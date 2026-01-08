<?php

namespace UserDiscounts\Events;

class DiscountAssigned
{
    public function __construct(
        public $user,
        public $discount
    ) {}
}
