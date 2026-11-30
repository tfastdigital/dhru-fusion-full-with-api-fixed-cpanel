<?php
namespace Facebook\PersistentData;

/**
 * Interface PersistentDataInterface
 *
 * @package Facebook
 */
interface PersistentDataInterface
{
    public function get($key);
    public function set($key, $value);
}

?>