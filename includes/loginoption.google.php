<?php
include "google.class.php";
$association_handle = GoogleOpenID::getAssociationHandle();
$googleLogin = GoogleOpenID::createRequest("ver5x/includes/loginoption.return.google.php", $association_handle, true);
$googleLogin->redirect();

?>