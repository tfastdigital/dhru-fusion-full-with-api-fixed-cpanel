<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
if ($category) {
    $data["name"] = $category;
    $b = mysqli_fetch_assoc(dquery("SELECT sort FROM tbl_blogcats ORDER BY sort DESC"));
    $data["sort"] = $b["sort"] + 1;
    if ($db->insert("tbl_blogcats", $data)) {
        echo "success:" . $LNG["datasavesuccessfully"];
    } else {
        echo "error:" . $LNG["datanotsave"];
    }
} else {
    echo "error:" . $LNG["field"] . " " . $LNG["required"];
}

?>