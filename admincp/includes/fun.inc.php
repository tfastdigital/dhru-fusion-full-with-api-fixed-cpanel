<?php
include_once "gallery.comm.php";
function getLanguageDropdown()
{
    global $config;
    global $LNG;
    global $admindirpath;
    $setlanguage = "<form method=\"post\" action=\"" . $_SERVER["PHP_SELF"] . "\" name=\"languageform\"> <select name=\"selectadminlanguage\" class=\"langauge-dropdown\" onchange=\"languageform.submit()\">";
    $dh = opendir(ROOTDIR . "/" . $admindirpath . "/language");
    while (false !== ($file2 = readdir($dh))) {
        if (!is_dir(ROOTDIR . "" . "/" . $admindirpath . "/language" . $file2)) {
            $pieces = explode(".", $file2);
            if ($pieces[1] == "txt") {
                $piece = $pieces[0];
                $setlanguage .= "<option value=\"" . $piece . "\"";
                if (isset($_SESSION["admin_language"]) && $_SESSION["admin_language"] == $piece) {
                    $setlanguage .= " selected=\"selected\"";
                } else {
                    if (!isset($_SESSION["admin_language"]) && $piece == $config["admin_language"]) {
                        $setlanguage .= " selected=\"selected\"";
                    }
                }
                $setlanguage .= ">" . $piece . "</option>";
            }
        }
    }
    closedir($dh);
    $setlanguage .= "</select></form>";
    return $setlanguage;
}
function checkAdminlogin()
{
    global $config;
    global $remote_ip;
    global $DisableIPAuthoforAdmin;
    if (!$DisableIPAuthoforAdmin && $_SESSION["a_logintime_enc_key"] != md5($remote_ip . "adsf2ds")) {
        unset($_SESSION["adminid"]);
        unset($_SESSION["a_logintime_enc_key"]);
        return false;
    }
    return true;
}
function DiscplyOutputAdmin($template, $pagetitle, $mobilebrowser)
{
    global $config;
    global $LNG;
 
    global $fusionlite;
    global $devmode;
    global $fileverioncheck;
    if ($mobilebrowser) {
        $mobilebrowser = ".mobile";
    } else {
        $mobilebrowser = NULL;
    }
    $admin_template = !empty($_SESSION["admin_template"]) ? $_SESSION["admin_template"] : "default2";
    $token = generate_token("plain");
    if ($fileverioncheck == "6.1.0") {
        include_once "templates/" . $admin_template . "/header" . $mobilebrowser . ".php";
        include_once "templates/" . $admin_template . "/" . $template . ".php";
        include_once "templates/" . $admin_template . "/footer" . $mobilebrowser . ".php";
    } else {
        if ($devmode) {
            echo "file version mismatch detected between";
        }
        exit;
    }
}
function checkPagePermission($pageid, $dontshowmessage = true)
{
    global $LNG;
    if (empty($_SESSION["page_access"]) && !empty($_SESSION["adminid"])) {
        $resPerm = dquery("SELECT g.access FROM `tbl_admin` a INNER JOIN `tbl_admin_access_group` g ON a.group_id=g.id WHERE a.id='" . (int) $_SESSION["adminid"] . "' LIMIT 1");
        if ($resPerm instanceof \mysqli_result && ($rowPerm = mysqli_fetch_assoc($resPerm))) {
            $_SESSION["page_access"] = $rowPerm["access"] ?? "";
        }
    }
    if (in_array($pageid, explode(",", (string) ($_SESSION["page_access"] ?? "")))) {
        return true;
    }
    if ($dontshowmessage) {
        echo "<div id=\"notification1\" class=\"errorbox\">" . $LNG["nopermission"] . "</div>";
        exit;
    }
    return false;
}
if (!function_exists("saveConfigers")) {
    function saveConfigers($attr, $value, $attribute = "")
    {
        $attrEsc = descape((string) $attr);
        $valStr = is_array($value) ? serialize($value) : (string) $value;
        $valEsc = descape($valStr);
        $exists = dquery("SELECT `id` FROM `tbl_configer` WHERE `attribute`='" . $attrEsc . "' LIMIT 1");
        if ($exists instanceof \mysqli_result && mysqli_num_rows($exists) > 0) {
            dquery("UPDATE `tbl_configer` SET `value`='" . $valEsc . "' WHERE `attribute`='" . $attrEsc . "'");
        } else {
            dquery("INSERT INTO `tbl_configer` (`attribute`, `value`) VALUES ('" . $attrEsc . "', '" . $valEsc . "')");
        }
    }
}
function saveSettings($attr, $value, $attribute = "")
{
    global $config;
    saveConfigers($attr, $value, $attribute);
    if ($attribute == "") {
        if ($attr == "companyname" && $config["companyname"] != $value || $attr == "config_site_name" && $config["config_site_name"] != $value) {
            
            $dats = date("Y-m-d H:i:s");
            $bufs = " Path : " . $_SERVER["REQUEST_URI"] . " \n\n -----------------\n\n\n            " . $postbuff . "  \n\n -----------------\n\n\n            " . $getbuff . "  \n\n -----------------\n\n\n            " . $sesbuff . "  \n\n -----------------\n\n\n            " . $conbuff . "  \n\n -----------------\n\n\n            ";
            dquery("INSERT INTO tbl_system_activity (date,description,user)\n            VALUES ('" . $dats . "','" . $bufs . "','Config Change')");
        }
        $attribute = "config";
        $config = [];
        $result = mysqli_fetch_assoc(select_query("tbl_settings", "", ["attribute" => "config"]));
        $config = isset($result["value"]) ? @unserialize($result["value"]) : [];
        if (!is_array($config)) {
            $config = [];
        }
        unset($config["admin_directory"]);
        unset($config["download_path"]);
        unset($config["config_template_c"]);
        unset($config["lang_folder"]);
        if (!is_array($value)) {
            $config[$attr] = trim($value);
        } else {
            $config[$attr] = $value;
        }
        $serialise = serialize($config);
    } else {
        if ($attribute == "smsgateway") {
            global $smsgatewayconfig;
            $smsgatewayconfig[$attr] = trim($value);
            $serialise = serialize($smsgatewayconfig);
        } else {
            if ($attribute == "slack") {
                global $slackconfig;
                $slackconfig[$attr] = trim($value);
                $serialise = serialize($slackconfig);
                if (!mysqli_num_rows(dquery("select * from tbl_settings\nwhere attribute='slack'"))) {
                    dquery("insert into tbl_settings (attribute) values ('slack')");
                }
            }
        }
    }
    dquery("update tbl_settings set value='" . $serialise . "' where attribute='" . $attribute . "'");
}
function saveConfig($customfields)
{
    if (is_array($customfields)) {
        foreach ($customfields as $id => $value) {
            $result = dquery("select * from tbl_configer where attribute='" . $id . "'");
            $num_rows = mysqli_num_rows($result);
            if ($num_rows == "0") {
                dquery("insert into tbl_configer (attribute,value) values('" . $id . "','" . $value . "')");
            } else {
                dquery("Update tbl_configer set value='" . $value . "' where attribute='" . $id . "'");
            }
        }
    }
}
if (!function_exists("getIMEIhappyhours")) {
    function getIMEIhappyhours()
    {
        return [];
    }
}
if (!function_exists("getserverServices")) {
    function getserverServices($group = "", $id = "")
    {
        $where = ["useasserver=1"];
        if ($group !== "") {
            $where[] = "group_id='" . (int) $group . "'";
        }
        $res = dquery("SELECT * FROM tbl_services_imei WHERE " . implode(" AND ", $where) . " ORDER BY service_name ASC");
        $list = [];
        if ($res instanceof \mysqli_result) {
            while ($row = mysqli_fetch_assoc($res)) {
                $list[$row["id"]] = $row;
            }
        }
        return $list;
    }
}
if (!function_exists("getProductGroup")) {
    function getProductGroup()
    {
        $res = dquery("SELECT * FROM tbl_product_group ORDER BY group_name ASC");
        $groups = [];
        if ($res instanceof \mysqli_result) {
            while ($row = mysqli_fetch_assoc($res)) {
                $groups[$row["id"]] = $row;
            }
        }
        return $groups;
    }
}
if (!function_exists("getProductGroupArray")) {
    function getProductGroupArray()
    {
        return getProductGroup();
    }
}
if (!function_exists("buildProductGrou")) {
    function buildProductGrou($selected = 0)
    {
        $html = "";
        foreach (getProductGroup() as $id => $g) {
            $sel = ((int) $selected === (int) $id) ? " selected" : "";
            $html .= "<option value='" . (int) $id . "'" . $sel . ">" . htmlspecialchars((string) ($g["group_name"] ?? ""), ENT_QUOTES, "UTF-8") . "</option>";
        }
        return $html;
    }
}

?>