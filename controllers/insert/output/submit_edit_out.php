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

            function selectView_onChange1($table, $attribute) {
                if ($table == "device_type") {
                    $sql = "select $attribute from $table";
                } elseif ($table == "dir1_output") {
                    $sql = "select $attribute from $table WHERE is_active=1 AND Dir1_ID NOT IN (3,5,17,20,21)";
                }
                $result = mysql_query($sql);
                if (!$result) {
                    die("Database access failed: " . mysql_error());
                }
                $row_count = mysql_num_rows($result);
                if ($table == "device_type") {
                    echo "<select name='Type_ID' id='Type_ID' onclick='SelectModel()' >";
                } elseif ($table == "dir1_output") {
                    echo "<select name='Dir1_ID' id='Dir1_ID' onclick='SelectDir2()' >";
                }
                echo "<option value =''></option>";
                for ($i = 0; $i < $row_count; $i++) {
                    $Item = mysql_result($result, $i, 0);

                    if ($table == "device_type") {
                        $ID = getID('device_type', 'Type_ID', 'Type_NM', $Item);
                    } elseif ($table == "dir1_output") {
                        $ID = getID('dir1_output', 'Dir1_ID', 'Dir1_NM', $Item);
                    }
                    echo "<option value ='$ID' > $Item </option>";
                }
                echo "</select>";
            }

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
                        <li><a href="../output/edit_out_1.php"  class="current">نقل داخلى</a></li> 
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
            if (isset($_POST["update"])) {
                $sql = "select max(Output_ID) from output";
                $result = mysql_query($sql);
                if (!$result)
                    die("Database access failed: " . mysql_error());
                $row_data = mysql_fetch_row($result);
                $Output_ID = $row_data[0] + 1;

                $OUT_NO_1_Store = filter_var($_POST["OUT_NO_1_Store"], FILTER_SANITIZE_STRING);
                $OUT_NO_2_Store = filter_var($_POST["OUT_NO_2_Store"], FILTER_SANITIZE_STRING);
                $Output_Date = filter_var($_POST["Output_Date"], FILTER_SANITIZE_STRING);

                if (isset($_POST["Dir1_ID"])) {
                    $Dir1_ID = filter_var($_POST["Dir1_ID"], FILTER_SANITIZE_NUMBER_INT);
                    $Dir1_NM = getName("dir1_output", "Dir1_NM", "Dir1_ID", $Dir1_ID);
                } else {
                    $Dir1_NM = filter_var($_POST["Dir1_NM"], FILTER_SANITIZE_STRING);
                    $Dir1_ID = getID("dir1_output", "Dir1_ID", "Dir1_NM", $Dir1_NM);
                }
                $Dir2_NM = filter_var($_POST["Dir2_NM"], FILTER_SANITIZE_STRING);
                $Dir2_ID = return_dir2_ID($Dir2_NM, $Dir1_ID);
                $targetDir2Name = mysql_real_escape_string($Dir2_NM);
                $targetLocationResult = mysql_query(
                    "SELECT d2.Dir2_ID
                     FROM dir2_output d2
                     INNER JOIN dir1_output d1 ON d1.Dir1_ID=d2.Dir1_ID
                     WHERE d1.Dir1_ID=" . (int) $Dir1_ID . "
                       AND d2.Dir2_ID=" . (int) $Dir2_ID . "
                       AND d2.Dir2_NM='$targetDir2Name'
                       AND d1.is_active=1 AND d2.is_active=1
                       AND d1.Dir1_ID NOT IN (3,5,17,20,21)
                     LIMIT 1"
                );
                if (!$targetLocationResult) {
                    die("Database access failed: " . mysql_error());
                }
                if (mysql_num_rows($targetLocationResult) == 0) {
                    failSaveOperation("الجهة المختارة غير متاحة للنقل الداخلي.", "edit_out_1.php");
                }

                $Serial_NO = filter_var($_POST["Serial_NO"], FILTER_SANITIZE_STRING);
                $Device_ID = getID("device", "Device_ID", "Serial_NO", $Serial_NO);

                if (empty($Device_ID)) {
                    failSaveOperation("رقم المسلسل غير صحيح", "edit_out_1.php");
                }
                $Device_ID = (int) $Device_ID;
                $oldDeviceRecord = activityLogReadRecord("device", $Device_ID);
                $oldOutputId = (int) getName("output", "Output_ID", "Device_ID", $Device_ID);
                $oldOutputRecord = $oldOutputId > 0 ? activityLogReadRecord("output", $oldOutputId) : null;

                $Past_OUT_NO_1_Store = getName("output", "OUT_NO_1_Store", "Device_ID", $Device_ID);
                $Past_OUT_NO_2_Store = getName("output", "OUT_NO_2_Store", "Device_ID", $Device_ID);
                $Past_Dir1_ID = getName("output", "Dir1_ID", "Device_ID", $Device_ID);
                $Past_Dir2_ID = getName("output", "Dir2_ID", "Device_ID", $Device_ID);
                $Past_Output_PDF = getName("output", "Output_PDF", "Device_ID", $Device_ID);
                $Past_Output_Date = getName("output", "Output_Date", "Device_ID", $Device_ID);
                $Past_Notes = getName("output", "Notes", "Device_ID", $Device_ID);
                $Supply_Notes = getName("device", "Notes", "Device_ID", $Device_ID);
                if (!empty($Supply_Notes)) {
                    $Past_Notes = trim($Past_Notes . "\nملاحظات التوريد: " . $Supply_Notes);
                }
                $output_2_ID = getName("output_2", "output_2_ID", "Device_ID", $Device_ID);
                $oldOutput2Record = !empty($output_2_ID) ? activityLogReadRecord("output_2", (int) $output_2_ID) : null;
                $OUT_2_Notes = getName("output_2", "Notes", "Device_ID", $Device_ID);
                if (!empty($OUT_2_Notes)) {
                    $Past_Notes = trim($Past_Notes . "\nملاحظات الصرف الثاني: " . $OUT_2_Notes);
                }

                if ((int) $Past_Dir1_ID === (int) $Dir1_ID && (int) $Past_Dir2_ID === (int) $Dir2_ID) {
                    echo "<script>alert('الجهاز موجود بالفعل في نفس الجهة، لم يتم تنفيذ النقل.'); window.history.back();</script>";
                    exit;
                }

                rejectDuplicateMovement(
                    "SELECT p.Past_out_dir_ID FROM past_out_dir p
                     INNER JOIN device d ON d.Device_ID=p.Device_ID
                     WHERE d.Model_ID=(
                           SELECT current_device.Model_ID FROM device current_device
                           WHERE current_device.Serial_NO='" . mysql_real_escape_string($Serial_NO) . "' LIMIT 1
                       )
                       AND p.Past_Output_Date='" . mysql_real_escape_string($Output_Date) . "'
                       AND p.Past_OUT_NO_1_Store=" . (int) $OUT_NO_1_Store . "
                       AND p.Past_OUT_NO_2_Store=" . (int) $OUT_NO_2_Store . "
                       AND p.Past_Dir1_ID=" . (int) $Dir1_ID . "
                       AND p.Past_Dir2_ID=" . (int) $Dir2_ID . "
                     LIMIT 1",
                    false,
                    "edit_out_1.php"
                );

//-------------------FILES UPLOAD----------------------------------------------------
                if (!isset($_POST["Output_PDF"])) {
                    $filename = generateRandomString();
                    $extenision = strtolower(pathinfo($_FILES['Output_PDF']['name'], PATHINFO_EXTENSION));
                    $Output_PDF = "config/attachments/output_pdf/" . $filename . "." . $extenision;
                    if (move_uploaded_file($_FILES['Output_PDF']['tmp_name'], "../../../" . $Output_PDF)) {
                        echo " تم رفع الملف : " . basename($_FILES['Output_PDF']['name']) . "<br>";
                    } else {
                        failSaveOperation("مشكلة فى تحميل الاخطار", "edit_out_1.php");
                    }
                } else {
                    $Output_PDF = $_POST["Output_PDF"];
                }
// =========================================================================================
                $sql = "update device set Dir1_ID='$Dir1_ID',Dir2_ID='$Dir2_ID' WHERE Device_ID=$Device_ID";
                $result = mysql_query($sql);
                if (!$result) {
                    die("Database access failed: " . mysql_error());
                }
                writeActivityLog(
                    "update",
                    "device",
                    $Device_ID,
                    "تم تغيير موقع الجهاز أثناء النقل الداخلي",
                    $oldDeviceRecord,
                    activityLogReadRecord("device", $Device_ID),
                    $Device_ID
                );
                if ((int) $Past_Dir1_ID !== (int) $Dir1_ID || (int) $Past_Dir2_ID !== (int) $Dir2_ID || !empty($output_2_ID)) {
                    $sql = "INSERT INTO past_out_dir (Past_Dir1_ID, Past_Dir2_ID, Past_OUT_NO_1_Store, Past_OUT_NO_2_Store, Past_Output_PDF, Past_Output_Date, Device_ID, Past_Notes) VALUES ('$Past_Dir1_ID','$Past_Dir2_ID','$Past_OUT_NO_1_Store','$Past_OUT_NO_2_Store','$Past_Output_PDF','$Past_Output_Date','$Device_ID','" . mysql_real_escape_string($Past_Notes) . "')";
                    $result = mysql_query($sql);
                    if (!$result) {
                        die("Database access failed: " . mysql_error());
                    }
                }
                $sql = "delete from output  where Device_ID = $Device_ID";
                $result = mysql_query($sql);
                if (!$result) {
                    die("Database access failed: " . mysql_error());
                }
                if ($oldOutputId > 0) {
                    writeActivityLog(
                        "delete",
                        "output",
                        $oldOutputId,
                        "تم حذف سجل الصرف السابق أثناء النقل الداخلي",
                        $oldOutputRecord,
                        null,
                        $Device_ID
                    );
                }
                $Output_NotesText = isset($_POST["Notes"]) && is_string($_POST["Notes"])
                    ? trim($_POST["Notes"])
                    : "";
                $Output_Notes = mysql_real_escape_string($Output_NotesText);
                $sql = "INSERT INTO output (Output_ID, OUT_NO_1_Store, OUT_NO_2_Store, Output_PDF, Output_Date, Dir1_ID, Dir2_ID, Device_ID, Notes) VALUES ('$Output_ID','$OUT_NO_1_Store','$OUT_NO_2_Store','$Output_PDF','$Output_Date','$Dir1_ID','$Dir2_ID','$Device_ID','$Output_Notes')";
                $result = mysql_query($sql);
                if (!$result) {
                    die("Database access failed: " . mysql_error());
                }
                writeActivityLog(
                    "create",
                    "output",
                    (int) $Output_ID,
                    "تم إنشاء سجل صرف جديد أثناء النقل الداخلي",
                    null,
                    activityLogReadRecord("output", (int) $Output_ID),
                    $Device_ID
                );

                $output_2_ID = getName("output_2", "output_2_ID", "Device_ID", $Device_ID);
                $OUT_2_NO_2_Store = getName("output_2", "OUT_2_NO_2_Store", "Device_ID", $Device_ID);
                $OUT_2_DT = getName("output_2", "OUT_2_DT", "Device_ID", $Device_ID);
                $out2_receiver_ID = getName("output_2", "out2_receiver_ID", "Device_ID", $Device_ID);
                $OUT_2_PDF = getName("output_2", "OUT_2_PDF", "Device_ID", $Device_ID);
                $OUT_2_Notes = getName("output_2", "Notes", "Device_ID", $Device_ID);

                if (!empty($output_2_ID)) {
                    $sql = "INSERT INTO output_2_backup (OUT_2_NO_2_Store, OUT_2_DT, Device_ID, out2_receiver_ID, OUT_2_PDF, Notes) VALUES ('$OUT_2_NO_2_Store','$OUT_2_DT','$Device_ID','$out2_receiver_ID','$OUT_2_PDF','" . mysql_real_escape_string($OUT_2_Notes) . "')";
                    $result = mysql_query($sql);
                    if (!$result) {
                        die("Database access failed: " . mysql_error());
                    }
                    $sql = "delete from output_2 where Device_ID = $Device_ID";
                    $result = mysql_query($sql);
                    if (!$result) {
                        die("Database access failed: " . mysql_error());
                    }
                    writeActivityLog(
                        "delete",
                        "output_2",
                        (int) $output_2_ID,
                        "تم حذف سجل المستلم أثناء النقل الداخلي",
                        $oldOutput2Record,
                        null,
                        $Device_ID
                    );
                }
                echo "<h2> تم النقل  بنجاح</h2><br>";
                showSaveSuccessNotice("edit_out_1.php", 5, "تم النقل الداخلي بنجاح", false);
            }
            ?>
            <form class="form_output2" action="submit_edit_out.php" method ="post" DIR="rtl" onsubmit="return validateNextInternalTransfer();">
                <input type="hidden" name="Output_Date" value="<?php echo $Output_Date; ?>">
                <input type="hidden" name="OUT_NO_1_Store" value="<?php echo $OUT_NO_1_Store; ?>">
                <input type="hidden" name="OUT_NO_2_Store" value="<?php echo $OUT_NO_2_Store; ?>">
                <input type="hidden" name="Output_PDF" value="<?php echo $Output_PDF; ?>">
                <input type="hidden" name="Notes" value="<?php echo htmlspecialchars(isset($Output_NotesText) ? $Output_NotesText : "", ENT_QUOTES, "UTF-8"); ?>">
                <h3 style="text-align: center">نقل جهاز اخر الى :<?php echo $Dir1_NM." - ".$Dir2_NM;?></h3>
                <fieldset id="serial_num_select" style="width: 50%; margin: auto" ><legend>بيانات الجهاز </legend>
                    <table>
                        <tr><td><b>الجهة الرئيسية السابقة</td> <td><?php selectView_onChange1("dir1_output", "Dir1_NM") ?> </td></tr>
                        <tr><td><b>الجهة الفرعية السابقة</td><td id="dir2"><?php selectView("dir2_output", "Dir2_NM", 0, "", "internal_transfer") ?></td></tr>
                        <tr><td><b>الفئة</td> <td id="type"><?php selectView_onChange1("device_type", "Type_NM"); ?> </td></tr>
                        <tr><td><b>الماركة و الموديل</td><td id="model"><?php selectView("device_model", "Model_NM"); ?></td></tr>
                        <tr><td><b>رقم الجهاز</td><td id="Serial_NO"></td></tr>
                    </table>
                </fieldset>    
                <br>
                <table style="width: 10%; margin: auto;">
                    <tr>
                        <td><input type="submit" name="update" value ="حفظ ومتابعة  " align="top" onclick="return confirm('تأكيد');"> </td>
                    </tr>
                </table>   
                <input type="hidden" id="Target_Dir1_ID" name="Dir1_ID" value="<?php echo $Dir1_ID; ?>">
                <input type="hidden" id="Target_Dir2_NM" name="Dir2_NM" value="<?php echo htmlspecialchars($Dir2_NM, ENT_QUOTES, 'UTF-8'); ?>">
            </form>


            <?php
        }
        ?>

        <footer id="pageFooter">
            <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>         
            <p  align="center" >جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى  2025 &copy;</p> 
        </footer>
        <script type="text/javascript">
            function validateNextInternalTransfer() {
                var sourceDir1 = document.getElementById("Dir1_ID");
                var sourceDir2 = document.getElementById("Dir2_NM");
                var targetDir1 = document.getElementById("Target_Dir1_ID");
                var targetDir2 = document.getElementById("Target_Dir2_NM");
                if (sourceDir1 && sourceDir2 && targetDir1 && targetDir2 &&
                        sourceDir1.value !== "" && sourceDir2.value !== "" &&
                        parseInt(sourceDir1.value, 10) === parseInt(targetDir1.value, 10) &&
                        sourceDir2.value === targetDir2.value) {
                    alert("الجهاز موجود بالفعل في نفس الجهة، لم يتم تنفيذ النقل.");
                    return false;
                }
                return confirm("تأكيد");
            }

            function SelectDir2() {
                var Dir1_ID = document.getElementById("Dir1_ID").value;
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("dir2").innerHTML = xmlhttp.responseText;
                    }
                };
                xmlhttp.open("GET", "../../../config/step3Select.php?Dir1_ID=" + Dir1_ID + "&internal_transfer=1", true); //execut selectView("dir2_output", "Dir2_NM", $Dir1_ID);
                xmlhttp.send();
            }
            function SelectType() {
                var Dir2_ID = document.getElementById("Dir2_ID").value;
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("type").innerHTML = xmlhttp.responseText;
                        console.log(xmlhttp.responseText);
                    }
                };
                xmlhttp.open("GET", "../../../config/step3Select.php?Dir2_ID=" + Dir2_ID + "&internal_transfer=1", true); //execut   selectView("device_model", "Model_NM", $Type_ID,"","out"); then call  Select_SerialNo() 
                xmlhttp.send();
            }
            function SelectModel() {
                var Type_ID = document.getElementById("Type_ID").value;
                var Dir2_ID = document.getElementById("Dir2_ID").value;
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("model").innerHTML = xmlhttp.responseText;
                        console.log(xmlhttp.responseText);
                    }
                };
                xmlhttp.open("GET", "../../../config/step3Select.php?Type_ID=" + Type_ID + "&Dir2_ID=" + Dir2_ID + "&internal_transfer=1", true);
                xmlhttp.send();
            }
            function Select_SerialNo() {
                var Model_ID = document.getElementById("Model_ID").value;
                var Dir2_ID = document.getElementById("Dir2_ID").value;
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("Serial_NO").innerHTML = xmlhttp.responseText;
                        console.log(xmlhttp.responseText);
                    }
                };
                xmlhttp.open("GET", "../../../config/step3Select.php?Model_ID=" + Model_ID + "&Dir2_ID=" + Dir2_ID + "&internal_transfer=1", true);
                xmlhttp.send();
            }
        </script>
    <script src="../../../config/required_form_validation.js?v=20261202_v1" defer></script>
    <script src="../../../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>
</html>
