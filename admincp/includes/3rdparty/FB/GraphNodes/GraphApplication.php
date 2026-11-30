<?php
namespace Facebook\GraphNodes;

/**
 * Class GraphApplication
 *
 * @package Facebook
 */
class GraphApplication extends GraphNode
{
    public function getId()
    {
        return $this->getField("id");
    }
}

?>