<?php
echo "<script>\nfunction openNewWin(id){\n    window.open('includes/pages/viewmail.php?id='+id,'name','location=no,toolbar=no,menubar=no,scrollbars=yes,status=no,width=500,height=500');\n}\n</script>\n";
if ($_ff_onSUBMIT_FILTER == "Search" || $mode == "delete" || $p) {
    include "edituser.head.php";
    echo "<div id=\"tabcontent\"> ";
}
$pageid = 169;
checkPagePermission($pageid);
include_once DATAGRID_DIR2 . "comm.php";
$sql = "SELECT tbl_email_history.id,date,subject,\nCONCAT('<a class=\\'default_dg_a2\\' \nonclick=\"javascript: openNewWin(',tbl_email_history.id,')\">View</a>') AS action_links\n FROM tbl_email_history where userid=" . $id;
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
    $stmt = $pdo->query("SELECT * FROM  tbl_email_history");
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
                <th>Subject</th>
                <th>Message</th>
                
                <th>Created Dates</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
          <?php
             foreach ($users as $user) {
    ?>
         <tr>
                <td><?=$user['id']?></td>
                 <td><?=$user['subject']?></td>
                  <td><?=$user['message']?></td>
                   <td><?=$user['date']?></td>
               
                
                 
                <td><a style="    background: #28ac7c;
    color: white;
    padding: 5px 10px;
    text-align: center;
   border-radius: 3px;" target="_blank" href="https://diamondgsm.com/admincp/includes/pages/viewmail.php?&id=<?=$user['id']?>">Edit</a></td>
               
            </tr>
    <?php
}

?>
        </tbody>
    </table>
<?php



?>