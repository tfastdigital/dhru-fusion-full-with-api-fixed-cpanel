<?php
defined("DEFINE_MY_ACCESS") || exit("<h1 style=\"color: #C00; text-align: center;\"><strong>Restricted Access</strong></h1>");
if ($_SESSION["ACCESS_API"]) {
    $apiresults["STATUS"] = "SUCCESS";
    $apiresults["MESSAGE"] = "Connection successfull";
    $apiresults["VERSION"] = $api_version;
}

?>