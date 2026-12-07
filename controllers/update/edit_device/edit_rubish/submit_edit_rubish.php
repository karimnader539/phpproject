<?php
if (session_id() === "") {
    session_start();
}
require_once "../../../../config/connect.php";
require_once "../../../../config/used_functions.php";
require_once "../../../../config/activity_logger.php";

$pageMessage = "";

if (isset($_POST["update"])) {
    $Device_ID = isset($_POST["Device_ID"]) && ctype_digit((string) $_POST["Device_ID"])
            ? (int) $_POST["Device_ID"] : 0;
    $NO_8_Store = isset($_POST["NO_8_Store"]) ? trim($_POST["NO_8_Store"]) : "";
    $Rubish_Date = isset($_POST["Rubish_Date"]) ? trim($_POST["Rubish_Date"]) : "";
    $Rubish_Dir2_ID = isset($_POST["Rubish_Dir2_ID"]) ? (int) $_POST["Rubish_Dir2_ID"] : 0;

    if ($Device_ID <= 0 || $NO_8_Store === "" || !ctype_digit($NO_8_Store) ||
            !preg_match('/^\d{4}-\d{2}-\d{2}$/', $Rubish_Date) ||
            !checkdate((int) substr($Rubish_Date, 5, 2), (int) substr($Rubish_Date, 8, 2), (int) substr($Rubish_Date, 0, 4)) ||
            !in_array($Rubish_Dir2_ID, array(462, 482), true)) {
        die("برجاء إدخال تاريخ صحيح ورقم السند واختيار مكان التخريد.");
    }

    $sql = "SELECT Rubish_PDF FROM rubish WHERE Device_ID=$Device_ID LIMIT 1";
    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }
    $rubishRecord = mysql_fetch_assoc($result);
    if (!$rubishRecord) {
        die("سجل التخريد غير موجود لهذا الجهاز.");
    }
    $rubishRecordId = (int) getName("rubish", "Rubish_ID", "Device_ID", $Device_ID);
    $oldRubishRecord = activityLogReadRecord("rubish", $rubishRecordId);
    $oldDeviceRecord = activityLogReadRecord("device", $Device_ID);

    $sql = "SELECT Dir2_ID FROM dir2_output
            WHERE Dir1_ID=24 AND Dir2_ID=$Rubish_Dir2_ID AND is_active=1
              AND Dir1_ID IN (SELECT Dir1_ID FROM dir1_output WHERE is_active=1)
            LIMIT 1";
    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }
    if (mysql_num_rows($result) == 0) {
        die("مكان التخريد المختار غير موجود أو غير مفعل تحت مخازن الإدارة.");
    }

    $Rubish_PDF = $rubishRecord["Rubish_PDF"];
    $uploadedNewFile = false;
    if (isset($_FILES["Rubish_PDF"]) && $_FILES["Rubish_PDF"]["error"] != UPLOAD_ERR_NO_FILE) {
        if ($_FILES["Rubish_PDF"]["error"] != UPLOAD_ERR_OK) {
            die("حدث خطأ أثناء رفع مرفق التخريد.");
        }

        $filename = generateRandomString();
        $extension = strtolower(pathinfo($_FILES["Rubish_PDF"]["name"], PATHINFO_EXTENSION));
        $Rubish_PDF = "config/attachments/rubish_pdf/" . $filename .
                ($extension !== "" ? "." . $extension : "");
        if (!move_uploaded_file($_FILES["Rubish_PDF"]["tmp_name"], "../../../../" . $Rubish_PDF)) {
            die("تعذر حفظ مرفق التخريد.");
        }
        $uploadedNewFile = true;
    }

    $escapedRubishPDF = mysql_real_escape_string($Rubish_PDF);
    $escapedRubishDate = mysql_real_escape_string($Rubish_Date);
    $NO_8_Store = (int) $NO_8_Store;

    if (!mysql_query("START TRANSACTION")) {
        if ($uploadedNewFile) {
            unlink("../../../../" . $Rubish_PDF);
        }
        die("Database access failed: " . mysql_error());
    }

    $sql = "UPDATE rubish
            SET NO_8_Store=$NO_8_Store, Rubish_Date='$escapedRubishDate', Rubish_PDF='$escapedRubishPDF'
            WHERE Device_ID=$Device_ID";
    if (!mysql_query($sql)) {
        $databaseError = mysql_error();
        mysql_query("ROLLBACK");
        if ($uploadedNewFile) {
            unlink("../../../../" . $Rubish_PDF);
        }
        die("Database access failed while updating scrap details: " . $databaseError);
    }

    $sql = "UPDATE device SET state=2, Dir1_ID=24, Dir2_ID=$Rubish_Dir2_ID
            WHERE Device_ID=$Device_ID";
    if (!mysql_query($sql)) {
        $databaseError = mysql_error();
        mysql_query("ROLLBACK");
        if ($uploadedNewFile) {
            unlink("../../../../" . $Rubish_PDF);
        }
        die("Database access failed while updating the scrap location: " . $databaseError);
    }

    if (!mysql_query("COMMIT")) {
        $databaseError = mysql_error();
        mysql_query("ROLLBACK");
        if ($uploadedNewFile) {
            unlink("../../../../" . $Rubish_PDF);
        }
        die("Database access failed while completing the update: " . $databaseError);
    }

    writeActivityLog(
        "update",
        "rubish",
        $rubishRecordId,
        "تم تعديل بيانات سجل التخريد",
        $oldRubishRecord,
        activityLogReadRecord("rubish", $rubishRecordId),
        $Device_ID
    );
    writeActivityLog(
        "update",
        "device",
        $Device_ID,
        "تم تغيير موقع الجهاز في التخريد",
        $oldDeviceRecord,
        activityLogReadRecord("device", $Device_ID),
        $Device_ID
    );

    $pageMessage = "تم تعديل بيانات التخريد ومكان الجهاز بنجاح.";
} elseif (isset($_POST["upadte_rubish"])) {
    $Device_ID = isset($_POST["Device_ID"]) && ctype_digit((string) $_POST["Device_ID"])
            ? (int) $_POST["Device_ID"] : 0;
    if ($Device_ID <= 0) {
        die("رقم الجهاز غير صحيح.");
    }
}
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>تعديل بيانات التخريد</title>
        <link href="../../../../config/_css/select_consumed.css?v=20261201_v5" rel="stylesheet" media="screen">
    </head>
    <body dir="rtl">
        <header id="mainHeader">
            <img src="../../../../config/_images/لوجو ألوان جديد.png" alt="شعار الأمن المركزي" class="main-logo">
            <p style="font-size: 25pt; color: #2c56ba"><b>قطاع الأمن المركزى</b></p>
            <p style="font-size: 15pt; padding-right: 20px">الادارة العامة للأمانة القطاع</p>
            <p style="font-size: 15pt; padding-right: 20px">ادارة تكنولوجيا المعلومات</p>
            <nav class="main-nav">
                <ul>
                    <li><a href="../../../../index.php">الصفحة الرئيسية</a></li>
                    <li><a href="../../../../views/logout.php" style="position: absolute;left: 25px;">تسجيل الخروج</a></li>
                </ul>
            </nav>
        </header>

        <?php if ($pageMessage !== "") { ?>
            <h3 align="center"><?php echo htmlspecialchars($pageMessage, ENT_QUOTES, "UTF-8"); ?></h3>
        <?php } elseif (isset($_POST["upadte_rubish"])) {
            $sql = "SELECT r.Rubish_Date, r.NO_8_Store, d.Dir2_ID
                    FROM rubish r
                    INNER JOIN device d ON d.Device_ID=r.Device_ID
                    WHERE r.Device_ID=$Device_ID LIMIT 1";
            $result = mysql_query($sql);
            if (!$result) {
                die("Database access failed: " . mysql_error());
            }
            $rubishRecord = mysql_fetch_assoc($result);
            if (!$rubishRecord) {
                die("سجل التخريد غير موجود لهذا الجهاز.");
            }
            $selectedDir2ID = (int) $rubishRecord["Dir2_ID"];
            ?>
            <form class="form_output2" action="submit_edit_rubish.php" method="post" DIR="rtl" enctype="multipart/form-data">
                <input type="hidden" name="Device_ID" value="<?php echo $Device_ID; ?>">
                <fieldset style="width: 50%">
                    <legend>بيانات التخريد</legend>
                    <table width="100%">
                        <tr>
                            <td><b>تاريخ التخريد</b></td>
                            <td><input type="date" name="Rubish_Date" required value="<?php echo htmlspecialchars($rubishRecord["Rubish_Date"], ENT_QUOTES, "UTF-8"); ?>"></td>
                        </tr>
                        <tr><td><b>الجهة الرئيسية</b></td><td>مخازن الإدارة</td></tr>
                        <tr>
                            <td><b>مكان التخريد</b></td>
                            <td>
                                <select name="Rubish_Dir2_ID" required>
                                    <option value="">اختر مكان التخريد</option>
                                    <option value="462" <?php echo $selectedDir2ID === 462 ? "selected" : ""; ?>>مخزن تحت التخريد</option>
                                    <option value="482" <?php echo $selectedDir2ID === 482 ? "selected" : ""; ?>>مخزن التخريد</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <td><b>السند (رقم 8 مخازن)</b></td>
                            <td><input type="number" name="NO_8_Store" required value="<?php echo htmlspecialchars($rubishRecord["NO_8_Store"], ENT_QUOTES, "UTF-8"); ?>"></td>
                        </tr>
                        <tr><td><b>مرفق السند</b></td><td><input type="file" name="Rubish_PDF"></td></tr>
                    </table>
                </fieldset>
                <table>
                    <tr><td><input type="submit" name="update" value="حفظ" onclick="return confirm('تأكيد تعديل بيانات التخريد؟');"></td></tr>
                </table>
            </form>
        <?php } else { ?>
            <h3 align="center">لا يمكن الدخول الى هذه الصفحة مباشرة.</h3>
        <?php } ?>

        <footer id="pageFooter">
            <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>
            <p align="center">جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى 2025 &copy;</p>
        </footer>
    <script src="../../../../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>
</html>
