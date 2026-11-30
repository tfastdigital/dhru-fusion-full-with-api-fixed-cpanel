<?php
$tpl = !empty($_SESSION["admin_template"]) ? preg_replace("/[^a-zA-Z0-9_-]/", "", $_SESSION["admin_template"]) : "default2";
if (!is_dir(__DIR__)) {
    $tpl = "default2";
}
$ver = htmlspecialchars((string) ($versioncatch ?? "8.1"), ENT_QUOTES, "UTF-8");
$charset = htmlspecialchars((string) ($config["admincharset"] ?? "UTF-8"), ENT_QUOTES, "UTF-8");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="<?php echo $charset; ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <title><?php echo htmlspecialchars((string) ($pagetitle ?? "Admin"), ENT_QUOTES, "UTF-8"); ?> | Dhru Fusion</title>
    <link rel="stylesheet" href="includes/bootstrap/css/bootstrap.css?v=<?php echo $ver; ?>" />
    <link rel="stylesheet" href="includes/bootstrap-datepicker/css/bootstrap-datepicker3.min.css?v=<?php echo $ver; ?>" />
    <link rel="stylesheet" href="templates/<?php echo $tpl; ?>/css/chosen.min.css?v=<?php echo $ver; ?>" />
    <link rel="stylesheet" href="templates/<?php echo $tpl; ?>/menu.css?v=<?php echo $ver; ?>" />
    <link rel="stylesheet" href="templates/<?php echo $tpl; ?>/x-main2.css?v=<?php echo $ver; ?>" />
    <link rel="stylesheet" href="templates/<?php echo $tpl; ?>/x-dashboard.css?v=<?php echo $ver; ?>" />
    <script src="templates/<?php echo $tpl; ?>/js/jquery.min.js?v=<?php echo $ver; ?>"></script>
    <script src="includes/bootstrap/js/bootstrap.bundle.js?v=<?php echo $ver; ?>"></script>
    <script src="includes/bootstrap-datepicker/js/bootstrap-datepicker.min.js?v=<?php echo $ver; ?>"></script>
    <script src="includes/js/jquery.tablesorter.js?v=<?php echo $ver; ?>"></script>
    <script src="templates/<?php echo $tpl; ?>/js/jquery.ibutton.js?v=<?php echo $ver; ?>"></script>
    <script src="templates/<?php echo $tpl; ?>/js/chosen.jquery.js?v=<?php echo $ver; ?>"></script>
    <script src="templates/<?php echo $tpl; ?>/js/x-main2.fun.js?v=<?php echo $ver; ?>"></script>
</head>
<body class="desktop-screen">
<div class="wrapper">
<div class="main-wrapper">
<div class="main-content">
