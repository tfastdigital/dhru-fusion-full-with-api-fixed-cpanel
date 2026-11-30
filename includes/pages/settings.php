<?php
define("DEFINE_MY_ACCESS", true);
define("DEFINE_DHRU_FILE", true);
define("CLIENT", true);
define("SSLON", true);
require "./comm.php";
require_once ROOTDIR . "/includes/fun.inc.php";
require_once ROOTDIR . "/includes/client.area.inc.php";

if (!isset($_SESSION["uid"]) || !$_SESSION["uid"]) {
    header("Location: " . _url("index"));
    exit;
}

$uid = (int) $_SESSION["uid"];
$action = isset($_REQUEST["action"]) ? preg_replace("/[^0-9\\-a-zA-Z]/i", "", $_REQUEST["action"]) : "profile";
if (!$action) {
    $action = "profile";
}
if ($action === "services") {
    $action = "myservice";
}

$standalone = isset($_REQUEST["standalone"]) && $_REQUEST["standalone"] === "true";
$currentpage = "settings";
$tempalte_ver["currentsubmenu"] = $action;
$tempalte_ver["standalone"] = $standalone;
$tempalte_ver["token"] = generate_token("form");

$userRow = mysqli_fetch_assoc(dquery("SELECT * FROM tblUsers WHERE id='" . $uid . "' LIMIT 1"));
if (!$userRow) {
    header("Location: " . _url("logout"));
    exit;
}

$_nav = "<a href=\"" . _url("main") . "\">" . ($lng_languag["dashboard"] ?? "Dashboard") . "</a> / ";

