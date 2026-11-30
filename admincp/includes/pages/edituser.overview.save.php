<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
$data["credit_transfer"] = $allowtransfer;
$data["notdiscounteduser"] = $notdiscounteduser;
$data["fraud_protection"] = $fraud_protection;
$data["affiliate"] = $affiliate;
$data["ordersms"] = $ordersms;
$data["allowcountry"] = $allowcountry;
if ($db->update("tblUsers", $data, "id='" . $id . "'")) {
    echo "success:" . $LNG["datasavesuccessfully"];
} else {
    echo "error:" . $LNG["datanotsave"];
}

?>