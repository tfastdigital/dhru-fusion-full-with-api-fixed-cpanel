<?php
namespace Facebook\Helpers;

/**
 * Class FacebookJavaScriptLoginHelper
 *
 * @package Facebook
 */
class FacebookJavaScriptHelper extends FacebookSignedRequestFromInputHelper
{
    public function getRawSignedRequest()
    {
        return $this->getRawSignedRequestFromCookie();
    }
}

?>