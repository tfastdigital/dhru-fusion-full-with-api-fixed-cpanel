<?php
/**
 * Unknown template exception.
 */
class Mustache_Exception_UnknownTemplateException extends InvalidArgumentException implements Mustache_Exception
{
    protected $templateName = NULL;
    public function __construct($templateName, Exception $previous = NULL)
    {
        $this->templateName = $templateName;
        $message = sprintf("Unknown template: %s", $templateName);
        if (version_compare(PHP_VERSION, "5.3.0", ">=")) {
            parent::__construct($message, 0, $previous);
        } else {
            parent::__construct($message);
        }
    }
    public function getTemplateName()
    {
        return $this->templateName;
    }
}

?>