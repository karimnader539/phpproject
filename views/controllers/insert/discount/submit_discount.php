<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Submitted</title>
        <link href="../../../config/_css/select_consumed.css" rel="stylesheet" media="screen">

    </head>
    <body dir="rtl">
        <header id="mainHeader">
         <img src="../../../config/_images/لوجو ألوان جديد.png" alt="شعار الأمن المركزي" class="main-logo">
            <p style=" font-size : 25pt; color : #2c56ba "><b>قطاع الأمن المركزى</b></p>
            <p style=" font-size : 15pt; padding-right: 20px">الادارة العامة للأمانة القطاع</p>
            <p style=" font-size : 15pt; padding-right: 20px"> ادارة تكنولوجيا المعلومات</p>
            <?php
            if ($_SERVER['REQUEST_METHOD'] != "POST") {
                echo '</header>';
                echo "<h1 align='center'>لا يمكن الدخول الى هذه الصفحة مباشرة</h1>";
                echo "<p align='center'>you can't access this page directly</p>";
            } else {
                ?>
                <nav class="main-nav"s>
                    <ul>
                        <li><a href="../../../index.php" >الصفحة الرئيسية</a></li>
                        <li><a href="../input/insert_in.php"  >توريد جهاز</a></li>
                        <li><a href="../output/insert_out.php"  >صرف جهاز</a></li> 
                        <li><a href="../output_2/insert_out2.php">صرف ثاني</a></li> 
                        <li><a href="../rubish/insert_rubish.php"  >تخريد جهاز</a></li> 
                        <li><a href="../discount/insert_discount.php"  class="current" >خصم جهاز</a></li> 
                        <li><a href="../back_device/back_device.php" >ارتجاع جهاز</a></li> 
                       
                        <li><a href="../../../views/logout.php" style="position: absolute;left: 25px;" >تسجيل الخروج</a></li>
                    </ul>
                </nav>
            </header>
            <?php
            require_once "../../../config/connect.php";
            require_once "../../../config/used_functions.php";


// =============================================================================   
            if ($_POST["update"] == "حفظ") {

                $sql = "select max(Discount_ID) from discount";
                $result = mysql_query($sql);
                if (!$result)
                    die("Database access failed: " . mysql_error());
                $row_data = mysql_fetch_row($result);
                /* ===> */ $Discount_ID = $row_data[0] + 1;

                /* ===> */ $Serial_NO = filter_var($_POST["Serial_NO"], FILTER_SANITIZE_STRING);
                $Device_ID = getID("device", "Device_ID", "Serial_NO", $Serial_NO);
                
                if (empty($Device_ID)) {
                    die("رقم المسلسل غير صحيح");
                }

                /* ===> */$NO_9_Store = filter_var($_POST["NO_9_Store"], FILTER_SANITIZE_STRING);

                /* ===> */$Discount_Date = filter_var($_POST["Discount_Date"], FILTER_SANITIZE_STRING);
                
                $Type_ID=$_POST["Type_ID"];
                
                if (isset($_POST["Model_ID"])) {
                    $Model_ID=$_POST["Model_ID"];
                }  else {
                    $Model_NM=$_POST["Model_NM"];
                    $Model_ID=  return_Model_ID($Model_NM, $Type_ID);
                }
//      


                if (!empty($_POST["NO_9_Store"]) && !empty($_POST["Discount_Date"])) {

//                -------------------FILES UPLOAD------------------
                    $filename = generateRandomString();
                    $extenision = strtolower(pathinfo($_FILES['Discount_PDF']['name'], PATHINFO_EXTENSION));
                    /* ===> */ $Discount_PDF = "config/attachments/discount_pdf/" . $filename . "." . $extenision;                     
                                       
                        if (move_uploaded_file($_FILES['Discount_PDF']['tmp_name'], "../../../" . $Discount_PDF)) {
                            echo " تم رفع الملف : " . basename($_FILES['Discount_PDF']['name']) . "<br>";
                        } else {
                            die("مشكلة فى تحميل الاخطار ");
                        }
                   

// =========================================================================================
                    
                    // حفظ موقع الجهاز دلوقتي
                    $sql = "SELECT Dir1_ID, Dir2_ID FROM device WHERE Device_ID = '$Device_ID'";
                    $result = mysql_query($sql);
                    if (!$result) die("Database access failed: " . mysql_error());
                    
                    $row = mysql_fetch_array($result);
                    $Past_Dir1_ID = $row['Dir1_ID'];
                    $Past_Dir2_ID = $row['Dir2_ID'];

                    // حفظ الموقع اللي كان فيه الجهاز قبل كده
                    $sql = "insert into past_out_dir values ('','$Past_Dir1_ID','$Past_Dir2_ID','$NO_9_Store','','$Discount_PDF','$Discount_Date','$Device_ID')";
                    $result = mysql_query($sql);
                    if (!$result) die("Database access failed: " . mysql_error());

                    // تحديث حالة الجهاز للخصم
                    $sql = "update device set state=3 WHERE Device_ID=$Device_ID";
                    $result = mysql_query($sql);
                    if (!$result) die("Database access failed: " . mysql_error());

                    // حفظ في جدول الخصم
                    $sql = "insert into discount values ('$Discount_ID','$Device_ID','$Discount_PDF','$NO_9_Store','$Discount_Date')";
                    $result = mysql_query($sql);
                    if (!$result) die("Database access failed: " . mysql_error());

                    echo "<br> تم ادراج البيانات بنجاح";
                } else {
                    echo "<br> ERROR: خطأ فى ادخال البيانات";
                }
            }
        }
        ?>

        <footer id="pageFooter">
            <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>         
            <p  align="center" >جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى  2025 &copy;</p> 
        </footer>
    </body>
</html>
