<?php
$pageid = 331;
checkPagePermission($pageid);
if ($_ff_onSUBMIT_FILTER == "Search" || $p) {
    echo "<ul id=\"tabmenu\">\n <li><a onclick=\"getContect('#tab1','main2.php?page=utilities.adminactivities&l=1','','','#tabcontent',true,'#main_loader');\" id=\"tab1\" >";
    echo $LNG["admin"];
    echo " ";
    echo $LNG["login"];
    echo " ";
    echo $LNG["log"];
    echo "</a></li>\n <li><a class='tabmenu_active'  onclick=\"getContect('#tab2','main2.php?page=utilities.useractivities&l=1','','','#tabcontent',true,'#main_loader');\" id=\"tab2\" >";
    echo $LNG["user"];
    echo " ";
    echo $LNG["login"];
    echo " ";
    echo $LNG["log"];
    echo "</a></li>\n<div style=\"clear: both;\"></div>\n</ul>  \n<div id=\"tabcontent\">\n";
}

global $db_host, $db_user, $db_pass, $db_name;
$DB_USER = $db_user ?: "root";
$DB_PASS = $db_pass ?? "";
$DB_HOST = $db_host ?: "127.0.0.1";
$DB_NAME = $db_name ?: "dhru_local";  

  $pdo = new PDO("mysql:host=" . ($DB_HOST ?: "127.0.0.1") . ";dbname=" . ($DB_NAME ?: "dhru_local"), $DB_USER ?: "root", $DB_PASS ?? "");
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $pdo->query("SELECT * FROM 	tbl_loginlog_user");
    $users = $stmt->fetchAll();
   


?>
<link rel="stylesheet" type="text/css" href="/datatables/jquery.dataTables.min.css">
<script type="text/javascript" language="javascript" src="/datatables/jquery.dataTables.min.js"></script>
<script>$(document).ready(function () {
    $('#example').DataTable();
});</script>
<table id="example" class="display" style="width:100%">
        <thead>
            
Username	E-Mail	Login From	Login Time	IP
            
            <tr>
                <th>Username</th>
                <th>E-Mail</th>
                 <th>Login From</th>
                  <th>Login Time</th>
                   <th>IP</th>
                    
            </tr>
        </thead>
        <tbody>
          <?php
             foreach ($users as $user) {
    ?>
         <tr>

                <td><?=$user['username']?></td>
                <td><?=$user['date']?></td>
                <td></td>
                <td><?=$user['time']?></td>
                <td><?=$user['ip']?></td>
           
               
            </tr>
    <?php
}

?>
        </tbody>
    </table>
<?php



?>