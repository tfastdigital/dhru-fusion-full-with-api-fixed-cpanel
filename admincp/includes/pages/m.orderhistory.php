<?php
if (!isset($_SESSION["adminid"])) {
    exit;
}
echo "<script>\n\$(document).ready(function() {\n        MgetOrder('";
echo $u;
echo "','#userlistd','false','');\n});        \n</script>\n    \n     <div class=\"content\">\n<div class=\"panel\">\n            <h2>IMEI Orders</h2>\n            <div class=\"grid\"  id=\"userlistd\" >\n               \n            </div>\n</div>\n</div>\n\n\n";

?>