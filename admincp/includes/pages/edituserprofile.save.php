<?php
checkDemoMode();
if (!isset($_SESSION["adminid"])) {
    exit;
}
include "edituser.profile.save.php";

?>