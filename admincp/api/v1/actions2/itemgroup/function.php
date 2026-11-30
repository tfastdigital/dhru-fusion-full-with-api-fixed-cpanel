<?php
function getItemGroup($start = "", $limit = "")
{
    global $conn;
    global $config;

    $q = $conn->query("SELECT  * FROM tblItemsGroups where itemgroupmid=0 LIMIT " . $start . "," . $limit);
    while ($row = $q->fetch(PDO::FETCH_ASSOC)) {
        if (1==1) {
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
        if (1==1) {
            $row["sub"] = $res;
        }
        $RETURN[$row["itemgroupid"]] = $row;
    }
    return $RETURN;
}
//designed and write by narushi aq çocukları.

?>