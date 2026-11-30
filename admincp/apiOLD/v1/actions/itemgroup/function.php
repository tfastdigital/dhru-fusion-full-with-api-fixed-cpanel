<?php
function getItemGroup($start = "", $limit = "")
{
    global $conn;
    global $config;
    if (!$start) {
        $start = 0;
    }
    if (!$limit) {
        $limit = 100;
    }
    $q = $conn->query("SELECT  * FROM tblItemsGroups where itemgroupmid=0 LIMIT " . $start . "," . $limit);
    while ($row = $q->fetch(PDO::FETCH_ASSOC)) {
        if ($res = GroupData($row["itemgroupid"])) {
            $row["sub"] = $res;
        }
        $RETURN[$row["itemgroupid"]] = $row;
    }
    return $RETURN;
}
function GroupData($groupmasterid)
{
    global $conn;
    $q = $conn->query("select * from tblItemsGroups WHERE itemgroupmid='" . $groupmasterid . "'");
    while ($row = $q->fetch(PDO::FETCH_ASSOC)) {
        if ($res = GroupData($row["itemgroupid"])) {
            $row["sub"] = $res;
        }
        $RETURN[$row["itemgroupid"]] = $row;
    }
    return $RETURN;
}

?>