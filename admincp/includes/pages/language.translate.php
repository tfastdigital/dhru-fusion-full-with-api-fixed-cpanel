<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
include "3rdparty/google.translate.php";
if ($w && $language != "English.txt") {
    $out = getTr($config["googlelanguageapi"], str_replace(".txt", "", $language), $w);
    echo $out;
}
$fileverioncheck = "6.1.0";

?>