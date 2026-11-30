<?php
checkDemoMode();
if (!isset($_SESSION["adminid"])) {
    exit;
}
foreach ($groupuser as $uid => $newprice) {
    dquery("DELETE FROM tbl_discount_imei where user_id='" . $uid . "'\r\n      and service_id='" . $serviceid . "'");
    $data["user_id"] = $uid;
    $data["service_id"] = $serviceid;
    $data["discount"] = $serviceprice[$uid] - $newprice;
    $db->insert("tbl_discount_imei", $data);
}
echo "success:" . $LNG["datasavesuccessfully"];

?>