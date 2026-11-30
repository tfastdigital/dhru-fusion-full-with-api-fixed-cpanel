<?php
echo "<style>\n    .default_dg_table thead tr th:last-child, #main_tbl thead tr th:last-child {\n        width: auto !important;\n    }\n</style>\n<div id=\"tabcontent\">\n\n";
include "supplier.head.php";
echo "<style>\n    .imei,.file,.server,.shop{height:15px;width:15px;float: left;margin:3px}\n    .imei{background: #F0AA65;}\n    .file{background: #c4bfd9;}\n    .server{background: #90c0db;}\n    .shop{background: #a4cc8a;}\n    .default_dg_table thead tr th:last-child, #main_tbl thead tr th:last-child{width:auto}\n</style>\n";
licince\chkLitePlus();
licince\chklite();
$pageid = 285;
checkPagePermission($pageid);
include ROOTDIR . "/includes/clients.fun.inc.php";

global $db_host, $db_user, $db_pass, $db_name;
$DB_USER = $db_user ?: "root";
$DB_PASS = $db_pass ?? "";
$DB_HOST = $db_host ?: "127.0.0.1";
$DB_NAME = $db_name ?: "dhru_local";  

  $pdo = new PDO("mysql:host=" . ($DB_HOST ?: "127.0.0.1") . ";dbname=" . ($DB_NAME ?: "dhru_local"), $DB_USER ?: "root", $DB_PASS ?? "");
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $pdo->query("SELECT * FROM tbl_supplier");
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
                <th>Username</th>
                 <th>E-Mail</th>
                  <th>E-Access</th>
                <th>Düzenle</th>
            </tr>
        </thead>
        <tbody>
          <?php
             foreach ($users as $user) {
    ?>
         <tr>
                <td><?=$user['id']?></td>
                <td><?=$user['username']?></td>
                <td><?=$user['email']?></td>
                <td><?=$user['access_key']?></td>
             
       
                <td><a style="    background: #28ac7c;
    color: white;
    padding: 5px 10px;
    text-align: center;
    border-radius: 3px;" href="https://diamondgsm.com/admincp/main2.php?page=editsupplier&id=<?=$user['id']?>">Düzenle</a></td>
               
            </tr>
    <?php
}

?>
        </tbody>
    </table>
<?php



?>