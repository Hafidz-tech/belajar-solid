<?php

namespace App\Payments;

interface PaymentMethod
{
    public function pay(int $amount): string;
}
