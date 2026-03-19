<?php
class  PayPalPayment extends Payment implements PaymentGateway
{

    private $email;
    use Logger;
    function __construct($amount, $transactionId,$email)
    {
        $this->email = $email;
        return parent::__construct($amount,$transactionId);
        
    }
    function paymentDetails()
    {
     echo "Credit Card Payment :{$this->amount}  and Transaction ID : {$this->transactionId} and Email : {$this->email}";

    }
    function processPayment($amount)
    {
        if ($this->validatePayment()) {
            # code...
            $this->log("Payment processed successfully for {$this->email}");
            return true;
        }
        
    }
    function validatePayment()
    {
        return filter_var($this->email,FILTER_VALIDATE_EMAIL) !== false;
    }
}
