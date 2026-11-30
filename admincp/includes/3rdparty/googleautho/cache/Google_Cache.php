<?php
require_once "Google_FileCache.php";
require_once "Google_MemcacheCache.php";
/**
 * Abstract storage class
 *
 * @author Chris Chabot <chabotc@google.com>
 */
abstract class Google_Cache
{
    public abstract function get($key, $expiration);
    public abstract function set($key, $value);
    public abstract function delete($key);
}

?>