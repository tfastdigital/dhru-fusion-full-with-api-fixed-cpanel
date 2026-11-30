<?php
session_name("DHRUFUSION");
session_set_cookie_params(0, "/", NULL, false, true);
session_start();
if (isset($_SESSION["adminid"]) && $_GET["template"] && $_GET["file"]) {
    if (deregi("css/", $_GET["file"])) {
        include "../../templates/" . $_GET["template"] . "/" . $_GET["file"];
    } else {
        include "../../templates/" . $_GET["template"] . "/" . $_GET["file"] . ".tpl";
    }
}
$fileverioncheck = "6.1.0";

?>