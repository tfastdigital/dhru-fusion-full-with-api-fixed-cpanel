<?php
foreach ($BODY["qntrangearrayput"] as $key => $input) {
    $rangeid = $input["pricingqntid"];
    $data["start"] = $input["start"];
    $data["end"] = $input["end"];
    updateData("tbl_pricing_qnt", $data, "pricingqntid='" . $rangeid . "'");
    $RETURN["status"] = "success";
    $RETURN["msg"] = "Range Updated";
    return $RETURN;
}

?>