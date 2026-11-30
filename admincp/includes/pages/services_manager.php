<?php
if (!isset($_SESSION["adminid"])) {
    exit;
}
$type = isset($_REQUEST["type"]) ? strtolower(preg_replace("/[^a-z]/i", "", $_REQUEST["type"])) : "imei";
if (!in_array($type, ["imei", "server", "file", "remote"], true)) {
    $type = "imei";
}

$isFile = ($type === "file");
$svcTable = $isFile ? "tbl_services_file" : "tbl_services_imei";
$grpTable = $isFile ? "tbl_file_group" : "tbl_imei_group";
$useAsServer = ($type === "server") ? 1 : (($type === "remote") ? 2 : 0);

$notice = "";

// Handle single status toggle
if (isset($_GET["toggle_id"])) {
    $tid = (int) $_GET["toggle_id"];
    $cur = mysqli_fetch_assoc(dquery("SELECT active FROM `" . $svcTable . "` WHERE id='" . $tid . "' LIMIT 1"));
    if ($cur) {
        $next = ((int) $cur["active"] === 1) ? 0 : 1;
        dquery("UPDATE `" . $svcTable . "` SET active='" . $next . "' WHERE id='" . $tid . "'");
        $notice = "<div class='ap-card' style='border-left:4px solid #26A69A;padding:10px 14px;'>Service #" . $tid . " status updated.</div>";
    }
}

// Handle single delete
if (isset($_GET["delete_id"])) {
    $did = (int) $_GET["delete_id"];
    dquery("DELETE FROM `" . $svcTable . "` WHERE id='" . $did . "'");
    $notice = "<div class='ap-card' style='border-left:4px solid #c62828;padding:10px 14px;'>Service #" . $did . " deleted.</div>";
}

// Handle POST bulk actions & inline price save
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $selectedIds = isset($_POST["chkPacks"]) && is_array($_POST["chkPacks"]) ? array_map("intval", $_POST["chkPacks"]) : [];
    $bulkAction = $_POST["bulk_action"] ?? "";

    if ($bulkAction === "save_prices" && isset($_POST["prices"]) && is_array($_POST["prices"])) {
        $updated = 0;
        foreach ($_POST["prices"] as $sid => $price) {
            $sid = (int) $sid;
            $pVal = number_format((float) $price, 3, ".", "");
            dquery("UPDATE `" . $svcTable . "` SET credit='" . $pVal . "' WHERE id='" . $sid . "'");
            $updated++;
        }
        $notice = "<div class='ap-card' style='border-left:4px solid #26A69A;padding:10px 14px;'>Updated prices for " . $updated . " service(s).</div>";
    } elseif (!empty($selectedIds)) {
        $idList = implode(",", $selectedIds);
        if ($bulkAction === "activate") {
            dquery("UPDATE `" . $svcTable . "` SET active=1 WHERE id IN (" . $idList . ")");
            $notice = "<div class='ap-card' style='border-left:4px solid #26A69A;padding:10px 14px;'>Activated " . count($selectedIds) . " service(s).</div>";
        } elseif ($bulkAction === "deactivate" || $bulkAction === "hide_web") {
            dquery("UPDATE `" . $svcTable . "` SET active=0 WHERE id IN (" . $idList . ")");
            $notice = "<div class='ap-card' style='border-left:4px solid #ff9800;padding:10px 14px;'>Updated " . count($selectedIds) . " service(s) to Inactive.</div>";
        } elseif ($bulkAction === "delete") {
            dquery("DELETE FROM `" . $svcTable . "` WHERE id IN (" . $idList . ")");
            $notice = "<div class='ap-card' style='border-left:4px solid #c62828;padding:10px 14px;'>Deleted " . count($selectedIds) . " service(s).</div>";
        }
    }
}

