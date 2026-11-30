<?php
defined("DEFINE_MY_ACCESS") || exit("Restricted Access");

if (!function_exists("getIMEIServices")) {
    function getIMEIServices(
        $group = "",
        $id = "",
        $userid = "",
        $activeOnly = true,
        $unused1 = false,
        $unused2 = "",
        $featured = false,
        $unused3 = false,
        $unused4 = "",
        $unused5 = "",
        $unused6 = "",
        $unused7 = "",
        $limit = "",
        $sortby = "",
        $unused8 = "",
        $unused9 = "",
        $unused10 = "",
        $unused11 = "",
        $unused12 = "",
        $unused13 = "",
        $server = 0
    ) {
        $where = ["1=1"];
        if ($activeOnly) {
            $where[] = "`status`='1'";
        }
        if ($id !== "") {
            $where[] = "(md5(`id`)='" . descape((string) $id) . "' OR `id`='" . (int) $id . "')";
        }
        if ($group !== "") {
            $where[] = "`group_id`='" . (int) $group . "'";
        }
        $sql = "SELECT * FROM `tbl_services_imei` WHERE " . implode(" AND ", $where);
        $sql .= " ORDER BY `service_name` ASC";
        if ((int) $limit > 0) {
            $sql .= " LIMIT " . (int) $limit;
        }
        $res = dquery($sql);
        if (!($res instanceof \mysqli_result)) {
            return [];
        }
        $items = [];
        while ($row = mysqli_fetch_assoc($res)) {
            $row["name"] = $row["service_name"] ?? ($row["name"] ?? "");
            $row["reqredfield"] = [
                "imei_custom" => !empty($row["imei_custom"]),
                "imei_custom_name" => $row["imei_custom_name"] ?? "IMEI",
                "provider" => !empty($row["provider"]),
                "assigned_country" => $row["assigned_country"] ?? "",
                "model" => !empty($row["model"]),
                "assigned_brand" => $row["assigned_brand"] ?? "",
            ];
            if ($id !== "") {
                return $row;
            }
            $items[] = $row;
        }
        return $items;
    }
}
