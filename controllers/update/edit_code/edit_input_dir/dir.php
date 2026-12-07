<?php
if (session_id() === "") {
    session_start();
}
?>
<html>

<head>
    <meta charset="utf-8">
    <title>جهات التوريد</title>
    <link href="../../../../config/_css/edit_code.css?v=20261201_v5" rel="stylesheet" media="screen">
    <style type="text/css">

    </style>

</head>

<body dir="rtl">

    <header id="mainHeader">
        <img src="../../../../config/_images/لوجو ألوان جديد.png" alt="شعار الأمن المركزي" class="main-logo">
        <p style=" font-size : 25pt; color : #2c56ba "><b>قطاع الأمن المركزى</b></p>
        <p style=" font-size : 15pt; padding-right: 20px"> الادارة العامة للأمانة القطاع </p>
        <p style=" font-size : 15pt; padding-right: 20px"> ادارة تكنولوجيا المعلومات</p>
        <nav class="main-nav">
            <ul>
                <li><a href="../../../../index.php">الصفحة الرئيسية</a></li>
                <li><a href="../edit_input_dir/dir.php" class="current"> جهات التوريد</a></li>
                <li><a href="../edit_maintainance_co/maintainance_co.php"> شركات الصيانة</a></li>
                <li><a href="../edit_type/type.php"> الانواع</a></li>
                <li><a href="../edit_model/model.php"> الماركة والموديل</a></li>
                <li><a href="../edit_output_dir/dir.php"> جهات الصرف</a></li>
                <li><a href="../edit_out2_receiver/out2_receiver.php"> ضباط العهدة </a></li>

                <li><a href="" style="position: absolute;left: 25px;">تسجيل الخروج</a></li>
            </ul>
        </nav>
    </header>
    <?php
        require_once "../../../../config/connect.php";
        require_once "../../../../config/used_functions.php";
        require_once "../../../../config/activity_logger.php";

// <<<<<-----DIR_EDIT------->>>>>>>>>
        if (isset($_POST["editinput"])) {
            $val = $_POST["editinput"];

            if ($val == "تفعيل" || $val == "إلغاء التفعيل") {
                $Dir_ID = isset($_POST["Dir_ID"]) && is_scalar($_POST["Dir_ID"])
                    ? filter_var($_POST["Dir_ID"], FILTER_VALIDATE_INT)
                    : false;
                if ($Dir_ID !== false) {
                    $oldDirRecord = activityLogReadRecord("input_dir", $Dir_ID);
                    $is_active = $val == "تفعيل" ? 1 : 0;
                    $sql = "update input_dir set is_active = $is_active where Dir_ID = $Dir_ID";
                    $result = mysql_query($sql);
                    if (!$result)
                        die("Database access failed: " . mysql_error());
                    writeActivityLog("update", "input_dir", $Dir_ID, "تم تغيير حالة تفعيل جهة التوريد", $oldDirRecord, activityLogReadRecord("input_dir", $Dir_ID));
                    echo ($is_active ? "تم تفعيل الجهة " : "تم إلغاء تفعيل الجهة ") . "<br><br>";
                } else {
                    echo 'خطأ فى تغيير حالة الجهة' . "<br><br>";
                }
            } elseif ($val == "تعديل") {
                $Dir_ID = isset($_POST["Dir_ID"]) && is_scalar($_POST["Dir_ID"])
                    ? filter_var($_POST["Dir_ID"], FILTER_VALIDATE_INT)
                    : false;
                $Dir_NM = isset($_POST["Dir_NM"]) && is_string($_POST["Dir_NM"])
                    ? trim($_POST["Dir_NM"])
                    : "";
                if ($Dir_ID !== false && $Dir_NM !== "") {
                    $oldDirRecord = activityLogReadRecord("input_dir", $Dir_ID);
                    $Dir_NM = mysql_real_escape_string($Dir_NM);
                    $sql = "update input_dir set Dir_NM = '$Dir_NM' where Dir_ID = $Dir_ID";
                    $result = mysql_query($sql);
                    if (!$result)
                        die("Database access failed: " . mysql_error());
                    writeActivityLog("update", "input_dir", $Dir_ID, "تم تعديل جهة التوريد", $oldDirRecord, activityLogReadRecord("input_dir", $Dir_ID));
                    echo "تم تعديل الجهة " . "<br><br>";
                } else {
                    echo 'خطأ فى  التعديل' . "<br><br>";
                }
            } elseif ($val == "اضافة") {
                $entered_dir_id = isset($_POST["Dir_ID"]) && is_string($_POST["Dir_ID"])
                    ? trim($_POST["Dir_ID"])
                    : "";
                if ($entered_dir_id !== "") {
                    $Dir_ID = filter_var($entered_dir_id, FILTER_VALIDATE_INT);
                } else {
                    $sql = "select max(Dir_ID) from input_dir";
                    $result = mysql_query($sql);
                    if (!$result)
                        die("Database access failed: " . mysql_error());
                    $row_data = mysql_fetch_row($result);
                    $Dir_ID = $row_data[0] + 1;
                }
                $Dir_NM = isset($_POST["Dir_NM"]) && is_string($_POST["Dir_NM"])
                    ? trim($_POST["Dir_NM"])
                    : "";
                if ($Dir_ID !== false && $Dir_NM !== "") {
                    $Dir_NM = mysql_real_escape_string($Dir_NM);
                    $sql = "insert into input_dir (Dir_ID, Dir_NM, is_active) values ('$Dir_ID', '$Dir_NM', 1)";
                    $result = mysql_query($sql);
                    if (!$result)
                        die("Database access failed: " . mysql_error());
                    writeActivityLog("create", "input_dir", $Dir_ID, "تمت إضافة جهة توريد", null, activityLogReadRecord("input_dir", $Dir_ID));
                    echo "تم اضافة الجهة " . "<br><br>";
                } else {
                    echo 'خطأ فى الاضافة' . "<br><br>";
                }
            }
        }
        $sql = "select Dir_ID, Dir_NM, CASE WHEN is_active = 1 THEN 'مفعل' ELSE 'غير مفعل' END as activation_status from input_dir ORDER BY Dir_ID ASC";

        echo '<p align="center"> <FONT FACE="arial" SIZE="6" ><B> جدول جهات التوريد</B></FONT></p>';

        echo '<P><form action="edit_dir.php" method="post" DIR="rtl">
                <table>
    <tr>
        <td style="text-align: center;">
            <input type="submit" name="update" value="تفعيل / إلغاء تفعيل جهة" style="display: block; margin: auto;">
        </td>
        <td style="text-align: center;">
            <input type="submit" name="update" value="تعديل جهة" style="display: block; margin: auto;">
        </td>
        <td style="text-align: center;">
            <input type="submit" name="update" value="اضافة جهة" style="display: block; margin: auto;">
        </td>
    </tr>
</table>

            </form>';

        echo '<form><table border="3" width="50%"><thead><tr><th>كود</th><th>اسم المورد</th><th>الحالة</th></tr></thead>';
        displayTableBody($sql, "", 0);
        echo '</table></form>';
        ?>




    <footer id="pageFooter">

        <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>
        <p>جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى 2025 &copy;
        </p>

    </footer>

    <script src="../../../../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>

</html>