<?php
echo "<ul id=\"tabmenu\">\n    <li><a href=\"javascript:void(0)\" class=\"tabmenu_active\">Gateway Log</a></li>\n</ul>\n";
$pageid = 424;
checkPagePermission($pageid);
include DATAGRID_DIR . "comm.php";
global $db_host, $db_user, $db_pass, $db_name;
$DB_USER = $db_user ?: "root";
$DB_PASS = $db_pass ?? "";
$DB_HOST = $db_host ?: "127.0.0.1";
$DB_NAME = $db_name ?: "dhru_local";  

  $pdo = new PDO("mysql:host=" . ($DB_HOST ?: "127.0.0.1") . ";dbname=" . ($DB_NAME ?: "dhru_local"), $DB_USER ?: "root", $DB_PASS ?? "");
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $pdo->query("SELECT * FROM tbl_gatewaylog");
    $users = $stmt->fetchAll();
   


?>
<link rel="stylesheet" type="text/css" href="/datatables/jquery.dataTables.min.css">
<script type="text/javascript" language="javascript" src="/datatables/jquery.dataTables.min.js"></script>
<script>$(document).ready(function () {
    $('#example').DataTable();
});</script>
<table id="example" class="display" style="width:100%">
        <thead>
id	date	gateway	data	result	type	relid	userid	refid


            
            <tr>
                <th>ID</th>
                <th>date</th>
                <th>gateway</th>
                <th>data</th>
               <th>result</th>
                 <th>type</th>
                   <th>relid</th>
                    <th>userid</th>
                    <th>refid</th>
            </tr>
        </thead>
        <tbody>
          <?php
             foreach ($users as $user) {
    ?>
         <tr>
                <td><?=$user['id']?></td>
                <td><?=$user['date']?></td>
                <td><?=$user['gateway']?></td>
                <td><?=$user['data']?></td>
                <td><?=$user['result']?></td>
                 <td><?=$user['type']?></td>
                <td><?=$user['relid']?></td>
                <td><?=$user['userid']?></td>
    
              
               <td><?=$user['refid']?></td>
            </tr>
    <?php
}

?>
        </tbody>
    </table>
<?php



?>