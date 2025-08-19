<?php

namespace App\Payments;

class EWallet implements PaymentMethod {
    public function pay(int $amount): string {
        return "Pembayaran Rp{$amount} berhasil via E-Wallet";
    }
}