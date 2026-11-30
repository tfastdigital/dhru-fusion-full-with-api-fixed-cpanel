<?php
$database = $conn->query("SELECT database() as db");
$database = $database->fetch(PDO::FETCH_ASSOC);
$result = $conn->query("SHOW TABLE STATUS FROM " . $database["db"]);
while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
    $tabled = $row["Name"];
    $RETURN["optimize"][] = $tabled;
}
$RETURN["status"] = "success";

?>