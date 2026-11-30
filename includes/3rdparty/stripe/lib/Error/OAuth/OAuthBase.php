<?php
namespace Stripe\Error\OAuth;

class OAuthBase extends \Stripe\Error\Base
{
    public function __construct($code, $description, $httpStatus = NULL, $httpBody = NULL, $jsonBody = NULL, $httpHeaders = NULL)
    {
        parent::__construct($description, $httpStatus, $httpBody, $jsonBody, $httpHeaders);
        $this->errorCode = $code;
    }
    public function getErrorCode()
    {
        return $this->errorCode;
    }
}

?>