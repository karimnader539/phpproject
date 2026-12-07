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
                        
                        <li><a href="../input_consumed/insert_in_consumed.php"  class="current">توريد مستهلك</a></li>
                        <li><a href="../output_consumed/insert_out_consumed.php"  >صرف مستهلك</a></li> 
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



                $Dir_NM = filter_var($_POST["Dir_NM"], FILTER_SANITIZE_STRING);
                $Dir_ID = getID("input_dir", "Dir_ID", "Dir_NM", $Dir_NM);
                $Input_Date = filter_var($_POST["Input_Date"], FILTER_SANITIZE_STRING);
                $Practice_NO = filter_var($_POST["Practice_NO"], FILTER_SANITIZE_STRING);
                $Type_ID = filter_var($_POST["Type_ID"], FILTER_SANITIZE_NUMBER_INT);
                if (!isAllowedConsumedDeviceType((string) $Type_ID)) {
                    http_response_code(400);
                    failSaveOperation("الفئة المختارة غير متاحة للمستهلك.", "insert_in_consumed.php");
                }


                if (isset($_POST["Model_ID"])) {
                    $Model_ID = filter_var($_POST["Model_ID"], FILTER_SANITIZE_NUMBER_INT);
                } else {
                    $Model_NM = filter_var($_POST["Model_NM"], FILTER_SANITIZE_STRING);
                    $Model_ID = return_Consumed_Model_ID($Model_NM, $Type_ID);
                }
                if (!isAllowedConsumedModel($Model_ID, $Type_ID, true)) {
                    http_response_code(400);
                    failSaveOperation("الموديل المختار غير متاح أو لا يتبع منظومة المستهلكات.", "insert_in_consumed.php");
                }

                $devices_num = filter_var($_POST["devices_num"], FILTER_SANITIZE_NUMBER_INT);

                $NO_1_Store = filter_var($_POST["NO_1_Store"], FILTER_SANITIZE_STRING);
                $NO_2_Store = filter_var($_POST["NO_2_Store"], FILTER_SANITIZE_STRING);
                





                if (!empty($_POST["Input_Date"]) && $devices_num > 0 && !empty($_POST["NO_1_Store"])) {
                    rejectDuplicateMovement(
                        "SELECT Device_ID FROM consumed_device
                         WHERE Dir_ID=" . (int) $Dir_ID . "
                           AND Type_ID=" . (int) $Type_ID . "
                           AND Model_ID=" . (int) $Model_ID . "
                           AND Input_Date='" . mysql_real_escape_string($Input_Date) . "'
                           AND NO_1_Store=" . (int) $NO_1_Store . "
                           AND NO_2_Store=" . (int) $NO_2_Store . "
                         LIMIT 1",
                        false,
                        "insert_in_consumed.php"
                    );

//-----------------------------------------------FILE UPLOAD------------------
                   
                       if (!empty($_FILES['Input_PDF']['name'])) {

    $uploadDir = __DIR__ . "/../../../config/attachments/input_pdf/";

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0775, true);
    }

    if ($_FILES['Input_PDF']['error'] !== UPLOAD_ERR_OK) {
        failSaveOperation("حدث خطأ أثناء رفع الإخطار.", "insert_in_consumed.php");
    }

    $filename = generateRandomString();
    $extension = strtolower(pathinfo($_FILES['Input_PDF']['name'], PATHINFO_EXTENSION));

    $Input_PDF = "config/attachments/input_pdf/" . $filename . "." . $extension;

    $targetFile = $uploadDir . $filename . "." . $extension;

    if (!move_uploaded_file($_FILES['Input_PDF']['tmp_name'], $targetFile)) {
        failSaveOperation("مشكلة في تحميل الإخطار.", "insert_in_consumed.php");
    }

} elseif (isset($_POST["Input_PDF"]) && !empty($_POST["Input_PDF"])) {

    $Input_PDF = $_POST["Input_PDF"];

} else {
    failSaveOperation("برجاء تحميل الإخطار.", "insert_in_consumed.php");
}

// =========================================================================================          
                    $Quantity = $devices_num;
                    $Unit = filter_var($_POST["unit"], FILTER_SANITIZE_STRING);

                    $sql = "insert into consumed_device values ('','$Dir_ID','$Type_ID','$Model_ID','$Practice_NO','$Input_Date','$NO_1_Store','$NO_2_Store','$Input_PDF',2,0,'$Quantity','$Unit')";
                    $result = mysql_query($sql);
                    if (!$result) {
                        die("Database access failed: " . mysql_error());
                    }
                    $consumedDeviceId = (int) mysql_insert_id();


                    
                    $store_condition = " Model_ID='$Model_ID' AND Type_ID='$Type_ID' AND Unit='$Unit' ";
                    $sql = "select Quantity,Consumed_Device_ID from consumed_store where $store_condition ";
