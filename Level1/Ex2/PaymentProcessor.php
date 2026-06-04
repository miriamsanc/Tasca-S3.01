<?php
declare(strict_types=1);

class PaymentProcessor {

    private PaymentGatewayInterface $gateway;

    public function __construct(PaymentGatewayInterface $gateway) {

        $this->gateway = $gateway;
    }

    public function processPayment(float $amount): string {
        
        return $this->gateway->sendPayment($amount);
    }
}
?>