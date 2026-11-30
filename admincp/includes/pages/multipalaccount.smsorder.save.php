<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
if ($checkall) {
    unset($user);
    $result = dquery("select id from tblUsers where \r\n    usertype=0 or usertype=1");
    while ($row = mysqli_fetch_assoc($result)) {
        $user[$row["id"]] = $row["id"];
    }
}
if ($user) {
    if (!is_array($user)) {
        $user = explode(",", $user);
    }
    foreach ($user as $value) {
        dquery("update tblUsers set ordersms='1' where id=" . $value);
    }
    echo "success:" . $LNG["update"] . " SMS notification " . $LNG["successfully"] . " ";
} else {
    echo "error:" . $LNG["user"] . " " . $LNG["not"] . "  " . $LNG["selected"] . " ";
}

?>