<?php
checkDemoMode();
if (!$_SESSION["adminid"]) {
    exit("error:invalid token");
}
dquery("update tbl_admin set notes='" . $note . "' where id='" . $_SESSION["adminid"] . "'");
echo "success: Notes updated";

?>