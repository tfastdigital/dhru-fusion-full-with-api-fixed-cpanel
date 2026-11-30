<?php
require_once DATAGRID_DIR . "datagrid.class.php";
set_include_path(PEAR_DIR . PATH_SEPARATOR . get_include_path());
require_once PEAR_DIR . "PEAR.php";
require_once PEAR_DIR . "DB.php";
$dbc = new DB();
require_once PEAR_DIR . "DB/mysqli.php";
$db_conn = new DB_mysqli();
global $db_host, $db_user, $db_pass, $db_name;
$dgHost = !empty($DB_HOST) ? $DB_HOST : (!empty($db_host) ? $db_host : "127.0.0.1");
$dgUser = !empty($DB_USER) ? $DB_USER : (!empty($db_user) ? $db_user : "root");
$dgPass = isset($DB_PASS) ? $DB_PASS : ($db_pass ?? "");
$dgName = !empty($DB_NAME) ? $DB_NAME : (!empty($db_name) ? $db_name : "dhru_local");
$result_conn = $db_conn->connect($dbc->parseDSN("mysql://" . $dgUser . ":" . $dgPass . "@" . $dgHost . "/" . $dgName));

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
    foreach ($flags as $flags => $val) {
        echo "<tr><td><span class=\"flag " . $val . "\">&nbsp;</span></td><td>" . $val . "</td></tr>";
    }
    echo "</table></fieldset></div>";
}

?>