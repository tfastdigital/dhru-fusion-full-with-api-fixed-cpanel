<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
foreach ($title as $aid => $detail) {
    dquery("update tbl_knowledgebase set title='" . $detail . "' where id='" . $aid . "'");
}
echo "success: Titles updated";

?>