<?php
/**
 * Unknown filter exception.
 */
class Mustache_Exception_UnknownFilterException extends UnexpectedValueException implements Mustache_Exception
{
    protected $filterName = NULL;
    public function __construct($filterName, Exception $previous = NULL)
    {
        $this->filterName = $filterName;
        $message = sprintf("Unknown filter: %s", $filterName);
        if (version_compare(PHP_VERSION, "5.3.0", ">=")) {
            parent::__construct($message, 0, $previous);
        } else {
            parent::__construct($message);
        }
    }
    public function getFilterName()
    {
        return $this->filterName;
    }
}

?>