<?php
require_once __DIR__ . "/../dashboard/_common.php";
require_once __DIR__ . "/../config/enterprise_layout.php";

$connection = dashboardConnect();
$tableOptions = dashboardFetchRows(
    $connection,
    "SELECT DISTINCT table_name AS label FROM activity_logs_3ohda ORDER BY table_name"
);
$actorOptions = dashboardFetchRows(
    $connection,
    "SELECT DISTINCT username_snapshot AS label
     FROM activity_logs_3ohda
     WHERE username_snapshot IS NOT NULL AND username_snapshot <> ''
     ORDER BY username_snapshot"
);
mysqli_close($connection);

$tableLabels = array(
    "device" => "الأجهزة",
    "output" => "صرف الأجهزة",
    "output_2" => "تسليم الأجهزة",
    "consumed_device" => "توريد المستهلكات",
    "consumed_store" => "مخزون المستهلكات",
    "consumed_output" => "صرف المستهلكات",
    "consumed_output2" => "تسليم المستهلكات",
    "consumed_dir_3ohda" => "عهدة المستهلكات بالجهات",
    "back_process" => "المرتجعات",
    "discount" => "خصم الأجهزة",
    "rubish" => "تخريد الأجهزة",
    "past_out_dir" => "الجهات السابقة للأجهزة",
    "out2_receiver" => "المستلمون",
    "device_type" => "الأنواع",
    "brands" => "الماركات",
    "device_model" => "الموديلات",
    "input_dir" => "جهات التوريد",
    "maintainance_co" => "شركات الصيانة",
    "dir1_output" => "جهات الصرف الرئيسية",
    "dir2_output" => "جهات الصرف الفرعية",
    "user" => "المستخدمون"
);

$actionLabels = array(
    "create" => "إنشاء",
    "update" => "تعديل",
    "delete" => "حذف",
    "login" => "تسجيل دخول",
    "logout" => "تسجيل خروج",
    "approve" => "اعتماد",
    "reject" => "رفض"
);
$userName = isset($_SESSION["3ohda_username"]) ? (string) $_SESSION["3ohda_username"] : "";
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>سجل النشاطات</title>
    <link href="../config/_css/edit_code.css?v=20261201_v5" rel="stylesheet" media="screen">
    <link href="../config/_css/dashboard.css?v=20261201_v5" rel="stylesheet" media="screen">
    <link href="logs.css?v=20261201_v5" rel="stylesheet" media="screen">
</head>
<body class="ent-app-shell" data-user-role="admin" data-username="<?php echo htmlspecialchars($userName, ENT_QUOTES, "UTF-8"); ?>" data-page-title="سجل النشاطات">
    <?php
    entRenderAppShellStart(array(
        "base" => "../",
        "title" => "سجل النشاطات والتدقيق",
        "crumb" => "الإحصائيات والرقابة",
        "active" => "logs",
        "role" => "admin",
        "username" => $userName
    ));
    ?>

    <main class="dashboard activity-logs" data-activity-logs>
        <h1>سجل النشاطات</h1>
        <p class="dashboard-intro">عرض وبحث في العمليات المسجلة. السجل للقراءة فقط ولا يتيح تعديل أو حذف أي سجل.</p>

        <form class="dashboard-filters activity-log-filters" id="activityLogFilters">
            <label>
                من تاريخ
                <input type="date" name="date_from">
            </label>
            <label>
                إلى تاريخ
                <input type="date" name="date_to">
            </label>
            <label>
                نوع العملية
                <select name="action_type">
                    <option value="">كل العمليات</option>
                    <?php foreach ($actionLabels as $value => $label) { ?>
                        <option value="<?php echo htmlspecialchars($value, ENT_QUOTES, "UTF-8"); ?>"><?php echo htmlspecialchars($label, ENT_QUOTES, "UTF-8"); ?></option>
                    <?php } ?>
                </select>
            </label>
            <label>
                نوع البيان
                <select name="table_name">
                    <option value="">كل أنواع البيانات</option>
                    <?php foreach ($tableOptions as $option) { ?>
                        <?php $tableLabel = isset($tableLabels[$option["label"]]) ? $tableLabels[$option["label"]] : "بيانات أخرى"; ?>
                        <option value="<?php echo htmlspecialchars($option["label"], ENT_QUOTES, "UTF-8"); ?>"><?php echo htmlspecialchars($tableLabel, ENT_QUOTES, "UTF-8"); ?></option>
                    <?php } ?>
                </select>
            </label>
            <label>
                المستخدم
                <select name="username">
                    <option value="">كل المستخدمين</option>
                    <?php foreach ($actorOptions as $option) { ?>
                        <option value="<?php echo htmlspecialchars($option["label"], ENT_QUOTES, "UTF-8"); ?>"><?php echo htmlspecialchars($option["label"], ENT_QUOTES, "UTF-8"); ?></option>
                    <?php } ?>
                </select>
            </label>
            <label class="activity-log-search">
                بحث
                <input type="search" name="q" maxlength="150" placeholder="الوصف، الرقم المسلسل، المستخدم أو عنوان IP">
            </label>
            <div class="dashboard-filter-actions activity-log-filter-actions">
                <button type="submit">بحث وتطبيق الفلاتر</button>
                <button type="reset" class="dashboard-reset-button">مسح الفلاتر</button>
            </div>
        </form>

        <p class="dashboard-error" id="activityLogError" role="alert" hidden></p>
        <section class="dashboard-cards" id="activityLogCards" aria-label="ملخص نتائج البحث"></section>
        <section class="dashboard-grid activity-log-charts" id="activityLogCharts" aria-label="رسوم سجل النشاطات"></section>

        <section class="dashboard-panel activity-log-results" aria-labelledby="activityLogResultsTitle">
            <div class="activity-log-results-heading">
                <h2 id="activityLogResultsTitle">تفاصيل النشاطات</h2>
                <span id="activityLogResultCount" aria-live="polite"></span>
            </div>
            <div class="activity-log-table-wrap">
                <table class="activity-log-table">
                    <thead>
                        <tr>
                            <th>التاريخ والوقت</th>
                            <th>المستخدم</th>
                            <th>العملية</th>
                            <th>الرقم المسلسل للجهاز</th>
                            <th>ملخص العملية والتغييرات</th>
                            <th>عنوان IP</th>
                        </tr>
                    </thead>
                    <tbody id="activityLogRows"></tbody>
                </table>
            </div>
            <div class="activity-log-pagination">
                <button type="button" id="activityLogPrevious" class="dashboard-reset-button">السابق</button>
                <span id="activityLogPageStatus" aria-live="polite"></span>
                <button type="button" id="activityLogNext" class="dashboard-reset-button">التالي</button>
            </div>
        </section>
    </main>

    <footer id="pageFooter">
        <p align="center">جميع الحقوق محفوظة لإدارة تكنولوجيا المعلومات بقطاع الأمن المركزي 2025 &copy;</p>
    </footer>

    <?php entRenderAppShellEnd(); ?>

    <script src="../config/chart.umd.min.js"></script>
    <script src="logs.js?v=20261201_v5"></script>
    <script src="../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>
</html>
