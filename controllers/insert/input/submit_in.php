<?php
if (session_id() === "") {
    session_start();
}
if (!isset($_SESSION['3ohda_userstate']) ||
    !in_array($_SESSION['3ohda_userstate'], array("admin", "dataEntry"), true)) {
    http_response_code(403);
    die("توريد الأجهزة متاح للمدير ومدخل البيانات فقط. سجّل الدخول أولاً.");
}
if (empty($_SESSION['3ohda_userid']) || empty($_SESSION['3ohda_username'])) {
    http_response_code(401);
    die("بيانات المستخدم غير مكتملة. سجّل الخروج ثم الدخول مرة أخرى قبل توريد الأجهزة.");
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
                <nav  class="main-nav">
                    <ul>
                        <li><a href="../../../index.php" >الصفحة الرئيسية</a></li>

                        <li><a href="../input/insert_in.php"  class="current">توريد جهاز</a></li>
                        <li><a href="../output/insert_out.php"  >صرف جهاز</a></li> 
                        <li><a href="../output_2/insert_out2.php">صرف ثاني</a></li> 
                        <li><a href="../rubish/insert_rubish.php"  >تخريد جهاز</a></li> 
                        <li><a href="../discount/insert_discount.php"   >خصم جهاز</a></li>
                        <li><a href="../back_device/back_device.php" >ارتجاع جهاز</a></li> 
 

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

                $Dir_NM = isset($_POST["Dir_NM"]) && is_string($_POST["Dir_NM"]) ? trim($_POST["Dir_NM"]) : "";
                $Dir_NM_SQL = mysql_real_escape_string($Dir_NM);
                $Dir_ID = filter_var(getID("input_dir", "Dir_ID", "Dir_NM", $Dir_NM_SQL), FILTER_VALIDATE_INT);
                $Input_Date = isset($_POST["Input_Date"]) && is_string($_POST["Input_Date"]) ? trim($_POST["Input_Date"]) : "";
                $Practice_NO = isset($_POST["Practice_NO"]) && is_string($_POST["Practice_NO"]) ? trim($_POST["Practice_NO"]) : "";
                $Type_ID = isset($_POST["Type_ID"]) && is_scalar($_POST["Type_ID"])
                    ? filter_var($_POST["Type_ID"], FILTER_VALIDATE_INT)
                    : false;
                $Model_ID = isset($_POST["Model_ID"]) && is_scalar($_POST["Model_ID"])
                    ? filter_var($_POST["Model_ID"], FILTER_VALIDATE_INT)
                    : false;
                if ($Model_ID === false && isset($_POST["Model_NM"]) && is_string($_POST["Model_NM"])) {
                    $Model_NM = trim($_POST["Model_NM"]);
                    $Model_ID = filter_var(return_Device_Model_ID($Model_NM, $Type_ID), FILTER_VALIDATE_INT);
                }
                $devices_num = isset($_POST["devices_num"]) && is_scalar($_POST["devices_num"])
                    ? filter_var($_POST["devices_num"], FILTER_VALIDATE_INT)
                    : false;
                $NO_1_Store = isset($_POST["NO_1_Store"]) && is_string($_POST["NO_1_Store"]) && trim($_POST["NO_1_Store"]) !== ""
                    ? filter_var(trim($_POST["NO_1_Store"]), FILTER_VALIDATE_INT)
                    : false;
                $NO_2_Store = isset($_POST["NO_2_Store"]) && is_string($_POST["NO_2_Store"]) && trim($_POST["NO_2_Store"]) !== ""
                    ? filter_var(trim($_POST["NO_2_Store"]), FILTER_VALIDATE_INT)
                    : 0;
                $Maintainance_CO_NM = isset($_POST["Maintainance_CO_NM"]) && is_string($_POST["Maintainance_CO_NM"])
                    ? trim($_POST["Maintainance_CO_NM"])
                    : "";
                $Maintainance_CO_ID = null;
                if ($Maintainance_CO_NM !== "") {
                    $Maintainance_CO_NM_SQL = mysql_real_escape_string($Maintainance_CO_NM);
                    $Maintainance_CO_ID = filter_var(getID("maintainance_co", "Maintainance_CO_ID", "Maintainance_CO_NM", $Maintainance_CO_NM_SQL), FILTER_VALIDATE_INT);
                }
                $Notes = isset($_POST["Notes"]) && is_string($_POST["Notes"])
                    ? mysql_real_escape_string(trim($_POST["Notes"]))
                    : "";
                $Dir2_ID = isset($_POST["Dir2_ID"]) && is_scalar($_POST["Dir2_ID"])
                    ? filter_var($_POST["Dir2_ID"], FILTER_VALIDATE_INT)
                    : false;
                $Dir1_ID = 24;

                $valid_date = false;
                if (preg_match('/^([0-9]{4})-([0-9]{2})-([0-9]{2})$/', $Input_Date, $date_parts)) {
                    $valid_date = checkdate((int) $date_parts[2], (int) $date_parts[3], (int) $date_parts[1]);
                }

                if ($Dir_ID === false || $Type_ID === false || $Model_ID === false ||
                    ($Maintainance_CO_NM !== "" && $Maintainance_CO_ID === false) ||
                    ($Dir2_ID !== 436 && $Dir2_ID !== 437) ||
                    $devices_num === false || $devices_num < 1 || !$valid_date || $NO_1_Store === false || $NO_2_Store === false) {
                    failSaveOperation("برجاء إدخال بيانات التوريد المطلوبة بشكل صحيح", "insert_in.php");
                }

                $active_checks = array(
                    "SELECT Dir_ID FROM input_dir WHERE Dir_ID = $Dir_ID AND is_active = 1",
                    "SELECT Type_ID FROM device_type WHERE Type_ID = $Type_ID AND item_scope = 'device' AND is_active = 1",
                    "SELECT Model_ID FROM device_model WHERE Model_ID = $Model_ID AND Type_ID = $Type_ID AND item_scope = 'device' AND is_active = 1",
                    "SELECT Dir1_ID FROM dir1_output WHERE Dir1_ID = $Dir1_ID AND is_active = 1",
                    "SELECT Dir2_ID FROM dir2_output WHERE Dir2_ID = $Dir2_ID AND Dir1_ID = $Dir1_ID AND is_active = 1"
                );
                if ($Maintainance_CO_ID !== null) {
                    $active_checks[] = "SELECT Maintainance_CO_ID FROM maintainance_co WHERE Maintainance_CO_ID = $Maintainance_CO_ID AND is_active = 1";
                } else {
                    ensureDeviceMaintenanceNullable();
                }
                $Maintainance_CO_SQL = ($Maintainance_CO_ID !== null) ? (string) (int) $Maintainance_CO_ID : "NULL";
                foreach ($active_checks as $active_sql) {
                    $active_result = mysql_query($active_sql);
                    if (!$active_result)
                        die("Database access failed: " . mysql_error());
                    if (mysql_num_rows($active_result) == 0)
                        failSaveOperation("أحد الاختيارات غير موجود أو غير مفعل", "insert_in.php");
                }

                for ($i = 1; $i <= $devices_num; $i++) {
                    if (!isset($_POST["Serial_NO" . $i]) || !is_string($_POST["Serial_NO" . $i]) || trim($_POST["Serial_NO" . $i]) === "") {
                        failSaveOperation("برجاء إدخال الرقم المسلسل لكل جهاز", "insert_in.php");
                    }
                }

//-----------------------------------------------FILE UPLOAD------------------
                    if (!isset($_POST["Input_PDF"])) {
                        if (isset($_FILES['Input_PDF']) && !empty($_FILES['Input_PDF']['name']) && $_FILES['Input_PDF']['error'] === UPLOAD_ERR_OK) {
                            $filename = generateRandomString();
                            $extenision = strtolower(pathinfo($_FILES['Input_PDF']['name'], PATHINFO_EXTENSION));
                            $Input_PDF = "config/attachments/input_pdf/" . $filename . "." . $extenision;



                            if (move_uploaded_file($_FILES['Input_PDF']['tmp_name'], "../../../" . $Input_PDF)) {
                                echo " تم رفع الملف : " . basename($_FILES['Input_PDF']['name']) . "<br>";
                            } else {
                                failSaveOperation("مشكلة فى تحميل الاخطار", "insert_in.php");
                            }
                        } else {
                            failSaveOperation("برجاء تحميل الاخطار", "insert_in.php");
                        }
                    } else {
                        $Input_PDF = isset($_POST["Input_PDF"]) && is_string($_POST["Input_PDF"])
                            ? trim($_POST["Input_PDF"])
                            : "";
                        if ($Input_PDF === "" || strpos($Input_PDF, "config/attachments/input_pdf/") !== 0 || strpos($Input_PDF, "..") !== false) {
                            failSaveOperation("مسار مرفق التوريد غير صالح", "insert_in.php");
                        }
                    }

                    $Practice_NO_SQL = mysql_real_escape_string($Practice_NO);
                    $Input_PDF_SQL = mysql_real_escape_string($Input_PDF);

// =========================================================================================
            
                        $createdDeviceIds = array();
                        rejectDuplicateMovement(
                            "SELECT Device_ID FROM device
                             WHERE Dir_ID=$Dir_ID AND Type_ID=$Type_ID AND Model_ID=$Model_ID
                               AND Input_Date='" . mysql_real_escape_string($Input_Date) . "'
                               AND NO_1_Store=$NO_1_Store AND NO_2_Store=$NO_2_Store
                             LIMIT 1",
                            false,
                            "insert_in.php"
                        );
                        $result = mysql_query("START TRANSACTION");
                        if (!$result)
                            failSaveOperation("Database access failed: " . mysql_error(), "insert_in.php");
                        echo "عدد الاجهزة:" . $devices_num . "<br><br>";
                        for ($i = 1; $i <= $devices_num; $i++) {
                            $Serial_NO = mysql_real_escape_string(trim($_POST["Serial_NO" . $i]));

                            if (isset($_POST["Screen_NO" . $i]) && is_string($_POST["Screen_NO" . $i])) {
                                $Screen_NO = mysql_real_escape_string(trim($_POST["Screen_NO" . $i]));
                            } else {
                                $Screen_NO = "0";
                            }

                            if ($Serial_NO !== "") {
                                $sql = "INSERT INTO device (Dir_ID, Type_ID, Model_ID, Serial_NO, Practice_NO, Input_Date, NO_1_Store, NO_2_Store, Input_PDF, Screen_NO, Maintainance_CO_ID, state, Dir1_ID, Dir2_ID, Notes) VALUES ($Dir_ID, $Type_ID, $Model_ID, '$Serial_NO', '$Practice_NO_SQL', '$Input_Date', $NO_1_Store, $NO_2_Store, '$Input_PDF_SQL', '$Screen_NO', $Maintainance_CO_SQL, 0, $Dir1_ID, $Dir2_ID, '$Notes')";
//                         state=0 as the device is in input state and not output yet
//                         Dir1_ID=24 is the administration warehouse; Dir2_ID distinguishes new/used stock.

                                $result = mysql_query($sql);
                                if (!$result) {
                                    $database_error = mysql_error();
                                    mysql_query("ROLLBACK");
                                    die("Database access failed: " . $database_error);
                                }
                                $createdDeviceIds[] = (int) mysql_insert_id();

                                echo " رقم الجهاز " . $i . " : " . $Serial_NO;

                                $q = "SELECT Device_ID, Dir_ID, Type_ID, Model_ID, Serial_NO, Practice_NO,
                                             Input_Date, NO_1_Store, NO_2_Store, Input_PDF, Screen_NO,
                                             Maintainance_CO_ID, state, Dir1_ID, Dir2_ID, Notes
                                      FROM device WHERE Serial_NO = '$Serial_NO'";
                                displayAllDeviceTable($q);
                            }
                        }
                        $result = mysql_query("COMMIT");
                        if (!$result) {
                            mysql_query("ROLLBACK");
                            die("Database access failed: " . mysql_error());
                        }
                        foreach ($createdDeviceIds as $createdDeviceId) {
                            $createdDevice = activityLogReadRecord("device", $createdDeviceId);
                            writeActivityLog(
                                "create",
                                "device",
                                $createdDeviceId,
                                "تم توريد الجهاز إلى المخزن",
                                null,
                                $createdDevice,
                                $createdDeviceId
                            );
                        }
                   
                    echo "<br> تم ادراج البيانات بنجاح";
                    showSaveSuccessNotice("insert_in.php", 5, "تم حفظ التوريد بنجاح", !isset($_POST["add"]));


         
                    if (isset($_POST["add"])) {
                        echo'                        
                    <form class="form_output2"  action="submit_in.php" method ="post" DIR="rtl" enctype="multipart/form-data">
                    <fieldset style="width: 50%"> <legend>بيانات التوريد</legend>
                    <table>
                    
                    <tr><td><b>جهة التوريد</td> <td>' . $Dir_NM . '</td></tr>  <input type="hidden" name="Dir_NM" value="' . $Dir_NM . '">';

                        echo' <tr><td><b>تاريخ التوريد </td><td> ' . $Input_Date . '</td></tr> <input type="hidden" name="Input_Date" value="' . $Input_Date . '">';
                        echo'<tr><td><b>رقم الممارسة</td><td>' . $Practice_NO . '</td></tr> <input type="hidden" name="Practice_NO" value="' . $Practice_NO . '">';

                        echo'<tr><td><b>رقم سند 1 مخازن</td><td>' . $NO_1_Store . '</td></tr><input type="hidden" name="NO_1_Store" value="' . $NO_1_Store . '">';
                        echo' <tr><td><b>رقم سند 2 مخازن</td><td>' . $NO_2_Store . '</td></tr><input type="hidden" name="NO_2_Store" value="' . $NO_2_Store . '">';
                        if ($Maintainance_CO_NM !== "") {
                            echo' <tr><td><b>الشركة القائمة بالصيانة</td><td>' . htmlspecialchars($Maintainance_CO_NM, ENT_QUOTES, "UTF-8") . '</td></tr> <input type="hidden" name="Maintainance_CO_NM" value="' . htmlspecialchars($Maintainance_CO_NM, ENT_QUOTES, "UTF-8") . '">';
                        }

                        echo'<tr><td><b> مرفق سند الصرف</td><td>' . $Input_PDF . '</td></tr><input type="hidden" name="Input_PDF" value="' . $Input_PDF . '">';
                        echo '<tr><td><b>ملاحظات</b></td><td>' . htmlspecialchars(isset($_POST["Notes"]) ? $_POST["Notes"] : "", ENT_QUOTES, "UTF-8") . '</td></tr><input type="hidden" name="Notes" value="' . htmlspecialchars(isset($_POST["Notes"]) ? $_POST["Notes"] : "", ENT_QUOTES, "UTF-8") . '">';
                        echo '<tr><td><b>حالة الجهاز</b></td><td><select name="Dir2_ID" required>';
                        echo '<option value="436"' . ($Dir2_ID == 436 ? ' selected' : '') . '>جديد</option>';
                        echo '<option value="437"' . ($Dir2_ID == 437 ? ' selected' : '') . '>مستعمل</option>';
                        echo '</select></td></tr>';


                        echo'<tr><td><b>الفئة</td> <td>';
                        selectView_onChange("device_type", "Type_NM", "search");
                        echo'</td></tr>
                                 <tr><td><b>الماركة و الموديل</td><td id="model">';
                        selectView("device_model", "Model_NM", 0, "search");


                        echo'</td></tr></table></fieldset>';
echo'
                                    <fieldset style=" height:fit-content;"> <legend> تحديد عدد الاجهزة</legend>
                                        <table>
                                        <tr><td><b>عدد الاجهزة</b></td><td><input type="text" name="devices_num" style="width:40%" id="devices_num" oninput="devices_num_display()" value="1"></td></tr></table>
                                        <table id="serial_num"><tr><td><b>رقم مسلسل</td> <td><input type="text" class="serial-number-input" style="width:18ch;max-width:100%;box-sizing:border-box" oninput="resizeSerialInput(this)" name="Serial_NO1" ></td></tr></table>
                                    </fieldset>'; 
                        echo '<br><br>
                           <table>                                
                                <tr>
                                    <td><input type="submit" name="update" value ="حفظ" align="top" onclick="return confirm();"> </td>	
                                    <td><input type="submit" name="add" value ="اضافة صنف" align="top" onclick="return confirm();"> </td>	
                                </tr>
                            </table>';

                        echo ' <div style="top : -350px ; left : -700px; width: 30%" id="device_input_num"> ';

                             
                        echo '</div> </form> ';
                    }
                
            }
        }
        ?>


        <script type="text/javascript">

            function resizeSerialInput(input) {
                var width = Math.max(18, input.value.length + 1);
                if (width > 40) {
                    width = 40;
                }
                input.style.width = width + "ch";
            }

            function SelectModel() {

                var Type_ID = document.getElementById("Type_ID").value;
                var devices_num = document.getElementById("devices_num").value;
                var xmlhttp1 = new XMLHttpRequest();
                xmlhttp1.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("model").innerHTML = xmlhttp1.responseText;

                    }
                };

                xmlhttp1.open("GET", "../../../config/step2Select.php?Type_ID=" + Type_ID + "&devices_num=" + devices_num + "&state=Model", true);
                xmlhttp1.send();


                var devices_num = document.getElementById("devices_num").value;
                var Type_ID = document.getElementById("Type_ID").value;

                var xmlhttp2 = new XMLHttpRequest();
                xmlhttp2.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("serial_num").innerHTML = xmlhttp2.responseText;
                    }
                };

                xmlhttp2.open("GET", "../../../config/step2Select.php?devices_num=" + devices_num + "&Type_ID=" + Type_ID + "&state=dev_num", true);
                xmlhttp2.send();
            }


            function devices_num_display() {

                var devices_num = document.getElementById("devices_num").value;
                var Type_ID = document.getElementById("Type_ID").value;

                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("serial_num").innerHTML = xmlhttp.responseText;
//                        console.log(xmlhttp.responseText);
                    }
                };

                xmlhttp.open("GET", "../../../config/step2Select.php?devices_num=" + devices_num + "&Type_ID=" + Type_ID + "&state=devices_num", true);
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
