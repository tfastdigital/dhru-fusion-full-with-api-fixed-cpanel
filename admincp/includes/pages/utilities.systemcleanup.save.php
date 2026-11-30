<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
if ($table) {
    $success = "";
    foreach ($table as $key => $value) {
        if (dquery("delete from " . $key)) {
            $success .= "<li>" . $LNG["clear"] . " " . $LNG["table"] . " " . $key . "</li>";
        }
    }
    echo "success:" . $success;
}

?>