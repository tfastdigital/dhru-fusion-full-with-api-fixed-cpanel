<?php
namespace Stripe;

/**
 * Class RequestTelemetry
 *
 * Tracks client request telemetry
 * @package Stripe
 */
class RequestTelemetry
{
    public $requestId = NULL;
    public $requestDuration = NULL;
    public function __construct($requestId, $requestDuration)
    {
        $this->requestId = $requestId;
        $this->requestDuration = $requestDuration;
    }
}

?>