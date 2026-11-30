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
        $groupNames = [];
        $gRes = dquery("SELECT `id`, `group_name`, `hideguest` FROM `tbl_imei_group`");
        if ($gRes instanceof \mysqli_result) {
            while ($gr = mysqli_fetch_assoc($gRes)) {
                $groupNames[(int) $gr["id"]] = [
                    "name" => $gr["group_name"] ?? "Services",
                    "hideguest" => !empty($gr["hideguest"]),
                ];
            }
        }
        $items = [];
        while ($row = mysqli_fetch_assoc($res)) {
            $row["name"] = $row["service_name"] ?? ($row["name"] ?? "");
            $row["active"] = (int) ($row["status"] ?? 1);
            $row["credit"] = (float) ($row["credit"] ?? 0);
            $row["discount"] = 0.0;
            $row["disc"] = 0;
            $row["defaultcredit"] = $row["credit"];
            $row["time"] = $row["time"] ?? "";
            $row["hideguest"] = !empty($row["hideguest"]);
            $gid = (int) ($row["group_id"] ?? 0);
            $gName = $groupNames[$gid]["name"] ?? "General Services";
            $row["hideguestgroup"] = $groupNames[$gid]["hideguest"] ?? false;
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
            $items[$gName][$row["id"]] = $row;
        }
        return $items;
    }
}

if (!function_exists("getOrdersIMEI")) {
    function getOrdersIMEI(
        $status = "all",
        $serviceid = "",
        $userid = "",
        $unused1 = "",
        $unused2 = "",
        $unused3 = "",
        $serverservice = 0,
        $unused4 = "",
        $searchvalue = "",
        $offset = 0
    ) {
        $where = ["1=1"];
        if ((int) $userid > 0) {
            $where[] = "o.user_id='" . (int) $userid . "'";
        }
        if ((int) $serviceid > 0) {
            $where[] = "o.service_id='" . (int) $serviceid . "'";
        }
        if ((int) $serverservice > 0) {
            $where[] = "o.server='" . (int) $serverservice . "'";
        }
        if ($status === "pending") {
            $where[] = "o.status IN ('0','1','Pending','In Process')";
        } elseif ($status === "available") {
            $where[] = "o.status IN ('4','Available','Completed')";
        } elseif ($status === "rejected") {
            $where[] = "o.status IN ('2','3','Rejected','Cancelled')";
        }
        if (trim((string) $searchvalue) !== "") {
            $sv = descape(trim((string) $searchvalue));
            $where[] = "(o.imei LIKE '%" . $sv . "%' OR o.order_id='" . (int) $searchvalue . "')";
        }
        $sql = "SELECT o.*, s.service_name FROM tbl_order_imei o LEFT JOIN tbl_services_imei s ON s.id=o.service_id WHERE " . implode(" AND ", $where) . " ORDER BY o.order_id DESC LIMIT 100";
        $res = dquery($sql);
        $orders = [];
        if ($res instanceof \mysqli_result) {
            while ($row = mysqli_fetch_assoc($res)) {
                $row["id"] = $row["order_id"];
                $orders[] = $row;
            }
        }
        return $orders;
    }
}

if (!function_exists("getIMEIServiceGroup")) {
    function getIMEIServiceGroup($server = 0)
    {
        $where = ["active=1"];
        if ((int) $server > 0) {
            $where[] = "server='" . (int) $server . "'";
        }
        $res = dquery("SELECT * FROM tbl_imei_group WHERE " . implode(" AND ", $where) . " ORDER BY display_order ASC, group_name ASC");
        $groups = [];
        if ($res instanceof \mysqli_result) {
            while ($row = mysqli_fetch_assoc($res)) {
                $groups[$row["id"]] = $row;
            }
        }
        return $groups;
    }
}
