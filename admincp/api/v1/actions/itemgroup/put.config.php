<?php
include "post.config.php";
$summary = "Update Item Group Detail";
$description = $summary;
$operationId = "updateItemGroup";
$WithOutIDOptrion = false;
$ITEMS["items"]["properties"]["itemgroupid"]["type"] = "integer";
$ITEMS["items"]["example"]["itemgroupid"] = "1";
$ITEMS["items"]["required"][] = "itemgroupid";
$definitions["properties"]["itemgrouparraypost"] = $ITEMS;
$definitions["properties"]["itemgrouparrayput"] = $definitions["properties"]["itemgrouparraypost"];
unset($definitions["properties"]["itemgrouparraypost"]);

?>