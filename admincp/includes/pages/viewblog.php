<?php
if (!$p2) {
    include "blog.head.php";
    echo "     <div id=\"tabcontent\">\n";
}

    $pageid = 208;
    checkPagePermission($pageid);
global $db_host, $db_user, $db_pass, $db_name;
$DB_USER = $db_user ?: "root";
$DB_PASS = $db_pass ?? "";
$DB_HOST = $db_host ?: "127.0.0.1";
$DB_NAME = $db_name ?: "dhru_local";  

  $pdo = new PDO("mysql:host=" . ($DB_HOST ?: "127.0.0.1") . ";dbname=" . ($DB_NAME ?: "dhru_local"), $DB_USER ?: "root", $DB_PASS ?? "");
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $stmt = $pdo->query("SELECT * FROM tbl_blogposts");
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
                <th>cat</th>
                <th>title</th>
                <th>author</th>
               <th>post</th>
                 <th>date</th>
                   <th>status</th>
                    <th>comments</th>
                    <th>teaser</th>
                    <th>type</th>
                 <th>icon</th>
                   <th>sort</th>
                    <th>permalink</th>
                    <th>showblog</th>
                      <th>startdate</th>
                    <th>enddate</th>
                   
            </tr>
        </thead>
        <tbody>
          <?php
             foreach ($users as $user) {
    ?>
         <tr>
                <td><?=$user['id']?></td>
                <td><?=$user['cat']?></td>
                <td><?=$user['title']?></td>
                <td><?=$user['author']?></td>
                <td><?=$user['post']?></td>
                 <td><?=$user['date']?></td>
                <td><?=$user['status']?></td>
                <td><?=$user['comments']?></td>
               <td><?=$user['teaser']?></td>
                <td><?=$user['type']?></td>
                <td><?=$user['icon']?></td>
                <td><?=$user['sort']?></td>
                <td><?=$user['permalink']?></td>
                <td><?=$user['showblog']?></td>
                 <td><?=$user['startdate']?></td>
                <td><?=$user['enddate']?></td>
                
            </tr>
    <?php

?>
        </tbody>
    </table>
<?php



}
$fileverioncheck = "6.1.0";

