<?php
defined("DEFINE_MY_ACCESS") || exit("<h1 style=\"color: #C00; text-align: center;\"><strong>Restricted Access</strong></h1>");
$checkParameter[] = "ID";
$apiresults = checkParameters($checkParameter);
if (!$apiresults["ERROR"]) {
    $parameters = $apiresults;
    require ROOTDIR . "/includes/imeiservices.fun.php";
    $parameters["ID"] = ($parameters["ID"] - 5) / 9;
    $getservice_detailsby_api = true;
    $ServiceDetails = getIMEIServices("", md5($parameters["ID"]), $UserDetails["id"], true, false, "");
    $NewServiceDetails = NULL;
    foreach ($ServiceDetails as $Group => $Services) {
        $NewServiceDetails[$Group]["GROUPNAME"] = $Group;
    }
    $apiresults["SUCCESS"][] = ["MESSAGE" => "Service Details", "LIST" => $ServiceDetails];
    unset($NewServiceDetails);
    unset($ServiceDetails);
    unset($parameters);
}
echo " ";

?>