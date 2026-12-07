<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>الفئات والأنواع</title>
    <link href="../../../../config/_css/edit_code.css?v=20261201_v5" rel="stylesheet" media="screen">
</head>

<body dir="rtl">
    <header id="mainHeader">
        <img src="../../../../config/_images/لوجو ألوان جديد.png" alt="شعار الأمن المركزي" class="main-logo">
        <p style=" font-size : 25pt; color : #2c56ba "><b>قطاع الأمن المركزى</b></p>
        <p style=" font-size : 15pt; padding-right: 20px">الادارة العامة للأمانة القطاع</p>
        <p style=" font-size : 15pt; padding-right: 20px">ادارة تكنولوجيا المعلومات</p>
        <?php
        if ($_SERVER['REQUEST_METHOD'] != "POST") {
            echo '</header>';
            echo "<h1 align='center'>لا يمكن الدخول الى هذه الصفحة مباشرة</h1>";
            echo "<p align='center'>you can't access this page directly</p>";
        } else {
            ?>
        <nav class="main-nav">
            <ul>
                <li><a href="../../../../index.php">الصفحة الرئيسية</a></li>
                <li><a href="../edit_input_dir/dir.php"> جهات التوريد</a></li>
                <li><a href="../edit_maintainance_co/maintainance_co.php"> شركات الصيانة</a></li>
                <li><a href="../edit_type/type.php" class="current"> الانواع</a></li>
                <li><a href="../edit_model/model.php"> الماركة والموديل</a></li>
                <li><a href="../edit_output_dir/dir.php"> جهات الصرف</a></li>
                <li><a href="../edit_out2_receiver/out2_receiver.php"> ضباط العهدة </a></li>
                <li><a href="../../../../views/logout.php" style="position: absolute;left: 25px;">تسجيل الخروج</a></li>
            </ul>
        </nav>
    </header>
    <?php
            require_once "../../../../config/connect.php";
            require_once "../../../../config/used_functions.php";

            $scope = isset($_POST["scope"]) && $_POST["scope"] === "consumable" ? "consumable" : "device";
            $scopeLabel = $scope === "consumable" ? "المستهلكات" : "الأجهزة";

            if ($_POST["update"] == "إلغاء تفعيل نوع" || $_POST["update"] == "تفعيل نوع") {
                $action = $_POST["update"] == "تفعيل نوع" ? "تفعيل" : "إلغاء التفعيل";
                $action_label = $action == "تفعيل" ? "تفعيل" : "إلغاء تفعيل";
                echo '<p DIR="rtl" align="center"><FONT FACE="arial" SIZE="6"><B>' . $action_label . ' نوع (' . $scopeLabel . ')</B></FONT></p>';
                echo '<form action="type.php" method="post" DIR="rtl">
                <input type="hidden" name="scope" value="' . $scope . '">
                <input type="hidden" name="item_scope" value="' . $scope . '">
                <table>
                <tr><td><label>اختر النوع المراد ' . $action_label . 'ه</label></td><td><select name="Type_ID" required><option value="">-- اختر نوع من منظومة ' . $scopeLabel . ' --</option>';
                $result = mysql_query("SELECT Type_ID, Type_NM, is_active FROM device_type WHERE item_scope = '$scope' ORDER BY Type_ID");
                if (!$result) {
                    die("Database access failed: " . mysql_error());
                }
                while ($row = mysql_fetch_assoc($result)) {
                    $status = (int) $row["is_active"] === 1 ? "مفعل" : "غير مفعل";
                    echo '<option value="' . (int) $row["Type_ID"] . '">' . (int) $row["Type_ID"] . ' - ' . htmlspecialchars($row["Type_NM"], ENT_QUOTES, "UTF-8") . ' (' . $status . ')</option>';
                }
                echo '</select></td><td><input type="submit" name="edittype" value="' . $action . '" onclick="return confirm(\'تأكيد\');"></td></tr></table></form>';
            } elseif ($_POST["update"] == "تعديل نوع") {
                echo '<p DIR="rtl" align="center"><FONT FACE="arial" SIZE="6"><B> تعديل نوع (' . $scopeLabel . ')</B></FONT></p>';
                echo '<form action="type.php" method="post" DIR="rtl">
                <input type="hidden" name="scope" value="' . $scope . '">
                <input type="hidden" name="item_scope" value="' . $scope . '">
                <table>
                <tr><td><label>اختر النوع المراد تعديله</label></td><td><select name="Type_ID" required><option value="">-- اختر نوع من منظومة ' . $scopeLabel . ' --</option>';
                $result = mysql_query("SELECT Type_ID, Type_NM FROM device_type WHERE item_scope = '$scope' ORDER BY Type_ID");
                if (!$result) {
                    die("Database access failed: " . mysql_error());
                }
                while ($row = mysql_fetch_assoc($result)) {
                    echo '<option value="' . (int) $row["Type_ID"] . '">' . (int) $row["Type_ID"] . ' - ' . htmlspecialchars($row["Type_NM"], ENT_QUOTES, "UTF-8") . '</option>';
                }
                echo '</select></td></tr>
                <tr><td><label> ادخل الاسم الجديد</label></td><td><input type="text" name="Type_NM" required></td></tr>
                <tr><td colspan="2"><input type="submit" name="edittype" value="تعديل" onclick="return confirm(\'تأكيد\');"></td></tr></table></form>';
            } elseif ($_POST["update"] == "حذف نوع") {
                echo '<p DIR="rtl" align="center"><FONT FACE="arial" SIZE="6"><B> حذف نوع (' . $scopeLabel . ')</B></FONT></p>';
                echo '<form action="type.php" method="post" DIR="rtl">
                <input type="hidden" name="scope" value="' . $scope . '">
                <input type="hidden" name="item_scope" value="' . $scope . '">
                <table>
                <tr><td><label>اختر النوع المراد حذفه</label></td><td><select name="Type_ID" required><option value="">-- اختر نوع من منظومة ' . $scopeLabel . ' --</option>';
                $result = mysql_query("SELECT Type_ID, Type_NM FROM device_type WHERE item_scope = '$scope' ORDER BY Type_ID");
                if (!$result) {
                    die("Database access failed: " . mysql_error());
                }
                while ($row = mysql_fetch_assoc($result)) {
                    echo '<option value="' . (int) $row["Type_ID"] . '">' . (int) $row["Type_ID"] . ' - ' . htmlspecialchars($row["Type_NM"], ENT_QUOTES, "UTF-8") . '</option>';
                }
                echo '</select></td><td><input type="submit" name="edittype" value="حذف" onclick="return confirm(\'تأكيد حذف النوع نهائيًا؟\');"></td></tr></table></form>';
            } elseif ($_POST["update"] == "اضافة نوع") {
                echo '<p DIR="rtl" align="center"><FONT FACE="arial" SIZE="6"><B> إضافة نوع جديد </B></FONT></p>';
                echo '<form action="type.php" method="post" DIR="rtl">
                <table>
                <tr><td><label>المنظومة التابع لها النوع</label></td><td>
                    <select name="item_scope" required>
                        <option value="device"' . ($scope === "device" ? " selected" : "") . '>منظومة الأجهزة (نوع جهاز)</option>
                        <option value="consumable"' . ($scope === "consumable" ? " selected" : "") . '>منظومة المستهلكات (نوع مستهلك)</option>
                    </select>
                </td></tr>
                <tr><td><label> ادخل الكود : اختيارى</label></td><td><input type="text" name="Type_ID" size="5"></td></tr>
                <tr><td><label> ادخل اسم النوع </label></td><td><input type="text" name="Type_NM" required></td></tr>
                <tr><td colspan="2"><input type="submit" name="edittype" value="اضافة" onclick="return confirm(\'تأكيد الإضافة\');"></td></tr></table></form>';
            }
        }
        ?>

    <footer id="pageFooter">
        <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>
        <p align="center">جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى 2025 &copy;</p>
    </footer>
    <script src="../../../../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>

</html>
