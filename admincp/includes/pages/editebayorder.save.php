<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
if ($sid && $email) {
    $data["email"] = $email;
    $data["sid"] = $sid;
    $data["qnt"] = $qnt;
    $db->update("tbl_private_order", $data, "id=" . $id);
    echo "success:" . $LNG["datasavesuccessfully"];
}
echo " ";

?>