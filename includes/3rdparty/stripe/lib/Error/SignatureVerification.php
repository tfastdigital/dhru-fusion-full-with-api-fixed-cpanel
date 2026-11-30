<?php
namespace Stripe\Error;

class SignatureVerification extends Base
{
    public function __construct($message, $sigHeader, $httpBody = NULL)
    {
        parent::__construct($message, NULL, $httpBody, NULL, NULL);
        $this->sigHeader = $sigHeader;
    }
    public function getSigHeader()
    {
        return $this->sigHeader;
    }
}

?>