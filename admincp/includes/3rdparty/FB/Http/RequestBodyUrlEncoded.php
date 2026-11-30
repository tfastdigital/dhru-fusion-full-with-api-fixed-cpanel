<?php
namespace Facebook\Http;

/**
 * Class RequestBodyUrlEncoded
 *
 * @package Facebook
 */
class RequestBodyUrlEncoded implements RequestBodyInterface
{
    /**
     * @var array The parameters to send with this request.
     */
    protected $params = [];
    public function __construct($params)
    {
        $this->params = $params;
    }
    public function getBody()
    {
        return http_build_query($this->params, NULL, "&");
    }
}

?>