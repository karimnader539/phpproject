<?php
/**
 * Reusable Server-Side Enterprise Shell Layout Helper (PHP 5.6.40 compatible)
 * Renders the Deep Navy Collapsible RTL Sidebar + Platinum Topbar + Notifications
 * natively in HTML so flagship pages never flash old markup.
 */

function entRenderAppShellStart($options) {
    $base = isset($options["base"]) ? $options["base"] : "../";
    $pageTitle = isset($options["title"]) ? $options["title"] : "منظومة إدارة العهدة";
    $crumb = isset($options["crumb"]) ? $options["crumb"] : "لوحة التحكم";
    $activeKey = isset($options["active"]) ? $options["active"] : "home";
    $userRole = isset($options["role"]) ? $options["role"] : "";
    $userName = isset($options["username"]) ? $options["username"] : "";
    $notifications = isset($options["notifications"]) && is_array($options["notifications"]) ? $options["notifications"] : array();
    $isAdmin = ($userRole === "admin");

    $roleText = "مستخدم النظام";
    if ($userRole === "admin") {
        $roleText = "مدير النظام";
    } elseif ($userRole === "dataEntry") {
        $roleText = "مدخل بيانات";
    } elseif ($userRole !== "") {
        $roleText = "مستخدم استعلام";
    }

    $displayName = $userName !== "" ? $userName : $roleText;
    $initial = function_exists("mb_substr") ? mb_substr($displayName, 0, 1, "UTF-8") : substr($displayName, 0, 1);
    $logoUrl = $base . "config/_images/" . rawurlencode("لوجو ألوان جديد.png") . "?v=20261201_v5";

    $groups = array(
        array(
            "id" => "devices",
            "label" => "منظومة الأجهزة",
            "icon" => '<svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.9"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/></svg>',
            "children" => array(
                array("key" => "insert_in", "label" => "توريد جهاز", "href" => "controllers/insert/input/insert_in.php"),
                array("key" => "insert_out", "label" => "صرف جهاز", "href" => "controllers/insert/output/insert_out.php"),
                array("key" => "insert_out2", "label" => "صرف ثاني جهاز", "href" => "controllers/insert/output_2/insert_out2.php"),
                array("key" => "edit_out_1", "label" => "نقل داخلي", "href" => "controllers/insert/output/edit_out_1.php"),
                array("key" => "rubish", "label" => "تخريد جهاز", "href" => "controllers/insert/rubish/insert_rubish.php"),
                array("key" => "discount", "label" => "خصم جهاز", "href" => "controllers/insert/discount/insert_discount.php"),
                array("key" => "back_device", "label" => "ارتجاع جهاز", "href" => "controllers/insert/back_device/back_device.php"),
                array("key" => "inventory", "label" => "الجرد والطباعة", "href" => "controllers/insert/inventory.php")
            )
        ),
        array(
            "id" => "consumables",
            "label" => "منظومة المستهلكات",
            "icon" => '<svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M12 3 4 7.5v9L12 21l8-4.5v-9L12 3Z"/><path d="M12 12 4 7.5M12 12l8-4.5M12 12v9"/></svg>',
            "children" => array(
                array("key" => "in_cons", "label" => "توريد مستهلك", "href" => "controllers/insert_consumed/input_consumed/insert_in_consumed.php"),
                array("key" => "out_cons", "label" => "صرف مستهلك", "href" => "controllers/insert_consumed/output_consumed/insert_out_consumed.php"),
                array("key" => "out2_cons", "label" => "صرف ثاني مستهلك", "href" => "controllers/insert_consumed/output_consumed_2/insert_out2_consumed.php"),
                array("key" => "manage_cons", "label" => "إدارة المستهلكات", "href" => "controllers/update/edit_code/edit_model/model.php?tab=consumables_store", "adminOnly" => true)
            )
        ),
        array(
            "id" => "queries",
            "label" => "الاستعلامات والتقارير",
            "icon" => '<svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.9"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>',
            "children" => array(
                array("key" => "q_device", "label" => "استعلام عن أجهزة", "href" => "controllers/select/device/device.php"),
                array("key" => "q_cons", "label" => "استعلام عن مستهلكات", "href" => "controllers/select_consumed/consumed/consumed.php"),
                array("key" => "q_rubish", "label" => "الأجهزة في التخريد", "href" => "controllers/select/rubish/rubish.php"),
                array("key" => "q_discount", "label" => "الأجهزة المخصومة", "href" => "controllers/select/discount/discount.php"),
                array("key" => "q_out2", "label" => "عهدة الضباط", "href" => "controllers/select/output_2/output_2.php"),
                array("key" => "q_past", "label" => "الجهات السابقة", "href" => "controllers/select/past_out_dir/past_out_dir.php"),
                array("key" => "q_back", "label" => "الأجهزة المرتجعة", "href" => "controllers/select/back_device/back_device.php")
            )
        )
    );

    if ($isAdmin) {
        $groups[] = array(
            "id" => "admin",
            "label" => "إدارة قواعد البيانات",
            "icon" => '<svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.9"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.6.85 1 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1Z"/></svg>',
            "children" => array(
                array("key" => "users", "label" => "إدارة المستخدمين", "href" => "controllers/update/edit_users/user.php"),
                array("key" => "models", "label" => "الماركة والموديل والمستهلكات", "href" => "controllers/update/edit_code/edit_model/model.php"),
                array("key" => "types", "label" => "الأنواع (أجهزة / مستهلكات)", "href" => "controllers/update/edit_code/edit_type/type.php"),
                array("key" => "in_dir", "label" => "جهات التوريد", "href" => "controllers/update/edit_code/edit_input_dir/dir.php"),
                array("key" => "out_dir", "label" => "جهات الصرف", "href" => "controllers/update/edit_code/edit_output_dir/dir.php"),
                array("key" => "maint_co", "label" => "شركات الصيانة", "href" => "controllers/update/edit_code/edit_maintainance_co/maintainance_co.php"),
                array("key" => "receivers", "label" => "ضباط العهدة", "href" => "controllers/update/edit_code/edit_out2_receiver/out2_receiver.php"),
                array("key" => "notes", "label" => "ملاحظات الأجهزة", "href" => "controllers/update/device_notes.php")
            )
        );
        $groups[] = array(
            "id" => "analytics",
            "label" => "الإحصائيات والرقابة",
            "icon" => '<svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M4 19h16"/><rect x="6" y="10" width="3" height="6" rx="1"/><rect x="11" y="6" width="3" height="10" rx="1"/><rect x="16" y="12" width="3" height="4" rx="1"/></svg>',
            "children" => array(
                array("key" => "dash_summary", "label" => "ملخص النظام", "href" => "dashboard/dashboard.php"),
                array("key" => "dash_devices", "label" => "العهدة والأجهزة", "href" => "dashboard/devices.php"),
                array("key" => "dash_movement", "label" => "المخازن والحركة", "href" => "dashboard/movement.php"),
                array("key" => "dash_maintenance", "label" => "إحصائيات الصيانة", "href" => "dashboard/maintenance.php"),
                array("key" => "dash_consumables", "label" => "إحصائيات المستهلكات", "href" => "dashboard/consumables.php"),
                array("key" => "logs", "label" => "سجل النشاطات", "href" => "logs_board/logs.php")
            )
        );
    }

    $chevronSvg = '<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>';
    ?>
    <aside class="ent-sidebar" id="entSidebar" aria-label="القائمة الرئيسية">
        <a class="ent-sidebar-brand" href="<?php echo htmlspecialchars($base . "views/main_page.php", ENT_QUOTES, "UTF-8"); ?>">
            <img class="ent-sidebar-logo" src="<?php echo htmlspecialchars($logoUrl, ENT_QUOTES, "UTF-8"); ?>" alt="شعار الأمن المركزي" decoding="async">
            <div class="ent-brand-copy">
                <span class="ent-brand-title">منظومة العهدة</span>
                <span class="ent-brand-sub">قطاع الأمن المركزي • تكنولوجيا المعلومات</span>
            </div>
        </a>

        <nav class="ent-sidebar-nav">
            <a class="ent-nav-link<?php echo $activeKey === "home" ? " is-active" : ""; ?>" href="<?php echo htmlspecialchars($base . "views/main_page.php", ENT_QUOTES, "UTF-8"); ?>" title="لوحة التحكم الرئيسية">
                <span class="ent-nav-icon"><svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V20h5v-6h4v6h5V9.5"/></svg></span>
                <span class="ent-nav-label">لوحة التحكم الرئيسية</span>
            </a>

            <?php foreach ($groups as $grp) {
                $isOpen = false;
                foreach ($grp["children"] as $ch) {
                    if ($ch["key"] === $activeKey) {
                        $isOpen = true;
                        break;
                    }
                }
            ?>
            <div class="ent-nav-group<?php echo $isOpen ? " is-open" : ""; ?>">
                <button type="button" class="ent-nav-group-toggle" title="<?php echo htmlspecialchars($grp["label"], ENT_QUOTES, "UTF-8"); ?>">
                    <span class="ent-nav-icon"><?php echo $grp["icon"]; ?></span>
                    <span class="ent-nav-label"><?php echo htmlspecialchars($grp["label"], ENT_QUOTES, "UTF-8"); ?></span>
                    <span class="ent-nav-chevron"><?php echo $chevronSvg; ?></span>
                </button>
                <div class="ent-nav-children">
                    <?php foreach ($grp["children"] as $ch) {
                        if (!empty($ch["adminOnly"]) && !$isAdmin) {
                            continue;
                        }
                    ?>
                    <a class="ent-nav-sublink<?php echo $ch["key"] === $activeKey ? " is-active" : ""; ?>" href="<?php echo htmlspecialchars($base . $ch["href"], ENT_QUOTES, "UTF-8"); ?>">
                        <?php echo htmlspecialchars($ch["label"], ENT_QUOTES, "UTF-8"); ?>
                    </a>
                    <?php } ?>
                </div>
            </div>
            <?php } ?>
        </nav>

        <div class="ent-sidebar-footer">
            <a class="ent-logout-btn" href="<?php echo htmlspecialchars($base . "views/logout.php", ENT_QUOTES, "UTF-8"); ?>" title="تسجيل الخروج">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5M21 12H9"/></svg>
                <span class="ent-sidebar-footer-text">تسجيل الخروج</span>
            </a>
        </div>
    </aside>

    <div class="ent-mobile-overlay" id="entMobileOverlay"></div>

    <header class="ent-topbar" id="entTopbar">
        <div class="ent-topbar-right">
            <button type="button" class="ent-icon-btn" id="entSidebarToggle" aria-label="تبديل القائمة الجانبية" title="طي / توسيع القائمة">
                <svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <div class="ent-page-heading">
                <span class="ent-page-title"><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, "UTF-8"); ?></span>
                <span class="ent-page-crumb">منظومة العهدة  /  <?php echo htmlspecialchars($crumb, ENT_QUOTES, "UTF-8"); ?></span>
            </div>
        </div>

        <div class="ent-topbar-left">
            <button type="button" class="ent-quick-search-btn" id="entQuickSearchBtn" title="الانتقال السريع (Ctrl+K)">
                <svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                <span>انتقال سريع...</span>
                <span class="ent-kbd">Ctrl+K</span>
            </button>

            <div class="ent-notif-wrap">
                <button type="button" class="ent-icon-btn" id="entNotifBtn" aria-label="الإشعارات والتنبيهات" title="الإشعارات والتنبيهات">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                    <?php if (count($notifications) > 0) { ?>
                    <span class="ent-notif-dot"><?php echo count($notifications); ?></span>
                    <?php } ?>
                </button>
                <div class="ent-notif-popover" id="entNotifPopover">
                    <div class="ent-notif-head">
                        <span>التنبيهات والإشعارات</span>
                        <span style="font-size:0.75rem;color:#dab662;"><?php echo count($notifications); ?> تنبيه</span>
                    </div>
                    <div class="ent-notif-list">
                        <?php if (count($notifications) === 0) { ?>
                        <div class="ent-notif-item"><span>لا توجد تنبيهات عاجلة حاليًا.</span></div>
                        <?php } else {
                            foreach ($notifications as $n) {
                                $nHref = isset($n["href"]) ? ($base . $n["href"]) : "#";
                                $nBadge = isset($n["badge"]) ? $n["badge"] : "تنبيه";
                                $nTone = isset($n["tone"]) ? $n["tone"] : "ent-badge-gold";
                        ?>
                        <a class="ent-notif-item" href="<?php echo htmlspecialchars($nHref, ENT_QUOTES, "UTF-8"); ?>">
                            <span class="ent-badge <?php echo htmlspecialchars($nTone, ENT_QUOTES, "UTF-8"); ?>"><?php echo htmlspecialchars($nBadge, ENT_QUOTES, "UTF-8"); ?></span>
                            <div>
                                <strong><?php echo htmlspecialchars($n["title"], ENT_QUOTES, "UTF-8"); ?></strong>
                                <span><?php echo htmlspecialchars($n["detail"], ENT_QUOTES, "UTF-8"); ?></span>
                            </div>
                        </a>
                        <?php }
                        } ?>
                    </div>
                </div>
            </div>

            <div class="ent-user-pill">
                <span class="ent-user-avatar"><?php echo htmlspecialchars($initial, ENT_QUOTES, "UTF-8"); ?></span>
                <div class="ent-user-meta">
                    <span class="ent-user-name"><?php echo htmlspecialchars($displayName, ENT_QUOTES, "UTF-8"); ?></span>
                    <span class="ent-user-role"><?php echo htmlspecialchars($roleText, ENT_QUOTES, "UTF-8"); ?></span>
                </div>
            </div>
        </div>
    </header>

    <div class="ent-workspace">
    <?php
}

function entRenderAppShellEnd() {
    ?>
    </div>
    <?php
}
