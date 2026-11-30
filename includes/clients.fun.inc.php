<?php
defined("DEFINE_MY_ACCESS") || exit("Restricted Access");

if (!function_exists("getClientsDetails")) {
    function getClientsDetails($userid)
    {
        $uid = (int) $userid;
        if ($uid <= 0) {
            return [];
        }
        $res = dquery("SELECT * FROM `tblUsers` WHERE `id`='" . $uid . "' LIMIT 1");
        if ($res instanceof \mysqli_result) {
            return mysqli_fetch_assoc($res) ?: [];
        }
        return [];
    }
}
