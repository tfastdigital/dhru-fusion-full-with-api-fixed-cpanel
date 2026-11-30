<?php
/**
 * Unknown helper exception.
 */
class Mustache_Exception_UnknownHelperException extends InvalidArgumentException implements Mustache_Exception
{
    protected $helperName = NULL;
    public function __construct($helperName, Exception $previous = NULL)
    {
        $this->helperName = $helperName;
        $message = sprintf("Unknown helper: %s", $helperName);
        if (version_compare(PHP_VERSION, "5.3.0", ">=")) {
            parent::__construct($message, 0, $previous);
        } else {
            parent::__construct($message);
        }
    }
    public function getHelperName()
    {
        return $this->helperName;
    }
}

?>