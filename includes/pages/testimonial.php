<?php
define("DEFINE_MY_ACCESS", true);
define("DEFINE_DHRU_FILE", true);
define("CLIENT", true);
define("SSLON", true);

require "comm.php";
require "includes/fun.inc.php";
require "includes/client.area.inc.php";

$currentpage = "testimonial";
$pagetitle = $lng_languag["testimonial"] ?? "Testimonials";
if (($config["cms_seofriendly"] ?? "") === "on") {
    $link = "add-testimonial.html";
} else {
    $link = "testimonial.php?addtestimonial=true";
}

$_nav = "<a href=\"index.php\">" . ($lng_languag["home"] ?? "Home") . "</a> / ";
$_nav .= "<a href=\"testimonial.php\">" . $pagetitle . "</a>";
$pageicon = "";
$templatefile = "testimonial";
installclient($pagetitle, $pageicon, $_nav);

if (empty($config["testimonial"])) {
    $tempalte_ver["block"] = true;
    $tempalte_ver["notification"]["error"] = $lng_languag["pagedisabled"] ?? "Page disabled";
    output($templatefile);
    exit;
}

$allpages = [];
$allpagesresult = dquery("SELECT id, author, email, comment, date FROM tbl_testimonial WHERE status='published' ORDER BY id DESC");
if ($allpagesresult) {
    while ($allpagesrow = mysqli_fetch_assoc($allpagesresult)) {
        $allpages[] = [
            "id" => $allpagesrow["id"],
            "author" => htmlspecialchars((string) $allpagesrow["author"], ENT_QUOTES, "UTF-8"),
            "email" => htmlspecialchars((string) $allpagesrow["email"], ENT_QUOTES, "UTF-8"),
            "comment" => nl2br(htmlspecialchars((string) $allpagesrow["comment"], ENT_QUOTES, "UTF-8")),
            "date" => htmlspecialchars((string) $allpagesrow["date"], ENT_QUOTES, "UTF-8"),
        ];
    }
}

$smarty->assign("allpages", $allpages);
$smarty->assign("link", $link);

if (!empty($addtestimonial) || !empty($_GET["addtestimonial"])) {
    $tempalte_ver["author"] = "<input type='text' class='form-control' name='author' required />";
    $tempalte_ver["email"] = "<input type='email' class='form-control' name='email' value='' required />";
    $tempalte_ver["comment"] = "<textarea class='form-control' name='comment' rows='7' cols='50' required></textarea>";
    $tempalte_ver["captcha"] = "<img src='widget/verificationimage.php?res' alt='verification image, type it in the box' align='absbottom' />\n<input type='text' class='form-control' name='captcha' required />";
    $tempalte_ver["action_link"] = "includes/getdata/testimonial.save.php?action=save";
    $smarty->assign("addtestimonial", true);
}

$fileverioncheck = "6.1.0";
DisplayOutput($templatefile);
