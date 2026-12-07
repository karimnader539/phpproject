<?php
if (session_id() === "") {
    session_start();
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
        if (isset($_POST["upadte_discount"])) {
            $Device_ID = $_POST["Device_ID"];
            ?>
            <form class="form_output" action="submit_edit_discount.php" method ="post" DIR="rtl" enctype="multipart/form-data">
                <input type="hidden" name="Device_ID" value="<?php echo $Device_ID; ?>">



                <fieldset style="width: 50%"><legend>بيانات الخصم</legend>
                    <table width="100%">
                        <tr><td><b>تاريخ الخصم </b></td><td> <input type="date" name="Discount_Date" value=<?php echo getName("discount", "Discount_Date", "Device_ID", $Device_ID); ?>> </td> </tr>
                        <tr><td><b>السند (رقم 8 مخازن)</b></td><td><input type="text"  name="NO_9_Store" value="<?php echo getName("discount", "NO_9_Store", "Device_ID", $Device_ID); ?>"></td></tr>
                        <tr><td><b> مرفق السند </b></td><td><input type="file" name="Discount_PDF" > </td> </tr>
                    </table> 
                </fieldset>

                <input type="hidden" name="Discount_PDF" value="<?php echo getName("discount", "Discount_PDF", "Device_ID", $Device_ID); ?>">
                <table>
                    <tr>                   
                        <td><input type="submit" name="update" value ="حفظ" align="top" onclick="return confirm('تأكيد');"> </td>
                    </tr>		
                </table>                          
            </form>

            <?php
        } elseif (isset($_POST["Device_ID"])) {
            $Device_ID = (int) $_POST["Device_ID"];
            $Discount_ID = (int) getName("discount", "Discount_ID", "Device_ID", $Device_ID);
            if ($Device_ID <= 0 || $Discount_ID <= 0) {
                failSaveOperation("سجل الخصم غير موجود لهذا الجهاز.", "../../../select/discount/discount.php");
            }
            $oldDiscountRecord = activityLogReadRecord("discount", $Discount_ID);


                /* ===> */$NO_9_Store = filter_var($_POST["NO_9_Store"], FILTER_SANITIZE_STRING);
                /* ===> */$Discount_Date = filter_var($_POST["Discount_Date"], FILTER_SANITIZE_STRING);

                if (!empty($_FILES['Discount_PDF']['name'])) {
                    $filename = generateRandomString();
                    $extenision = strtolower(pathinfo($_FILES['Discount_PDF']['name'], PATHINFO_EXTENSION));
                    /* ===> */ $Discount_PDF = "config/attachments/discount_pdf/" . $filename . "." . $extenision;

                    if (move_uploaded_file($_FILES['Discount_PDF']['tmp_name'], "../../../../" . $Discount_PDF)) {
                        echo " تم رفع الملف : " . basename($_FILES['Discount_PDF']['name']) . "<br>";
                    } else {
                        die("مشكلة فى تحميل الاخطار ");
                    }
                } else {
                    /* ===> */ $Discount_PDF = $_POST["Discount_PDF"];
                }

                $sql = "update discount set NO_9_Store='$NO_9_Store',Discount_Date='$Discount_Date',Discount_PDF='$Discount_PDF' WHERE Device_ID=$Device_ID";

                $result = mysql_query($sql);
                if (!$result) {
                    die("Database access failed: " . mysql_error());
                }
                writeActivityLog(
                    "update",
                    "discount",
                    $Discount_ID,
                    "تم تعديل سجل خصم الجهاز",
                    $oldDiscountRecord,
                    activityLogReadRecord("discount", $Discount_ID),
                    $Device_ID
                );
                echo 'تم تعديل البيانات بنجاح';
                showSaveSuccessNotice("../../../select/discount/discount.php", 5, "تم تعديل بيانات الخصم بنجاح", true);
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