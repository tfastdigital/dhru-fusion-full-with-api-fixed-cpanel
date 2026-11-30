<?php
$apCurPage = $_GET["page"] ?? "home";
$apType = $_GET["type"] ?? "";
$apCntImei = (int) (mysqli_fetch_assoc(dquery("SELECT COUNT(*) AS c FROM tbl_order_imei WHERE server=0 AND user_can_c=0"))["c"] ?? 0);
$apCntServer = (int) (mysqli_fetch_assoc(dquery("SELECT COUNT(*) AS c FROM tbl_order_imei WHERE server=1 AND user_can_c=0"))["c"] ?? 0);
$apCntFile = (int) (mysqli_fetch_assoc(dquery("SELECT COUNT(*) AS c FROM tbl_order_file WHERE user_can_c=0"))["c"] ?? 0);
$apCntTickets = (int) (mysqli_fetch_assoc(dquery("SELECT COUNT(*) AS c FROM tbl_support_tickets WHERE sid=1"))["c"] ?? 0);
$apCntOnline = (int) (mysqli_fetch_assoc(dquery("SELECT COUNT(*) AS c FROM tblUsers WHERE online_status='1'"))["c"] ?? 0);
?>
<header class="ap-navbar">
    <div class="ap-navbar-left">
        <button type="button" class="ap-dark-btn" onclick="document.getElementById('apSidebar').classList.toggle('open');">&#9776;</button>
        <a href="main2.php?page=home" class="ap-brand">
            <span style="background:#26A69A;padding:3px 7px;border-radius:4px;font-size:12px;">GSM</span>
            <span>Admin Panel</span>
        </a>
        <a href="main2.php?page=imeiorder" class="ap-nav-pill ap-hide-mobile">IMEI <span class="ap-badge-info"><?php echo $apCntImei; ?></span></a>
        <a href="main2.php?page=fileorder" class="ap-nav-pill ap-hide-mobile">File <span class="ap-badge-info"><?php echo $apCntFile; ?></span></a>
        <a href="main2.php?page=serverorder" class="ap-nav-pill ap-hide-mobile">Server <span class="ap-badge-info"><?php echo $apCntServer; ?></span></a>
        <a href="main2.php?page=services_manager&type=remote" class="ap-nav-pill ap-hide-mobile">Remote</a>
        <a href="main2.php?page=ticketmain" class="ap-nav-pill ap-hide-mobile" title="Open Tickets"><i class="fa fa-exclamation-triangle"></i> <span class="ap-badge-info"><?php echo $apCntTickets; ?></span></a>
        <a href="main2.php?page=clientlist" class="ap-nav-pill ap-hide-mobile" title="Online Users"><i class="fa fa-users"></i> <span class="ap-badge-info"><?php echo $apCntOnline; ?></span></a>
    </div>
    <div class="ap-navbar-right">
        <button type="button" id="themeToggle" class="ap-dark-btn" onclick="apToggleDark()">&#9790; Dark Mode</button>
        <a href="../index.php" target="_blank" class="ap-nav-pill ap-hide-mobile">Visit Website</a>
        <a href="main2.php?page=generalsettings" class="ap-nav-pill">Welcome, <?php echo htmlspecialchars((string) ($_SESSION["adminname"] ?? "Admin")); ?></a>
        <a href="logout.php" class="ap-nav-pill" style="color:#ff8a80 !important;">Logout</a>
    </div>
</header>

