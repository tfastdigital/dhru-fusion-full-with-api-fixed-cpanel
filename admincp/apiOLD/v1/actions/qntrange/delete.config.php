<?php
$tag = "Qnt Range";
$summary = "Delete Qnt Range from Product";
$description = "Delete Qnt Range or its Products Pricing";
$WithOutIDOptrion = false;
$parameters[] = ["name" => "pricingqntid", "in" => "query", "required" => 1, "type" => "string"];
$parameters[] = ["name" => "productid", "in" => "query", "type" => "string"];

?>