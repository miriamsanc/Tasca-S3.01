<?php
declare(strict_types=1);

interface PaymentGatewayInterface {

    public function sendPayment(float $amount): string;

}

?>