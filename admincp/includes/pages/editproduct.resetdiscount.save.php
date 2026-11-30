<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
$data["discount"] = "0";
if ($db->update("tbl_discount_product", $data, "service_id=" . $id)) {
    echo "success:" . $LNG["discountresetsuccessfully"];
}

?>