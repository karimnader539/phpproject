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
                        <li><a href="../input/insert_in.php"  >توريد جهاز</a></li>
                        <li><a href="../output/insert_out.php"  >صرف جهاز</a></li> 
                        <li><a href="../output_2/insert_out2.php">صرف ثاني</a></li> 
                        <li><a href="../rubish/insert_rubish.php"  class="current">تخريد جهاز</a></li> 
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


            if (isset($_POST["update"]) || isset($_POST["add"])) {
                $Serial_NO = isset($_POST["Serial_NO"]) ? trim($_POST["Serial_NO"]) : "";
                $Rubish_Date = isset($_POST["Rubish_Date"]) ? trim($_POST["Rubish_Date"]) : "";
                $NO_8_Store = isset($_POST["NO_8_Store"]) ? trim($_POST["NO_8_Store"]) : "";
                $Rubish_Dir2_ID = isset($_POST["Rubish_Dir2_ID"]) ? (int) $_POST["Rubish_Dir2_ID"] : 0;

                if ($Serial_NO === "" || $Rubish_Date === "" || $NO_8_Store === "" ||
                        !preg_match('/^\d{4}-\d{2}-\d{2}$/', $Rubish_Date) ||
                        !checkdate((int) substr($Rubish_Date, 5, 2), (int) substr($Rubish_Date, 8, 2), (int) substr($Rubish_Date, 0, 4)) ||
                        !ctype_digit($NO_8_Store) ||
                        !in_array($Rubish_Dir2_ID, array(462, 482), true)) {
                    failSaveOperation("برجاء إدخال مسلسل الجهاز والتاريخ ورقم السند واختيار مكان التخريد.", "insert_rubish.php");
                }

                $escapedSerialNo = mysql_real_escape_string($Serial_NO);
                $sql = "SELECT Device_ID, Dir1_ID, Dir2_ID, Model_ID, Input_Date, state, Notes
                        FROM device WHERE Serial_NO='$escapedSerialNo' LIMIT 1";
                $result = mysql_query($sql);
                if (!$result) {
                    die("Database access failed: " . mysql_error());
                }
                $device = mysql_fetch_assoc($result);
                if (!$device) {
                    failSaveOperation("رقم المسلسل غير صحيح", "insert_rubish.php");
                }
                $Device_ID = (int) $device["Device_ID"];
                $oldDeviceRecord = activityLogReadRecord("device", $Device_ID);
                rejectDuplicateMovement(
                    "SELECT r.Rubish_ID FROM rubish r
                     INNER JOIN device d ON d.Device_ID=r.Device_ID
                     WHERE d.Model_ID=" . (int) $device["Model_ID"] . "
                       AND d.Dir1_ID=24 AND d.Dir2_ID=$Rubish_Dir2_ID
                       AND r.Rubish_Date='" . mysql_real_escape_string($Rubish_Date) . "'
                       AND r.NO_8_Store=" . (int) $NO_8_Store . "
                     LIMIT 1",
                    false,
                    "insert_rubish.php"
                );
                if ((int) $device["state"] == 2) {
                    failSaveOperation("الجهاز مسجل بالفعل في التخريد.", "insert_rubish.php");
                }

                $sql = "SELECT Dir2_ID FROM dir2_output
                        WHERE Dir1_ID=24 AND Dir2_ID=$Rubish_Dir2_ID AND is_active=1 LIMIT 1";
                $result = mysql_query($sql);
                if (!$result) {
                    die("Database access failed: " . mysql_error());
                }
                if (mysql_num_rows($result) == 0) {
                    failSaveOperation("مكان التخريد المختار غير موجود أو غير مفعل تحت مخازن الإدارة.", "insert_rubish.php");
                }

                if (isset($_POST["Rubish_PDF"]) && trim($_POST["Rubish_PDF"]) !== "") {
                    $Rubish_PDF = trim($_POST["Rubish_PDF"]);
                    if (strpos($Rubish_PDF, "config/attachments/rubish_pdf/") !== 0 ||
                            basename($Rubish_PDF) !== substr($Rubish_PDF, strlen("config/attachments/rubish_pdf/"))) {
                        failSaveOperation("مسار مرفق التخريد غير صحيح.", "insert_rubish.php");
                    }
                    $uploadedNewFile = false;
                } elseif (!empty($_FILES["Rubish_PDF"]["name"])) {
                    $filename = generateRandomString();
                    $extension = strtolower(pathinfo($_FILES["Rubish_PDF"]["name"], PATHINFO_EXTENSION));
                    $Rubish_PDF = "config/attachments/rubish_pdf/" . $filename .
                            ($extension !== "" ? "." . $extension : "");
                    if (!move_uploaded_file($_FILES["Rubish_PDF"]["tmp_name"], "../../../" . $Rubish_PDF)) {
                        failSaveOperation("مشكلة فى تحميل إخطار التخريد.", "insert_rubish.php");
                    }
                    $uploadedNewFile = true;
                } else {
                    failSaveOperation("برجاء تحميل إخطار التخريد.", "insert_rubish.php");
                }

                $escapedRubishPDF = mysql_real_escape_string($Rubish_PDF);
                $escapedRubishDate = mysql_real_escape_string($Rubish_Date);
                $escapedNO8Store = (int) $NO_8_Store;
                $Past_Dir1_ID = (int) $device["Dir1_ID"];
                $Past_Dir2_ID = (int) $device["Dir2_ID"];
                $Past_OUT_NO_1_Store = 0;
                $Past_OUT_NO_2_Store = 0;
                $Past_Output_PDF = "";
                $Past_Output_Date = $device["Input_Date"];
                $Past_Notes = $device["Notes"];
                $outputRecordId = 0;
                $oldOutputRecord = null;
                $output2RecordId = 0;
                $oldOutput2Record = null;

                $sql = "SELECT OUT_NO_1_Store, OUT_NO_2_Store, Dir1_ID, Dir2_ID, Output_PDF, Output_Date, Notes
                        FROM output WHERE Device_ID=$Device_ID LIMIT 1";
                $result = mysql_query($sql);
                if (!$result) {
                    die("Database access failed: " . mysql_error());
                }
                if ($output = mysql_fetch_assoc($result)) {
                    $outputRecordId = (int) getName("output", "Output_ID", "Device_ID", $Device_ID);
                    $oldOutputRecord = activityLogReadRecord("output", $outputRecordId);
                    $Past_OUT_NO_1_Store = (int) $output["OUT_NO_1_Store"];
                    $Past_OUT_NO_2_Store = (int) $output["OUT_NO_2_Store"];
                    $Past_Dir1_ID = (int) $output["Dir1_ID"];
                    $Past_Dir2_ID = (int) $output["Dir2_ID"];
                    $Past_Output_PDF = $output["Output_PDF"];
                    $Past_Output_Date = $output["Output_Date"];
                    $Past_Notes = trim($Past_Notes . "\n" . $output["Notes"]);
                }
                $escapedPastPDF = mysql_real_escape_string($Past_Output_PDF);
                $escapedPastDate = mysql_real_escape_string($Past_Output_Date);

                if (!mysql_query("START TRANSACTION")) {
                    if ($uploadedNewFile) {
                        unlink("../../../" . $Rubish_PDF);
                    }
                    die("Database access failed: " . mysql_error());
                }

                $queries = array(
                    "INSERT INTO past_out_dir
                        (Past_Dir1_ID, Past_Dir2_ID, Past_OUT_NO_1_Store, Past_OUT_NO_2_Store,
                         Past_Output_PDF, Past_Output_Date, Device_ID, Past_Notes)
                     VALUES ($Past_Dir1_ID, $Past_Dir2_ID, $Past_OUT_NO_1_Store, $Past_OUT_NO_2_Store,
                             '$escapedPastPDF', '$escapedPastDate', $Device_ID, '" . mysql_real_escape_string($Past_Notes) . "')",
                    "DELETE FROM output WHERE Device_ID=$Device_ID"
                );

                $escapedNO8Store = (int) $NO_8_Store;
                $queries[] = "INSERT INTO rubish
                    (Device_ID, Rubish_PDF, NO_8_Store, Rubish_Date)
                    VALUES ($Device_ID, '$escapedRubishPDF', $escapedNO8Store, '$escapedRubishDate')";

                $sql = "SELECT OUT_2_NO_2_Store, OUT_2_DT, out2_receiver_ID, OUT_2_PDF, Notes
                        FROM output_2 WHERE Device_ID=$Device_ID LIMIT 1";
                $result = mysql_query($sql);
                if (!$result) {
                    $databaseError = mysql_error();
                    mysql_query("ROLLBACK");
                    if ($uploadedNewFile) {
                        unlink("../../../" . $Rubish_PDF);
                    }
                    die("Database access failed while reading the secondary issue record: " . $databaseError);
                }
                if ($output2 = mysql_fetch_assoc($result)) {
                    $output2RecordId = (int) getName("output_2", "output_2_ID", "Device_ID", $Device_ID);
                    $oldOutput2Record = activityLogReadRecord("output_2", $output2RecordId);
                    $escapedOutput2PDF = mysql_real_escape_string($output2["OUT_2_PDF"]);
                    $Past_Notes = trim($Past_Notes . "\n" . $output2["Notes"]);
                    $queries[] = "INSERT INTO output_2_backup
                        (OUT_2_NO_2_Store, OUT_2_DT, Device_ID, out2_receiver_ID, OUT_2_PDF, Notes)
                        VALUES (" . (int) $output2["OUT_2_NO_2_Store"] . ",
                                '" . mysql_real_escape_string($output2["OUT_2_DT"]) . "',
                                $Device_ID, " . (int) $output2["out2_receiver_ID"] . ",
                                '$escapedOutput2PDF', '" . mysql_real_escape_string($output2["Notes"]) . "')";
                    $queries[] = "DELETE FROM output_2 WHERE Device_ID=$Device_ID";
                }

                $queries[] = "UPDATE device
                    SET state=2, Dir1_ID=24, Dir2_ID=$Rubish_Dir2_ID
                    WHERE Device_ID=$Device_ID";

                foreach ($queries as $sql) {
                    if (!mysql_query($sql)) {
                        $databaseError = mysql_error();
                        mysql_query("ROLLBACK");
                        if ($uploadedNewFile) {
                            unlink("../../../" . $Rubish_PDF);
                        }
                        die("Database access failed while saving the scrap record: " . $databaseError);
                    }
                }

                if (!mysql_query("COMMIT")) {
                    $databaseError = mysql_error();
                    mysql_query("ROLLBACK");
                    if ($uploadedNewFile) {
                        unlink("../../../" . $Rubish_PDF);
                    }
                    die("Database access failed while completing the scrap record: " . $databaseError);
                }

                $rubishRecordId = (int) getName("rubish", "Rubish_ID", "Device_ID", $Device_ID);
                $rubishRecord = activityLogReadRecord("rubish", $rubishRecordId);
                writeActivityLog(
                    "create",
                    "rubish",
                    $rubishRecordId,
                    "تم نقل الجهاز إلى التخريد",
                    null,
                    $rubishRecord,
                    $Device_ID
                );
                $newDeviceRecord = activityLogReadRecord("device", $Device_ID);
                writeActivityLog(
                    "update",
                    "device",
                    $Device_ID,
                    "تم تغيير حالة الجهاز وموقعه إلى التخريد",
                    $oldDeviceRecord,
                    $newDeviceRecord,
                    $Device_ID
                );
                if (!empty($outputRecordId)) {
                    writeActivityLog(
                        "delete",
                        "output",
                        $outputRecordId,
                        "تم حذف سجل الصرف عند تخريد الجهاز",
                        $oldOutputRecord,
                        null,
                        $Device_ID
                    );
                }
                if (!empty($output2RecordId)) {
                    writeActivityLog(
                        "delete",
                        "output_2",
                        $output2RecordId,
                        "تم حذف سجل المستلم عند تخريد الجهاز",
                        $oldOutput2Record,
                        null,
                        $Device_ID
                    );
                }

                echo "<p>تم تسجيل التخريد ونقل الجهاز إلى المكان المختار بنجاح.</p>";
                showSaveSuccessNotice("insert_rubish.php", 5, "تم تسجيل التخريد بنجاح", !isset($_POST["add"]));

                if (isset($_POST["add"])) {
                    $safeDate = htmlspecialchars($Rubish_Date, ENT_QUOTES, "UTF-8");
                    $safePDF = htmlspecialchars($Rubish_PDF, ENT_QUOTES, "UTF-8");
                    $safeStoreNumber = htmlspecialchars($NO_8_Store, ENT_QUOTES, "UTF-8");
                    echo '<form class="form_output2" action="submit_rubish.php" method="post" DIR="rtl">
                        <input type="hidden" name="Rubish_Date" value="' . $safeDate . '">
                        <input type="hidden" name="NO_8_Store" value="' . $safeStoreNumber . '">
                        <input type="hidden" name="Rubish_PDF" value="' . $safePDF . '">
                        <input type="hidden" name="Rubish_Dir2_ID" value="' . $Rubish_Dir2_ID . '">
                        <fieldset id="test" style="width: 30%">
                            <table>
                                <tr><td><b>الفئة</b></td><td>';
                    selectView_onChange("device_type", "Type_NM");
                    echo '</td></tr>
                                <tr><td><b>الماركة والموديل</b></td><td id="model">';
                    selectView("device_model", "Model_NM");
                    echo '</td></tr>
                                <tr><td><b>رقم الجهاز</b></td><td id="Serial_NO"></td></tr>
                            </table>
                        </fieldset>
                        <table><tr>
                            <td><input type="submit" name="update" value="حفظ" onclick="return confirm(\'تأكيد التخريد\');"></td>
                            <td><input type="submit" name="add" value="إضافة صنف" onclick="return confirm(\'تأكيد التخريد وإضافة صنف آخر\');"></td>
                        </tr></table>
                    </form>';
                }
            } else {
                echo "<p>لم يتم تحديد عملية التخريد.</p>";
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

                xmlhttp.open("GET", "../../../config/step2Select.php?Type_ID=" + Type_ID + "&state=rub", true);
                xmlhttp.send();
            }


            function Select_SerialNo() {
                var Model_ID = document.getElementById("Model_ID").value;
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("Serial_NO").innerHTML = xmlhttp.responseText;
                    }
                };

                xmlhttp.open("GET", "../../../config/step2Select.php?Model_ID=" + Model_ID + "&Rubish=1", true);
                xmlhttp.send();
            }

        </script>

        <br><br>

        <footer id="pageFooter">

            <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>         
            <p  align="center" >جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى  2025 &copy;</p> 

        </footer>
    <script src="../../../config/required_form_validation.js?v=20261202_v1" defer></script>
    <script src="../../../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>
</html>
