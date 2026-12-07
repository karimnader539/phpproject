<?php
session_start();
$isAuthenticated = isset($_SESSION['3ohda_userstate']);
$userRole = $isAuthenticated ? (string) $_SESSION['3ohda_userstate'] : "";
$userName = isset($_SESSION['3ohda_username']) ? (string) $_SESSION['3ohda_username'] : "";
$isAdmin = ($userRole === "admin");
session_write_close();

$stats = array(
    "total_devices" => 0,
    "store_devices" => 0,
    "custody_devices" => 0,
    "maintenance_devices" => 0,
    "scrap_devices" => 0,
    "discount_devices" => 0,
    "consumable_items" => 0,
    "consumable_qty" => 0,
    "device_types_cnt" => 0,
    "consumable_types_cnt" => 0
);
$topDeviceTypes = array();
$lowStockConsumables = array();
$notifications = array();

if ($isAuthenticated) {
    require_once __DIR__ . "/../config/database_config.php";
    $mysqli = @mysqli_connect(
        $GLOBALS["db_hostname"],
        $GLOBALS["user"],
        $GLOBALS["password"],
        $GLOBALS["db_dbname"]
    );
    if ($mysqli) {
        mysqli_set_charset($mysqli, "utf8");

        $devRes = @mysqli_query(
            $mysqli,
            "SELECT d.state, COUNT(*) AS cnt
             FROM device d
             INNER JOIN device_type dt ON dt.Type_ID = d.Type_ID AND dt.item_scope = 'device'
             GROUP BY d.state"
        );
        if ($devRes) {
            while ($row = mysqli_fetch_assoc($devRes)) {
                $cnt = (int) $row["cnt"];
                $stats["total_devices"] += $cnt;
                $st = (int) $row["state"];
                if ($st === 0) {
                    $stats["store_devices"] = $cnt;
                } elseif ($st === 1) {
                    $stats["custody_devices"] = $cnt;
                } elseif ($st === 2) {
                    $stats["scrap_devices"] = $cnt;
                } elseif ($st === 3) {
                    $stats["discount_devices"] = $cnt;
                } elseif ($st === 4) {
                    $stats["maintenance_devices"] = $cnt;
                }
            }
            mysqli_free_result($devRes);
        }

        $typeCntRes = @mysqli_query($mysqli, "SELECT item_scope, COUNT(*) AS cnt FROM device_type GROUP BY item_scope");
        if ($typeCntRes) {
            while ($tr = mysqli_fetch_assoc($typeCntRes)) {
                if ($tr["item_scope"] === "device") {
                    $stats["device_types_cnt"] = (int) $tr["cnt"];
                } elseif ($tr["item_scope"] === "consumable") {
                    $stats["consumable_types_cnt"] = (int) $tr["cnt"];
                }
            }
            mysqli_free_result($typeCntRes);
        }

        $topTypesRes = @mysqli_query(
            $mysqli,
            "SELECT dt.Type_NM AS label, COUNT(d.Device_ID) AS cnt
             FROM device d
             INNER JOIN device_type dt ON dt.Type_ID = d.Type_ID AND dt.item_scope = 'device'
             GROUP BY dt.Type_ID, dt.Type_NM
             ORDER BY cnt DESC
             LIMIT 6"
        );
        if ($topTypesRes) {
            while ($tRow = mysqli_fetch_assoc($topTypesRes)) {
                $topDeviceTypes[] = array(
                    "label" => $tRow["label"],
                    "value" => (int) $tRow["cnt"]
                );
            }
            mysqli_free_result($topTypesRes);
        }

        $consRes = @mysqli_query(
            $mysqli,
            "SELECT COUNT(*) AS items_cnt, COALESCE(SUM(cs.Quantity), 0) AS total_qty
             FROM consumed_store cs
             INNER JOIN device_type dt ON dt.Type_ID = cs.Type_ID AND dt.item_scope = 'consumable'"
        );
        if ($consRes && ($cRow = mysqli_fetch_assoc($consRes))) {
            $stats["consumable_items"] = (int) $cRow["items_cnt"];
            $stats["consumable_qty"] = (int) $cRow["total_qty"];
            mysqli_free_result($consRes);
        }

        $lowStockRes = @mysqli_query(
            $mysqli,
            "SELECT dt.Type_NM, dm.Model_NM, cs.Quantity, cs.Unit
             FROM consumed_store cs
             INNER JOIN device_type dt ON dt.Type_ID = cs.Type_ID AND dt.item_scope = 'consumable'
             INNER JOIN device_model dm ON dm.Model_ID = cs.Model_ID AND dm.item_scope = 'consumable'
             WHERE cs.is_active = 1 AND cs.Quantity <= 5
             ORDER BY cs.Quantity ASC, dt.Type_NM ASC
             LIMIT 6"
        );
        if ($lowStockRes) {
            while ($ls = mysqli_fetch_assoc($lowStockRes)) {
                $lowStockConsumables[] = $ls;
            }
            mysqli_free_result($lowStockRes);
        }

        mysqli_close($mysqli);
    }

    if ($stats["maintenance_devices"] > 0) {
        $notifications[] = array(
            "title" => "أجهزة قيد الصيانة حاليًا",
            "detail" => "يوجد " . number_format($stats["maintenance_devices"]) . " جهاز تحت الصيانة للمتابعة.",
            "badge" => "صيانة",
            "tone" => "ent-badge-amber",
            "href" => $isAdmin ? "dashboard/maintenance.php" : "controllers/select/device/device.php"
        );
    }
    if (count($lowStockConsumables) > 0) {
        $notifications[] = array(
            "title" => "تنبيه انخفاض أرصدة المستهلكات",
            "detail" => "يوجد " . count($lowStockConsumables) . "+ أصناف برصيد منخفض (5 وحدات فأقل).",
            "badge" => "مخزون",
            "tone" => "ent-badge-rose",
            "href" => "controllers/insert_consumed/input_consumed/insert_in_consumed.php"
        );
    }
    if ($stats["store_devices"] > 0) {
        $notifications[] = array(
            "title" => "جاهزية مخزن الأجهزة",
            "detail" => "متاح " . number_format($stats["store_devices"]) . " جهاز جاهز للصرف الفوري.",
            "badge" => "المخزن",
            "tone" => "ent-badge-royal",
            "href" => "controllers/insert/output/insert_out.php"
        );
    }
}

