<?php
namespace Facebook\HttpClients;

/**
 * Interface FacebookHttpClientInterface
 *
 * @package Facebook
 */
interface FacebookHttpClientInterface
{
    public function send($url, $method, $body, $headers, $timeOut);
}

?>