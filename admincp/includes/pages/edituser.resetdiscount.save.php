<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
if ($id) {
    dquery("delete from tbl_discount_file where user_id='" . $id . "'");
    dquery("delete from tbl_discount_imei where user_id='" . $id . "'");
    echo "success: " . $LNG["discountresetsuccessfully"];
}

?>