<?php

namespace App\Services;

use App\Payments\PaymentMethod;
use Faker\Provider\ar_EG\Payment;

class OrderService
{
    protected PaymentMethod $payment;
    /**
     * Create a new class instance.
     */
    public function __construct(PaymentMethod $payment)
    {
        $this->payment = $payment;
    }

    public function checkout(int $amount): string
    {
        return $this->payment->pay($amount);
    }


}