// Filters
$fGroup = isset($_REQUEST["f_group"]) ? (int) $_REQUEST["f_group"] : 0;
$fApi = isset($_REQUEST["f_api"]) ? descape(trim((string) $_REQUEST["f_api"])) : "";
$fSearch = isset($_REQUEST["f_search"]) ? descape(trim((string) $_REQUEST["f_search"])) : "";
$fStatus = isset($_REQUEST["f_status"]) ? $_REQUEST["f_status"] : "1";
$perPage = isset($_REQUEST["per_page"]) ? (int) $_REQUEST["per_page"] : 100;
if (!in_array($perPage, [10, 50, 100, 200, 500], true)) {
    $perPage = 100;
}
$pg = max(1, (int) ($_REQUEST["pg"] ?? 1));
$offset = ($pg - 1) * $perPage;

// Export CSV
if (isset($_GET["export"]) && $_GET["export"] === "csv") {
    header("Content-Type: text/csv; charset=utf-8");
    header("Content-Disposition: attachment; filename=" . $type . "_services.csv");
    $out = fopen("php://output", "w");
    fputcsv($out, ["ID", "Group", "Service Name", "Price", "API", "Active"]);
    $w = $isFile ? ["1=1"] : ["s.useasserver=" . $useAsServer];
    $rExp = dquery("SELECT s.id, g.group_name, s.service_name, s.credit, s.API, s.active FROM `" . $svcTable . "` s LEFT JOIN `" . $grpTable . "` g ON g.id=s.group_id WHERE " . implode(" AND ", $w) . " ORDER BY s.id DESC");
    if ($rExp instanceof \mysqli_result) {
        while ($row = mysqli_fetch_assoc($rExp)) {
            fputcsv($out, [$row["id"], $row["group_name"], $row["service_name"], $row["credit"], $row["API"], $row["active"]]);
        }
    }
    fclose($out);
    exit;
}

// Build query
$where = $isFile ? ["1=1"] : ["s.useasserver=" . $useAsServer];
if ($fGroup > 0) {
    $where[] = "s.group_id='" . $fGroup . "'";
}
if ($fApi !== "") {
    $where[] = "s.API='" . $fApi . "'";
}
if ($fSearch !== "") {
    $where[] = "(s.service_name LIKE '%" . $fSearch . "%' OR s.id='" . (int) $fSearch . "')";
}
if ($fStatus === "1" || $fStatus === "0") {
    $where[] = "s.active='" . (int) $fStatus . "'";
}
$whereSql = implode(" AND ", $where);

$cntRow = mysqli_fetch_assoc(dquery("SELECT COUNT(*) AS cnt FROM `" . $svcTable . "` s WHERE " . $whereSql));
$totalRows = (int) ($cntRow["cnt"] ?? 0);
$totalPages = max(1, (int) ceil($totalRows / $perPage));

$services = [];
$res = dquery("SELECT s.id, s.service_name, s.credit, s.API, s.active, s.group_id, g.group_name FROM `" . $svcTable . "` s LEFT JOIN `" . $grpTable . "` g ON g.id=s.group_id WHERE " . $whereSql . " ORDER BY g.group_name ASC, s.service_name ASC LIMIT " . $offset . "," . $perPage);
if ($res instanceof \mysqli_result) {
    while ($row = mysqli_fetch_assoc($res)) {
        $services[] = $row;
    }
}

$groups = [];
$gWhere = $isFile ? "1=1" : "server=" . $useAsServer;
$gRes = dquery("SELECT id, group_name FROM `" . $grpTable . "` WHERE " . $gWhere . " ORDER BY group_name ASC");
if ($gRes instanceof \mysqli_result) {
    while ($gr = mysqli_fetch_assoc($gRes)) {
        $groups[] = $gr;
    }
}

$apis = [];
$aRes = dquery("SELECT DISTINCT API FROM `" . $svcTable . "` WHERE API!='' ORDER BY API ASC");
if ($aRes instanceof \mysqli_result) {
    while ($ar = mysqli_fetch_assoc($aRes)) {
        $apis[] = $ar["API"];
    }
}

