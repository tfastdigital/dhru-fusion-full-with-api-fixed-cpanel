<?php
namespace {
defined("DEFINE_MY_ACCESS") || exit("Restricted Access");

require_once ROOTDIR . "/includes/smarty/Smarty.class.php";
require_once ROOTDIR . "/includes/halabtech.ui.inc.php";

global $smarty, $tempalte_ver, $config, $lng_languag;
if (!is_array($tempalte_ver ?? null)) {
    $tempalte_ver = [];
}

if (!($smarty instanceof Smarty)) {
    $smarty = new Smarty();
    $tplName = !empty($_SESSION["template"]) ? $_SESSION["template"] : (!empty($config["template"]) ? $config["template"] : "default");
    $tplDir = ROOTDIR . "/templates/" . preg_replace("/[^a-zA-Z0-9_-]/", "", $tplName);
    if (!is_dir($tplDir)) {
        $tplDir = ROOTDIR . "/templates/default";
    }
    $compileDir = ROOTDIR . "/" . (!empty($config["config_template_c"]) ? $config["config_template_c"] : "templates_c");
    if (!is_dir($compileDir)) {
        @mkdir($compileDir, 0775, true);
    }
    $smarty->setTemplateDir($tplDir);
    $smarty->setCompileDir($compileDir);
    $smarty->error_reporting = E_ALL & ~E_NOTICE & ~E_WARNING & ~E_DEPRECATED;
    $smarty->muteUndefinedOrNullWarnings();
    foreach (["mt_rand", "json_decode", "in_array", "substr", "md5", "html_entity_decode", "stristr", "count", "trim", "strtolower", "strtoupper", "urlencode", "number_format"] as $_mod) {
        if (function_exists($_mod)) {
            $smarty->registerPlugin("modifier", $_mod, $_mod);
        }
    }
}

if (!function_exists("chkMd5sumsubpage")) {
    function chkMd5sumsubpage()
    {
        return true;
    }
}

if (!function_exists("ipToCountry")) {
    function ipToCountry($ip)
    {
        return "";
    }
}

if (!function_exists("installclient")) {
    function installclient($pagetitle = "", $pageicon = "", $_nav = "")
    {
        global $smarty, $tempalte_ver, $config, $lng_languag, $_ClientsDetails;
        $tplName = !empty($_SESSION["template"]) ? $_SESSION["template"] : (!empty($config["template"]) ? $config["template"] : "default");
        $tempalte_ver["pagetitle"] = $pagetitle;
        $tempalte_ver["pageicon"] = $pageicon;
        $tempalte_ver["breadcrumbnav"] = $_nav;
        $tempalte_ver["template"] = $tplName;
        $tempalte_ver["themecolor"] = $config["themecolor"] ?? "default";
        $tempalte_ver["siteurl"] = rtrim((string) ($config["site_address"] ?? ""), "/");
        $tempalte_ver["assiteurl"] = $tempalte_ver["siteurl"] !== "" ? ($tempalte_ver["siteurl"] . "/") : "/";
        $tempalte_ver["companyname"] = $config["companyname"] ?? ($config["config_site_name"] ?? "Dhru Fusion");
        $tempalte_ver["charset"] = $config["charset"] ?? "UTF-8";
        $tempalte_ver["lang"] = $lng_languag ?? [];
        $tempalte_ver["config"] = $config ?? [];
        if (empty($_ClientsDetails) && !empty($_SESSION["uid"])) {
            @include_once ROOTDIR . "/includes/clients.fun.inc.php";
            if (function_exists("getClientsDetails")) {
                $_ClientsDetails = getClientsDetails($_SESSION["uid"]);
            }
        }
        $tempalte_ver["loggedin"] = !empty($_SESSION["uid"]);
        $tempalte_ver["userdetails"] = $_ClientsDetails ?? [];
        $tempalte_ver["seofriendly"] = (($config["cms_seofriendly"] ?? "") === "on");
        $tempalte_ver["ht_ui"] = getHalabtechUISettings();
        $tempalte_ver["token"] = function_exists("generate_token") ? generate_token("form") : "";
        $tempalte_ver["actionlogin"] = "index.php/widget/save/login";
        $tempalte_ver["linkresetpassword"] = "index.php/forgetpassword";
        if (!empty($config["captcha_login"]) && empty($_SESSION["uid"])) {
            if (!function_exists("createVerification")) {
                @include_once ROOTDIR . "/includes/pages/widget/verificationimage.php";
            }
            $captchaB64 = function_exists("createVerification") ? createVerification("login") : "";
            $tempalte_ver["capthaimage"] = "<div class=\"d-flex align-items-center\" style=\"gap:10px;\">"
                . ($captchaB64 !== "" ? "<img src=\"data:image/jpeg;base64," . $captchaB64 . "\" alt=\"Captcha\" style=\"height:40px;border:1px solid #ced4da;border-radius:4px;\" />" : "")
                . "<input type=\"text\" name=\"verification\" class=\"form-control\" placeholder=\"Verification Code\" autocomplete=\"off\" />"
                . "</div>";
        }
        if ($smarty instanceof Smarty) {
            foreach ($tempalte_ver as $k => $v) {
                $smarty->assign($k, $v);
            }
        }
    }
}

if (!function_exists("processSingleTemplate")) {
    function processSingleTemplate($templatefile)
    {
        global $smarty, $tempalte_ver;
        if (is_array($tempalte_ver)) {
            foreach ($tempalte_ver as $k => $v) {
                $smarty->assign($k, $v);
            }
        }
        $tplFile = preg_replace("/[^a-zA-Z0-9_\\/-]/", "", (string) $templatefile) . ".tpl";
        return $smarty->fetch($tplFile);
    }
}

if (!function_exists("output")) {
    function output($templatefile)
    {
        DisplayOutput($templatefile);
    }
}

if (!function_exists("DisplayOutput")) {
    function DisplayOutput($templatefile)
    {
        global $smarty, $tempalte_ver;
        if (is_array($tempalte_ver)) {
            foreach ($tempalte_ver as $k => $v) {
                $smarty->assign($k, $v);
            }
        }
        $smarty->assign("tpl", $templatefile);
        if ($smarty->templateExists("header.tpl")) {
            $smarty->display("header.tpl");
        }
        $tplFile = preg_replace("/[^a-zA-Z0-9_\\/-]/", "", (string) $templatefile) . ".tpl";
        if ($smarty->templateExists($tplFile)) {
            $smarty->display($tplFile);
        }
        if ($smarty->templateExists("footer.tpl")) {
            $smarty->display("footer.tpl");
        }
    }
}

if (!function_exists("_url")) {
    function _url($path = "")
    {
        global $config;
        $p = ltrim((string) $path, "/.");
        if (($config["cms_seofriendly"] ?? "") === "on") {
            return "./" . $p;
        }
        return "./index.php/" . $p;
    }
}
}

namespace ns {
if (!function_exists("ns\\_url")) {
    function _url($path = "")
    {
        return \_url($path);
    }
}
}
