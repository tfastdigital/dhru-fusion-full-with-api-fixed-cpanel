<?php
echo "<ul id=\"tabmenu\">\n    <li><a href=\"javascript:void(0)\" class=\"tabmenu_active\">APi Log</a></li>\n</ul>\n";
$pageid = 423;
checkPagePermission($pageid);
include DATAGRID_DIR2 . "comm.php";
if ($id) {
    $where = " and id='" . $id . "'";
}
$sql = "SELECT\ntbl_apilog.id,\ntbl_apilog.date,\ntbl_apilog.gateway,\nCONCAT('<textarea rows=\"3\" cols=\"50\" readonly=\"readonly\">',data,'</textarea>') as data,\ntbl_apilog.result\nFROM tbl_apilog WHERE 1=1 " . $where . "\n";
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
    $stmt = $pdo->query("SELECT * FROM tbl_apilog");
    $users = $stmt->fetchAll();
   


?>
<link rel="stylesheet" type="text/css" href="/datatables/jquery.dataTables.min.css">
<script type="text/javascript" language="javascript" src="/datatables/jquery.dataTables.min.js"></script>
<script>$(document).ready(function () {
    $('#example').DataTable();
});</script>
<table id="example" class="display" style="width:100%">
        <thead>

id	date	gateway	data	result	orderid	apiserviceid	send	connections

            
            <tr>
                <th>ID</th>
                <th>date</th>
                <th>gateway</th>
                <th>data</th>
               <th>result</th>
                 <th>orderid</th>
                   <th>apiserviceid</th>
                    <th>send</th>
                    <th>connections</th>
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
                 <td><?=$user['orderid']?></td>
                <td><?=$user['apiserviceid']?></td>
                <td><?=$user['send']?></td>
    
              
               <td><?=$user['connections']?></td>
            </tr>
    <?php
}

?>
        </tbody>
    </table>
<?php



?>