if ($action === "profile") {
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["first_name"])) {
        $fname = descape(trim($_POST["first_name"] ?? ""));
        $lname = descape(trim($_POST["last_name"] ?? ""));
        $phone = descape(trim($_POST["phone"] ?? ""));
        $address1 = descape(trim($_POST["address1"] ?? ""));
        $city = descape(trim($_POST["city"] ?? ""));
        $state = descape(trim($_POST["state"] ?? ""));
        $postcode = descape(trim($_POST["postcode"] ?? ""));
        dquery("UPDATE tblUsers SET firstname='" . $fname . "', lastname='" . $lname . "', phonenumber='" . $phone . "', address1='" . $address1 . "', city='" . $city . "', state='" . $state . "', postcode='" . $postcode . "' WHERE id='" . $uid . "'");
        $userRow = mysqli_fetch_assoc(dquery("SELECT * FROM tblUsers WHERE id='" . $uid . "' LIMIT 1"));
        $tempalte_ver["notification"]["success"] = $lng_languag["profilesaved"] ?? "Profile updated successfully.";
    }
    $pagetitle = $lng_languag["editprofile"] ?? "Edit Profile";
    $_nav .= "<a href=\"" . _url("settings/profile") . "\">" . $pagetitle . "</a>";
    $templatefile = "client_settings_profile";
    $tempalte_ver["actionpasswordlink"] = _url("settings/password");
    $tempalte_ver["actionpinlink"] = _url("settings/pin");
    $tempalte_ver["actionloginlink"] = _url("settings/logins");
    $tempalte_ver["secondauthlink"] = _url("settings/action/logins/towstep/true");
    $tempalte_ver["username"] = htmlspecialchars($userRow["username"] ?? "");
    $tempalte_ver["email"] = htmlspecialchars($userRow["email"] ?? "");
    $tempalte_ver["first_name"] = '<input type="text" class="form-control" name="first_name" value="' . htmlspecialchars($userRow["firstname"] ?? "") . '">';
    $tempalte_ver["last_name"] = '<input type="text" class="form-control" name="last_name" value="' . htmlspecialchars($userRow["lastname"] ?? "") . '">';
    $tempalte_ver["phone"] = '<input type="text" class="form-control" name="phone" value="' . htmlspecialchars($userRow["phonenumber"] ?? "") . '">';
    $tempalte_ver["address1"] = '<input type="text" class="form-control" name="address1" value="' . htmlspecialchars($userRow["address1"] ?? "") . '">';
    $tempalte_ver["city"] = '<input type="text" class="form-control" name="city" value="' . htmlspecialchars($userRow["city"] ?? "") . '">';
    $tempalte_ver["state"] = '<input type="text" class="form-control" name="state" value="' . htmlspecialchars($userRow["state"] ?? "") . '">';
    $tempalte_ver["postcode"] = '<input type="text" class="form-control" name="postcode" value="' . htmlspecialchars($userRow["postcode"] ?? "") . '">';
} elseif ($action === "statement") {
    $pagetitle = $lng_languag["statement"] ?? "My Statement";
    $_nav .= "<a href=\"" . _url("settings/statement") . "\">" . $pagetitle . "</a>";
    $templatefile = "client_settings_statement";
    $tempalte_ver["downloadlink"] = _url("download/action/exportstatement");
    $where = "uid='" . $uid . "'";
    if (!empty($_POST["search"])) {
        $stype = (int) $_POST["search"];
        if ($stype === 1) {
            $where .= " AND (description LIKE '%Add Funds%' OR stype='addfunds')";
        } elseif ($stype === 3) {
            $where .= " AND (imei=1 OR server=1 OR file=1)";
        }
    }
    $statements = [];
    $res = dquery("SELECT * FROM tbl_statement_user WHERE " . $where . " ORDER BY id DESC LIMIT 100");
    while ($row = mysqli_fetch_assoc($res)) {
        $statements[$row["id"]] = [
            "date" => $row["date"] . " " . $row["time"],
            "description" => htmlspecialchars($row["description"] ?? ""),
            "type" => $row["type"],
            "amount" => number_format((float) $row["amount"], 2),
            "balance" => number_format((float) $row["balance"], 2),
            "relid" => (int) $row["relid"],
            "invoice" => (stripos($row["description"] ?? "", "invoice") !== false),
            "seoinvoice" => _url("viewinvoice/a/1/id/" . md5((string) $row["relid"])),
        ];
    }
    $tempalte_ver["statement"] = $statements;
} elseif ($action === "voucher") {
    $pagetitle = ($lng_languag["recharge"] ?? "Recharge") . " " . ($lng_languag["voucher"] ?? "Voucher");
    $_nav .= "<a href=\"" . _url("settings/voucher") . "\">" . $pagetitle . "</a>";
    $templatefile = "client_settings_voucher";
    $tempalte_ver["code"] = '<input type="text" class="form-control" name="code" placeholder="Enter Voucher Code" required>';
    $tempalte_ver["action_link"] = _url("settings/voucher");
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["code"])) {
        $vcode = descape(trim($_POST["code"]));
        $v = mysqli_fetch_assoc(dquery("SELECT * FROM tbl_voucher WHERE code='" . $vcode . "' AND used=0 LIMIT 1"));
        if ($v) {
            $vAmount = (float) $v["amount"];
            dquery("UPDATE tbl_voucher SET used=1, uid='" . $uid . "' WHERE id='" . (int) $v["id"] . "'");
            dquery("UPDATE tblUsers SET credit = credit + " . $vAmount . " WHERE id='" . $uid . "'");
            $msg = "Voucher redeemed successfully! +" . number_format($vAmount, 2) . " added to your balance.";
            if (!empty($_SERVER["HTTP_X_REQUESTED_WITH"])) {
                echo json_encode(["status" => "success", "msg" => $msg]);
                exit;
            }
            $tempalte_ver["notification"]["success"] = $msg;
        } else {
            $msg = "Invalid or already used voucher code.";
            if (!empty($_SERVER["HTTP_X_REQUESTED_WITH"])) {
                echo json_encode(["status" => "error", "msg" => $msg]);
                exit;
            }
            $tempalte_ver["notification"]["error"] = $msg;
        }
    }
} elseif ($action === "myservice") {
    $pagetitle = ($lng_languag["service"] ?? "Service") . " " . ($lng_languag["status"] ?? "Status");
    $_nav .= "<a href=\"" . _url("settings/myservice") . "\">" . $pagetitle . "</a>";
    $templatefile = "client_settings_services";
    require_once ROOTDIR . "/includes/imeiservices.fun.php";
    $tempalte_ver["servicelist"] = getIMEIServices("", "", $uid, true);
} elseif ($action === "ticket") {
    $pagetitle = $lng_languag["mytickets"] ?? "My Tickets";
    $_nav .= "<a href=\"" . _url("settings/ticket") . "\">" . $pagetitle . "</a>";
    $templatefile = "client_settings_tickets";
    $tickets = [];
    $res = dquery("SELECT * FROM tbl_support_tickets WHERE uid='" . $uid . "' ORDER BY id DESC LIMIT 100");
    while ($row = mysqli_fetch_assoc($res)) {
        $tickets[$row["tid"] ?: $row["id"]] = [
            "date" => $row["date"],
            "subject" => htmlspecialchars($row["subject"] ?? ""),
            "sid" => $row["sid"],
            "seo" => _url("viewticket/id/" . md5((string) $row["id"])),
        ];
    }
    $tempalte_ver["ticketlist"] = $tickets;
} elseif ($action === "invoice") {
    $pagetitle = $lng_languag["myinvoice"] ?? "My Invoice";
    $_nav .= "<a href=\"" . _url("settings/invoice") . "\">" . $pagetitle . "</a>";
    $templatefile = "client_settings_invoice";
    $tempalte_ver["invoicepaid"] = _url("settings/invoice/view/paid");
    $tempalte_ver["invoiceproforma"] = _url("settings/invoice/view/unpaid");
    $tempalte_ver["invoicepending"] = _url("settings/invoice/view/pending");
    $tempalte_ver["invoicevoid"] = _url("settings/invoice/view/void");
    $view = isset($_REQUEST["view"]) ? strtolower(preg_replace("/[^a-z]/i", "", $_REQUEST["view"])) : "paid";
    $tempalte_ver["view"] = $view;
    $statusMap = [
        "paid" => "Paid",
        "unpaid" => "Unpaid",
        "pending" => "Pending",
        "void" => "Void",
    ];
    $targetStatus = $statusMap[$view] ?? "Paid";
    $invoices = [];
    $outstanding = 0.0;
    $res = dquery("SELECT * FROM tbl_invoices WHERE userid='" . $uid . "' AND status='" . descape($targetStatus) . "' ORDER BY id DESC LIMIT 100");
    while ($row = mysqli_fetch_assoc($res)) {
        $invoices[] = [
            "id" => $row["invoicenum"] ?: $row["id"],
            "date" => $row["date"],
            "duedate" => $row["duedate"],
            "datepaid" => $row["datepaid"],
            "total" => number_format((float) $row["total"], 2),
            "status" => $row["status"],
            "seo" => _url("viewinvoice/a/1/id/" . md5((string) $row["id"])),
        ];
        if ($row["status"] !== "Paid") {
            $outstanding += (float) $row["total"];
        }
    }
    $tempalte_ver["invoicelist"] = $invoices;
    $tempalte_ver["invtotals"] = number_format($outstanding, 2);
} elseif ($action === "logins") {
    $pagetitle = $lng_languag["loginsecur"] ?? "Login & Security";
    $_nav .= "<a href=\"" . _url("settings/logins") . "\">" . $pagetitle . "</a>";
    $templatefile = "client_settings_logins";
    $tempalte_ver["sndkey"] = !empty($userRow["twofa"]) ? 1 : 0;
    $tempalte_ver["action_linkdisable"] = _url("settings/action/logins/towstep/true");
    $tempalte_ver["action_linkotp"] = _url("settings/action/logins/towstep/true");
} elseif ($action === "password") {
    $pagetitle = $lng_languag["changepassword"] ?? "Change Password";
    $_nav .= "<a href=\"" . _url("settings/password") . "\">" . $pagetitle . "</a>";
    $templatefile = "client_settings_password";
} elseif ($action === "pin") {
    $pagetitle = $lng_languag["masterpin"] ?? "Master Pin";
    $_nav .= "<a href=\"" . _url("settings/pin") . "\">" . $pagetitle . "</a>";
    $templatefile = "client_settings_pin";
} elseif ($action === "apps") {
    $pagetitle = $lng_languag["installapp"] ?? "Install App";
    $_nav .= "<a href=\"" . _url("settings/apps") . "\">" . $pagetitle . "</a>";
    $templatefile = "client_settings_apps";
} elseif ($action === "api") {
    $pagetitle = $lng_languag["apiaccess"] ?? "API Access";
    $_nav .= "<a href=\"" . _url("settings/api") . "\">" . $pagetitle . "</a>";
    $templatefile = "client_settings_api";
} else {
    $pagetitle = $lng_languag["editprofile"] ?? "Edit Profile";
    $_nav .= "<a href=\"" . _url("settings/profile") . "\">" . $pagetitle . "</a>";
    $templatefile = "client_settings_profile";
}

installclient($pagetitle, "", $breadcrumbnav);

if ($standalone) {
    echo processSingleTemplate($templatefile);
    exit;
}

output($templatefile);
