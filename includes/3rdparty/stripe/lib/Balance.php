<?php
namespace Stripe;

/**
 * Class Balance
 *
 * @property string $object
 * @property array $available
 * @property array $connect_reserved
 * @property bool $livemode
 * @property array $pending
 *
 * @package Stripe
 */
class Balance extends SingletonApiResource
{
    const OBJECT_NAME = "balance";
    public static function retrieve($opts = NULL)
    {
        return self::_singletonRetrieve($opts);
    }
}

?>