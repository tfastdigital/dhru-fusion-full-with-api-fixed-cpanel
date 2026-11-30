<?php
require_once "Google_P12Signer.php";
/**
 * Signs data.
 *
 * @author Brian Eaton <beaton@google.com>
 */
abstract class Google_Signer
{
    public abstract function sign($data);
}

?>