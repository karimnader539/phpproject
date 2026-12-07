<?php
session_start();
if (!isset($_SESSION['3ohda_userstate']) || $_SESSION['3ohda_userstate'] !== "admin") {
    http_response_code(403);
    die("تعديل بيانات المرتجع متاح للمدير فقط.");
}
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>تعديل بيانات المرتجع</title>
        <link href="../../../../config/_css/select_consumed.css?v=20261201_v5" rel="stylesheet" media="screen">
    </head>

    <body dir="rtl">
        <?php
        require_once "../../../../config/connect.php";
        require_once "../../../../config/used_functions.php";
        require_once "../../../../config/activity_logger.php";
        require_once "../../../../config/save_success.php";
        ?>

        <header id="mainHeader">
            <img src="../../../../config/_images/لوجو ألوان جديد.png" alt="شعار الأمن المركزي" class="main-logo">
            <p style=" font-size : 25pt; color : #2c56ba "><b>قطاع الأمن المركزى</b></p>
            <p style=" font-size : 15pt; padding-right: 20px">الادارة العامة للأمانة القطاع</p>
            <p style=" font-size : 15pt; padding-right: 20px"> ادارة تكنولوجيا المعلومات</p>
            <nav class="main-nav">
                <ul>
                    <li><a href="../../../../index.php">الصفحة الرئيسية</a></li>
                    <li><a href="../../../select/back_device/back_device.php">استعلام المرتجع</a></li>
                    <li><a href="../../../../views/logout.php" style="position: absolute;left: 25px;">تسجيل الخروج</a></li>
                </ul>
            </nav>
        </header>

        <?php
        if (isset($_POST["update_back_process"])) {
            $Back_Process_ID = isset($_POST["Back_Process_ID"]) ? (int) $_POST["Back_Process_ID"] : 0;
            $res = mysql_query("SELECT Back_Process_ID, NO_8_Store, Back_DT, Back_PDF, Notes, Device_ID FROM back_process WHERE Back_Process_ID = $Back_Process_ID LIMIT 1");
            if (!$res) {
                failSaveOperation("Database access failed: " . mysql_error(), "../../../select/back_device/back_device.php");
            }
            $row = mysql_fetch_assoc($res);
            if (!$row) {
                failSaveOperation("سجل المرتجع المطلوب غير موجود.", "../../../select/back_device/back_device.php");
            }
            ?>
            <form class="form_output2" action="submit_edit_back_process.php" method="post" DIR="rtl" enctype="multipart/form-data">
                <input type="hidden" name="Back_Process_ID" value="<?php echo (int) $row["Back_Process_ID"]; ?>">
                <input type="hidden" name="Back_PDF" value="<?php echo htmlspecialchars((string) $row["Back_PDF"], ENT_QUOTES, "UTF-8"); ?>">

                <fieldset style="width: 50%"><legend>بيانات المرتجع</legend>
                    <table width="100%">
                        <tr><td><b>تاريخ الارتجاع</b></td><td><input type="date" name="Back_DT" value="<?php echo htmlspecialchars((string) $row["Back_DT"], ENT_QUOTES, "UTF-8"); ?>" required></td></tr>
                        <tr><td><b>رقم سند 8 مخازن</b></td><td><input type="text" name="NO_8_Store" value="<?php echo htmlspecialchars((string) $row["NO_8_Store"], ENT_QUOTES, "UTF-8"); ?>" required></td></tr>
                        <tr><td><b>مرفق سند الارتجاع</b></td><td><input type="file" name="Back_PDF" data-optional="true"></td></tr>
                        <tr><td><b>ملاحظات الارتجاع</b></td><td><textarea name="Notes" rows="4" cols="40"><?php echo htmlspecialchars((string) $row["Notes"], ENT_QUOTES, "UTF-8"); ?></textarea></td></tr>
                    </table>
                </fieldset>

                <table>
                    <tr>
                        <td><input type="submit" name="save_update" value="حفظ" align="top" onclick="return confirm('تأكيد');"></td>
                    </tr>
                </table>
            </form>
            <?php
        } elseif (isset($_POST["save_update"]) && isset($_POST["Back_Process_ID"])) {
            $Back_Process_ID = (int) $_POST["Back_Process_ID"];
            if ($Back_Process_ID <= 0) {
                failSaveOperation("رقم سجل المرتجع غير صالح.", "../../../select/back_device/back_device.php");
            }
            $oldRecord = activityLogReadRecord("back_process", $Back_Process_ID);
            if (!$oldRecord) {
                failSaveOperation("سجل المرتجع غير موجود.", "../../../select/back_device/back_device.php");
            }

            $NO_8_Store = isset($_POST["NO_8_Store"]) ? mysql_real_escape_string(trim(filter_var($_POST["NO_8_Store"], FILTER_SANITIZE_STRING))) : "";
            $Back_DT = isset($_POST["Back_DT"]) ? mysql_real_escape_string(trim(filter_var($_POST["Back_DT"], FILTER_SANITIZE_STRING))) : "";
            $Notes = isset($_POST["Notes"]) && is_string($_POST["Notes"]) ? mysql_real_escape_string(trim($_POST["Notes"])) : "";
            $Back_PDF = isset($_POST["Back_PDF"]) && is_string($_POST["Back_PDF"]) ? mysql_real_escape_string(trim($_POST["Back_PDF"])) : "";

            if (!empty($_FILES["Back_PDF"]["name"])) {
                $filename = generateRandomString();
                $ext = strtolower(pathinfo($_FILES["Back_PDF"]["name"], PATHINFO_EXTENSION));
                $newPdf = "config/attachments/output_pdf/" . $filename . ($ext !== "" ? "." . $ext : "");
                if (move_uploaded_file($_FILES["Back_PDF"]["tmp_name"], "../../../../" . $newPdf)) {
                    echo "تم رفع الملف: " . htmlspecialchars(basename($_FILES["Back_PDF"]["name"]), ENT_QUOTES, "UTF-8") . "<br>";
                    $Back_PDF = mysql_real_escape_string($newPdf);
                } else {
                    failSaveOperation("مشكلة فى تحميل الاخطار", "../../../select/back_device/back_device.php");
                }
            }

            $sql = "UPDATE back_process SET NO_8_Store='$NO_8_Store', Back_DT='$Back_DT', Back_PDF='$Back_PDF', Notes='$Notes' WHERE Back_Process_ID=$Back_Process_ID";
            if (!mysql_query($sql)) {
                failSaveOperation("Database access failed: " . mysql_error(), "../../../select/back_device/back_device.php");
            }

            $deviceId = isset($oldRecord["Device_ID"]) ? (int) $oldRecord["Device_ID"] : null;
            writeActivityLog(
                "update",
                "back_process",
                $Back_Process_ID,
                "تم تعديل سجل ارتجاع الجهاز",
                $oldRecord,
                activityLogReadRecord("back_process", $Back_Process_ID),
                $deviceId
            );
            echo "<p>تم تعديل بيانات المرتجع بنجاح</p>";
            showSaveSuccessNotice("../../../select/back_device/back_device.php", 5, "تم تعديل بيانات المرتجع بنجاح", true);
        } else {
            failSaveOperation("لا يمكن الدخول إلى هذه الصفحة مباشرة.", "../../../select/back_device/back_device.php");
        }
        ?>

        <footer id="pageFooter">
            <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>
            <p align="center">جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى 2025 &copy;</p>
        </footer>
        <script src="../../../../config/enterprise_shell.js?v=20261201_v5" defer></script>
    </body>
</html>
