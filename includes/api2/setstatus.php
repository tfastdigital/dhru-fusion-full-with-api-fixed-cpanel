<?php
defined("DEFINE_MY_ACCESS") || exit("<h1 style=\"color: #C00; text-align: center;\"><strong>Restricted Access</strong></h1>");
$search = preg_replace("/[^0-9a-zA-Z]/i", "", $_POST["search"]);
$status = $_POST["parameter"];
if ($_POST["parameter"] != "") {
    dquery("UPDATE tblUsers set userstatus='" . $status . "'WHERE username='" . $search . "'");
    $reply["STATUS"] = "SUCCESS";
} else {
    $reply["STATUS"] = "ERROR";
}
echo json_encode($reply);

?>