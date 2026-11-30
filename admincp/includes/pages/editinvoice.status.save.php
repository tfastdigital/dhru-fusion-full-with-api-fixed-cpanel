<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
if ($invoiceid) {
    dquery("update tbl_invoices set status=IF(status='Paid','Unpaid','Paid') where id='" . $invoiceid . "'");
    echo "success:" . $LNG["status"] . " " . $LNG["changed"] . " " . $LNG["successfully"];
}

?>