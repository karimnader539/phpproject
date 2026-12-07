<?php
require_once __DIR__ . "/_common.php";
require_once __DIR__ . "/../config/enterprise_layout.php";

$connection = dashboardConnect();
$typeScope = (isset($dashboardPage) && $dashboardPage === "consumables") ? "consumable" : "device";
$typeFilterLabel = $typeScope === "consumable" ? "نوع المستهلك" : "نوع الجهاز";
$typeOptions = dashboardFetchRows(
    $connection,
    "SELECT Type_ID AS id, Type_NM AS label FROM device_type WHERE item_scope = '$typeScope' ORDER BY Type_NM"
);
$departmentOptions = dashboardFetchRows(
    $connection,
    "SELECT Dir1_ID AS id, Dir1_NM AS label FROM dir1_output ORDER BY Dir1_NM"
);
mysqli_close($connection);

$activeKeyMap = array(
    "summary" => "dash_summary",
    "devices" => "dash_devices",
    "movement" => "dash_movement",
    "maintenance" => "dash_maintenance",
    "consumables" => "dash_consumables"
);
$activeKey = isset($activeKeyMap[$dashboardPage]) ? $activeKeyMap[$dashboardPage] : "dash_summary";
$userName = isset($_SESSION["3ohda_username"]) ? (string) $_SESSION["3ohda_username"] : "";
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($dashboardTitle, ENT_QUOTES, "UTF-8"); ?></title>
    <link href="../config/_css/edit_code.css?v=20261201_v5" rel="stylesheet" media="screen">
    <link href="../config/_css/dashboard.css?v=20261201_v5" rel="stylesheet" media="screen">
</head>
<body class="ent-app-shell" data-user-role="admin" data-username="<?php echo htmlspecialchars($userName, ENT_QUOTES, "UTF-8"); ?>" data-page-title="<?php echo htmlspecialchars($dashboardTitle, ENT_QUOTES, "UTF-8"); ?>">
    <?php
    entRenderAppShellStart(array(
        "base" => "../",
        "title" => $dashboardTitle,
        "crumb" => "الإحصائيات والرقابة",
        "active" => $activeKey,
        "role" => "admin",
        "username" => $userName
    ));
    ?>

    <nav class="ent-subnav" aria-label="أقسام الإحصائيات">
        <a href="dashboard.php" class="<?php echo $dashboardPage === "summary" ? "current" : ""; ?>">ملخص النظام</a>
        <a href="devices.php" class="<?php echo $dashboardPage === "devices" ? "current" : ""; ?>">العهدة والأجهزة</a>
        <a href="movement.php" class="<?php echo $dashboardPage === "movement" ? "current" : ""; ?>">المخازن والحركة</a>
        <a href="maintenance.php" class="<?php echo $dashboardPage === "maintenance" ? "current" : ""; ?>">الصيانة</a>
        <a href="consumables.php" class="<?php echo $dashboardPage === "consumables" ? "current" : ""; ?>">المستهلكات</a>
    </nav>

    <main class="dashboard" data-dashboard-page="<?php echo htmlspecialchars($dashboardPage, ENT_QUOTES, "UTF-8"); ?>">
        <h1><?php echo htmlspecialchars($dashboardTitle, ENT_QUOTES, "UTF-8"); ?></h1>
        <p class="dashboard-intro">تعرض الرسوم كل البيانات المتاحة افتراضيًا. تؤثر الفترة على تاريخ الإضافة أو الحركة بحسب الرسم؛ حالات الأجهزة والأرصدة المعروضة هي الحالية.</p>

        <form class="dashboard-filters" id="dashboardFilters">
            <label>
                من تاريخ
                <input type="date" name="date_from">
            </label>
            <label>
                إلى تاريخ
                <input type="date" name="date_to">
            </label>
            <label>
                <?php echo htmlspecialchars($typeFilterLabel, ENT_QUOTES, "UTF-8"); ?>
                <select name="type_id">
                    <option value=""><?php echo $typeScope === "consumable" ? "كل أنواع المستهلكات" : "كل أنواع الأجهزة"; ?></option>
                    <?php foreach ($typeOptions as $option) { ?>
                        <option value="<?php echo (int) $option["id"]; ?>"><?php echo htmlspecialchars($option["label"], ENT_QUOTES, "UTF-8"); ?></option>
                    <?php } ?>
                </select>
            </label>
            <label>
                الإدارة
                <select name="dir1_id">
                    <option value="">كل الإدارات</option>
                    <?php foreach ($departmentOptions as $option) { ?>
                        <option value="<?php echo (int) $option["id"]; ?>"><?php echo htmlspecialchars($option["label"], ENT_QUOTES, "UTF-8"); ?></option>
                    <?php } ?>
                </select>
            </label>
            <div class="dashboard-filter-actions">
                <button type="submit">تطبيق الفلاتر</button>
                <button type="reset" class="dashboard-reset-button">مسح الفلاتر</button>
            </div>
        </form>

        <p class="dashboard-error" id="dashboardError" role="alert" hidden></p>
        <section class="dashboard-cards" id="dashboardCards" aria-label="ملخص الأعداد"></section>
        <section class="dashboard-grid" id="dashboardCharts" aria-label="الرسوم الإحصائية"></section>
    </main>

    <footer id="pageFooter">
        <p align="center">جميع الحقوق محفوظة لإدارة تكنولوجيا المعلومات بقطاع الأمن المركزي 2025 &copy;</p>
    </footer>

    <?php entRenderAppShellEnd(); ?>

    <script src="../config/chart.umd.min.js"></script>
    <script src="dashboard.js?v=20261201_v5"></script>
    <script src="../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>
</html>
