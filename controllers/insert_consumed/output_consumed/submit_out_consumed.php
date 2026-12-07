<?php
if (session_id() === "") {
    session_start();
}
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Submitted</title>
        <link href="../../../config/_css/select_consumed.css?v=20261201_v5" rel="stylesheet" media="screen">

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
                <nav class="main-nav">
                    <ul>
                    <li><a href="../../../index.php" >الصفحة الرئيسية</a></li>

                    <li><a href="../input_consumed/insert_in_consumed.php"  >توريد مستهلك</a></li>
                    <li><a href="../output_consumed/insert_out_consumed.php" class="current" >صرف مستهلك</a></li> 
                    <li><a href="../output_consumed_2/insert_out2_consumed.php">صرف ثاني مستهلك</a></li> 

                    <li><a href="../../../views/logout.php" style="position: absolute;left: 25px;" >تسجيل الخروج</a></li>
                    </ul>
                </nav>
            </header>

            <?php
            require_once "../../../config/connect.php";
            require_once "../../../config/used_functions.php";
            require_once "../../../config/activity_logger.php";
            require_once "../../../config/save_success.php";


// =============================================================================   
            if (isset($_POST["update"]) || isset($_POST["add"])) {


                $sql = "select max(Output_ID) from consumed_output";
                $result = mysql_query($sql);
                if (!$result) {
                    // die("Database access failed: " . mysql_error());
                }
                $row_data = mysql_fetch_row($result);
                $Output_ID = $row_data[0] + 1;

                echo"<br> رقم الاصدار : " . $Output_ID . "<br>";


                $OUT_NO_1_Store = filter_var($_POST["OUT_NO_1_Store"], FILTER_SANITIZE_STRING);
                echo " رقم سند 1 مخازن: " . $OUT_NO_1_Store . "<br>";

                $OUT_NO_2_Store = filter_var($_POST["OUT_NO_2_Store"], FILTER_SANITIZE_STRING);
                echo " رقم سند 2 مخازن: " . $OUT_NO_2_Store . "<br>";

                $Output_Date = filter_var($_POST["Output_Date"], FILTER_SANITIZE_STRING);
                echo " تاريخ الصرف : " . $Output_Date . "<br>";

                if (isset($_POST["Dir1_ID"])) {
                    $Dir1_ID = filter_var($_POST["Dir1_ID"], FILTER_SANITIZE_NUMBER_INT);
                    $Dir1_NM = getName("dir1_output", "Dir1_NM", "Dir1_ID", $Dir1_ID);
                } else {
                    $Dir1_NM = filter_var($_POST["Dir1_NM"], FILTER_SANITIZE_STRING);
                    $Dir1_ID = getID("dir1_output", "Dir1_ID", "Dir1_NM", $Dir1_NM);
                }
                echo " الجهة الرئيسية: " . $Dir1_NM . "<br>";

                $Dir2_NM = filter_var($_POST["Dir2_NM"], FILTER_SANITIZE_STRING);
                $Dir2_ID = return_dir2_ID($Dir2_NM, $Dir1_ID);
                echo "الجهة الفرعية : " . $Dir2_NM . "<br>";


                $Quantity = filter_var($_POST["Quantity"], FILTER_SANITIZE_NUMBER_INT);
                $Type_ID = filter_var($_POST["Type_ID"], FILTER_SANITIZE_NUMBER_INT);
                $Model_ID = filter_var($_POST["Model_ID"], FILTER_SANITIZE_NUMBER_INT);
                if (!isAllowedConsumedDeviceType((string) $Type_ID)) {
                    http_response_code(400);
                    failSaveOperation("الفئة المختارة غير متاحة للمستهلك.", "insert_out_consumed.php");
                }
                if (!isAllowedConsumedModel($Model_ID, $Type_ID, true)) {
                    http_response_code(400);
                    failSaveOperation("الموديل المختار غير متاح أو لا يتبع منظومة المستهلكات.", "insert_out_consumed.php");
                }

                $store_condition = " Model_ID='$Model_ID' AND Type_ID='$Type_ID' AND is_active=1";
                $sql = "select Quantity,Consumed_Device_ID from consumed_store where $store_condition ";
                $result = mysql_query($sql);
                if (!$result) {
                    // die("Database access failed: " . mysql_error());
                }
                $row_data = mysql_fetch_row($result);
                if (empty($row_data)) {
                    failSaveOperation("هذا الصنف غير موجود بالمخزن", "insert_out_consumed.php");
                }
                $store_Quantity = $row_data[0];
                $Consumed_Device_ID = $row_data[1];
                $oldStoreRecord = activityLogReadRecord("consumed_store", $Consumed_Device_ID);
                if ($store_Quantity < $Quantity) {
                    failSaveOperation("الكمية غير متوفرة بالمخزن", "insert_out_consumed.php");
                }
                $new_store_quantity = $store_Quantity - $Quantity;


//                echo '<pre>';
//                print_r($_POST);
//                echo '<pre>';

                if (!empty($_POST["Quantity"]) && !empty($_POST["Output_Date"])) {
                    rejectDuplicateMovement(
                        "SELECT Output_ID FROM consumed_output
                         WHERE OUT_NO_1_Store=" . (int) $OUT_NO_1_Store . "
                           AND OUT_NO_2_Store=" . (int) $OUT_NO_2_Store . "
                           AND Output_Date='" . mysql_real_escape_string($Output_Date) . "'
                           AND Dir1_ID=" . (int) $Dir1_ID . "
                           AND Dir2_ID=" . (int) $Dir2_ID . "
                           AND Type_ID=" . (int) $Type_ID . "
                           AND Model_ID=" . (int) $Model_ID . "
                         LIMIT 1",
                        false,
                        "insert_out_consumed.php"
                    );

// -------------------FILES UPLOAD------------------

if (!isset($_POST["Output_PDF"])) {

    if (!empty($_FILES['Output_PDF']['name'])) {

        $filename = generateRandomString();
        $extension = strtolower(pathinfo($_FILES['Output_PDF']['name'], PATHINFO_EXTENSION));

        $uploadDir = __DIR__ . "/../../../config/attachments/output_pdf/";

        // إنشاء المجلد إذا لم يكن موجوداً
        if (!is_dir($uploadDir)) {
            if (!mkdir($uploadDir, 0777, true)) {
                failSaveOperation("تعذر إنشاء مجلد حفظ الإخطارات", "insert_out_consumed.php");
            }
        }

        $Output_PDF = "config/attachments/output_pdf/" . $filename . "." . $extension;

        $destination = $uploadDir . $filename . "." . $extension;

        $upload_file = move_uploaded_file(
            $_FILES['Output_PDF']['tmp_name'],
            $destination
        );

        if ($upload_file) {
            echo "تم رفع الملف: " . basename($_FILES['Output_PDF']['name']) . "<br>";
        } else {
            failSaveOperation("مشكلة في تحميل الإخطار", "insert_out_consumed.php");
        }

    } else {
        failSaveOperation("برجاء تحميل الإخطار", "insert_out_consumed.php");
    }

} else {
    $Output_PDF = $_POST["Output_PDF"];
}

// =========================================================================================

                    $Remain_Quantity=$Quantity;
                    
                    $sql = "insert into consumed_output values ('$Output_ID','$OUT_NO_1_Store','$OUT_NO_2_Store','$Output_PDF','$Output_Date','$Dir1_ID','$Dir2_ID','$Type_ID','$Model_ID','$Quantity','$Remain_Quantity')";
                    $result = mysql_query($sql);
                    if (!$result) {
                        die("Database access failed: " . mysql_error());
                    }
                    writeActivityLog(
                        "create",
                        "consumed_output",
                        $Output_ID,
                        "تم صرف مستهلك من المخزن إلى الجهة",
                        null,
                        activityLogReadRecord("consumed_output", $Output_ID)
                    );
                    echo "<br> تم ادراج البيانات بنجاح";

                    $sql = "update consumed_store set Quantity='$new_store_quantity' WHERE $store_condition";
                    $result = mysql_query($sql);
                    if (!$result) {
                        die("Database access failed: " . mysql_error());
                    }
                    writeActivityLog(
                        "update",
                        "consumed_store",
                        $Consumed_Device_ID,
                        "تم تخفيض رصيد المستهلكات بعد الصرف",
                        $oldStoreRecord,
                        activityLogReadRecord("consumed_store", $Consumed_Device_ID)
                    );
                    echo "<br> تم تعديل الكمية فى المخزن";
                    
                    
//=============================================================================================================================
                    $dir_3ohda_condition = "Model_ID='$Model_ID' AND Type_ID='$Type_ID' AND Dir1_ID='$Dir1_ID' AND Dir2_ID=$Dir2_ID ";
                    $sql = "select Quantity,consumed_dir_3ohda_ID from consumed_dir_3ohda where $dir_3ohda_condition ";
//                    echo $sql."<br>";
                    $result = mysql_query($sql);
                    if (!$result) {
                        // die("Database access failed: " . mysql_error());
                    }
                    $row_data = @mysql_fetch_row($result);
                    $oldCustodyRecord = null;
                    $custodyRecordId = 0;
                    if (empty($row_data)) {
                        // this model in not found in the store
                        $sql = "insert into consumed_dir_3ohda values ('','$Dir1_ID','$Dir2_ID','$Type_ID','$Model_ID','$Quantity')";
//                        echo $sql;
                        $result = mysql_query($sql);
                        if (!$result) {
                            die("Database access failed: " . mysql_error());
                        }
                        $custodyRecordId = (int) mysql_insert_id();
                        writeActivityLog(
                            "create",
                            "consumed_dir_3ohda",
                            $custodyRecordId,
                            "تمت إضافة كمية مستهلك إلى عهدة الجهة",
                            null,
                            activityLogReadRecord("consumed_dir_3ohda", $custodyRecordId)
                        );
                           echo '<br> تم ادراج الصنف فى عهدة الجهة';
                    } else {
                        $newCustodyQuantity = $row_data[0] + $Quantity;
                        $consumed_dir_3ohda_ID = $row_data[1];
                        $custodyRecordId = (int) $consumed_dir_3ohda_ID;
                        $oldCustodyRecord = activityLogReadRecord("consumed_dir_3ohda", $custodyRecordId);
                        $sql = "update consumed_dir_3ohda set Quantity = '$newCustodyQuantity' WHERE consumed_dir_3ohda_ID='$consumed_dir_3ohda_ID' ";
                        $result = mysql_query($sql);
                        if (!$result) {
                            die("Database access failed: " . mysql_error());
                        }
                        writeActivityLog(
                            "update",
                            "consumed_dir_3ohda",
                            $custodyRecordId,
                            "تمت إضافة كمية مستهلك إلى عهدة الجهة",
                            $oldCustodyRecord,
                            activityLogReadRecord("consumed_dir_3ohda", $custodyRecordId)
                        );
                            echo '<br>'.'تم تعديل عدد الصنف فى عهدة الجهة   ';
                    }
                    showSaveSuccessNotice("insert_out_consumed.php", 5, "تم صرف المستهلك بنجاح", !isset($_POST["add"]));
//==============================================================================================================================
                } else {
                    failSaveOperation("خطأ فى ادخال البيانات", "insert_out_consumed.php");
                }

                if (isset($_POST["add"])) {
                    echo'<form class="form_output2" action="submit_out_consumed.php" method ="post" DIR="rtl" >
                        <fieldset style="width: 50%"><legend>بيانات التوريد</legend>
                        <table width="100%">';

                    echo' <tr><td><b>تاريخ الصرف </td><td>' . $Output_Date . '</td></tr> <input type="hidden" name="Output_Date"  value="' . $Output_Date . '">';
                    echo'<tr><td><b>سند رقم 1 مخازن</td><td>' . $OUT_NO_1_Store . '</td></tr><input type="hidden" name="OUT_NO_1_Store"  value="' . $OUT_NO_1_Store . '">';
                    echo'<tr><td><b>سند رقم 2 مخازن</td><td>' . $OUT_NO_2_Store . '</td></tr><input type="hidden" name="OUT_NO_2_Store"  value="' . $OUT_NO_2_Store . '">';
                    echo'<tr><td><b> مرفق سند الصرف</td><td>' . $Output_PDF . ' </td> </tr><input type="hidden" name="Output_PDF"  value="' . $Output_PDF . '">';

                    echo'<tr><td><b>الجهة الرئيسية</td><td>' . $Dir1_NM . ' </td></tr><input type="hidden" name="Dir1_NM"  value="' . $Dir1_NM . '">';
                    echo'<tr><td><b>الجهة الفرعية</td><td id="dir2">';
                    selectView("dir2_output", "Dir2_NM", $Dir1_ID);
                    echo'</td></tr></table></fieldset> ';
                    
                    echo '          <fieldset id="serial_num_select" style="top : 310px ; left : 50px; width: 30%">
                                        <table>
                                            <tr>
                                                <td><b>الفئة</td><td>'; selectConsumedTypeView(); echo '</td>
                                            </tr>
                                            <tr>
                                                <td><b>الماركة و الموديل</td><td id="model"><select></select></td>
                                            </tr>
                                            <tr>
                                                <td><b>الكمية</td><td><input type="text" name="Quantity" required></td>
                                            </tr>
                                            <tr>
                                                <td><b>الكمية المتوفرة</td><td id="Serial_NO"></td>
                                            </tr>
                                        </table>
                                    </fieldset>
                                    <br><br>   
                                    <table>
                                        <tr>
                                            <td><input type="submit" name="update" value ="حفظ" align="top" onclick="return confirm();"> </td>
                                            <td><input type="submit" name="add" value ="اضافة صنف"  onclick="return confirm();"> </td>                
                                        </tr>
                                    </table>                          
                    </form>';

                }
            }
        }
        ?>

        <script type="text/javascript">

            function SelectModel() {
                var Type_ID = document.getElementById("Type_ID").value;
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("model").innerHTML = xmlhttp.responseText;
                    }
                };
                xmlhttp.open("GET", "../../../config/step2Select.php?Type_ID=" + Type_ID + "&state=Model&consumed=1&store_only=1", true);
                xmlhttp.send();
            }

            function Select_SerialNo() {
//                var Type_ID = document.getElementById("Type_ID").value;
                var Model_ID = document.getElementById("Model_ID").value;
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("Serial_NO").innerHTML = xmlhttp.responseText;
                    }
                };
                xmlhttp.open("GET", "step2Select_consumed.php?Model_ID=" + Model_ID, true);
                xmlhttp.send();
            }

        </script>

        <footer id="pageFooter">
            <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>         
            <p  align="center" >جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى  2025 &copy;</p> 
        </footer>
    <script src="../../../config/required_form_validation.js?v=20261202_v1" defer></script>
    <script src="../../../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>
</html>
