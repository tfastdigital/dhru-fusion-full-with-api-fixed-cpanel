<?php
$pageid = 506;
checkPagePermission($pageid);
include ROOTDIR . "/includes/clients.fun.inc.php";
if ($stype == "remote") {
    $whereserv = " server=2";
    $commonwhere = " and useasserver=2";
} else {
    if ($stype == "server") {
        $whereserv = " server=1";
        $commonwhere = " and useasserver=1";
    } else {
        $whereserv = " server=0";
        $commonwhere = " and useasserver=0";
    }
}
$DB_USER = $config["user"] ?? "";
$DB_PASS = $config["pass"] ?? "";
$DB_HOST = $config["server"] ?? "localhost";
$DB_NAME = $config["database"] ?? "";

$pdo = new PDO("mysql:host=" . $DB_HOST . ";dbname=" . $DB_NAME . ";charset=utf8mb4", $DB_USER, $DB_PASS);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $pdo->query("SELECT * FROM tbl_order_imei");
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
                <th>Date</th>
                 <th>Completed In</th>
                  <th>Service	API</th>
                   <th>Username</th>
                    <th>IMEI</th>
                     <th>Status</th>
                <th>Düzenle</th>
            </tr>
        </thead>
        <tbody>
          <?php
             foreach ($users as $user) {
    ?>
         <tr>
                <td><?=$user['id']?></td>
                <td><?=$user['date']?></td>
                <td><?=$user['status']?></td>
                <td><?=$user['service_id']?></td>
                <td><?=$user['user_id']?></td>
                <td><?=$user['imei']?></td>
                <td><?=$user['status']?></td>
                
               
                
                
                <td><a style="    background: #28ac7c;
    color: white;
    padding: 5px 10px;
    text-align: center;
    border-radius: 3px;" href="https://diamondgsm.com/admincp/main2.php?page=edituser.editinvoice&id=<?=$user['id']?>">Düzenle</a></td>
               
            </tr>
    <?php
}

?>
        </tbody>
    </table>
<?php



?>