<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
$DATA["orderstatus"] = $orderstatus;
$DATA["notes"] = $notes;
$db->update("tbl_invoices", $DATA, "id='" . $orderid . "'");
echo "success: Order updated";

?>