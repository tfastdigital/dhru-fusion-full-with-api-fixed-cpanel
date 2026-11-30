<?php
define("DEFINE_MY_ACCESS", true);
define("DEFINE_DHRU_FILE", true);
define("CLIENT", true);
define("SSLON", true);

require "./comm.php";
require ROOTDIR . "/includes/fun.inc.php";
require ROOTDIR . "/includes/client.area.inc.php";
require ROOTDIR . "/includes/clients.fun.inc.php";

$serviceid = preg_replace("/[^0-9a-zA-Z\\-]/i", "", (string) ($serviceid ?? ($_REQUEST["serviceid"] ?? "")));
$bid = preg_replace("/[^0-9]/i", "", (string) ($bid ?? ($_REQUEST["bid"] ?? "")));

$where = "";
$listing = "";
if ($serviceid !== "") {
    $data = mysqli_fetch_assoc(dquery("SELECT `assigned_model`, `listing` FROM `tbl_services_imei` WHERE md5(id)='" . descape($serviceid) . "'"));
    if ($data) {
        $listing = (string) ($data["listing"] ?? "");
        if (!empty($data["assigned_model"])) {
            $ids = implode(",", array_filter(array_map("intval", explode(",", (string) $data["assigned_model"]))));
            if ($ids !== "") {
                $where = " AND `ID` IN (" . $ids . ")";
            }
        }
    }
}

if ($serviceid !== "" && $listing !== "") {
    $result = dquery("SELECT `ID`, `Name` FROM `tbl_mobile` WHERE `B_ID`='" . descape($bid) . "' AND `api`='" . descape($listing) . "'" . $where . " ORDER BY `Name` ASC");
} else {
    $result = dquery("SELECT `ID`, `Name` FROM `tbl_mobile` WHERE `B_ID`='" . descape($bid) . "'" . $where . " ORDER BY `Name` ASC");
}

echo "<script type=\"text/javascript\">\n    jQuery(document).ready(function(){\n        jQuery(\".chosen\").data(\"placeholder\",\"Select Service...\").chosen();\n    });\n</script>\n";
$selectLabel = htmlspecialchars((string) ($lng_languag["select"] ?? "Select"), ENT_QUOTES, "UTF-8");
$models = "<select name=\"model_id\" class=\"form-control\">\n    <option value=\"\">" . $selectLabel . "</option>";

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $select = (isset($_SESSION["wmodel"]) && (string) $_SESSION["wmodel"] === (string) $row["ID"]) ? "selected='selected'" : "";
        $idAttr = htmlspecialchars((string) $row["ID"], ENT_QUOTES, "UTF-8");
        $nameText = htmlspecialchars((string) $row["Name"], ENT_QUOTES, "UTF-8");
        $models .= "<option " . $select . " value=\"" . $idAttr . "\">" . $nameText . "</option>";
    }
}

$models .= "</select>";
echo $models;
