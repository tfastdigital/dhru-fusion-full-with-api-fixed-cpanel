<?php
require_once "Google_PemVerifier.php";
/**
 * Verifies signatures.
 *
 * @author Brian Eaton <beaton@google.com>
 */
abstract class Google_Verifier
{
    public abstract function verify($data, $signature);
}

?>