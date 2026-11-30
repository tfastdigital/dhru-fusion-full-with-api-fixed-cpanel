<?php
namespace Facebook\Helpers;

/**
 * Class FacebookCanvasLoginHelper
 *
 * @package Facebook
 */
class FacebookCanvasHelper extends FacebookSignedRequestFromInputHelper
{
    public function getAppData()
    {
        return $this->signedRequest ? $this->signedRequest->get("app_data") : NULL;
    }
    public function getRawSignedRequest()
    {
        return $this->getRawSignedRequestFromPost() ?: NULL;
    }
}

?>