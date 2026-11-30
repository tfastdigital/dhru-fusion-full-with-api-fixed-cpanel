<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
if ($message && $subject && $type && $name) {
    $data = NULL;
    $data["type"] = $type;
    $data["name"] = $name;
    $data["plaintext"] = $plain;
    $data["fromname"] = $fromname;
    $data["fromemail"] = $frommail;
    $data["copyto"] = $copyto;
    $data["subject"] = $subject;
    $data["message"] = $message;
    $data["custom"] = 1;
    $db->insert("tbl_emailtemplates", $data);
    $data = NULL;
    echo "success:" . $LNG["newemailtemplate"];
} else {
    echo "error:" . $LNG["fieldblank"];
}

?>