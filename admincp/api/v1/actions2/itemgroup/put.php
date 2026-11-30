<?php
foreach ($BODY["itemgrouparrayput"] as $input => $input) {
    $itemid = $input["itemgroupid"];
    $data["itemgroupname"] = $input["itemgroupname"];
    $data["itemgroupmid"] = $input["itemgroupmid"];
    updateData("tblItemsGroups", $data, "itemgroupid='" . $itemid . "'");
    $RETURN["status"] = "success";
    $RETURN["msg"] = "Item Group Updated";
    return $RETURN;
}

?>