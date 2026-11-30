<?php
if (!isset($_SESSION["adminid"])) {
    exit;
}
echo "\n ";
if ($defaultpageload) {
    include $defaultpageload;
} else {
    include "productfeature.add.php";
}
echo "\n";
$fileverioncheck = "6.1.0";

?>