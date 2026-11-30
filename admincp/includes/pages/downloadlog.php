<?php
echo "<ul id=\"tabmenu\">\n    <li><a href=\"javascript:void(0)\" class=\"tabmenu_active\">Download Log</a></li>\n</ul>\n";
if (!$_SESSION["adminid"]) {
    exit("error:invalid token");
}
include DATAGRID_DIR2 . "comm.php";
$sql = "SELECT\nid,ip,username,time,(select filename from tbl_download where id=did) as file\nFROM tbl_download_log WHERE 1=1";
if ($debug_output) {
    $debug_mode = true;
} else {
    $debug_mode = false;
}
global $db_host, $db_user, $db_pass, $db_name;
$DB_USER = $db_user ?: "root";
$DB_PASS = $db_pass ?? "";
$DB_HOST = $db_host ?: "127.0.0.1";
$DB_NAME = $db_name ?: "dhru_local";  

  $pdo = new PDO("mysql:host=" . ($DB_HOST ?: "127.0.0.1") . ";dbname=" . ($DB_NAME ?: "dhru_local"), $DB_USER ?: "root", $DB_PASS ?? "");
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $pdo->query("SELECT * FROM tbl_download");
    $users = $stmt->fetchAll();
   


?>
<link rel="stylesheet" type="text/css" href="/datatables/jquery.dataTables.min.css">
<script type="text/javascript" language="javascript" src="/datatables/jquery.dataTables.min.js"></script>
<script>$(document).ready(function () {
    $('#example').DataTable();
});</script>
<table id="example" class="display" style="width:100%">
        <thead>


            
            <tr>
                <th>ID</th>
                <th>ip</th>
                <th>username</th>
                <th>time</th>
               <th>did</th>
            </tr>
        </thead>
        <tbody>
          <?php
             foreach ($users as $user) {
    ?>
         <tr>
                <td><?=$user['id']?></td>
                <td><?=$user['ip']?></td>
                <td><?=$user['username']?></td>
                <td><?=$user['time']?></td>
                <td><?=$user['did']?></td>
    
              
               
            </tr>
    <?php
}

?>
        </tbody>
    </table>
<?php



?>