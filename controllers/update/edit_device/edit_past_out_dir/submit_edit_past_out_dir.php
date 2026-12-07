<?php
session_start();
if (!isset($_SESSION['3ohda_userstate']) || $_SESSION['3ohda_userstate'] !== "admin") {
    http_response_code(403);
    die("تعديل بيانات الجهات السابقة متاح للمدير فقط.");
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
        if (isset($_POST["upadte_Past_out_dir"])) {
           
            $Past_out_dir_ID = $_POST["Past_out_dir_ID"];
            ?>
        <form class="form_output2" action="submit_edit_past_out_dir.php" method ="post" DIR="rtl" enctype="multipart/form-data">
                <input type="hidden" name="Past_out_dir_ID" value="<?php echo $Past_out_dir_ID; ?>">

                <fieldset style="width: 50%"><legend>بيانات الجهة السابقة</legend>
                    <table width="100%">
                        <tr><td><b>تاريخ الصرف	</b></td><td> <input type="date" name="Past_Output_Date" value=<?php echo getName("past_out_dir", "Past_Output_Date", "Past_out_dir_ID", $Past_out_dir_ID); ?>> </td> </tr>
                        <tr><td><b>رقم 1مخازن	</b></td><td><input type="text"  name="Past_OUT_NO_1_Store" value="<?php echo getName("past_out_dir", "Past_OUT_NO_1_Store", "Past_out_dir_ID", $Past_out_dir_ID); ?>"></td></tr>
                        <tr><td><b>رقم 2مخازن	</b></td><td><input type="text"  name="Past_OUT_NO_2_Store" value="<?php echo getName("past_out_dir", "Past_OUT_NO_2_Store", "Past_out_dir_ID", $Past_out_dir_ID); ?>"></td></tr>
                        <tr><td><b> مرفق السند </b></td><td><input type="file" name="Past_Output_PDF" > </td> </tr>
                        <tr><td><b>ملاحظات</b></td><td><textarea name="Past_Notes" rows="4" cols="40"><?php echo htmlspecialchars(getName("past_out_dir", "Past_Notes", "Past_out_dir_ID", $Past_out_dir_ID), ENT_QUOTES, 'UTF-8'); ?></textarea></td></tr>
                    </table> 
                </fieldset>
                <input type="hidden" name="Past_Output_PDF" value="<?php echo  getName("past_out_dir", "Past_Output_PDF", "Past_out_dir_ID", $Past_out_dir_ID); ?>">
                <table>
                    <tr>                   
                        <td><input type="submit" name="save_update" value ="حفظ" align="top" onclick="return confirm('تأكيد');"> </td>
                    </tr>	
                </table> 
            </form>
            <?php
        } elseif (isset($_POST["save_update"])) {
            $Past_out_dir_ID = $_POST["Past_out_dir_ID"];
            $oldPastOutRecord = activityLogReadRecord("past_out_dir", $Past_out_dir_ID);

                /* ===> */$Past_OUT_NO_1_Store = filter_var($_POST["Past_OUT_NO_1_Store"], FILTER_SANITIZE_STRING);
                /* ===> */$Past_OUT_NO_2_Store = filter_var($_POST["Past_OUT_NO_2_Store"], FILTER_SANITIZE_STRING);
                /* ===> */$Past_Output_Date = filter_var($_POST["Past_Output_Date"], FILTER_SANITIZE_STRING);
                $Past_Notes = isset($_POST["Past_Notes"]) && is_string($_POST["Past_Notes"])
                    ? mysql_real_escape_string(trim($_POST["Past_Notes"]))
                    : "";

                if (!empty($_FILES['Past_Output_PDF']['name'])) {
                    $filename = generateRandomString();
                    $extenision = strtolower(pathinfo($_FILES['Past_Output_PDF']['name'], PATHINFO_EXTENSION));
                    /* ===> */ $Past_Output_PDF = "config/attachments/output_pdf/" . $filename . "." . $extenision;

                    if (move_uploaded_file($_FILES['Past_Output_PDF']['tmp_name'], "../../../../" . $Past_Output_PDF)) {
                        echo " تم رفع الملف : " . basename($_FILES['Past_Output_PDF']['name']) . "<br>";
                    } else {
                        die("مشكلة فى تحميل الاخطار ");
                    }
                } else {
                    /* ===> */ $Past_Output_PDF = $_POST["Past_Output_PDF"];
                }

                $sql = "update past_out_dir set Past_OUT_NO_1_Store='$Past_OUT_NO_1_Store',Past_OUT_NO_2_Store='$Past_OUT_NO_2_Store',Past_Output_Date='$Past_Output_Date',Past_Output_PDF='$Past_Output_PDF',Past_Notes='$Past_Notes' WHERE Past_out_dir_ID=$Past_out_dir_ID";
                $result = mysql_query($sql);
                if (!$result) {
                    die("Database access failed: " . mysql_error());
                }
                writeActivityLog(
                    "update",
                    "past_out_dir",
                    $Past_out_dir_ID,
                    "تم تعديل سجل الجهات السابقة للجهاز",
                    $oldPastOutRecord,
                    activityLogReadRecord("past_out_dir", $Past_out_dir_ID),
                    (int) getName("past_out_dir", "Device_ID", "Past_out_dir_ID", $Past_out_dir_ID)
                );
                echo 'تم تعديل البيانات بنجاح';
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