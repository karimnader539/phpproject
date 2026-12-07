<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Submitted</title>
    <link href="../../../config/_css/select_consumed.css" rel="stylesheet" media="screen">
    <style type="text/css">
    select {
        width: 300px
    }

    fieldset {
        background: #f1f1f1;
        border: 1px solid #ccc;
        padding: 10px;
        width: 300px
    }

    legend {
        background: #f1f1f1;
        border: 1px solid #ccc;
        padding: 10px;
    }
    </style>
</head>

<body dir="rtl">
    <header id="mainHeader">
        <img src="../../../config/_images/لوجو ألوان جديد.png" alt="شعار الأمن المركزي" class="main-logo">

        <p style=" font-size : 25pt; color : #2c56ba "><b>قطاع الأمن المركزى</b></p>
        <p style=" font-size : 15pt; padding-right: 20px">الادارة العامة لأمانة القطاع</p>
        <p style=" font-size : 15pt; padding-right: 20px"> ادارة تكنولوجيا المعلومات</p>
        <?php
            if ($_SERVER['REQUEST_METHOD'] != "POST") {
                echo '</header>';
                echo "<h1 align='center'>لا يمكن الدخول الى هذه الصفحة مباشرة</h1>";
                echo "<p align='center'>you can't access this page directly</p>";
            } else {
                ?>
        <nav class="main-nav">
            <ul>
                <li><a href="../../../index.php">الصفحة الرئيسية</a></li>
                <li><a href="../../../views/logout.php" style="position: absolute;left: 25px;">تسجيل الخروج</a></li>
            </ul>
        </nav>
    </header>

    <?php
            require_once "../../../config/connect.php";
            require_once "../../../config/used_functions.php";


// =============================================================================   
            if (isset($_POST["update"])) {

//                echo '<pre>';
//                print_r($_POST);
//                echo '<pre>';


                 if ($_POST["upadteOut2_device"] == "نقل العهدة كاملة") {
                    $old_out2_receiver_ID = (int) filter_var($_POST["old_out2_receiver_ID"], FILTER_SANITIZE_NUMBER_INT);
                    $condition = "out2_receiver_ID='$old_out2_receiver_ID'";
                    $historyCondition = "output_2.out2_receiver_ID='$old_out2_receiver_ID'";
                 } elseif ($_POST["upadteOut2_device"] == "نقل") {
                    $Device_ID = (int) filter_var($_POST["Device_ID"], FILTER_SANITIZE_NUMBER_INT);
                    $condition = "Device_ID='$Device_ID'";
                    $historyCondition = "output_2.Device_ID='$Device_ID'";
                 } else {
                    die("نوع نقل العهدة غير صحيح");
                }
                    
                 
                 
                 
                    $OUT_2_NO_2_Store = filter_var($_POST["OUT_2_NO_2_Store"], FILTER_SANITIZE_STRING);
                    $OUT_2_DT = filter_var($_POST["OUT_2_DT"], FILTER_SANITIZE_STRING);
                    $out2_receiver_NM = filter_var($_POST["out2_receiver_NM"], FILTER_SANITIZE_STRING);
                    $out2_receiver_ID = getID("out2_receiver", "out2_receiver_ID", "out2_receiver_NM", $out2_receiver_NM);
                    if (!empty($OUT_2_DT) && !empty($out2_receiver_ID)) {
                        $new_Dir1_ID = (int) getName("out2_receiver", "Dir1_ID", "out2_receiver_ID", $out2_receiver_ID);
                        $new_Dir2_ID = (int) getName("out2_receiver", "Dir2_ID", "out2_receiver_ID", $out2_receiver_ID);
//                -------------------FILES UPLOAD------------------
    $update_pdf = "";
    if (!isset($_POST["OUTPUT_2_PDF"])) {
        if (!empty($_FILES['OUT_2_PDF']['name'])) {
            $filename = generateRandomString();
            $extenision = strtolower(pathinfo($_FILES['OUT_2_PDF']['name'], PATHINFO_EXTENSION));
            $OUT_2_PDF = "config/attachments/output2_pdf/" . $filename . "." . $extenision;

            if (move_uploaded_file($_FILES['OUT_2_PDF']['tmp_name'], "../../../" . $OUT_2_PDF)) {
                echo " تم رفع الملف : " . basename($_FILES['OUT_2_PDF']['name']) . "<br>";
                $update_pdf = ", OUT_2_PDF='$OUT_2_PDF'";
            } else {
                die("مشكلة فى تحميل الاخطار ");
            }
        } else {
//            بكبر دماغي لو محطش تحديث للملف
            // die("برجاء تحميل الاخطار<br>");
        }
    }

// =========================================================================================

                        if (!mysql_query("START TRANSACTION")) {
                            die("Database access failed: " . mysql_error());
                        }

                        $historySql = "INSERT INTO past_out_dir
                            (Past_Dir1_ID, Past_Dir2_ID, Past_OUT_NO_1_Store, Past_OUT_NO_2_Store,
                             Past_Output_PDF, Past_Output_Date, Device_ID)
                            SELECT device.Dir1_ID, device.Dir2_ID, 0, output_2.OUT_2_NO_2_Store,
                                   output_2.OUT_2_PDF, output_2.OUT_2_DT, device.Device_ID
                            FROM output_2
                            JOIN device ON device.Device_ID = output_2.Device_ID
                            WHERE $historyCondition";
                        $historyResult = mysql_query($historySql);
                        if (!$historyResult) {
                            $databaseError = mysql_error();
                            mysql_query("ROLLBACK");
                            die("Database access failed while saving the previous location: " . $databaseError);
                        }
                        if (mysql_affected_rows() == 0) {
                            mysql_query("ROLLBACK");
                            die("لا توجد عهدة مسجلة لهذا الجهاز أو المستلم لنقلها");
                        }

                        // حفظ الجهة السابقة قبل تحديث جهة الجهاز.
                        if (isset($Device_ID)) {
                            $updateDeviceSql = "UPDATE device
                                SET Dir1_ID='$new_Dir1_ID', Dir2_ID='$new_Dir2_ID'
                                WHERE Device_ID='$Device_ID'";
                            $updateDeviceResult = mysql_query($updateDeviceSql);
                            if (!$updateDeviceResult) {
                                $databaseError = mysql_error();
                                mysql_query("ROLLBACK");
                                die("Database access failed while updating the device location: " . $databaseError);
                            }
                        } else {
                            $updateDeviceSql = "UPDATE device
                                JOIN output_2 ON output_2.Device_ID = device.Device_ID
                                SET device.Dir1_ID='$new_Dir1_ID', device.Dir2_ID='$new_Dir2_ID'
                                WHERE output_2.out2_receiver_ID='$old_out2_receiver_ID'";
                            $updateDeviceResult = mysql_query($updateDeviceSql);
                            if (!$updateDeviceResult) {
                                $databaseError = mysql_error();
                                mysql_query("ROLLBACK");
                                die("Database access failed while updating device locations: " . $databaseError);
                            }
                        }

                        $sql = "UPDATE output_2
                            SET OUT_2_NO_2_Store='$OUT_2_NO_2_Store',
                                OUT_2_DT='$OUT_2_DT',
                                out2_receiver_ID='$out2_receiver_ID' $update_pdf
                            WHERE $condition";
                        $result = mysql_query($sql);
                        if (!$result) {
                            $databaseError = mysql_error();
                            mysql_query("ROLLBACK");
                            die("Database access failed while updating the secondary issue: " . $databaseError);
                        }
                        if (!mysql_query("COMMIT")) {
                            die("Database access failed while completing the transfer: " . mysql_error());
                        }

                        echo "<br> تم ادراج البيانات بنجاح" . "<br><br><br>";
                    } else {
                        echo "<br> ERROR: خطأ فى ادخال البيانات";
                    }
                }
            }
        
        ?>
    <br>
    <h2 style="position : relative;left : -500px"> عميد / </h2>
    <h2 style="position : relative;left : -600px"> أحمد بهاء الدين </h2>
    <h2 style="position : relative;left : -610px"> مدير ادارة تكنولوجيا المعلومات</h2>
    <br>
    <footer id="pageFooter">
        <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>
        <p align="center">جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى 2025 &copy;</p>
    </footer>
</body>

</html>