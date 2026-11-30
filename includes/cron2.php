<?php
define("DEFINE_MY_ACCESS", true);
define("DEFINE_DHRU_FILE", true);
define("API", true);
error_reporting(0);

require "../comm.php";

$autho = (string) ($_REQUEST["autho"] ?? ($_REQUEST["a"] ?? ""));
if (!empty($config["cron_password"]) && !hash_equals((string) $config["cron_password"], $autho)) {
    echo "Authentication failed <br/>" . htmlspecialchars((string) ($remote_ip ?? ""), ENT_QUOTES, "UTF-8");
    exit;
}

$action = preg_replace("/[^A-Za-z0-9_]/", "", (string) ($_REQUEST["action"] ?? ""));
require_once ROOTDIR . "/includes/fun.inc.php";
require_once ROOTDIR . "/includes/apiserver.fun.php";

switch ($action) {
    case "security":
        if (file_exists(ROOTDIR . "/includes/cron3.php")) {
            include ROOTDIR . "/includes/cron3.php";
        }
        break;
    case "pricechange":
    case "invoice":
    case "newservice":
    default:
        if (file_exists(ROOTDIR . "/includes/cron.php")) {
            include ROOTDIR . "/includes/cron.php";
        }
        break;
}
