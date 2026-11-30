<?php
if ($save_token != sha1(session_id() . $_SESSION["adminid"] . ":SaveMe123122sds2")) {
    exit("error:invalid token");
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
if (dquery("update tblUsers set credit_validity = 0,credit_date= ''  \n        where id=" . $id)) {
    echo "success:<li>" . $LNG["creditvaliditysuccessfullysave"] . "</li>";
}

?>