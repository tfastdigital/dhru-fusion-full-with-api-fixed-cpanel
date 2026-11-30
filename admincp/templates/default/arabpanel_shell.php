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
        <a href="main2.php?page=support.ticket" class="ap-nav-pill ap-hide-mobile" title="Open Tickets"><i class="fa fa-exclamation-triangle"></i> <span class="ap-badge-info"><?php echo $apCntTickets; ?></span></a>
        <a href="main2.php?page=utilities.onlineusers" class="ap-nav-pill ap-hide-mobile" title="Online Users"><i class="fa fa-users"></i> <span class="ap-badge-info"><?php echo $apCntOnline; ?></span></a>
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

        <div class="ap-menu-group <?php echo ($apCurPage === 'services_manager' && $apType === 'imei') || strpos($apCurPage, 'imeiservice') !== false || $apCurPage === 'brandlist' ? 'open active' : ''; ?>">
            <a href="javascript:void(0)" onclick="this.parentElement.classList.toggle('open')"><span><i class="fa fa-mobile"></i> IMEI Services <span class="ap-badge-new">new</span></span><span>&#9662;</span></a>
            <div class="ap-submenu">
                <a href="main2.php?page=services_manager&type=imei" class="<?php echo $apCurPage === 'services_manager' && $apType === 'imei' ? 'active' : ''; ?>">Manage Services</a>
                <a href="main2.php?page=imeiservice.addnew">+ Add IMEI Service</a>
                <a href="main2.php?page=imeiquick.edit">Quick Edit Services</a>
                <a href="main2.php?page=imeiservice.viewgroup">Service Groups</a>
                <a href="main2.php?page=addimeigroup">+ Add IMEI Group</a>
                <a href="main2.php?page=imeigroupprice">Group Price Change</a>
                <a href="main2.php?page=brandlist">Brand &amp; Models</a>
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
                <a href="main2.php?page=addservergroup">+ Add Server Group</a>
                <a href="main2.php?page=servergroupprice">Group Price Change</a>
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
                <a href="main2.php?page=addfilegroup">+ Add File Group</a>
                <a href="main2.php?page=filegroupprice">Group Price Change</a>
            </div>
        </div>

        <div class="ap-menu-group <?php echo strpos($apCurPage, 'order') !== false ? 'open active' : ''; ?>">
            <a href="javascript:void(0)" onclick="this.parentElement.classList.toggle('open')"><span><i class="fa fa-shopping-cart"></i> Orders</span><span>&#9662;</span></a>
            <div class="ap-submenu">
                <a href="main2.php?page=imeiorder">New IMEI Orders</a>
                <a href="main2.php?page=imeiorder.accepted">Accepted IMEI Orders</a>
                <a href="main2.php?page=imeiorder.history">IMEI Order History</a>
                <a href="main2.php?page=imeiorder.verification">IMEI Verification</a>
                <a href="main2.php?page=serverorder">New Server Orders</a>
                <a href="main2.php?page=serverorder.history">Server Order History</a>
                <a href="main2.php?page=fileorder">New File Orders</a>
                <a href="main2.php?page=fileorder.history">File Order History</a>
            </div>
        </div>

        <div class="ap-menu-group <?php echo in_array($apCurPage, ['catlog','addproducts','addproductgroup','stockreport'], true) ? 'open active' : ''; ?>">
            <a href="javascript:void(0)" onclick="this.parentElement.classList.toggle('open')"><span><i class="fa fa-cubes"></i> Ecommerce Products <span class="ap-badge-new">new</span></span><span>&#9662;</span></a>
            <div class="ap-submenu">
                <a href="main2.php?page=catlog">Products Catalog</a>
                <a href="main2.php?page=addproducts">+ Add Product</a>
                <a href="main2.php?page=addproductgroup">+ Add Category</a>
                <a href="main2.php?page=stockreport">Stock Report</a>
            </div>
        </div>

        <div class="ap-menu-group <?php echo strpos($apCurPage, 'supplier') !== false ? 'open active' : ''; ?>">
            <a href="javascript:void(0)" onclick="this.parentElement.classList.toggle('open')"><span><i class="fa fa-truck"></i> Suppliers <span class="ap-badge-new">new</span></span><span>&#9662;</span></a>
            <div class="ap-submenu">
                <a href="main2.php?page=addnewsupplier">+ Add New Supplier</a>
                <a href="main2.php?page=supplierlist">Manage Suppliers</a>
                <a href="main2.php?page=supplierimeiorder">Supplier IMEI Orders</a>
                <a href="main2.php?page=supplierserverorder">Supplier Server Orders</a>
                <a href="main2.php?page=supplierfileorder">Supplier File Orders</a>
            </div>
        </div>

        <div class="ap-menu-group <?php echo strpos($apCurPage, 'client') !== false ? 'open active' : ''; ?>">
            <a href="javascript:void(0)" onclick="this.parentElement.classList.toggle('open')"><span><i class="fa fa-users"></i> Clients <span class="ap-badge-new">new</span></span><span>&#9662;</span></a>
            <div class="ap-submenu">
                <a href="main2.php?page=addnewclient">+ Add New Client</a>
                <a href="main2.php?page=clientlist">Manage Clients</a>
                <a href="main2.php?page=addbulkclient">Add Bulk Clients</a>
                <a href="main2.php?page=clientgroup">Manage Client Groups</a>
                <a href="main2.php?page=clientcrdr">Transfer Credits</a>
                <a href="main2.php?page=blockmultipleclient">Blocked Clients</a>
            </div>
        </div>

        <div class="ap-menu-group <?php echo strpos($apCurPage, 'admin') !== false ? 'open active' : ''; ?>">
            <a href="javascript:void(0)" onclick="this.parentElement.classList.toggle('open')"><span><i class="fa fa-user-secret"></i> System Admins</span><span>&#9662;</span></a>
            <div class="ap-submenu">
                <a href="main2.php?page=addnewadmin">+ Add System Admin</a>
                <a href="main2.php?page=adminlist">System Admins</a>
                <a href="main2.php?page=addnewadminrole">+ Add Admin Role</a>
                <a href="main2.php?page=adminroles">Manage Admin Roles</a>
            </div>
        </div>

        <div class="ap-menu-group <?php echo in_array($apCurPage, ['invoicemain','unpaidinvoice','rechargemain','aggregationlist','promotionmain'], true) ? 'open active' : ''; ?>">
            <a href="javascript:void(0)" onclick="this.parentElement.classList.toggle('open')"><span><i class="fa fa-credit-card"></i> Sales &amp; Invoices <span class="ap-badge-new">new</span></span><span>&#9662;</span></a>
            <div class="ap-submenu">
                <a href="main2.php?page=invoicemain">Manage Invoices</a>
                <a href="main2.php?page=unpaidinvoice">Unpaid Invoices</a>
                <a href="main2.php?page=rechargemain">Vouchers</a>
                <a href="main2.php?page=aggregationlist">Payment Aggregators</a>
                <a href="main2.php?page=promotionmain">Promotions</a>
            </div>
        </div>

        <div class="ap-menu-group <?php echo in_array($apCurPage, ['halabtechsettings','pagemain','createpage','testimonial','bannersetting','menumanagermain','templatelist'], true) ? 'open active' : ''; ?>">
            <a href="javascript:void(0)" onclick="this.parentElement.classList.toggle('open')"><span><i class="fa fa-paint-brush"></i> CMS &amp; Themes <span class="ap-badge-new">new</span></span><span>&#9662;</span></a>
            <div class="ap-submenu">
                <a href="main2.php?page=halabtechsettings" class="<?php echo $apCurPage === 'halabtechsettings' ? 'active' : ''; ?>">HalabTech UI Controls</a>
                <a href="main2.php?page=templatelist">Frontend Themes</a>
                <a href="main2.php?page=pagemain">Manage Pages</a>
                <a href="main2.php?page=createpage">+ Create Page</a>
                <a href="main2.php?page=testimonial">Manage Testimonials</a>
                <a href="main2.php?page=bannersetting">Theme Banners</a>
                <a href="main2.php?page=menumanagermain">Menu Manager</a>
            </div>
        </div>

        <div class="ap-menu-group <?php echo strpos($apCurPage, 'support') !== false ? 'open active' : ''; ?>">
            <a href="javascript:void(0)" onclick="this.parentElement.classList.toggle('open')"><span><i class="fa fa-life-ring"></i> Tickets</span><span>&#9662;</span></a>
            <div class="ap-submenu">
                <a href="main2.php?page=support.ticket">All Tickets</a>
                <a href="main2.php?page=support.open">Open Tickets</a>
                <a href="main2.php?page=support.waiting">Waiting Tickets</a>
                <a href="main2.php?page=support.department">Departments</a>
                <a href="main2.php?page=support.priority">Priorities</a>
                <a href="main2.php?page=support.settings">Ticket Settings</a>
            </div>
        </div>

        <div class="ap-menu-group <?php echo strpos($apCurPage, 'sms') !== false || strpos($apCurPage, 'chat') !== false || $apCurPage === 'massmailmain' ? 'open active' : ''; ?>">
            <a href="javascript:void(0)" onclick="this.parentElement.classList.toggle('open')"><span><i class="fa fa-comments"></i> SMS, Mail &amp; Chat</span><span>&#9662;</span></a>
            <div class="ap-submenu">
                <a href="main2.php?page=smsgateway">SMS Gateways</a>
                <a href="main2.php?page=smsgateway.settings">SMS Settings</a>
                <a href="main2.php?page=smstemplate.edit">SMS Templates</a>
                <a href="main2.php?page=massmailmain">Mass Mail</a>
                <a href="main2.php?page=chatting">Live Chat</a>
                <a href="main2.php?page=chat.settings">Live Chat Settings</a>
            </div>
        </div>

        <div class="ap-menu-group <?php echo in_array($apCurPage, ['generalsettings','apisetting','currencies','maintenance','whiteip','cronsetting','utilities.seo','settingregistration','settingorder'], true) ? 'open active' : ''; ?>">
            <a href="javascript:void(0)" onclick="this.parentElement.classList.toggle('open')"><span><i class="fa fa-cog"></i> Settings &amp; SEO <span class="ap-badge-new">new</span></span><span>&#9662;</span></a>
            <div class="ap-submenu">
                <a href="main2.php?page=generalsettings">General Settings</a>
                <a href="main2.php?page=apisetting">API Settings</a>
                <a href="main2.php?page=currencies">Currencies</a>
                <a href="main2.php?page=settingregistration">Registration Fields</a>
                <a href="main2.php?page=settingorder">Order Settings</a>
                <a href="main2.php?page=maintenance">Maintenance Mode</a>
                <a href="main2.php?page=whiteip">Allow IPs</a>
                <a href="main2.php?page=cronsetting">Cron Jobs</a>
                <a href="main2.php?page=utilities.seo">SEO Settings</a>
            </div>
        </div>

        <div class="ap-menu-group <?php echo in_array($apCurPage, ['knowledgebasemain','campaignmain','downloadmain','softwarekeymain'], true) ? 'open active' : ''; ?>">
            <a href="javascript:void(0)" onclick="this.parentElement.classList.toggle('open')"><span><i class="fa fa-puzzle-piece"></i> Miscellaneous</span><span>&#9662;</span></a>
            <div class="ap-submenu">
                <a href="main2.php?page=knowledgebasemain">Knowledge Base</a>
                <a href="main2.php?page=campaignmain">Newsletters</a>
                <a href="main2.php?page=downloadmain">Manage Downloads</a>
                <a href="main2.php?page=softwarekeymain">Pre-Codes / Keys</a>
            </div>
        </div>

        <div class="ap-menu-group <?php echo in_array($apCurPage, ['utilities.systemsummarymain','creditreport','earningimei','earningserver','apilog','activitylog','blockedipmain','utilities.databasebackup'], true) ? 'open active' : ''; ?>">
            <a href="javascript:void(0)" onclick="this.parentElement.classList.toggle('open')"><span><i class="fa fa-bar-chart"></i> Reports &amp; Logs <span class="ap-badge-new">new</span></span><span>&#9662;</span></a>
            <div class="ap-submenu">
                <a href="main2.php?page=utilities.systemsummarymain">System Summary</a>
                <a href="main2.php?page=creditreport">Credits Report</a>
                <a href="main2.php?page=earningimei">IMEI Profit/Loss</a>
                <a href="main2.php?page=earningserver">Server Profit/Loss</a>
                <a href="main2.php?page=apilog">API Logs</a>
                <a href="main2.php?page=activitylog">Admin/User Activity</a>
                <a href="main2.php?page=blockedipmain">Blocked IPs</a>
                <a href="main2.php?page=utilities.databasebackup">Database Backup</a>
            </div>
        </div>
    </nav>
    <div class="ap-sidebar-footer">&copy; <?php echo date("Y"); ?> GSM Tools Admin</div>
</aside>

<div class="ap-main">
