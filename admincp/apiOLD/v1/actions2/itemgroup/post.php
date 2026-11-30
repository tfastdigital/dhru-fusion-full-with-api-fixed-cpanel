<?php
foreach ($BODY["itemgrouparraypost"] as $input => $input) {
    $RETURN = createItemGroup($input);
}
function createItemGroup($DATA)
{
    global $conn;
    global $remote_ip;
    $data["itemgroupname"] = $DATA["itemgroupname"];
    $data["itemgroupmid"] = $DATA["itemgroupmid"];
    $id = insertData("tblItemsGroups", $data);
    $data = NULL;
    $_RETURN["status"] = "success";
    $_RETURN["msg"] = "Item Group #" . $id;
    return $_RETURN;
}

?>