<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
if (dquery("delete from tbl_customfields where id=" . $deleteItem)) {
    echo "success:" . $LNG["datadeletesuccessfully"];
} else {
    echo "error:" . $LNG["datanotdelete"];
}
$fileverioncheck = "6.1.0";

?>