<?php
namespace Stripe\Terminal;

/**
 * Class ConnectionToken
 *
 * @property string $secret
 *
 * @package Stripe\Terminal
 */
class ConnectionToken extends \Stripe\ApiResource
{
    use \Stripe\ApiOperations\Create;
    const OBJECT_NAME = "terminal.connection_token";
}

?>