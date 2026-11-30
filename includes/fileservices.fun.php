<?php
defined("DEFINE_MY_ACCESS") || exit("Restricted Access");

if (!function_exists("getFileServiceGroup")) {
    function getFileServiceGroup()
    {
        $res = dquery("SELECT * FROM tbl_file_group WHERE active=1 ORDER BY display_order ASC, group_name ASC");
        $groups = [];
        if ($res instanceof \mysqli_result) {
            while ($row = mysqli_fetch_assoc($res)) {
                $groups[$row["id"]] = $row;
            }
        }
        return $groups;
    }
}

if (!function_exists("getFileServices")) {
    function getFileServices($group = "", $id = "", $userid = "", $activeOnly = true)
    {
        $where = ["1=1"];
        if ($activeOnly) {
            $where[] = "active=1";
        }
        if ($id !== "") {
            $where[] = "(md5(id)='" . descape((string) $id) . "' OR id='" . (int) $id . "')";
        }
        if ($group !== "") {
            $where[] = "group_id='" . (int) $group . "'";
        }
        $groupNames = [];
        $gRes = dquery("SELECT id, group_name FROM tbl_file_group");
        if ($gRes instanceof \mysqli_result) {
            while ($gr = mysqli_fetch_assoc($gRes)) {
                $groupNames[(int) $gr["id"]] = $gr["group_name"] ?? "File Services";
            }
        }
        $res = dquery("SELECT * FROM tbl_services_file WHERE " . implode(" AND ", $where) . " ORDER BY service_name ASC");
        $items = [];
        if ($res instanceof \mysqli_result) {
            while ($row = mysqli_fetch_assoc($res)) {
                $row["name"] = $row["service_name"] ?? "";
                $row["credit"] = (float) ($row["credit"] ?? 0);
                $row["discount"] = 0.0;
                $row["disc"] = 0;
                $row["defaultcredit"] = $row["credit"];
                $row["time"] = $row["time"] ?? "";
                if ($id !== "") {
                    return $row;
                }
                $gName = $groupNames[(int) ($row["group_id"] ?? 0)] ?? "File Services";
                $items[$gName][$row["id"]] = $row;
            }
        }
        return $items;
    }
}

if (!function_exists("getALLFileServices")) {
    function getALLFileServices()
    {
        return getFileServices("", "", "", true);
    }
}

if (!function_exists("getFileSearchService")) {
    function getFileSearchService($userid = "", $status = "all")
    {
        $res = dquery("SELECT id, service_name FROM tbl_services_file ORDER BY service_name ASC");
        $list = [];
        if ($res instanceof \mysqli_result) {
            while ($row = mysqli_fetch_assoc($res)) {
                $list[$row["id"]] = $row["service_name"] ?? "";
            }
        }
        return $list;
    }
}

if (!function_exists("getOrdersFile")) {
    function getOrdersFile($status = "all", $serviceid = "", $userid = "", $searchvalue = "")
    {
        $where = ["1=1"];
        if ((int) $userid > 0) {
            $where[] = "o.user_id='" . (int) $userid . "'";
        }
        if ((int) $serviceid > 0) {
            $where[] = "o.service_id='" . (int) $serviceid . "'";
        }
        if ($status === "pending") {
            $where[] = "o.status IN ('0','1','Pending','In Process')";
        } elseif ($status === "available") {
            $where[] = "o.status IN ('4','Available','Completed')";
        } elseif ($status === "rejected") {
            $where[] = "o.status IN ('2','3','Rejected','Cancelled')";
        }
        $res = dquery("SELECT o.*, s.service_name FROM tbl_order_file o LEFT JOIN tbl_services_file s ON s.id=o.service_id WHERE " . implode(" AND ", $where) . " ORDER BY o.id DESC LIMIT 100");
        $orders = [];
        if ($res instanceof \mysqli_result) {
            while ($row = mysqli_fetch_assoc($res)) {
                $orders[] = $row;
            }
        }
        return $orders;
    }
}

if (!function_exists("cancelOrderFile")) {
    function cancelOrderFile($orderid)
    {
        return false;
    }
}
