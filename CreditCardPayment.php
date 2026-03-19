<?php


class CreditCardPayment extends Payment implements PaymentGateway {
    private $cardNumber;
    public $cardHolder;
    use Logger;
    public function __construct($amount, $transactionId,$cardNumber,$cardHolder)
    {
        $this->cardNumber = $cardNumber;
        $this->cardHolder = $cardHolder;
        parent::__construct($amount,$transactionId);
       
    }
    function paymentDetails()
    {
      echo "Credit Card Payment :{$this->amount} and Card holder : {$this->cardHolder} and Transaction ID : {$this->transactionId}";
    }
    function processPayment($amount)
    {
        if ($this->validatePayment()) {
            # code...
            $this->log("Payment processed successfully {$this->cardNumber}");
            return true;
        }
        
    }
    function validatePayment()
    {
        if ($this->cardNumber === 16) {
            # code...
            return true;
        }
        return false;
    }

}