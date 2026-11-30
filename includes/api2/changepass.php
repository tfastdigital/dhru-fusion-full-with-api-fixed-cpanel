<?php
defined("DEFINE_MY_ACCESS") || exit("<h1 style=\"color: #C00; text-align: center;\"><strong>Restricted Access</strong></h1>");
$search = preg_replace("/[^0-9a-zA-Z]/i", "", $_POST["search"]);
$values = preg_replace("/[^0-9a-zA-Z.]/i", "", $_POST["values"]);
$values = trim($values);
if ($values != "") {
    $values = md5(md5($values) . "9486");
    $time = time();
    dquery("UPDATE tblUsers set password='" . $values . "',lastpassreset='" . $time . "' WHERE username='" . $search . "'");
    $reply["STATUS"] = "SUCCESS";
} else {
    $reply["STATUS"] = "ERROR";
}
$reply["VERSION"] = $api_version;
echo json_encode($reply);

?>