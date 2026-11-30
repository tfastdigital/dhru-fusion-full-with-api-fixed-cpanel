<?php
namespace Stripe;

/**
 * Class ApplePayDomain
 *
 * @package Stripe
 */
class ApplePayDomain extends ApiResource
{
    use ApiOperations\All;
    use ApiOperations\Create;
    use ApiOperations\Delete;
    use ApiOperations\Retrieve;
    const OBJECT_NAME = "apple_pay_domain";
    public static function classUrl()
    {
        return "/v1/apple_pay/domains";
    }
}

?>