$totalSafe = $stats["total_devices"] > 0 ? $stats["total_devices"] : 1;
$pctStore = min(100, (int) round(($stats["store_devices"] / $totalSafe) * 100));
$pctCustody = min(100, (int) round(($stats["custody_devices"] / $totalSafe) * 100));
$pctMaint = min(100, (int) round(($stats["maintenance_devices"] / $totalSafe) * 100));
$pctScrap = min(100, (int) round(($stats["scrap_devices"] / $totalSafe) * 100));

$actionMap = array(
    "create" => array("إنشاء", "ent-badge-emerald"),
    "update" => array("تعديل", "ent-badge-royal"),
    "delete" => array("حذف", "ent-badge-rose"),
    "login" => array("دخول", "ent-badge-slate"),
    "logout" => array("خروج", "ent-badge-slate"),
    "approve" => array("اعتماد", "ent-badge-emerald"),
    "reject" => array("رفض", "ent-badge-amber")
);

$stateChartPayload = array(
    "labels" => array("بالمخزن", "عهدة الجهات", "تحت الصيانة", "التخريد", "مخصوم"),
    "data" => array(
        $stats["store_devices"],
        $stats["custody_devices"],
        $stats["maintenance_devices"],
        $stats["scrap_devices"],
        $stats["discount_devices"]
    )
);
$topTypesLabels = array();
$topTypesValues = array();
foreach ($topDeviceTypes as $tItem) {
    $topTypesLabels[] = $tItem["label"];
    $topTypesValues[] = $tItem["value"];
}
$typesChartPayload = array("labels" => $topTypesLabels, "data" => $topTypesValues);

require_once __DIR__ . "/../config/enterprise_layout.php";
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم الرئيسية — منظومة العهدة</title>
    <link href="../config/_css/edit_code.css?v=20261201_v5" rel="stylesheet" media="screen">
</head>

