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
            $row["currency_id"] = (int) ($row["currency"] ?? 1);
            $decodedTheme = @json_decode((string) ($row["themesettings"] ?? ""), true);
            if (!is_array($decodedTheme) || !is_array($decodedTheme["column"] ?? null)) {
                $row["themesettings"] = '{"orderstyle":"","mode":"","column":{"orderid":1,"credit":1,"date":1,"imei":1,"service":1,"status":1,"reply":1}}';
            }
            $row["access"] = [
                "imeiservice" => 1,
                "serverlogservice" => 1,
                "fileservice" => 1,
                "remoteservice" => 1,
                "credit_transfer" => 1,
            ];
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
