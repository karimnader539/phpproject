<?php
if (session_id() === "") {
    session_start();
}
?>
<html>

<head>
    <meta charset="utf-8">
    <title>شركات الصيانة</title>
    <link href="../../../../config/_css/edit_code.css?v=20261201_v5" rel="stylesheet" media="screen">
</head>

<body dir="rtl">

    <header id="mainHeader">
        <img src="../../../../config/_images/لوجو ألوان جديد.png" alt="شعار الأمن المركزي" class="main-logo">
        <p style=" font-size : 25pt; color : #2c56ba "><b>قطاع الأمن المركزى</b></p>
        <p style=" font-size : 15pt; padding-right: 20px">الادارة العامة للأمانة القطاع</p>
        <p style=" font-size : 15pt; padding-right: 20px"> ادارة تكنولوجيا المعلومات</p>

        <nav class="main-nav">
            <ul>
                <li><a href="../../../../index.php">الصفحة الرئيسية</a></li>
                <li><a href="../edit_input_dir/dir.php"> جهات التوريد</a></li>
                <li><a href="../edit_maintainance_co/maintainance_co.php" class="current"> شركات الصيانة</a></li>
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
        if (isset($_POST["editmaintainance"])) {
            $val = $_POST["editmaintainance"];

            if ($val == "تفعيل" || $val == "إلغاء التفعيل") {
                $Maintainance_CO_ID = isset($_POST["Maintainance_CO_ID"]) && is_scalar($_POST["Maintainance_CO_ID"])
                    ? filter_var($_POST["Maintainance_CO_ID"], FILTER_VALIDATE_INT)
                    : false;
                if ($Maintainance_CO_ID !== false) {
                    $oldCompanyRecord = activityLogReadRecord("maintainance_co", $Maintainance_CO_ID);
                    $is_active = $val == "تفعيل" ? 1 : 0;
                    $sql = "update maintainance_co set is_active = $is_active where Maintainance_CO_ID = $Maintainance_CO_ID";
                    $result = mysql_query($sql);
                    if (!$result)
                        die("Database access failed: " . mysql_error());
                    writeActivityLog("update", "maintainance_co", $Maintainance_CO_ID, "تم تغيير حالة تفعيل شركة الصيانة", $oldCompanyRecord, activityLogReadRecord("maintainance_co", $Maintainance_CO_ID));
                    echo ($is_active ? "تم تفعيل الشركة " : "تم إلغاء تفعيل الشركة ") . "<br><br>";
                } else {
                    echo 'خطأ فى تغيير حالة الشركة' . "<br><br>";
                }
            } elseif ($val == "تعديل") {
                $Maintainance_CO_ID = isset($_POST["Maintainance_CO_ID"]) && is_scalar($_POST["Maintainance_CO_ID"])
                    ? filter_var($_POST["Maintainance_CO_ID"], FILTER_VALIDATE_INT)
                    : false;
                $Maintainance_CO_NM = isset($_POST["Maintainance_CO_NM"]) && is_string($_POST["Maintainance_CO_NM"])
                    ? trim($_POST["Maintainance_CO_NM"])
                    : "";
                if ($Maintainance_CO_ID !== false && $Maintainance_CO_NM !== "") {
                    $oldCompanyRecord = activityLogReadRecord("maintainance_co", $Maintainance_CO_ID);
                    $Maintainance_CO_NM = mysql_real_escape_string($Maintainance_CO_NM);
                    $sql = "update maintainance_co set Maintainance_CO_NM = '$Maintainance_CO_NM' where Maintainance_CO_ID = $Maintainance_CO_ID";
                    $result = mysql_query($sql);
                    if (!$result)
                        die("Database access failed: " . mysql_error());
                    writeActivityLog("update", "maintainance_co", $Maintainance_CO_ID, "تم تعديل شركة الصيانة", $oldCompanyRecord, activityLogReadRecord("maintainance_co", $Maintainance_CO_ID));
                    echo "تم تعديل الشركة " . "<br><br>";
                } else {
                    echo 'خطأ فى  التعديل' . "<br><br>";
                }
            } elseif ($val == "اضافة") {

                $sql = "select max(Maintainance_CO_ID) from maintainance_co";
                $result = mysql_query($sql);
                if (!$result)
                    die("Database access failed: " . mysql_error());
                $row_data = mysql_fetch_row($result);
                $Maintainance_CO_ID = $row_data[0] + 1;
                $Maintainance_CO_NM = isset($_POST["Maintainance_CO_NM"]) && is_string($_POST["Maintainance_CO_NM"])
                    ? trim($_POST["Maintainance_CO_NM"])
                    : "";
                if ($Maintainance_CO_NM !== "") {
                    $Maintainance_CO_NM = mysql_real_escape_string($Maintainance_CO_NM);
                    $sql = "insert into maintainance_co (Maintainance_CO_ID, Maintainance_CO_NM, is_active) values ('$Maintainance_CO_ID', '$Maintainance_CO_NM', 1)";
                    $result = mysql_query($sql);
                    if (!$result)
                        die("Database access failed: " . mysql_error());
                    writeActivityLog("create", "maintainance_co", $Maintainance_CO_ID, "تمت إضافة شركة صيانة", null, activityLogReadRecord("maintainance_co", $Maintainance_CO_ID));
                    echo "تم اضافة الجهة " . "<br><br>";
                } else {
                    echo 'خطأ فى الاضافة' . "<br><br>";
                }
            }
        }
        $sql = "select Maintainance_CO_ID, Maintainance_CO_NM, CASE WHEN is_active = 1 THEN 'مفعل' ELSE 'غير مفعل' END as activation_status from maintainance_co ORDER BY Maintainance_CO_ID ASC";

        echo '<p align="center"> <FONT FACE="arial" SIZE="6" ><B> جدول  شركات الصيانة</B></FONT></p>';
        echo '<form><table border="3" width="50%"><thead><tr><th>كود</th><th>اسم الشركة</th><th>الحالة</th></tr></thead>';
        displayTableBody($sql, "", 0);
        echo '</table></form>';
        ?>
    <P>
    <form action="edit_maintainance_co.php" method="post" DIR="rtl">
        <table>
            <tr>
                <td style="text-align: center;">
                    <input type="submit" name="update" value="تفعيل / إلغاء تفعيل شركة" style="display: block; margin: auto;">
                </td>
                <td style="text-align: center;">
                    <input type="submit" name="update" value="تعديل شركة" style="display: block; margin: auto;">
                </td>
                <td style="text-align: center;">
                    <input type="submit" name="update" value="اضافة شركة" style="display: block; margin: auto;">
                </td>
            </tr>
        </table>

    </form>

    <footer id="pageFooter">

        <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>
        <p>جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى 2025 &copy;
        </p>

    </footer>

    <script src="../../../../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>

</html>