<body class="<?php echo $isAuthenticated ? "ent-app-shell" : ""; ?>"
      data-user-role="<?php echo htmlspecialchars($userRole, ENT_QUOTES, "UTF-8"); ?>"
      data-username="<?php echo htmlspecialchars($userName, ENT_QUOTES, "UTF-8"); ?>"
      data-page-title="لوحة التحكم الرئيسية">

    <?php if ($isAuthenticated) {
        entRenderAppShellStart(array(
            "base" => "../",
            "title" => "لوحة التحكم الرئيسية",
            "crumb" => "ملخص المنظومة التنفيذي",
            "active" => "home",
            "role" => $userRole,
            "username" => $userName,
            "notifications" => $notifications
        ));
    ?>

    <!-- Executive Welcome Banner -->
    <section class="ent-hero">
        <div class="ent-hero-copy">
            <span class="ent-hero-eyebrow">قطاع الأمن المركزي • الإدارة العامة للأمانة • إدارة تكنولوجيا المعلومات</span>
            <h1>مرحبًا<?php echo $userName !== "" ? "، " . htmlspecialchars($userName, ENT_QUOTES, "UTF-8") : ""; ?> — منظومة عهدة الحاسب الآلي</h1>
        </div>
    </section>

    <!-- 6 Statistical KPI Cards -->
    <section class="ent-kpi-grid" aria-label="إحصائيات المنظومة">
        <article class="ent-kpi-card">
            <div class="ent-kpi-top">
                <span class="ent-kpi-label">إجمالي الأجهزة</span>
                <span class="ent-kpi-icon"><svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/></svg></span>
            </div>
            <div class="ent-kpi-value" data-count-to="<?php echo $stats["total_devices"]; ?>"><?php echo number_format($stats["total_devices"]); ?></div>
            <div class="ent-kpi-bar"><span style="width:100%;"></span></div>
            <span class="ent-kpi-sub"><?php echo $stats["device_types_cnt"]; ?> نوع جهاز مسجل</span>
        </article>

        <article class="ent-kpi-card is-sky">
            <div class="ent-kpi-top">
                <span class="ent-kpi-label">بالمخزن</span>
                <span class="ent-kpi-icon"><svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9 12 4l9 5v11H3V9Z"/><path d="M9 20v-7h6v7"/></svg></span>
            </div>
            <div class="ent-kpi-value" data-count-to="<?php echo $stats["store_devices"]; ?>"><?php echo number_format($stats["store_devices"]); ?></div>
            <div class="ent-kpi-bar"><span style="width:<?php echo $pctStore; ?>%;"></span></div>
            <span class="ent-kpi-sub"><?php echo $pctStore; ?>% من الإجمالي • جاهز للصرف</span>
        </article>

        <article class="ent-kpi-card is-emerald">
            <div class="ent-kpi-top">
                <span class="ent-kpi-label">بعهدة الجهات</span>
                <span class="ent-kpi-icon"><svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/></svg></span>
            </div>
            <div class="ent-kpi-value" data-count-to="<?php echo $stats["custody_devices"]; ?>"><?php echo number_format($stats["custody_devices"]); ?></div>
            <div class="ent-kpi-bar"><span style="width:<?php echo $pctCustody; ?>%;"></span></div>
            <span class="ent-kpi-sub"><?php echo $pctCustody; ?>% قيد التشغيل الفعلي</span>
        </article>

        <article class="ent-kpi-card is-amber">
            <div class="ent-kpi-top">
                <span class="ent-kpi-label">تحت الصيانة</span>
                <span class="ent-kpi-icon"><svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 0 0 5.4-5.4Z"/></svg></span>
            </div>
            <div class="ent-kpi-value" data-count-to="<?php echo $stats["maintenance_devices"]; ?>"><?php echo number_format($stats["maintenance_devices"]); ?></div>
            <div class="ent-kpi-bar"><span style="width:<?php echo max(4, $pctMaint); ?>%;"></span></div>
            <span class="ent-kpi-sub">بشركات ومراكز الصيانة</span>
        </article>

        <article class="ent-kpi-card is-rose">
            <div class="ent-kpi-top">
                <span class="ent-kpi-label">أجهزة التخريد</span>
                <span class="ent-kpi-icon"><svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/></svg></span>
            </div>
            <div class="ent-kpi-value" data-count-to="<?php echo $stats["scrap_devices"]; ?>"><?php echo number_format($stats["scrap_devices"]); ?></div>
            <div class="ent-kpi-bar"><span style="width:<?php echo max(4, $pctScrap); ?>%;"></span></div>
            <span class="ent-kpi-sub"><?php echo $pctScrap; ?>% خارج الخدمة</span>
        </article>

        <article class="ent-kpi-card is-gold">
            <div class="ent-kpi-top">
                <span class="ent-kpi-label">أرصدة المستهلكات</span>
                <span class="ent-kpi-icon"><svg viewBox="0 0 24 24" width="19" height="19" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3 4 7.5v9L12 21l8-4.5v-9L12 3Z"/><path d="M12 12 4 7.5M12 12l8-4.5M12 12v9"/></svg></span>
            </div>
            <div class="ent-kpi-value" data-count-to="<?php echo $stats["consumable_qty"]; ?>"><?php echo number_format($stats["consumable_qty"]); ?></div>
            <div class="ent-kpi-bar"><span style="width:100%;"></span></div>
            <span class="ent-kpi-sub"><?php echo number_format($stats["consumable_items"]); ?> صنف • <?php echo $stats["consumable_types_cnt"]; ?> أنواع</span>
        </article>
    </section>

    <!-- Live Charts Row -->
    <section class="ent-split-grid" aria-label="الرسوم البيانية المباشرة">
        <article class="ent-card">
            <div class="ent-card-head">
                <h3>توزيع الأجهزة حسب الحالة</h3>
                <?php if ($isAdmin) { ?>
                <a class="ent-section-link" href="../dashboard/devices.php">التفاصيل ←</a>
                <?php } ?>
            </div>
            <div class="ent-chart-box">
                <canvas id="homeStateChart"></canvas>
            </div>
        </article>

        <article class="ent-card">
            <div class="ent-card-head">
                <h3>أكثر فئات الأجهزة تسجيلًا</h3>
                <?php if ($isAdmin) { ?>
                <a class="ent-section-link" href="../dashboard/dashboard.php">لوحة الإحصائيات ←</a>
                <?php } ?>
            </div>
            <div class="ent-chart-box">
                <canvas id="homeTypesChart"></canvas>
            </div>
        </article>
    </section>

    <!-- Low Stock Consumables Alerts -->
    <section aria-label="تنبيهات أرصدة المستهلكات">
        <article class="ent-card">
            <div class="ent-card-head">
                <h3>تنبيهات أرصدة المستهلكات المنخفضة</h3>
                <a class="ent-section-link" href="../controllers/insert_consumed/input_consumed/insert_in_consumed.php">توريد مستهلك ←</a>
            </div>
            <?php if (count($lowStockConsumables) === 0) { ?>
            <p style="color:#64748b;margin:10px 0;">جميع أصناف المستهلكات المفعلة بأرصدة آمنة حاليًا.</p>
            <?php } else { ?>
            <div class="ent-alert-grid">
                <?php foreach ($lowStockConsumables as $ls) {
                    $qty = (int) $ls["Quantity"];
                    $badgeClass = $qty === 0 ? "ent-badge-rose" : "ent-badge-amber";
                    $badgeLabel = $qty === 0 ? "نفد الرصيد" : ("متبقي " . $qty . " " . $ls["Unit"]);
                ?>
                <div class="ent-alert-row">
                    <div>
                        <strong><?php echo htmlspecialchars($ls["Model_NM"], ENT_QUOTES, "UTF-8"); ?></strong>
                        <span><?php echo htmlspecialchars($ls["Type_NM"], ENT_QUOTES, "UTF-8"); ?></span>
                    </div>
                    <span class="ent-badge <?php echo $badgeClass; ?>"><?php echo htmlspecialchars($badgeLabel, ENT_QUOTES, "UTF-8"); ?></span>
                </div>
                <?php } ?>
            </div>
            <?php } ?>
        </article>
    </section>

    <footer id="pageFooter">
        <p align="center">جميع الحقوق محفوظة لإدارة تكنولوجيا المعلومات بقطاع الأمن المركزي 2025 &copy;</p>
    </footer>

    <?php entRenderAppShellEnd(); ?>

    <script src="../config/chart.umd.min.js"></script>
    <script>
        (function () {
            if (typeof Chart === "undefined") return;
            var stateData = <?php echo json_encode($stateChartPayload, JSON_UNESCAPED_UNICODE); ?>;
            var typesData = <?php echo json_encode($typesChartPayload, JSON_UNESCAPED_UNICODE); ?>;

            var stateCtx = document.getElementById("homeStateChart");
            if (stateCtx) {
                new Chart(stateCtx, {
                    type: "doughnut",
                    data: {
                        labels: stateData.labels,
                        datasets: [{
                            data: stateData.data,
                            backgroundColor: ["#0284c7", "#059669", "#d97706", "#dc2626", "#64748b"],
                            borderColor: "#ffffff",
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        resizeDelay: 120,
                        animation: { duration: 280 },
                        cutout: "62%",
                        plugins: {
                            legend: { position: "bottom", labels: { boxWidth: 12, padding: 14 } }
                        }
                    }
                });
            }

            var typesCtx = document.getElementById("homeTypesChart");
            if (typesCtx) {
                new Chart(typesCtx, {
                    type: "bar",
                    data: {
                        labels: typesData.labels,
                        datasets: [{
                            label: "عدد الأجهزة",
                            data: typesData.data,
                            backgroundColor: ["#0a1730", "#173c91", "#1d4ed8", "#2563eb", "#4f86f7", "#c69a3f"],
                            borderRadius: 7,
                            maxBarThickness: 28
                        }]
                    },
                    options: {
                        indexAxis: "y",
                        responsive: true,
                        maintainAspectRatio: false,
                        resizeDelay: 120,
                        animation: { duration: 280 },
                        plugins: { legend: { display: false } },
                        scales: {
                            x: { beginAtZero: true, grid: { color: "#edf2f8" }, ticks: { precision: 0 } },
                            y: { grid: { display: false } }
                        }
                    }
                });
            }
        })();
    </script>

    <?php } else { ?>
    <div class="ent-card" style="max-width:520px;margin:80px auto;text-align:center;">
        <h2>رجاء تسجيل الدخول أولًا</h2>
        <p style="color:#64748b;margin-bottom:20px;">انتهت الجلسة أو لم يتم تسجيل الدخول بعد.</p>
        <a class="ent-btn ent-btn-primary" href="../index.php">الانتقال لصفحة تسجيل الدخول</a>
    </div>
    <?php } ?>

    <script src="../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>

</html>
