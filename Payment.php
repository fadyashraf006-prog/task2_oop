<?php


abstract class Payment{
    public $amount;
    public $transactionId;
    const  PLATFORM_NAME = 'My Online Store';
    public static $paymentCount = 0;
    public function __construct($amount,$transactionId)
    {
       $this->amount = $amount;
       $this->transactionId= $transactionId;
        self::$paymentCount ++;
    }
    public static function getPaymentCount(){
        return self::$paymentCount;
    }
    abstract function paymentDetails();

}
