<?php
echo "<div id=\"notification1\" class=\"info\">Database base backup no longer supports, due to security reasons.\n    Please use hosting provider backup options.</div>\n";
exit;
function backsp($value)
{
    $value = addslashes($value);
    return $value;
}

?>