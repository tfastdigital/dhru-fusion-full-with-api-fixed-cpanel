<?php
namespace Stripe;

class ThreeDSecure extends ApiResource
{
    use ApiOperations\Create;
    use ApiOperations\Retrieve;
    const OBJECT_NAME = "three_d_secure";
    public static function classUrl()
    {
        return "/v1/3d_secure";
    }
}

?>