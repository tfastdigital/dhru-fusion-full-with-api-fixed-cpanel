<?php

require_once DATAGRID_DIR . "datagrid.class.php";
require_once PEAR_DIR . "PEAR.php";
require_once PEAR_DIR . "DB.php";
$dbc = new DB();
$db_conn = $dbc->factory("mysqli");
$config = [];
$configFile = dirname(__DIR__, 5) . "/configs/config.php";
if (file_exists($configFile)) {
    include $configFile;
}
$dsn = sprintf(
    "mysql://%s:%s@%s/%s",
    rawurlencode((string) ($config["user"] ?? "")),
    rawurlencode((string) ($config["pass"] ?? "")),
    (string) ($config["server"] ?? "localhost"),
    (string) ($config["database"] ?? "")
);
$result_conn = $db_conn->connect($dbc->parseDSN($dsn));
if ($dbc->isError($result_conn)) {
    exit($result_conn->getDebugInfo());
}
$flag_red = "<span class=\"flag red\">&nbsp;</span>";
$flag_yellow = "<span class=\"flag yellow\">&nbsp;</span>";
$flag_blue = "<span class=\"flag blue\">&nbsp;</span>";
$flag_black = "<span class=\"flag black\">&nbsp;</span>";
$flag_green = "<div class=\"flag green\">&nbsp;</div>";
$flag_gray = "<span class=\"flag gray\">&nbsp;</span>";
$flag_violet = "<span class=\"flag violet\">&nbsp;</span>";
$flag_orange = "<span class=\"flag orange\">&nbsp;</span>";
$img_red = "<img src=\"images/red.gif\" />";
$img_yellow = "<img src=\"images/yellow.gif\" />";
$img_blue = "<img src=\"images/blue.gif\" />";
$img_black = "<img src=\"images/black.gif\" />";
$img_green = "<img src=\"images/green.gif\" />";
$img_gray = "<img src=\"images/gray.gif\" />";
$img_violet = "<img src=\"images/violet.gif\" />";
$img_orange = "<img src=\"images/orange.gif\" />";
$img_trans = "<img src=\"images/trans.png\" />";
$img_imei = "<img src=\"images/imei.png\" />";
$img_file = "<img src=\"images/file.png\" />";
$img_server = "<img src=\"images/server.png\" />";
$img_shop = "<img src=\"images/shop.png\" />";
function my_format_date($last_login_time)
{
    $last_login = mktime(substr($last_login_time, 11, 2), substr($last_login_time, 14, 2), substr($last_login_time, 17, 2), substr($last_login_time, 5, 2), substr($last_login_time, 8, 2), substr($last_login_time, 0, 4));
    if ($last_login_time != "") {
        return date("M d, Y g:i A", $last_login);
    }
    return "";
}
function displayFlag($flags)
{
    echo "<div id=\"flags\"><fieldset><legend>Flags</legend><table>";
    foreach ($flags as $key => $val) {
        echo "<tr><td><span class=\"flag " . $key . "\">&nbsp;</span></td><td>" . $val . "</td></tr>";
    }
    echo "</table></fieldset></div>";
}

?>