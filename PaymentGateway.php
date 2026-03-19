<?php
interface PaymentGateway{
   public function processPayment($amount);
   public function validatePayment();
}