//                    echo $sql;
                    $result = mysql_query($sql);
                    if (!$result) {
                        die("Database access failed: " . mysql_error());
                    }
                    $row_data = mysql_fetch_row($result);
                    $oldStoreRecord = null;
                    $storeRecordId = 0;
                    if (empty($row_data)) {
                        // this model is not found in the store yet
                        $modelBrandId = "NULL";
                        $mbRes = mysql_query("SELECT Brand_ID FROM device_model WHERE Model_ID = " . intval($Model_ID) . " AND item_scope = 'consumable' LIMIT 1");
                        if ($mbRes && ($mbRow = mysql_fetch_assoc($mbRes)) && $mbRow["Brand_ID"] !== null) {
                            $modelBrandId = (int) $mbRow["Brand_ID"];
                        }
                        $safeUnit = mysql_real_escape_string($Unit);
                        $sql = "INSERT INTO consumed_store (Type_ID, Brand_ID, Model_ID, Quantity, Unit, is_active) VALUES ($Type_ID, $modelBrandId, $Model_ID, $Quantity, '$safeUnit', 1)";
                        $result = mysql_query($sql);
                        if (!$result) {
                            die("Database access failed: " . mysql_error());
                        }
                        $storeRecordId = (int) mysql_insert_id();
                           echo 'تم ادراج الصنف فى المخزن';
                    } else {
                        $newStoreQuantity = $row_data[0] + $Quantity;
                        $Consumed_Device_ID = $row_data[1];
                        $storeRecordId = (int) $Consumed_Device_ID;
                        $oldStoreRecord = activityLogReadRecord("consumed_store", $storeRecordId);
                        $sql = "update consumed_store set Quantity = '$newStoreQuantity' WHERE Consumed_Device_ID='$Consumed_Device_ID' ";
                        $result = mysql_query($sql);
                        if (!$result) {
                            die("Database access failed: " . mysql_error());
                        }
                            echo '<br>'.'تم تعديل عدد الصنف فى المخزن  ';
                    }
                    $consumedDeviceRecord = activityLogReadRecord("consumed_device", $consumedDeviceId);
                    writeActivityLog(
                        "create",
                        "consumed_device",
                        $consumedDeviceId,
                        "تم توريد مستهلك إلى المخزن",
                        null,
                        $consumedDeviceRecord
                    );
                    writeActivityLog(
                        $oldStoreRecord === null ? "create" : "update",
                        "consumed_store",
                        $storeRecordId,
                        "تم تحديث رصيد المستهلكات بعد التوريد",
                        $oldStoreRecord,
                        activityLogReadRecord("consumed_store", $storeRecordId)
                    );
                     echo "<br> تم ادراج البيانات بنجاح";
                     showSaveSuccessNotice("insert_in_consumed.php", 5, "تم توريد المستهلك بنجاح", !isset($_POST["add"]));
                    $q = "select * from consumed_device where $store_condition ";
                    display_All_Consumed_Table($q);
                   
                } else {
                    failSaveOperation("خطأ فى ادخال البيانات", "insert_in_consumed.php");
                }



                if (isset($_POST["add"])) {
                    echo'                        
                    <form  action="submit_in_consumed.php" method ="post" DIR="rtl" enctype="multipart/form-data">
                    <fieldset style="width: 50%"> <legend>بيانات التوريد</legend>
                    <table width="100%">                    
                    <tr><td><b>جهة التوريد</td> <td>' . $Dir_NM . '</td></tr>  <input type="hidden" name="Dir_NM" value="' . $Dir_NM . '">';
                    echo' <tr><td><b>تاريخ التوريد </td><td> ' . $Input_Date . '</td></tr> <input type="hidden" name="Input_Date" value="' . $Input_Date . '">';
                    echo'<tr><td><b>رقم الممارسة</td><td>' . $Practice_NO . '</td></tr> <input type="hidden" name="Practice_NO" value="' . $Practice_NO . '">';
                    echo'<tr><td><b>رقم سند 1 مخازن</td><td>' . $NO_1_Store . '</td></tr><input type="hidden" name="NO_1_Store" value="' . $NO_1_Store . '">';
                    echo' <tr><td><b>رقم سند 2 مخازن</td><td>' . $NO_2_Store . '</td></tr><input type="hidden" name="NO_2_Store" value="' . $NO_2_Store . '">';
                    echo'<tr><td><b> مرفق سند الصرف</td><td>' . $Input_PDF . '</td></tr><input type="hidden" name="Input_PDF" value="' . $Input_PDF . '">';
                    echo'<tr><td><b>الفئة</td> <td>';
                    selectConsumedDeviceType();
                    echo'</td></tr>
                                 <tr><td><b>الماركة و الموديل</td><td id="model">';
                    selectConsumedModelView(0);
                    echo'</td></tr></table></fieldset>';
                    echo '<br><br>
                           <table>                                
                                <tr>
                                    <td><input type="submit" name="update" value ="حفظ" align="top" onclick=""> </td>	
                                    <td><input type="submit" name="add" value ="اضافة صنف" align="top" onclick=""> </td>	
                                </tr>
                            </table>';
                    echo ' <div style="position : relative ; top : -350px ; left : -700px; width: 30%" id="device_input_num"> ';
                    echo '              <fieldset > <legend> تحديد عدد الاجهزة</legend>
                                                    <table>
                                                        <tr>
                                                            <td><b>الوحدة</b></td> <td><select name="unit"><option value="بالعدد">بالعدد</option><option value="بالمتر">بالمتر</option></select></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>عدد الوحدات</b></td><td><input type="text" name="devices_num" id="devices_num" ></td>
                                                        </tr>                    
                                                   </table>
                                                </fieldset>
                                                <div id="serial_num"></div>
                     </div> </form> ';
                }
            }
        }
        ?>


        <script type="text/javascript">

            function SelectModel() {

                var Type_ID = document.getElementById("Type_ID").value;
                var devices_num = document.getElementById("devices_num").value;
                var xmlhttp1 = new XMLHttpRequest();
                xmlhttp1.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("model").innerHTML = xmlhttp1.responseText;

                    }
                };

                xmlhttp1.open("GET", "../../../config/step2Select.php?Type_ID=" + Type_ID + "&devices_num=" + devices_num + "&state=Model&consumed=1", true);
                xmlhttp1.send();
            }

            function Select_SerialNo() {}

        </script>

        <footer id="pageFooter">

            <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>         
            <p  align="center" >جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى  2025 &copy;</p> 

        </footer>
    <script src="../../../config/required_form_validation.js?v=20261202_v1" defer></script>
    <script src="../../../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>
</html>
