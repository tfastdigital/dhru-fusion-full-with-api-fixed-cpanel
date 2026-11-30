<?php

    $itemid = $input["itemid"];
    $clientid = $input["clientid"];
    $price = $input["price"];
    updateClientPrice($clientid, $itemid, $price);

$RETURN["status"] = "success";
$RETURN["msg"] = "Client Price Updated";
return $RETURN;

?>