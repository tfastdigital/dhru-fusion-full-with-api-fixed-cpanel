<?php
include "google.class.php";
$googleLogin = GoogleOpenID::getResponse();
if ($googleLogin->success()) {
    $user_id = $googleLogin->identity();
    $user_email = $googleLogin->email();
    echo "Login Success : " . $user_email;
} else {
    echo "Login Faild";
}

?>