$clientGroups = [];
$cgRes = dquery("SELECT id, groupname FROM tbl_client_group ORDER BY groupname ASC");
if ($cgRes instanceof \mysqli_result) {
    while ($cgr = mysqli_fetch_assoc($cgRes)) {
        $clientGroups[] = $cgr;
    }
}

$addPage = $isFile ? "fileservice.addnew" : ($type === "server" ? "serverservice.addnew" : "imeiservice.addnew");
$editPage = $isFile ? "editfileservice" : ($type === "server" ? "editserverservice" : "editimeiservice");
$grpPage = $isFile ? "fileservice.viewgroup" : ($type === "server" ? "serverservice.viewgroup" : "imeiservice.viewgroup");
$addGrpPage = $isFile ? "addfilegroup" : ($type === "server" ? "addservergroup" : "addimeigroup");
$quickEditPage = $isFile ? "filequick.edit" : ($type === "server" ? "serverquick.edit" : "imeiquick.edit");
$typeLabel = strtoupper($type) . " Services";
$h = function ($v) {
    return htmlspecialchars((string) $v, ENT_QUOTES, "UTF-8");
};
?>
<div style="margin-bottom: 12px; display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:10px;">
    <div>
        <div style="font-size:12px;margin-bottom:4px;">
            <a href="main2.php?page=services_manager&type=<?php echo $type; ?>">List All <?php echo $typeLabel; ?></a> |
            <a href="main2.php?page=<?php echo $quickEditPage; ?>">Quick Edit</a> |
            <a href="main2.php?page=<?php echo $addPage; ?>">+ Add <?php echo strtoupper($type); ?> Service</a> |
            <a href="main2.php?page=<?php echo $grpPage; ?>">Service Groups</a> |
            <a href="main2.php?page=<?php echo $addGrpPage; ?>">+ Add Group</a>
        </div>
        <h2 style="margin:0;font-size:20px;font-weight:700;"><?php echo $typeLabel; ?> <span style="font-size:13px;font-weight:400;color:var(--ap-muted);">(<?php echo $totalRows; ?>)</span></h2>
    </div>
    <div style="display:flex;gap:6px;">
        <a href="main2.php?page=services_manager&type=imei" class="<?php echo $type === 'imei' ? 'ap-btn-teal' : 'ap-btn-neutral'; ?>">IMEI</a>
        <a href="main2.php?page=services_manager&type=server" class="<?php echo $type === 'server' ? 'ap-btn-teal' : 'ap-btn-neutral'; ?>">Server</a>
        <a href="main2.php?page=services_manager&type=file" class="<?php echo $type === 'file' ? 'ap-btn-teal' : 'ap-btn-neutral'; ?>">File</a>
        <a href="main2.php?page=services_manager&type=remote" class="<?php echo $type === 'remote' ? 'ap-btn-teal' : 'ap-btn-neutral'; ?>">Remote</a>
    </div>
</div>

<?php echo $notice; ?>

