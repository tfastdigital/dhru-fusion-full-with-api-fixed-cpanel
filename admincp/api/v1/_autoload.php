<?php
if ($_include) {
    $apiname = explode(",", $_include);
    foreach ($apiname as $apis) {
        if (is_file("actions/" . $apis . "/function.php")) {
            include_once "actions/" . $apis . "/function.php";
        }
    }
}

?>