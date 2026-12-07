<!DOCTYPE html>
<?php
if (session_id() === "") {
    session_start();
}
?>
<html>

<head>
    <meta charset="utf-8">
    <title>جهات الصرف</title>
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
                <li><a href="../edit_maintainance_co/maintainance_co.php"> شركات الصيانة</a></li>
                <li><a href="../edit_type/type.php"> الانواع</a></li>
                <li><a href="../edit_model/model.php"> الماركة والموديل</a></li>
                <li><a href="../edit_output_dir/dir.php" class="current"> جهات الصرف</a></li>
                <li><a href="../edit_out2_receiver/out2_receiver.php"> ضباط العهدة </a></li>

                <li><a href="" style="position: absolute;left: 25px;">تسجيل الخروج</a></li>
            </ul>
        </nav>
    </header>
    <?php
        require_once "../../../../config/connect.php";
        require_once "../../../../config/used_functions.php";
        require_once "../../../../config/activity_logger.php";

// <<<<<-----DIR2_EDIT------->>>>>>>>>
        if (isset($_POST["editdir2"])) {
            $val = $_POST["editdir2"];

            if ($val == "تفعيل" || $val == "إلغاء التفعيل") {
                $Dir2_ID = isset($_POST["Dir2_ID"]) && is_scalar($_POST["Dir2_ID"])
                    ? filter_var($_POST["Dir2_ID"], FILTER_VALIDATE_INT)
                    : false;
                $Dir1_ID = isset($_POST["Dir1_ID"]) && is_scalar($_POST["Dir1_ID"])
                    ? filter_var($_POST["Dir1_ID"], FILTER_VALIDATE_INT)
                    : false;
                if ($Dir2_ID !== false && $Dir1_ID !== false && $Dir1_ID > 0) {
                    $parentResult = mysql_query(
                        "select Dir2_ID from dir2_output where Dir2_ID = $Dir2_ID and Dir1_ID = $Dir1_ID limit 1"
                    );
                    if (!$parentResult) {
                        die("Database access failed: " . mysql_error());
                    }
                    if (mysql_num_rows($parentResult) === 0) {
                        echo 'الجهة الفرعية المحددة لا تتبع الجهة الرئيسية المختارة' . "<br><br>";
                    } else {
                        if (($Dir2_ID == 348 || $Dir2_ID == 349) && $val == "إلغاء التفعيل") {
                            die("لا يمكن إلغاء تفعيل هذا القطاع");
                        }
                        $oldDir2Record = activityLogReadRecord("dir2_output", $Dir2_ID);
                        $is_active = $val == "تفعيل" ? 1 : 0;
                        $sql = "update dir2_output set is_active = $is_active where Dir2_ID = $Dir2_ID and Dir1_ID = $Dir1_ID";
                        $result = mysql_query($sql);
                        if (!$result)
                            die("Database access failed: " . mysql_error());
                        writeActivityLog("update", "dir2_output", $Dir2_ID, "تم تغيير حالة تفعيل الجهة الفرعية للصرف", $oldDir2Record, activityLogReadRecord("dir2_output", $Dir2_ID));
                        echo ($is_active ? "تم تفعيل القطاع " : "تم إلغاء تفعيل القطاع ") . "<br><br>";
                    }
                } else {
                    echo 'خطأ فى تغيير حالة القطاع' . "<br><br>";
                }
            } elseif ($val == "تعديل") {
                $Dir2_ID = isset($_POST["Dir2_ID"]) && is_scalar($_POST["Dir2_ID"])
                    ? filter_var($_POST["Dir2_ID"], FILTER_VALIDATE_INT)
                    : false;
                $selectedDir1_ID = isset($_POST["Dir1_ID"]) && is_scalar($_POST["Dir1_ID"])
                    ? filter_var($_POST["Dir1_ID"], FILTER_VALIDATE_INT)
                    : false;
                $Dir2_NM = isset($_POST["Dir2_NM"]) && is_string($_POST["Dir2_NM"]) ? trim($_POST["Dir2_NM"]) : "";
                $Dir1_NM = isset($_POST["Dir1_NM"]) && is_string($_POST["Dir1_NM"]) ? trim($_POST["Dir1_NM"]) : "";
                if ($Dir2_ID !== false && $selectedDir1_ID !== false && $selectedDir1_ID > 0 && $Dir2_NM !== "" && $Dir1_NM !== "") {
                    $Dir2_NM = mysql_real_escape_string($Dir2_NM);
                    $Dir1_NM = mysql_real_escape_string($Dir1_NM);
                    $Dir1_ID = filter_var(getID("dir1_output", "Dir1_ID", "Dir1_NM", $Dir1_NM), FILTER_VALIDATE_INT);
                    if ($Dir1_ID === false) {
                        echo 'خطأ فى التعديل' . "<br><br>";
                    } else {
                        $parentResult = mysql_query(
                            "select Dir2_ID from dir2_output where Dir2_ID = $Dir2_ID and Dir1_ID = $selectedDir1_ID limit 1"
                        );
                        if (!$parentResult) {
                            die("Database access failed: " . mysql_error());
                        }
                        if (mysql_num_rows($parentResult) === 0) {
                            echo 'الجهة الفرعية المحددة لا تتبع الجهة الرئيسية المختارة' . "<br><br>";
                        } else {
                            $oldDir2Record = activityLogReadRecord("dir2_output", $Dir2_ID);
                            $sql = "update dir2_output set Dir2_NM = '$Dir2_NM', Dir1_ID = $Dir1_ID where Dir2_ID = $Dir2_ID and Dir1_ID = $selectedDir1_ID";
                            $result = mysql_query($sql);
                            if (!$result)
                                die("Database access failed: " . mysql_error());
                            writeActivityLog("update", "dir2_output", $Dir2_ID, "تم تعديل الجهة الفرعية للصرف", $oldDir2Record, activityLogReadRecord("dir2_output", $Dir2_ID));
                            echo "تم تعديل القطاع " . "<br><br>";
                        }
                    }
                } else {
                    echo 'خطأ فى  التعديل' . "<br><br>";
                }
            } elseif ($val == "اضافة") {
                $entered_dir2_id = isset($_POST["Dir2_ID"]) && is_string($_POST["Dir2_ID"]) ? trim($_POST["Dir2_ID"]) : "";
                if ($entered_dir2_id !== "") {
                    $Dir2_ID = filter_var($entered_dir2_id, FILTER_VALIDATE_INT);
                } else {
                    $sql = "select max(Dir2_ID) from dir2_output";
                    $result = mysql_query($sql);
                    if (!$result)
                        die("Database access failed: " . mysql_error());
                    $row_data = mysql_fetch_row($result);
                    if (!$result)
                        die("Database access failed: " . mysql_error());
                    $Dir2_ID = $row_data[0] + 1;
                }
                $Dir2_NM = isset($_POST["Dir2_NM"]) && is_string($_POST["Dir2_NM"]) ? trim($_POST["Dir2_NM"]) : "";
                $Dir1_NM = isset($_POST["Dir1_NM"]) && is_string($_POST["Dir1_NM"]) ? trim($_POST["Dir1_NM"]) : "";
                if ($Dir2_ID !== false && $Dir2_NM !== "" && $Dir1_NM !== "") {
                    $Dir2_NM = mysql_real_escape_string($Dir2_NM);
                    $Dir1_NM = mysql_real_escape_string($Dir1_NM);
                    $Dir1_ID = filter_var(getID("dir1_output", "Dir1_ID", "Dir1_NM", $Dir1_NM), FILTER_VALIDATE_INT);
                    if ($Dir1_ID === false) {
                        echo 'خطأ فى الاضافة' . "<br><br>";
                    } else {
                        $sql = "insert into dir2_output (Dir2_ID, Dir2_NM, Dir1_ID, is_active) values ('$Dir2_ID', '$Dir2_NM', '$Dir1_ID', 1)";
                        $result = mysql_query($sql);
                        if (!$result) {
                            die("Database access failed: " . mysql_error());
                        }
                        writeActivityLog("create", "dir2_output", $Dir2_ID, "تمت إضافة جهة فرعية للصرف", null, activityLogReadRecord("dir2_output", $Dir2_ID));
                        echo "تم اضافة القطاع " . "<br><br>";
                    }
                } else {
                    echo 'خطأ فى الاضافة' . "<br><br>";
                }
            }
        }