<div class="ap-card">
    <div class="ap-card-header" style="cursor:pointer;" onclick="document.getElementById('apSearchBody').style.display = (document.getElementById('apSearchBody').style.display === 'none' ? 'block' : 'none');">
        <span><i class="fa fa-search"></i> Search</span>
        <span style="font-size:12px;color:var(--ap-muted);">&#9662;</span>
    </div>
    <div class="ap-card-body" id="apSearchBody">
        <form method="get" action="main2.php" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;align-items:end;">
            <input type="hidden" name="page" value="services_manager" />
            <input type="hidden" name="type" value="<?php echo $h($type); ?>" />
            <div>
                <label style="display:block;font-weight:600;margin-bottom:4px;">Service Category</label>
                <select name="f_group" style="width:100%;padding:6px;border:1px solid var(--ap-border);border-radius:4px;">
                    <option value="0">Choose a Category...</option>
                    <?php foreach ($groups as $g) : ?>
                        <option value="<?php echo (int) $g["id"]; ?>" <?php echo $fGroup === (int) $g["id"] ? "selected" : ""; ?>><?php echo $h(html_entity_decode((string) $g["group_name"])); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label style="display:block;font-weight:600;margin-bottom:4px;">API</label>
                <select name="f_api" style="width:100%;padding:6px;border:1px solid var(--ap-border);border-radius:4px;">
                    <option value="">Choose an API...</option>
                    <?php foreach ($apis as $ap) : ?>
                        <option value="<?php echo $h($ap); ?>" <?php echo $fApi === $ap ? "selected" : ""; ?>><?php echo $h($ap); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label style="display:block;font-weight:600;margin-bottom:4px;">Service Name / ID</label>
                <input type="text" name="f_search" value="<?php echo $h($fSearch); ?>" placeholder="Search service..." style="width:100%;box-sizing:border-box;padding:6px 8px;border:1px solid var(--ap-border);border-radius:4px;" />
            </div>
            <div>
                <label style="display:block;font-weight:600;margin-bottom:4px;">Status</label>
                <select name="f_status" style="width:100%;padding:6px;border:1px solid var(--ap-border);border-radius:4px;">
                    <option value="1" <?php echo $fStatus === "1" ? "selected" : ""; ?>>Active</option>
                    <option value="0" <?php echo $fStatus === "0" ? "selected" : ""; ?>>InActive</option>
                    <option value="all" <?php echo $fStatus === "all" ? "selected" : ""; ?>>Both</option>
                </select>
            </div>
            <div>
                <button type="submit" class="ThemeColorButton">Search</button>
            </div>
        </form>
    </div>
</div>

