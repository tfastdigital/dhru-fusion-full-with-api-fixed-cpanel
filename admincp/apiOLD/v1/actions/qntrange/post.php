<?php
foreach ($BODY["qntrangearraypost"] as $key => $input) {
    $RETURN = createRange($input);
}
function createRange($DATA)
{
    global $conn;
    global $remote_ip;
    $data["start"] = $DATA["start"];
    $data["end"] = $DATA["end"];
    $id = insertData("tbl_pricing_qnt", $data);
    $_RETURN["status"] = "success";
    $_RETURN["msg"] = "Range Created #" . $id;
    return $_RETURN;
}

?>