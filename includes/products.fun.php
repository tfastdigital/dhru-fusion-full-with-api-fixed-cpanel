<?php
defined("DEFINE_MY_ACCESS") || exit("Restricted Access");

if (!function_exists("getProducts")) {
    function getProducts(...$args)
    {
        $sql = "SELECT * FROM `tbl_products` WHERE `status`='1' ORDER BY `id` DESC LIMIT 100";
        $res = dquery($sql);
        if (!($res instanceof \mysqli_result)) {
            return [];
        }
        $items = [];
        while ($row = mysqli_fetch_assoc($res)) {
            $row["name"] = $row["service_name"] ?? ($row["name"] ?? "");
            $items[] = $row;
        }
        return $items;
    }
}
