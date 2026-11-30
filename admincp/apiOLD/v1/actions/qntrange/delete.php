<?php
$RETURN = deleteQntRange($pricingqntid, $productid);
function deleteQntRange($pricingqntid, $productid = "")
{
    global $conn;
    if ($pricingqntid && $productid) {
        $conn->query("DELETE from tbl_service_pricing\n        where pricingqntid='" . $pricingqntid . "'\n        and  serviceid='" . $productid . "'");
        $conn->query("DELETE from tbl_group_api_price\n        where pricingqntid='" . $pricingqntid . "'\n        and  service_id='" . $productid . "'");
        $RETURN["status"] = "success";
        $RETURN["msg"] = "Deleted successfully";
        $RETURN["status"] = "success";
    }
    return $RETURN;
}

?>