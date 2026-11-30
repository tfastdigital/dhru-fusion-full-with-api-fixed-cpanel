<?php
/**
 * DC-Unlocker API
 * @author DC-unlocker.com
 * @copyright DC-unlocker.com
 */
class userBlock extends action
{
    /**
     *User specific action name
     * @var string 
     */
    protected $action_name = "blockuser";
    protected $userName = NULL;
    public function __construct($API)
    {
        parent::__construct($API);
    }
    public function setName($name)
    {
        $this->userName = $name;
        return $this;
    }
    public function getMsgVars()
    {
        return ["action_name" => urlencode($this->action_name), "user_name" => urlencode($this->userName), "test_mode" => urlencode($this->testMode)];
    }
}

?>