<?php
foreach ($BODY["displayorderarrayput"] as $input => $input) {
    $productid = $input["productid"];
    $displayorder = $input["order"];
    $conn->query("update tbl_services_imei set `sort`='" . $displayorder . "'\n    where id='" . $productid . "'");
}
$RETURN["status"] = "success";
$RETURN["msg"] = "Item Updated";

?>