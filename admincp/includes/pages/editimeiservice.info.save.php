<?php
if (!isset($_SESSION["adminid"])) {
    exit;
}
if ($DEMOMODE) {
    echo "error: This function not enabled in demo mode .";
    exit;
}
if ($tinyvalue) {
    $data["info"] = html_entity_decode(urldecode(base64_decode(trim($tinyvalue))));
    $data["acceptterms"] = $acceptterms;
    if ($db->update("tbl_services_imei", $data, "id=" . $id)) {
        echo "success: " . $LNG["datasave"] . " " . $LNG["savesuccessfully"];
    } else {
        echo "error:" . $LNG["datanotsave"];
    }
}

?>