<aside id="apSidebar" class="ap-sidebar">
    <div class="ap-sidebar-search">
        <input type="text" id="inputString" placeholder="Search..." oninput="apFilterMenu(this.value)" />
    </div>
    <nav class="ap-sidebar-menu" id="apMenuList">
        <div class="ap-menu-group <?php echo $apCurPage === 'home' ? 'active' : ''; ?>">
            <a href="main2.php?page=home"><span><i class="fa fa-tachometer"></i> Dashboard</span></a>
        </div>
        <div class="ap-menu-group <?php echo ($apCurPage === 'services_manager' && $apType === 'imei') || strpos($apCurPage, 'imeiservice') !== false ? 'open active' : ''; ?>">
            <a href="javascript:void(0)" onclick="this.parentElement.classList.toggle('open')"><span><i class="fa fa-mobile"></i> IMEI Services <span class="ap-badge-new">new</span></span><span>&#9662;</span></a>
            <div class="ap-submenu">
                <a href="main2.php?page=services_manager&type=imei" class="<?php echo $apCurPage === 'services_manager' && $apType === 'imei' ? 'active' : ''; ?>">Manage Services</a>
                <a href="main2.php?page=imeiservice.addnew">+ Add IMEI Service</a>
                <a href="main2.php?page=imeiquick.edit">Quick Edit Services</a>
                <a href="main2.php?page=imeiservice.viewgroup">Service Groups</a>
                <a href="main2.php?page=imeigroupprice">Group Price Change</a>
                <a href="main2.php?page=imeiservice">Classic DataGrid View</a>
            </div>
        </div>
        <div class="ap-menu-group <?php echo ($apCurPage === 'services_manager' && $apType === 'remote') ? 'open active' : ''; ?>">
            <a href="javascript:void(0)" onclick="this.parentElement.classList.toggle('open')"><span><i class="fa fa-desktop"></i> Remote Services <span class="ap-badge-new">new</span></span><span>&#9662;</span></a>
            <div class="ap-submenu">
                <a href="main2.php?page=services_manager&type=remote" class="<?php echo $apCurPage === 'services_manager' && $apType === 'remote' ? 'active' : ''; ?>">Manage Services</a>
                <a href="main2.php?page=imeiservice&server=2">Classic Remote List</a>
            </div>
        </div>
        <div class="ap-menu-group <?php echo ($apCurPage === 'services_manager' && $apType === 'server') || strpos($apCurPage, 'serverservice') !== false ? 'open active' : ''; ?>">
            <a href="javascript:void(0)" onclick="this.parentElement.classList.toggle('open')"><span><i class="fa fa-server"></i> Server Services <span class="ap-badge-new">new</span></span><span>&#9662;</span></a>
            <div class="ap-submenu">
                <a href="main2.php?page=services_manager&type=server" class="<?php echo $apCurPage === 'services_manager' && $apType === 'server' ? 'active' : ''; ?>">Manage Services</a>
                <a href="main2.php?page=serverservice.addnew">+ Add Server Service</a>
                <a href="main2.php?page=serverquick.edit">Quick Edit Services</a>
                <a href="main2.php?page=serverservice.viewgroup">Service Groups</a>
                <a href="main2.php?page=serverservice">Classic Server List</a>
            </div>
        </div>
        <div class="ap-menu-group <?php echo ($apCurPage === 'services_manager' && $apType === 'file') || strpos($apCurPage, 'fileservice') !== false ? 'open active' : ''; ?>">
            <a href="javascript:void(0)" onclick="this.parentElement.classList.toggle('open')"><span><i class="fa fa-file-o"></i> File Services <span class="ap-badge-new">new</span></span><span>&#9662;</span></a>
            <div class="ap-submenu">
                <a href="main2.php?page=services_manager&type=file" class="<?php echo $apCurPage === 'services_manager' && $apType === 'file' ? 'active' : ''; ?>">Manage Services</a>
                <a href="main2.php?page=fileservice.addnew">+ Add File Service</a>
                <a href="main2.php?page=filequick.edit">Quick Edit Services</a>
                <a href="main2.php?page=fileservice.viewgroup">Service Groups</a>
            </div>
        </div>
        <div class="ap-menu-group <?php echo strpos($apCurPage, 'order') !== false ? 'open active' : ''; ?>">
            <a href="javascript:void(0)" onclick="this.parentElement.classList.toggle('open')"><span><i class="fa fa-shopping-cart"></i> Orders</span><span>&#9662;</span></a>
            <div class="ap-submenu">
                <a href="main2.php?page=imeiorder">IMEI Orders</a>
                <a href="main2.php?page=serverorder">Server Orders</a>
                <a href="main2.php?page=fileorder">File Orders</a>
            </div>
        </div>
        <div class="ap-menu-group <?php echo strpos($apCurPage, 'client') !== false ? 'open active' : ''; ?>">
            <a href="javascript:void(0)" onclick="this.parentElement.classList.toggle('open')"><span><i class="fa fa-users"></i> Clients <span class="ap-badge-new">new</span></span><span>&#9662;</span></a>
            <div class="ap-submenu">
                <a href="main2.php?page=clientlist">Manage Clients</a>
                <a href="main2.php?page=addnewclient">Add New Client</a>
                <a href="main2.php?page=clientgroup">Manage Client Groups</a>
            </div>
        </div>
        <div class="ap-menu-group">
            <a href="javascript:void(0)" onclick="this.parentElement.classList.toggle('open')"><span><i class="fa fa-credit-card"></i> Sales &amp; Invoices <span class="ap-badge-new">new</span></span><span>&#9662;</span></a>
            <div class="ap-submenu">
                <a href="main2.php?page=invoicemain">Manage Invoices</a>
                <a href="main2.php?page=rechargemain">Vouchers</a>
            </div>
        </div>
        <div class="ap-menu-group <?php echo $apCurPage === 'halabtechsettings' ? 'open active' : ''; ?>">
            <a href="javascript:void(0)" onclick="this.parentElement.classList.toggle('open')"><span><i class="fa fa-paint-brush"></i> CMS &amp; Themes <span class="ap-badge-new">new</span></span><span>&#9662;</span></a>
            <div class="ap-submenu">
                <a href="main2.php?page=halabtechsettings" class="<?php echo $apCurPage === 'halabtechsettings' ? 'active' : ''; ?>">HalabTech UI Controls</a>
                <a href="main2.php?page=pagemain">Manage Pages</a>
            </div>
        </div>
        <div class="ap-menu-group">
            <a href="javascript:void(0)" onclick="this.parentElement.classList.toggle('open')"><span><i class="fa fa-cog"></i> Settings &amp; Reports <span class="ap-badge-new">new</span></span><span>&#9662;</span></a>
            <div class="ap-submenu">
                <a href="main2.php?page=generalsettings">General Settings</a>
                <a href="main2.php?page=apilist">API Servers</a>
                <a href="main2.php?page=utilities.systemsummarymain">System Summary</a>
            </div>
        </div>
    </nav>
    <div class="ap-sidebar-footer">&copy; <?php echo date("Y"); ?> GSM Tools Admin</div>
</aside>

<div class="ap-main">
