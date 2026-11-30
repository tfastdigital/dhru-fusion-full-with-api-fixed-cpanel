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
        if ($res instanceof \mysqli_result && ($row = mysqli_fetch_assoc($res))) {
            $row["firstname"] = $row["first_name"] ?? ($row["username"] ?? "");
            $row["lastname"] = $row["last_name"] ?? "";
            $row["twofa"] = !empty($row["sndlogin"]);
            $row["credit"] = [
                "credit" => (float) ($row["credit_left"] ?? 0),
                "unpaid" => 0.0,
                "totalreceipts" => (float) ($row["credit_used"] ?? 0),
                "locked" => (float) ($row["credit_inprocess"] ?? 0),
            ];
            $row["currency"] = is_array($_SESSION["currency"] ?? null)
                ? $_SESSION["currency"]
                : ["prefix" => "$", "suffix" => ""];
            return $row;
        }
        return [];
    }
}
