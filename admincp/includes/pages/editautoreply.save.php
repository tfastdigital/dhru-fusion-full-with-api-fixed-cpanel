<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
$data["group"] = $group;
$data["codetable"] = $codetable;
$data["codeimei"] = $codeimei;
$data["codereply"] = $codereply;
$data["exlcludestart"] = $exlcludestart;
$data["exludeend"] = $exludeend;
$data["replysprintf"] = $replysprintf;
$data["autoreject"] = $autoreject;
$db->update("tbl_keygroup", $data, "id=" . $id);
echo "success: Data save successfully";

?>