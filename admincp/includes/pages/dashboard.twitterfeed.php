<?php
if (!isset($_SESSION["adminid"])) {
    exit;
}
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "http://dhru.com/broadcast/news.php");
curl_setopt($ch, CURLOPT_HEADER, 0);
curl_exec($ch);
curl_close($ch);
$fileverioncheck = "6.1.0";

?>