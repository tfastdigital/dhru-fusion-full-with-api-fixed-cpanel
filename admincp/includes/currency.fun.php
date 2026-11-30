<?php
define("DEFINE_MY_ACCESS", true);
define("DEFINE_DHRU_FILE", true);
function getCurrencyRates($exchangecode = "", $response = false)
{
    $result = select_query("tbl_currencies", "", ["`default`" => "1"]);
    $data = mysqli_fetch_assoc($result);
    $currencycode = $data["code"];
    $curlreturn = initCurl("https://open.er-api.com/v6/latest/" . urlencode((string) $currencycode), []);
    $curlreturn = json_decode((string) $curlreturn, true);
    $exchrate[$currencycode] = 1;
    if (!empty($curlreturn["rates"]) && is_array($curlreturn["rates"])) {
        foreach ($curlreturn["rates"] as $code => $rate) {
            $exchrate[(string) $code] = (string) $rate;
        }
    }
    if ($exchangecode) {
        foreach ($exchrate as $cd => $rt) {
            if ($cd == $exchangecode) {
                return $rt;
            }
        }
        exit;
    } else {
        $baserate = $exchrate[$currencycode];
        $result = select_query("tbl_currencies", "", ["`default`" => ["sqltype" => "NEQ", "value" => "1"]], "code", "ASC");
        while ($data = mysqli_fetch_assoc($result)) {
            $id = $data["id"];
            $code = $data["code"];
            $coderate = $exchrate[$code];
            if (0 < $coderate) {
                if (!$baserate) {
                    $baserate = 1;
                }
                if (!$data["dontupdate"]) {
                    $exchangerate = round(1 / ($baserate / $coderate), 5);
                    update_query("tbl_currencies", ["rate" => $exchangerate], ["id" => $id]);
                    $msg .= "Updated " . $code . " Exchange Rate to " . $exchangerate . "<br>";
                }
            } else {
               $exchangerate = round(1 / ($baserate / $coderate), 5);
                    update_query("tbl_currencies", ["rate" => $exchangerate], ["id" => $id]);
                    $msg .= "Updated " . $code . " Exchange Rate to " . $exchangerate . "<br>";
            }
        }
        if ($response) {
            return $exchrate;
        }
        return $msg;
    }
}

?>