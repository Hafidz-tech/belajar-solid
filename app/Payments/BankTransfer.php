<?php

namespace App\Payments;

class BankTransfer implements PaymentMethod {
    public function pay(int $amount): string {
        return "Pembayaran Rp{$amount} berhasil via bank Transfer";
    }
}
