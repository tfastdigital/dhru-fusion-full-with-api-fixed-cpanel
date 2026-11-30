<?php
/**
 * Mustache Template mutable Loader interface.
 */
interface Mustache_Loader_MutableLoader
{
    public function setTemplates($templates);
    public function setTemplate($name, $template);
}

?>