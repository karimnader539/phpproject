<?php
session_start();
if (!isset($_SESSION['3ohda_userstate']) || $_SESSION['3ohda_userstate'] !== "admin") {
    http_response_code(403);
    die("تعديل بيانات الصرف الثاني متاح للمدير فقط.");
}
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Entry_Form</title>
        <style type="text/css"></style>
        <link href="../../../../config/_css/select_consumed.css?v=20261201_v5" rel="stylesheet" media="screen">
    </head>

    <body dir="rtl">
        <!-- =================================================== -->
        <?php
        require_once "../../../../config/connect.php";
        require_once "../../../../config/used_functions.php";
        require_once "../../../../config/activity_logger.php";
        require_once "../../../../config/save_success.php";
//
//        echo '<pre>';
//        print_r($_POST);
//        echo '<pre>';
        ?>
        <!-- =================================================== -->

        <header id="mainHeader">
                        <img src="../../../../config/_images/لوجو ألوان جديد.png" alt="شعار الأمن المركزي" class="main-logo">

            <p style=" font-size : 25pt; color : #2c56ba "><b>قطاع الأمن المركزى</b></p>
            <p style=" font-size : 15pt; padding-right: 20px">الادارة العامة للأمانة القطاع</p>
            <p style=" font-size : 15pt; padding-right: 20px"> ادارة تكنولوجيا المعلومات</p>
            <nav class="main-nav">
                <ul>                                  
                    <li><a href="../../../../index.php" >الصفحة الرئيسية</a></li>

                    <li><a href="../../../../views/logout.php" style="position: absolute;left: 25px;" >تسجيل الخروج</a></li>
                </ul>
            </nav>
        </header>
        <?php
        if (isset($_POST["upadte_output_2"])) {
            $Serial_NO=$_POST["Serial_NO"];  
            $Device_ID = getID("device", "Device_ID", "Serial_NO", $Serial_NO);
            ?>
        <form class="form_outpu2" action="submit_edit_ouput2.php" method ="post" DIR="rtl" enctype="multipart/form-data">
                <input type="hidden" name="Device_ID" value="<?php echo $Device_ID; ?>">

                <fieldset style="width: 50%"><legend>بيانات الصرف الثاني</legend>
                    <table width="100%">
                        <tr><td><b>تاريخ الاستلام </b></td><td> <input type="date" name="OUT_2_DT" value=<?php echo getName("output_2", "OUT_2_DT", "Device_ID", $Device_ID); ?>> </td> </tr>
                        <tr><td><b>السند (رقم 2 مخازن)</b></td><td><input type="text"  name="OUT_2_NO_2_Store" value="<?php echo getName("output_2", "OUT_2_NO_2_Store", "Device_ID", $Device_ID); ?>"></td></tr>
                        <tr><td><b> مرفق السند </b></td><td><input type="file" name="OUT_2_PDF" > </td> </tr>
                        <tr><td><b>ملاحظات</b></td><td><textarea name="Notes" rows="4" cols="40"><?php echo htmlspecialchars(getName("output_2", "Notes", "Device_ID", $Device_ID), ENT_QUOTES, 'UTF-8'); ?></textarea></td></tr>
                    </table> 
                </fieldset>

                <input type="hidden" name="OUT_2_PDF" value="<?php echo getName("output_2", "OUT_2_PDF", "Device_ID", $Device_ID); ?>">
                <table>
                    <tr>                   
                        <td><input type="submit" name="update" value ="حفظ" align="top" onclick="return confirm('تأكيد');"> </td>
                    </tr>		
                </table>                          
            </form>

            <?php
        } elseif (isset($_POST["Device_ID"])) {
            $Device_ID = (int) $_POST["Device_ID"];
            $outputRecordId = (int) getName("output_2", "output_2_ID", "Device_ID", $Device_ID);
            if ($Device_ID <= 0 || $outputRecordId <= 0) {
                failSaveOperation("سجل الصرف الثاني غير موجود لهذا الجهاز.", "../../../select/output_2/output_2.php");
            }
            $oldOutput2Record = activityLogReadRecord("output_2", $outputRecordId);


            /* ===> */$OUT_2_NO_2_Store = filter_var($_POST["OUT_2_NO_2_Store"], FILTER_SANITIZE_STRING);
            /* ===> */$OUT_2_DT = filter_var($_POST["OUT_2_DT"], FILTER_SANITIZE_STRING);
            $Notes = isset($_POST["Notes"]) && is_string($_POST["Notes"])
                ? mysql_real_escape_string(trim($_POST["Notes"]))
                : "";

            if (!empty($_FILES['OUT_2_PDF']['name'])) {
                $filename = generateRandomString();
                $extenision = strtolower(pathinfo($_FILES['OUT_2_PDF']['name'], PATHINFO_EXTENSION));
                /* ===> */ $OUT_2_PDF = "config/attachments/output2_pdf/" . $filename . "." . $extenision;

                if (move_uploaded_file($_FILES['OUT_2_PDF']['tmp_name'], "../../../../" . $OUT_2_PDF)) {
                    echo " تم رفع الملف : " . basename($_FILES['OUT_2_PDF']['name']) . "<br>";
                } else {
                    die("مشكلة فى تحميل الاخطار ");
                }
            } else {
                /* ===> */ $OUT_2_PDF = $_POST["OUT_2_PDF"];
            }

            $sql = "update output_2 set OUT_2_NO_2_Store='$OUT_2_NO_2_Store',OUT_2_DT='$OUT_2_DT',OUT_2_PDF='$OUT_2_PDF',Notes='$Notes' WHERE Device_ID=$Device_ID";

            $result = mysql_query($sql);
            if (!$result) {
                die("Database access failed: " . mysql_error());
            }
            writeActivityLog(
                "update",
                "output_2",
                $outputRecordId,
                "تم تعديل سجل تسليم الجهاز",
                $oldOutput2Record,
                activityLogReadRecord("output_2", $outputRecordId),
                $Device_ID
            );
            echo 'تم تعديل البيانات بنجاح';
            showSaveSuccessNotice("../../../select/output_2/output_2.php", 5, "تم تعديل بيانات الصرف الثاني بنجاح", true);
        }
        ?>




        <script type="text/javascript">
        </script>
        <footer id="pageFooter">
            <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>         
            <p  align="center" >جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى  2025 &copy;</p> 
        </footer>
    <script src="../../../../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>
</html>