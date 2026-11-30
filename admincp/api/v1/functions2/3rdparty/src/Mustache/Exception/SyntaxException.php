<?php
/**
 * Mustache syntax exception.
 */
class Mustache_Exception_SyntaxException extends LogicException implements Mustache_Exception
{
    protected $token = NULL;
    public function __construct($msg, $token, Exception $previous = NULL)
    {
        $this->token = $token;
        if (version_compare(PHP_VERSION, "5.3.0", ">=")) {
            parent::__construct($msg, 0, $previous);
        } else {
            parent::__construct($msg);
        }
    }
    public function getToken()
    {
        return $this->token;
    }
}

?>