// <<<<<-----DIR1_EDIT------->>>>>>>>>
        if (isset($_POST["editdir1"])) {
            $val1 = $_POST["editdir1"];

            if ($val1 == "تفعيل" || $val1 == "إلغاء التفعيل") {
                $Dir1_ID = isset($_POST["Dir1_ID"]) && is_scalar($_POST["Dir1_ID"])
                    ? filter_var($_POST["Dir1_ID"], FILTER_VALIDATE_INT)
                    : false;
                if ($Dir1_ID !== false) {
                    if (($Dir1_ID == 20 || $Dir1_ID == 21) && $val1 == "إلغاء التفعيل") {
                        die("لا يمكن إلغاء تفعيل هذه الجهة");
                    }
                    $oldDir1Record = activityLogReadRecord("dir1_output", $Dir1_ID);
                    $is_active = $val1 == "تفعيل" ? 1 : 0;
                    $sql = "update dir1_output set is_active = $is_active where Dir1_ID = $Dir1_ID";
                    $result = mysql_query($sql);
                    if (!$result)
                        die("Database access failed: " . mysql_error());
                    writeActivityLog("update", "dir1_output", $Dir1_ID, "تم تغيير حالة تفعيل جهة الصرف", $oldDir1Record, activityLogReadRecord("dir1_output", $Dir1_ID));
                    echo ($is_active ? "تم تفعيل الجهة " : "تم إلغاء تفعيل الجهة ") . "<br><br>";
                } else {
                    echo 'خطأ فى تغيير حالة الجهة' . "<br><br>";
                }
            } elseif ($val1 == "تعديل") {
                if (filter_var($_POST["Dir1_ID"], FILTER_VALIDATE_INT) && filter_var($_POST["Dir1_NM"], FILTER_SANITIZE_STRING)) {
                    $Dir1_ID = $_POST["Dir1_ID"];
                    $Dir1_NM = $_POST["Dir1_NM"];

                    $oldDir1Record = activityLogReadRecord("dir1_output", $Dir1_ID);
                    $sql = "update dir1_output set Dir1_NM = '$Dir1_NM' where Dir1_ID = $Dir1_ID ";
                    $result = mysql_query($sql);
                    if (!$result)
                        die("Database access failed: " . mysql_error());
                    writeActivityLog("update", "dir1_output", $Dir1_ID, "تم تعديل جهة الصرف", $oldDir1Record, activityLogReadRecord("dir1_output", $Dir1_ID));

                    echo "تم تعديل القطاع " . "<br><br>";
                } else {
                    echo 'خطأ فى  التعديل' . "<br><br>";
                }
            } elseif ($val1 == "اضافة") {
                if (filter_var($_POST["Dir1_ID"], FILTER_VALIDATE_INT)) {
                    $Dir1_ID = $_POST["Dir1_ID"];
                } else {
                    $sql = "select max(Dir1_ID) from dir1_output";
                    $result = mysql_query($sql);
                    if (!$result)
                        die("Database access failed: " . mysql_error());
                    $row_data = mysql_fetch_row($result);

                    $Dir1_ID = $row_data[0] + 1;
                }
                if (filter_var($_POST["Dir1_NM"], FILTER_SANITIZE_STRING)) {

                    $Dir1_NM = $_POST["Dir1_NM"];

                    $sql = "insert into dir1_output (Dir1_ID, Dir1_NM, is_active) values ('$Dir1_ID', '$Dir1_NM', 1)";
                    $result = mysql_query($sql);
                    if (!$result)
                        die("Database access failed: " . mysql_error());
                    writeActivityLog("create", "dir1_output", $Dir1_ID, "تمت إضافة جهة صرف", null, activityLogReadRecord("dir1_output", $Dir1_ID));

                    echo "تم اضافة القطاع " . "<br><br>";
                } else {
                    echo 'خطأ فى الادخال' . "<br><br>";
                }
            }
        }

        $sql = "select Dir1_ID, Dir1_NM, CASE WHEN is_active = 1 THEN 'مفعل' ELSE 'غير مفعل' END as activation_status from dir1_output ORDER BY Dir1_ID ASC";

        echo '<p align="center"> <FONT FACE="arial" SIZE="6" ><B> جدول الجهات  الرئيسية</B></FONT></p>';
        echo '<P><form action="editdir1.php" method="post" DIR="rtl">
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
        echo '<form><table border="3" width="50%"><thead><tr><th>كود</th><th>اسم الجهة</th><th>الحالة</th></tr></thead>';
        displayTableBody($sql, "", 0);
        echo '</table></form>';










        $sql = "select Dir2_ID, Dir2_NM, Dir1_NM, CASE WHEN dir2_output.is_active = 1 THEN 'مفعل' ELSE 'غير مفعل' END as activation_status from dir2_output LEFT JOIN dir1_output ON dir2_output.Dir1_ID = dir1_output.Dir1_ID ORDER BY Dir2_ID ASC";

        echo '<p align="center"> <FONT FACE="arial" SIZE="6" ><B> جدول الجهات  الفرعية</B></FONT></p>';

        echo '<P><form action="editdir2.php" method="post" DIR="rtl">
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

        echo '<form><table border="3" width="50%"><thead><tr><th>كود</th><th>اسم الجهة الفرعية</th><th>الجهة الرئيسية</th><th>الحالة</th></tr></thead>';
        displayTableBody($sql, "", 0);
        echo '</table></form>';
        ?>




    <footer id="pageFooter">

        <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>
        <p>جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى 2018 &copy;
        </p>

    </footer>

    <script src="../../../../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>

</html>