<form method="post" action="main2.php?page=services_manager&type=<?php echo $h($type); ?>&f_group=<?php echo $fGroup; ?>&f_status=<?php echo $h($fStatus); ?>&per_page=<?php echo $perPage; ?>">
    <input type="hidden" name="bulk_action" id="apBulkAction" value="save_prices" />
    <div class="ap-card">
        <div class="ap-card-body" style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;border-bottom:1px solid var(--ap-border);">
            <div>
                <select name="client_group" style="padding:6px 10px;border:1px solid var(--ap-border);border-radius:4px;">
                    <option value="0">Choose Group</option>
                    <?php foreach ($clientGroups as $cg) : ?>
                        <option value="<?php echo (int) $cg["id"]; ?>"><?php echo $h($cg["groupname"]); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="display:flex;flex-wrap:wrap;gap:6px;">
                <button type="submit" class="ap-btn-neutral" onclick="document.getElementById('apBulkAction').value='activate';">Activate</button>
                <button type="submit" class="ap-btn-neutral" onclick="document.getElementById('apBulkAction').value='hide_web';">Hide At Web</button>
                <a href="main2.php?page=services_manager&type=<?php echo $h($type); ?>&export=csv" class="ap-btn-neutral">Export</a>
                <button type="submit" class="ap-btn-neutral" onclick="if(!confirm('Delete selected services?')) return false; document.getElementById('apBulkAction').value='delete';">Delete</button>
                <button type="submit" class="ThemeColorButton" onclick="document.getElementById('apBulkAction').value='save_prices';">Save</button>
            </div>
        </div>
        <div style="overflow-x:auto;">
            <table class="ap-table">
                <thead>
                    <tr>
                        <th>Category</th>
                        <th>Service</th>
                        <th style="width:120px;">Price</th>
                        <th>API</th>
                        <th>Service Status</th>
                        <th style="width:60px;">Edit</th>
                        <th style="width:50px;">Del</th>
                        <th style="width:36px;"><input type="checkbox" onclick="var c=this.checked; document.querySelectorAll('.ap-chk').forEach(function(el){el.checked=c;});" /></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($services)) : ?>
                        <tr><td colspan="8" style="text-align:center;padding:24px;color:var(--ap-muted);">No services found for the selected filter.</td></tr>
                    <?php else : ?>
                        <?php foreach ($services as $s) : ?>
                            <tr>
                                <td><span style="color:#26A69A;font-weight:600;"><?php echo $h(html_entity_decode((string) ($s["group_name"] ?: "Uncategorized"))); ?></span></td>
                                <td>
                                    <strong><?php echo $h($s["service_name"]); ?></strong>
                                    <span style="color:var(--ap-muted);font-size:11px;">#<?php echo (int) $s["id"]; ?></span>
                                </td>
                                <td>
                                    <input type="text" name="prices[<?php echo (int) $s["id"]; ?>]" value="<?php echo $h(number_format((float) $s["credit"], 2, ".", "")); ?>" style="width:90px;padding:4px 6px;border:1px solid var(--ap-border);border-radius:4px;" />
                                </td>
                                <td><?php echo $s["API"] ? $h($s["API"]) : "-"; ?></td>
                                <td>
                                    <a href="main2.php?page=services_manager&type=<?php echo $h($type); ?>&f_status=<?php echo $h($fStatus); ?>&toggle_id=<?php echo (int) $s["id"]; ?>" class="<?php echo (int) $s["active"] === 1 ? 'ap-status-active' : 'ap-status-inactive'; ?>">
                                        <?php echo (int) $s["active"] === 1 ? "Active" : "InActive"; ?>
                                    </a>
                                </td>
                                <td>
                                    <a href="main2.php?page=<?php echo $editPage; ?>&id=<?php echo (int) $s["id"]; ?>" style="color:#26A69A;font-weight:600;text-decoration:none;" title="Edit">&#9998; Edit</a>
                                </td>
                                <td>
                                    <a href="main2.php?page=services_manager&type=<?php echo $h($type); ?>&f_status=<?php echo $h($fStatus); ?>&delete_id=<?php echo (int) $s["id"]; ?>" onclick="return confirm('Delete service #<?php echo (int) $s["id"]; ?>?');" style="color:#555;text-decoration:none;" title="Delete">&#128465;</a>
                                </td>
                                <td><input type="checkbox" class="ap-chk" name="chkPacks[]" value="<?php echo (int) $s["id"]; ?>" /></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="ap-card-body" style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;">
            <div>
                Records Per Page:
                <select onchange="window.location='main2.php?page=services_manager&type=<?php echo $h($type); ?>&f_group=<?php echo $fGroup; ?>&f_status=<?php echo $h($fStatus); ?>&per_page='+this.value;" style="padding:4px 8px;border:1px solid var(--ap-border);border-radius:4px;">
                    <?php foreach ([10, 50, 100, 200, 500] as $pp) : ?>
                        <option value="<?php echo $pp; ?>" <?php echo $perPage === $pp ? "selected" : ""; ?>><?php echo $pp; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                Page <?php echo $pg; ?> of <?php echo $totalPages; ?>
                <?php if ($pg > 1) : ?>
                    <a class="ap-btn-neutral" href="main2.php?page=services_manager&type=<?php echo $h($type); ?>&f_group=<?php echo $fGroup; ?>&f_status=<?php echo $h($fStatus); ?>&per_page=<?php echo $perPage; ?>&pg=<?php echo $pg - 1; ?>">&laquo; Prev</a>
                <?php endif; ?>
                <?php if ($pg < $totalPages) : ?>
                    <a class="ap-btn-neutral" href="main2.php?page=services_manager&type=<?php echo $h($type); ?>&f_group=<?php echo $fGroup; ?>&f_status=<?php echo $h($fStatus); ?>&per_page=<?php echo $perPage; ?>&pg=<?php echo $pg + 1; ?>">Next &raquo;</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</form>
<?php
$fileverioncheck = "6.1.0";
