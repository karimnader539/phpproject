(function () {
    "use strict";

    if (window.__OHDA_SHELL_READY__) return;
    window.__OHDA_SHELL_READY__ = true;

    function resolveBaseUrl() {
        var scripts = document.getElementsByTagName("script");
        for (var i = scripts.length - 1; i >= 0; i--) {
            var src = scripts[i].getAttribute("src") || "";
            if (src.indexOf("config/enterprise_shell.js") !== -1) {
                return src.replace(/config\/enterprise_shell\.js(?:\?.*)?$/, "");
            }
        }
        return "";
    }

    var BASE = resolveBaseUrl();

    var ICONS = {
        home: '<svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V20h5v-6h4v6h5V9.5"/></svg>',
        device: '<svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.9"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/></svg>',
        consumable: '<svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M12 3 4 7.5v9L12 21l8-4.5v-9L12 3Z"/><path d="M12 12 4 7.5M12 12l8-4.5M12 12v9"/></svg>',
        search: '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.9"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>',
        settings: '<svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.9"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.6.85 1 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1Z"/></svg>',
        chart: '<svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M4 19h16"/><rect x="6" y="10" width="3" height="6" rx="1"/><rect x="11" y="6" width="3" height="10" rx="1"/><rect x="16" y="12" width="3" height="4" rx="1"/></svg>',
        chevron: '<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>',
        menu: '<svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>',
        logout: '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.9"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><path d="M16 17l5-5-5-5M21 12H9"/></svg>'
    };

    var NAV_GROUPS = [
        { id: "home", label: "لوحة التحكم الرئيسية", icon: "home", href: "views/main_page.php" },
        {
            id: "devices",
            label: "منظومة الأجهزة",
            icon: "device",
            children: [
                { label: "توريد جهاز", href: "controllers/insert/input/insert_in.php" },
                { label: "صرف جهاز", href: "controllers/insert/output/insert_out.php" },
                { label: "صرف ثاني جهاز", href: "controllers/insert/output_2/insert_out2.php" },
                { label: "نقل داخلي", href: "controllers/insert/output/edit_out_1.php" },
                { label: "تخريد جهاز", href: "controllers/insert/rubish/insert_rubish.php" },
                { label: "خصم جهاز", href: "controllers/insert/discount/insert_discount.php" },
                { label: "ارتجاع جهاز", href: "controllers/insert/back_device/back_device.php" },
                { label: "الجرد والطباعة", href: "controllers/insert/inventory.php" }
            ]
        },
        {
            id: "consumables",
            label: "منظومة المستهلكات",
            icon: "consumable",
            children: [
                { label: "توريد مستهلك", href: "controllers/insert_consumed/input_consumed/insert_in_consumed.php" },
                { label: "صرف مستهلك", href: "controllers/insert_consumed/output_consumed/insert_out_consumed.php" },
                { label: "صرف ثاني مستهلك", href: "controllers/insert_consumed/output_consumed_2/insert_out2_consumed.php" },
                { label: "إدارة المستهلكات", href: "controllers/update/edit_code/edit_model/model.php?tab=consumables_store", adminOnly: true }
            ]
        },
        {
            id: "queries",
            label: "الاستعلامات والتقارير",
            icon: "search",
            children: [
                { label: "استعلام عن أجهزة", href: "controllers/select/device/device.php" },
                { label: "استعلام عن مستهلكات", href: "controllers/select_consumed/consumed/consumed.php" },
                { label: "الأجهزة في التخريد", href: "controllers/select/rubish/rubish.php" },
                { label: "الأجهزة المخصومة", href: "controllers/select/discount/discount.php" },
                { label: "عهدة الضباط", href: "controllers/select/output_2/output_2.php" },
                { label: "الجهات السابقة", href: "controllers/select/past_out_dir/past_out_dir.php" },
                { label: "الأجهزة المرتجعة", href: "controllers/select/back_device/back_device.php" }
            ]
        },
        {
            id: "admin",
            label: "إدارة قواعد البيانات",
            icon: "settings",
            adminOnly: true,
            children: [
                { label: "إدارة المستخدمين", href: "controllers/update/edit_users/user.php" },
                { label: "الماركة والموديل والمستهلكات", href: "controllers/update/edit_code/edit_model/model.php" },
                { label: "الأنواع (أجهزة / مستهلكات)", href: "controllers/update/edit_code/edit_type/type.php" },
                { label: "جهات التوريد", href: "controllers/update/edit_code/edit_input_dir/dir.php" },
                { label: "جهات الصرف", href: "controllers/update/edit_code/edit_output_dir/dir.php" },
                { label: "شركات الصيانة", href: "controllers/update/edit_code/edit_maintainance_co/maintainance_co.php" },
                { label: "ضباط العهدة", href: "controllers/update/edit_code/edit_out2_receiver/out2_receiver.php" },
                { label: "ملاحظات الأجهزة", href: "controllers/update/device_notes.php" }
            ]
        },
        {
            id: "analytics",
            label: "الإحصائيات والرقابة",
            icon: "chart",
            adminOnly: true,
            children: [
                { label: "ملخص النظام", href: "dashboard/dashboard.php" },
                { label: "العهدة والأجهزة", href: "dashboard/devices.php" },
                { label: "المخازن والحركة", href: "dashboard/movement.php" },
                { label: "إحصائيات الصيانة", href: "dashboard/maintenance.php" },
                { label: "إحصائيات المستهلكات", href: "dashboard/consumables.php" },
                { label: "سجل النشاطات", href: "logs_board/logs.php" }
            ]
        }
    ];

    function detectUserSession() {
        var path = window.location.pathname.toLowerCase();
        if (path.indexOf("/logout.php") !== -1) {
            try {
                sessionStorage.removeItem("ohda_role");
                sessionStorage.removeItem("ohda_username");
            } catch (e) {}
            return { role: "", username: "" };
        }

        var role = document.body.getAttribute("data-user-role") || "";
        var username = document.body.getAttribute("data-username") || "";

        if (!role) {
            var header = document.getElementById("mainHeader");
            if (header) {
                var html = header.innerHTML;
                if (
                    html.indexOf("edit_users/user.php") !== -1 ||
                    html.indexOf("logs_board/logs.php") !== -1 ||
                    html.indexOf("dashboard/dashboard.php") !== -1 ||
                    html.indexOf("edit_model/model.php") !== -1 ||
                    html.indexOf("edit_type/type.php") !== -1 ||
                    html.indexOf("edit_input_dir/dir.php") !== -1 ||
                    path.indexOf("/dashboard/") !== -1 ||
                    path.indexOf("/logs_board/") !== -1 ||
                    path.indexOf("/controllers/update/") !== -1
                ) {
                    role = "admin";
                }
            }
        }

        try {
            if (role) sessionStorage.setItem("ohda_role", role);
            else role = sessionStorage.getItem("ohda_role") || "";
            if (username) sessionStorage.setItem("ohda_username", username);
            else username = sessionStorage.getItem("ohda_username") || "";
        } catch (e) {}

        return { role: role, username: username };
    }

    function roleLabel(role) {
        if (role === "admin") return "مدير النظام";
        if (role === "dataEntry") return "مدخل بيانات";
        if (role) return "مستخدم استعلام";
        return "مستخدم النظام";
    }

    function isPathActive(href) {
        var currentPath = window.location.pathname.toLowerCase();
        var clean = href.split("?")[0].toLowerCase();
        return clean.length > 0 && currentPath.slice(-clean.length) === clean;
    }

    function detectPageTitle() {
        var custom = document.body.getAttribute("data-page-title");
        if (custom) return custom;
        var h1 = document.querySelector("h1");
        if (h1 && h1.textContent.trim()) return h1.textContent.trim();
        var fontHeading = document.querySelector('font[size="6"], FONT[SIZE="6"]');
        if (fontHeading && fontHeading.textContent.trim()) return fontHeading.textContent.trim();
        var title = (document.title || "").trim();
        if (title && title !== "Entry_Form" && title !== "query1" && title !== "Login") return title;
        return "منظومة إدارة العهدة والمستهلكات";
    }

    function extractLegacySubnav(header) {
        if (!header) return null;
        var nav = header.querySelector("nav");
        if (!nav || nav.querySelector(".dropdown-content")) return null;

        var links = nav.querySelectorAll("a");
        var items = [];
        for (var i = 0; i < links.length; i++) {
            var a = links[i];
            var href = a.getAttribute("href") || "";
            var text = a.textContent.trim();
            if (!text || href.indexOf("logout.php") !== -1 || text === "تسجيل الخروج" || text === "الصفحة الرئيسية") {
                continue;
            }
            items.push({ href: href, text: text, isCurrent: a.classList.contains("current") });
        }
        if (items.length < 2) return null;

        var bar = document.createElement("nav");
        bar.className = "ent-subnav";
        bar.setAttribute("aria-label", "التنقل الفرعي");
        var frag = document.createDocumentFragment();
        for (var j = 0; j < items.length; j++) {
            var link = document.createElement("a");
            link.href = items[j].href;
            link.textContent = items[j].text;
            if (items[j].isCurrent) link.className = "current";
            frag.appendChild(link);
        }
        bar.appendChild(frag);
        return bar;
    }

    // Lazy Command Palette: zero DOM nodes created until user invokes Ctrl+K or clicks search
    function createLazyPalette(isAdmin) {
        var paletteObj = null;

        function ensureBuilt() {
            if (paletteObj) return paletteObj;
            var backdrop = document.createElement("div");
            backdrop.className = "ent-cmd-backdrop";
            backdrop.id = "entCmdPalette";

            var items = [];
            for (var g = 0; g < NAV_GROUPS.length; g++) {
                var grp = NAV_GROUPS[g];
                if (grp.adminOnly && !isAdmin) continue;
                if (grp.href) items.push({ label: grp.label, group: "عام", href: BASE + grp.href });
                if (grp.children) {
                    for (var c = 0; c < grp.children.length; c++) {
                        var ch = grp.children[c];
                        if (ch.adminOnly && !isAdmin) continue;
                        items.push({ label: ch.label, group: grp.label, href: BASE + ch.href });
                    }
                }
            }

            backdrop.innerHTML =
                '<div class="ent-cmd-dialog" role="dialog" aria-modal="true" aria-label="الانتقال السريع">' +
                    '<div class="ent-cmd-head">' +
                        '<span style="color:#64748b;display:inline-flex;">' + ICONS.search + '</span>' +
                        '<input type="search" id="entCmdInput" placeholder="ابحث للانتقال السريع إلى أي شاشة...">' +
                        '<span class="ent-kbd">ESC</span>' +
                    '</div>' +
                    '<div class="ent-cmd-list" id="entCmdList"></div>' +
                '</div>';

            var input = backdrop.querySelector("#entCmdInput");
            var list = backdrop.querySelector("#entCmdList");

            function render(q) {
                var term = (q || "").trim().toLowerCase();
                var frag = document.createDocumentFragment();
                var count = 0;
                for (var i = 0; i < items.length; i++) {
                    var it = items[i];
                    if (term && it.label.toLowerCase().indexOf(term) === -1 && it.group.toLowerCase().indexOf(term) === -1) {
                        continue;
                    }
                    var a = document.createElement("a");
                    a.className = "ent-cmd-item";
                    a.href = it.href;
                    var s1 = document.createElement("span");
                    s1.textContent = it.label;
                    var s2 = document.createElement("span");
                    s2.className = "ent-cmd-group";
                    s2.textContent = it.group;
                    a.appendChild(s1);
                    a.appendChild(s2);
                    frag.appendChild(a);
                    count++;
                }
                list.textContent = "";
                if (count === 0) {
                    var empty = document.createElement("div");
                    empty.style.cssText = "padding:20px;text-align:center;color:#64748b;font-size:0.88rem;";
                    empty.textContent = "لا توجد شاشات مطابقة لبحثك.";
                    list.appendChild(empty);
                } else {
                    list.appendChild(frag);
                }
            }

            input.addEventListener("input", function () { render(this.value); });
            backdrop.addEventListener("click", function (e) {
                if (e.target === backdrop) backdrop.classList.remove("is-open");
            });
            document.body.appendChild(backdrop);

            paletteObj = {
                isOpen: function () { return backdrop.classList.contains("is-open"); },
                open: function () {
                    backdrop.classList.add("is-open");
                    input.value = "";
                    render("");
                    input.focus();
                },
                close: function () { backdrop.classList.remove("is-open"); }
            };
            return paletteObj;
        }

        document.addEventListener("keydown", function (e) {
            if ((e.ctrlKey || e.metaKey) && (e.key === "k" || e.key === "K")) {
                e.preventDefault();
                var p = ensureBuilt();
                if (p.isOpen()) p.close(); else p.open();
            } else if (e.key === "Escape" && paletteObj && paletteObj.isOpen()) {
                paletteObj.close();
            }
        });

        return {
            open: function () { ensureBuilt().open(); }
        };
    }

    function bindShellInteractions(sidebar, overlay, isAdmin) {
        // Restore collapsed state synchronously once (no animation storm)
        try {
            if (window.innerWidth > 1024 && localStorage.getItem("ohda_sidebar_collapsed") === "1") {
                document.body.classList.add("ent-sidebar-collapsed");
            }
        } catch (e) {}

        // 1. Instant Sidebar Toggle (single listener, 0ms reflow lag)
        var toggle = document.getElementById("entSidebarToggle");
        if (toggle) {
            toggle.addEventListener("click", function (e) {
                e.preventDefault();
                if (window.innerWidth <= 1024) {
                    var openNow = sidebar.classList.toggle("is-mobile-open");
                    if (overlay) overlay.classList.toggle("is-open", openNow);
                } else {
                    var collapsed = document.body.classList.toggle("ent-sidebar-collapsed");
                    try { localStorage.setItem("ohda_sidebar_collapsed", collapsed ? "1" : "0"); } catch (err) {}
                }
            });
        }

        if (overlay) {
            overlay.addEventListener("click", function () {
                sidebar.classList.remove("is-mobile-open");
                overlay.classList.remove("is-open");
            });
        }

        // 2. Single Delegated Listener for ALL Sidebar Group Toggles & Mobile Link Close
        var sidebarNav = sidebar.querySelector(".ent-sidebar-nav");
        if (sidebarNav) {
            sidebarNav.addEventListener("click", function (e) {
                var target = e.target;
                while (target && target !== sidebarNav) {
                    if (target.classList && target.classList.contains("ent-nav-group-toggle")) {
                        e.preventDefault();
                        var grp = target.parentNode;
                        if (window.innerWidth > 1024 && document.body.classList.contains("ent-sidebar-collapsed")) {
                            document.body.classList.remove("ent-sidebar-collapsed");
                            try { localStorage.setItem("ohda_sidebar_collapsed", "0"); } catch (err) {}
                            grp.classList.add("is-open");
                        } else {
                            grp.classList.toggle("is-open");
                        }
                        return;
                    }
                    if (target.tagName === "A" && window.innerWidth <= 1024) {
                        sidebar.classList.remove("is-mobile-open");
                        if (overlay) overlay.classList.remove("is-open");
                        return;
                    }
                    target = target.parentNode;
                }
            });
        }

        // 3. Notifications Popover
        var notifBtn = document.getElementById("entNotifBtn");
        var notifPop = document.getElementById("entNotifPopover");
        if (notifBtn && notifPop) {
            notifBtn.addEventListener("click", function (e) {
                e.stopPropagation();
                notifPop.classList.toggle("is-open");
            });
            document.addEventListener("click", function (e) {
                if (notifPop.classList.contains("is-open") && !notifPop.contains(e.target) && e.target !== notifBtn) {
                    notifPop.classList.remove("is-open");
                }
            });
        }

        // 4. Lazy Command Palette
        var palette = createLazyPalette(isAdmin);
        var quickBtn = document.getElementById("entQuickSearchBtn");
        if (quickBtn) {
            quickBtn.addEventListener("click", function () { palette.open(); });
        }
    }

    function mountAppShell() {
        if (document.body.classList.contains("ent-login-page")) return;
        var path = window.location.pathname.toLowerCase();
        if (path.indexOf("/logout.php") !== -1) return;

        var session = detectUserSession();
        var isAdmin = (session.role === "admin");

        // Fast path: SSR shell already rendered in PHP (main_page, dashboard, logs)
        var existingSidebar = document.getElementById("entSidebar");
        if (existingSidebar) {
            document.body.classList.add("ent-app-shell");
            bindShellInteractions(existingSidebar, document.getElementById("entMobileOverlay"), isAdmin);
            return;
        }

        var legacyHeader = document.getElementById("mainHeader");
        if (!legacyHeader) return;
        if (!legacyHeader.querySelector("nav") && document.body.textContent.indexOf("رجاء تسجيل الدخول") !== -1) {
            return;
        }

        var sidebar = document.createElement("aside");
        sidebar.className = "ent-sidebar";
        sidebar.id = "entSidebar";
        sidebar.setAttribute("aria-label", "القائمة الرئيسية");

        var activeGroupLabel = "منظومة العهدة";
        var navHtml = [];
        for (var g = 0; g < NAV_GROUPS.length; g++) {
            var grp = NAV_GROUPS[g];
            if (grp.adminOnly && !isAdmin) continue;
            if (grp.href) {
                var act = isPathActive(grp.href);
                if (act) activeGroupLabel = grp.label;
                navHtml.push(
                    '<a class="ent-nav-link' + (act ? ' is-active' : '') + '" href="' + BASE + grp.href + '" title="' + grp.label + '">' +
                        '<span class="ent-nav-icon">' + ICONS[grp.icon] + '</span>' +
                        '<span class="ent-nav-label">' + grp.label + '</span>' +
                    '</a>'
                );
                continue;
            }
            var subHtml = [];
            var hasActive = false;
            for (var c = 0; c < grp.children.length; c++) {
                var ch = grp.children[c];
                if (ch.adminOnly && !isAdmin) continue;
                var chAct = isPathActive(ch.href);
                if (chAct) { hasActive = true; activeGroupLabel = grp.label; }
                subHtml.push('<a class="ent-nav-sublink' + (chAct ? ' is-active' : '') + '" href="' + BASE + ch.href + '">' + ch.label + '</a>');
            }
            navHtml.push(
                '<div class="ent-nav-group' + (hasActive ? ' is-open' : '') + '">' +
                    '<button type="button" class="ent-nav-group-toggle" title="' + grp.label + '">' +
                        '<span class="ent-nav-icon">' + ICONS[grp.icon] + '</span>' +
                        '<span class="ent-nav-label">' + grp.label + '</span>' +
                        '<span class="ent-nav-chevron">' + ICONS.chevron + '</span>' +
                    '</button>' +
                    '<div class="ent-nav-children">' + subHtml.join("") + '</div>' +
                '</div>'
            );
        }

        sidebar.innerHTML =
            '<a class="ent-sidebar-brand" href="' + BASE + 'views/main_page.php">' +
                '<img class="ent-sidebar-logo" src="' + BASE + 'config/_images/' + encodeURIComponent("لوجو ألوان جديد.png") + '?v=20261201_v5" alt="شعار الأمن المركزي" decoding="async">' +
                '<div class="ent-brand-copy">' +
                    '<span class="ent-brand-title">منظومة العهدة</span>' +
                    '<span class="ent-brand-sub">قطاع الأمن المركزي • تكنولوجيا المعلومات</span>' +
                '</div>' +
            '</a>' +
            '<nav class="ent-sidebar-nav">' + navHtml.join("") + '</nav>' +
            '<div class="ent-sidebar-footer">' +
                '<a class="ent-logout-btn" href="' + BASE + 'views/logout.php" title="تسجيل الخروج">' +
                    ICONS.logout + '<span class="ent-sidebar-footer-text">تسجيل الخروج</span>' +
                '</a>' +
            '</div>';

        var overlay = document.createElement("div");
        overlay.className = "ent-mobile-overlay";
        overlay.id = "entMobileOverlay";

        var topbar = document.createElement("header");
        topbar.className = "ent-topbar";
        topbar.id = "entTopbar";

        var pageTitle = detectPageTitle();
        var displayName = session.username || roleLabel(session.role);
        var initials = displayName ? displayName.trim().charAt(0).toUpperCase() : "ع";

        topbar.innerHTML =
            '<div class="ent-topbar-right">' +
                '<button type="button" class="ent-icon-btn" id="entSidebarToggle" aria-label="تبديل القائمة الجانبية" title="طي / توسيع القائمة">' + ICONS.menu + '</button>' +
                '<div class="ent-page-heading">' +
                    '<span class="ent-page-title"></span>' +
                    '<span class="ent-page-crumb"></span>' +
                '</div>' +
            '</div>' +
            '<div class="ent-topbar-left">' +
                '<button type="button" class="ent-quick-search-btn" id="entQuickSearchBtn" title="الانتقال السريع (Ctrl+K)">' +
                    ICONS.search + '<span>انتقال سريع...</span><span class="ent-kbd">Ctrl+K</span>' +
                '</button>' +
                '<div class="ent-user-pill">' +
                    '<span class="ent-user-avatar"></span>' +
                    '<div class="ent-user-meta">' +
                        '<span class="ent-user-name"></span>' +
                        '<span class="ent-user-role"></span>' +
                    '</div>' +
                '</div>' +
            '</div>';

        topbar.querySelector(".ent-page-title").textContent = pageTitle;
        topbar.querySelector(".ent-page-crumb").textContent = "منظومة العهدة  /  " + activeGroupLabel;
        topbar.querySelector(".ent-user-avatar").textContent = initials;
        topbar.querySelector(".ent-user-name").textContent = displayName;
        topbar.querySelector(".ent-user-role").textContent = roleLabel(session.role);

        var subnav = extractLegacySubnav(legacyHeader);
        var workspace = document.createElement("div");
        workspace.className = "ent-workspace";
        if (subnav) workspace.appendChild(subnav);

        var frag = document.createDocumentFragment();
        var child = document.body.firstChild;
        while (child) {
            var next = child.nextSibling;
            if (!(child.nodeType === 1 && child.tagName === "SCRIPT")) {
                frag.appendChild(child);
            }
            child = next;
        }
        workspace.appendChild(frag);

        var shellFrag = document.createDocumentFragment();
        shellFrag.appendChild(sidebar);
        shellFrag.appendChild(overlay);
        shellFrag.appendChild(topbar);
        shellFrag.appendChild(workspace);
        document.body.insertBefore(shellFrag, document.body.firstChild);
        document.body.classList.add("ent-app-shell");

        bindShellInteractions(sidebar, overlay, isAdmin);
    }

    var STATUS_BADGES = {
        "مفعل": "ent-badge-emerald",
        "غير مفعل": "ent-badge-rose",
        "مخزن": "ent-badge-royal",
        "في المخزن": "ent-badge-royal",
        "عهدة": "ent-badge-emerald",
        "عهدة جهة": "ent-badge-emerald",
        "صيانة": "ent-badge-amber",
        "تحت الصيانة": "ent-badge-amber",
        "تخريد": "ent-badge-rose",
        "خصم": "ent-badge-slate",
        "مخصوم": "ent-badge-slate"
    };

    function decorateRowBadges(row) {
        if (row.getAttribute("data-ent-styled") === "1") return;
        row.setAttribute("data-ent-styled", "1");
        var cells = row.cells;
        if (!cells) return;
        for (var i = 0; i < cells.length; i++) {
            var td = cells[i];
            if (td.firstElementChild) continue;
            var txt = td.textContent.trim();
            var cls = STATUS_BADGES[txt];
            if (cls) {
                var span = document.createElement("span");
                span.className = "ent-badge " + cls;
                span.textContent = txt;
                td.textContent = "";
                td.appendChild(span);
            }
        }
    }

    // Ultra-fast lazy table enhancement: styles only visible page rows & indexes search lazily
    function enhanceStandaloneTables() {
        var tables = document.querySelectorAll('table[border="3"], table[border="1"], table.data-table');
        for (var i = 0; i < tables.length; i++) {
            var table = tables[i];
            if (table.closest("form") || table.closest("#printArea") || table.closest(".ent-table-card") || table.classList.contains("activity-log-table")) {
                continue;
            }

            var wrapper = document.createElement("div");
            wrapper.className = "ent-table-card";
            var scroll = document.createElement("div");
            scroll.className = "ent-table-scroll";

            table.parentNode.insertBefore(wrapper, table);
            scroll.appendChild(table);
            wrapper.appendChild(scroll);

            var allRows = table.rows;
            var dataRows = [];
            for (var r = 0; r < allRows.length; r++) {
                var row = allRows[r];
                if (row.cells.length > 0 && row.cells[0].tagName === "TH") continue;
                dataRows.push(row);
            }

            if (dataRows.length < 15) {
                for (var s = 0; s < dataRows.length; s++) decorateRowBadges(dataRows[s]);
                continue;
            }

            var toolbar = document.createElement("div");
            toolbar.className = "ent-table-toolbar";
            toolbar.innerHTML =
                '<input type="search" class="ent-table-search" placeholder="تصفية سريعة داخل الجدول...">' +
                '<div class="ent-table-meta">' +
                    '<span class="ent-row-summary"></span>' +
                    '<select class="ent-page-size" aria-label="عدد الصفوف">' +
                        '<option value="25" selected>25 صف</option>' +
                        '<option value="50">50 صف</option>' +
                        '<option value="100">100 صف</option>' +
                        '<option value="999999">عرض الكل</option>' +
                    '</select>' +
                '</div>';

            var pager = document.createElement("div");
            pager.className = "ent-table-pager";
            pager.innerHTML =
                '<span class="ent-pager-info"></span>' +
                '<div class="ent-pager-btns">' +
                    '<button type="button" class="ent-pager-btn ent-prev">السابق</button>' +
                    '<button type="button" class="ent-pager-btn ent-next">التالي</button>' +
                '</div>';

            wrapper.insertBefore(toolbar, scroll);
            wrapper.appendChild(pager);

            (function (rows, tb, pg) {
                var searchInput = tb.querySelector(".ent-table-search");
                var sizeSelect = tb.querySelector(".ent-page-size");
                var summary = tb.querySelector(".ent-row-summary");
                var info = pg.querySelector(".ent-pager-info");
                var prevBtn = pg.querySelector(".ent-prev");
                var nextBtn = pg.querySelector(".ent-next");

                var rowText = null; // Built lazily only if user searches!
                var filtered = rows;
                var currentlyShown = [];
                var currentPage = 1;
                var pageSize = 25;

                // Hide all rows once via fast CSS class
                for (var h = 0; h < rows.length; h++) {
                    rows[h].classList.add("ent-row-hidden");
                }

                function renderPage() {
                    var total = filtered.length;
                    var totalPages = Math.max(1, Math.ceil(total / pageSize));
                    if (currentPage > totalPages) currentPage = totalPages;
                    var start = (currentPage - 1) * pageSize;
                    var end = Math.min(start + pageSize, total);

                    for (var prev = 0; prev < currentlyShown.length; prev++) {
                        currentlyShown[prev].classList.add("ent-row-hidden");
                    }
                    currentlyShown = [];
                    for (var f = start; f < end; f++) {
                        var rNode = filtered[f];
                        rNode.classList.remove("ent-row-hidden");
                        decorateRowBadges(rNode);
                        currentlyShown.push(rNode);
                    }

                    summary.textContent = "إجمالي السجلات: " + total.toLocaleString("ar-EG");
                    var shownStart = total === 0 ? 0 : start + 1;
                    info.textContent = "عرض " + shownStart + " - " + end + " من " + total + " (صفحة " + currentPage + " من " + totalPages + ")";
                    prevBtn.disabled = currentPage <= 1;
                    nextBtn.disabled = currentPage >= totalPages;
                }

                var filterTimer = null;
                searchInput.addEventListener("input", function () {
                    var val = this.value.trim().toLowerCase();
                    clearTimeout(filterTimer);
                    filterTimer = setTimeout(function () {
                        if (!val) {
                            filtered = rows;
                        } else {
                            if (rowText === null) {
                                rowText = new Array(rows.length);
                                for (var idx = 0; idx < rows.length; idx++) {
                                    rowText[idx] = rows[idx].textContent.toLowerCase();
                                }
                            }
                            var nextFiltered = [];
                            for (var k = 0; k < rows.length; k++) {
                                if (rowText[k].indexOf(val) !== -1) nextFiltered.push(rows[k]);
                            }
                            filtered = nextFiltered;
                        }
                        currentPage = 1;
                        renderPage();
                    }, 110);
                });

                sizeSelect.addEventListener("change", function () {
                    pageSize = parseInt(this.value, 10) || 25;
                    currentPage = 1;
                    renderPage();
                });

                prevBtn.addEventListener("click", function () {
                    if (currentPage > 1) { currentPage--; renderPage(); }
                });
                nextBtn.addEventListener("click", function () {
                    var totalPages = Math.max(1, Math.ceil(filtered.length / pageSize));
                    if (currentPage < totalPages) { currentPage++; renderPage(); }
                });

                renderPage();
            })(dataRows, toolbar, pager);
        }
    }

    function animateCounters() {
        var reduced = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
        var nodes = document.querySelectorAll("[data-count-to]");
        if (nodes.length === 0) return;
        for (var i = 0; i < nodes.length; i++) {
            (function (el) {
                var target = parseFloat(el.getAttribute("data-count-to"));
                if (isNaN(target)) return;
                if (reduced || target === 0 || nodes.length > 8) {
                    el.textContent = target.toLocaleString("ar-EG");
                    return;
                }
                var duration = 380;
                var startTime = null;
                function step(ts) {
                    if (!startTime) startTime = ts;
                    var p = Math.min(1, (ts - startTime) / duration);
                    var eased = 1 - Math.pow(1 - p, 3);
                    el.textContent = Math.round(target * eased).toLocaleString("ar-EG");
                    if (p < 1) window.requestAnimationFrame(step);
                    else el.textContent = target.toLocaleString("ar-EG");
                }
                window.requestAnimationFrame(step);
            })(nodes[i]);
        }
    }

    function init() {
        mountAppShell();
        enhanceStandaloneTables();
        animateCounters();
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", init);
    } else {
        init();
    }
})();
