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

    <body   dir="rtl">
        <!-- =================================================== -->
        <?php

        function selectView_for_edit($table, $attribute, $Selected, $condition_ID = 0) {
            $condition = "1";
            if ($table == "input_dir") {
                $returnAttr = "Dir_ID";
            } elseif ($table == "Maintainance_CO") {
                $returnAttr = "Maintainance_CO_ID";
            } elseif ($table == "device_model") {
                $returnAttr = "Model_ID";
                $condition = "Type_ID=$condition_ID ";
            } elseif ($table == "dir2_output") {
                $returnAttr = "Dir2_ID";
                $condition = "Dir1_ID=$condition_ID ";
            }
            if (in_array(strtolower($table), array("input_dir", "maintainance_co", "dir1_output", "dir2_output", "device_model", "device_type"))) {
                $condition .= " AND is_active = 1";
            }
            if (strtolower($table) == "dir2_output") {
                $condition .= " AND Dir1_ID IN (SELECT Dir1_ID FROM dir1_output WHERE is_active = 1)";
            } elseif (strtolower($table) == "device_model") {
                $condition .= " AND item_scope = 'device' AND Type_ID IN (SELECT Type_ID FROM device_type WHERE item_scope = 'device' AND is_active = 1)";
            }
 
            $sql = "select $attribute from $table where $condition ORDER BY $attribute ASC  ";

            $result = mysql_query($sql);
            if (!$result) {
                die("Database access failed: " . mysql_error());
            }
            $row_count = mysql_num_rows($result);
            echo "<select name='$attribute' id='$attribute' >";
            echo "<option value =''></option>";
            for ($i = 0; $i < $row_count; $i++) {
                $Name = mysql_result($result, $i, 0);
                if ($table == "device_model" || $table == "dir2_output") {
                    if ($table == "device_model") {
                        $ID = return_Model_ID($Name, $condition_ID);
                    } elseif ($table == "dir2_output") {
                        $ID = return_dir2_ID($Name, $condition_ID);
                    }
                } else {
                    $ID = getID("$table", "$returnAttr", "$attribute", $Name);
                }

                if ($ID == $Selected) {
                    echo "<option value ='$Name' selected> $Name </option>";
                } else {
                    echo "<option value ='$Name'> $Name </option>";
                }
            }
            echo "</select>";
        }

        function selectView_onChange_for_edit($table, $attribute, $Selected) {
            if ($table == "device_type") {
                $sql = "select $attribute from $table WHERE item_scope = 'device' AND is_active = 1 ORDER BY $attribute ASC";
                echo "<select name='Type_ID' id='Type_ID' onchange='SelectModel()' onclick='SelectModel()'>";
                $returnAttr = "Type_ID";
            } elseif ($table == "dir1_output") {
                $sql = "select $attribute from $table WHERE is_active = 1 AND Dir1_ID!=20 and Dir1_ID!=21 ORDER BY $attribute ASC"; // to not display the rubish or discount as a diraction
                echo "<select name='Dir1_ID' id='Dir1_ID' onchange='SelectDir2()' onclick='SelectDir2()'>";
                $returnAttr = "Dir1_ID";
            }

            $result = mysql_query($sql);
            if (!$result) {
                die("Database access failed: " . mysql_error());
            }
            $row_count = mysql_num_rows($result);

            echo "<option value =''></option>";
            for ($i = 0; $i < $row_count; $i++) {
                $Item = mysql_result($result, $i, 0);
                $ID = getID("$table", "$returnAttr", "$attribute", $Item);
                if ($ID == $Selected) {
                    echo "<option value ='$ID' SELECTED> $Item </option>";
                } else {
                    echo "<option value ='$ID' > $Item </option>";
                }
            }
            echo "</select>";
        }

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
        if (isset($_POST["update_device"])) {
            $Device_ID = $_POST["Device_ID"];
            $oldDeviceRecord = activityLogReadRecord("device", $Device_ID);
            $state = getName("device", "state", "Device_ID", $Device_ID);
            $Type_ID = getName("device", "Type_ID", "Device_ID", $Device_ID);
            $Model_ID = getName("device", "Model_ID", "Device_ID", $Device_ID);
            $CurrentSerialNo = getName("device", "Serial_NO", "Device_ID", $Device_ID);
            ?>
            <form class="form_output2" action="submit_edit_device_output.php" method ="post" DIR="rtl" enctype="multipart/form-data">
                <input type="hidden" name="Device_ID" value="<?php echo $Device_ID; ?>">

                <?php
                if ($state == 1) {
                    $Dir1_ID = getName("output", "Dir1_ID", "Device_ID", $Device_ID);
                    $Dir2_ID = getName("output", "Dir2_ID", "Device_ID", $Device_ID);
                    ?>

                    <fieldset style="width: 40%"><legend>بيانات الصرف</legend>
                        <table width="100%">
                            <tr><td><input type="hidden" name="state" value="1"></td> <tr>
                            <tr><td><b>تاريخ الصرف </td><td> <input type="date" name="Output_Date" value=<?php echo getName("output", "Output_Date", "Device_ID", $Device_ID); ?> > </td> </tr>
                            <tr><td><b>الجهة الرئيسية</td> <td><?php selectView_onChange_for_edit("dir1_output", "Dir1_NM", $Dir1_ID) ?> </td></tr>
                            <tr><td><b>الجهة الفرعية</td><td id="dir2"><?php selectView_for_edit("dir2_output", "Dir2_NM", $Dir2_ID, $Dir1_ID) ?></td></tr>
                            <tr><td><b>سند رقم  1 مخازن</td><td><input type="text" size="5" name="OUT_NO_1_Store" value="<?php echo getName("output", "OUT_NO_1_Store", "Device_ID", $Device_ID); ?>"></td></tr>
                            <tr><td><b>سند رقم 2 مخازن</td><td><input type="text" size="5" name="OUT_NO_2_Store" value="<?php echo getName("output", "OUT_NO_2_Store", "Device_ID", $Device_ID); ?>"></td></tr>
                            <tr><td><b>  مرفق سند الصرف</td><td><input type="file" name="Output_PDF" > </td> </tr>
                            <tr><td><input type="hidden" name="Output_PDF" value="<?php echo getName("output", "Output_PDF", "Device_ID", $Device_ID); ?>"></td> <tr>
                            <tr><td><b>ملاحظة الصرف الحالية</b></td><td><textarea name="Output_Notes" rows="4" cols="40" maxlength="2000"><?php echo htmlspecialchars(getName("output", "Notes", "Device_ID", $Device_ID), ENT_QUOTES, "UTF-8"); ?></textarea></td></tr>
                        </table> 
                    </fieldset>
                <?php } ?>

                <fieldset style="width: 50%"> <legend>بيانات التوريد</legend>
                    <table width="100%">
                        <tr><td><b>جهة التوريد</td> <td><?php selectView_for_edit("input_dir", "Dir_NM", getName("device", "Dir_ID", "Device_ID", $Device_ID)) ?></td></tr>
                        <tr><td><b>تاريخ التوريد</td><td> <input type="date" name="Input_Date" value=<?php echo getName("device", "Input_Date", "Device_ID", $Device_ID); ?>> </td> </tr>
                        <tr><td><b>رقم الممارسة</td><td><input type="text" name="Practice_NO" value="<?php echo getName("device", "Practice_NO", "Device_ID", $Device_ID); ?>"></td></tr>
                        <tr><td><b>الفئة</td> <td><?php selectView_onChange_for_edit("device_type", "Type_NM", $Type_ID) ?></td></tr>
                        <tr><td><b>الماركة و الموديل</td><td id="model"><?php selectView_for_edit("device_model", "Model_NM", $Model_ID, $Type_ID) ?></td></tr>
                        <tr><td><b>رقم سند 1 مخازن</td><td><input type="text"  name="NO_1_Store" value="<?php echo getName("device", "NO_1_Store", "Device_ID", $Device_ID); ?>"></td></tr>
                        <tr><td><b>رقم سند 2 مخازن</td><td><input type="text"  name="NO_2_Store" value="<?php echo getName("device", "NO_2_Store", "Device_ID", $Device_ID); ?>"></td></tr>
                        <tr><td><b> مرفق سند الصرف</td><td><input type="file" name="Input_PDF" > </td> </tr>
                        <tr><td><b>الشركة القائمة بالصيانة</td><td><?php selectView_for_edit("Maintainance_CO", "Maintainance_CO_NM", getName("device", "Maintainance_CO_ID", "Device_ID", $Device_ID)) ?></td></tr>
                        <tr><td><b>رقم مسلسل الجهاز</td><td><input type="text"  name="Serial_NO" value="<?php echo getName("device", "Serial_NO", "Device_ID", $Device_ID); ?>"></td></tr>
                        <tr><td><b>رقم مسلسل الشاشة </td><td><input type="text"  name="Screen_NO" value="<?php echo getName("device", "Screen_NO", "Device_ID", $Device_ID); ?>" placeholder="يرجى التغيير فى حالة حاسب شخصى فقط"></td></tr>
                        <tr><td><b>تعديل ملاحظة التوريد الحالية</b></td><td><textarea name="Supply_Notes" rows="4" cols="40" maxlength="2000"><?php echo htmlspecialchars(getName("device", "Notes", "Device_ID", $Device_ID), ENT_QUOTES, "UTF-8"); ?></textarea><br><small>الحفظ يعدّل الملاحظة الحالية للجهاز ولا يضيف ملاحظة أو سجلًا جديدًا.</small></td></tr>
                        <tr><td><input type="hidden" name="Input_PDF" value="<?php echo getName("device", "Input_PDF", "Device_ID", $Device_ID); ?>"></td> <tr>
                    </table>
                </fieldset>

                <fieldset style="width: 50%">
                    <legend>كل الملاحظات السابقة على الجهاز</legend>
                    <div id="device_notes_history" data-serial-no="<?php echo htmlspecialchars($CurrentSerialNo, ENT_QUOTES, "UTF-8"); ?>">جاري تحميل الملاحظات...</div>
                    <p><a href="../../device_notes.php?Serial_NO=<?php echo rawurlencode($CurrentSerialNo); ?>">تعديل ملاحظات كل الحركات السابقة</a></p>
                </fieldset>

                <br>
                <table>
                    <tr>                   
                        <td><input type="submit" name="save_update" value ="حفظ" align="top" onclick="return confirm('تأكيد');"> </td>
                    </tr>       
                </table>                          
            </form>

            <?php
        } elseif (isset($_POST["save_update"])) {
            $Device_ID = $_POST["Device_ID"];
            $oldDeviceRecord = activityLogReadRecord("device", $Device_ID);

            $Dir_NM = filter_var($_POST["Dir_NM"], FILTER_SANITIZE_STRING);
            $Dir_ID = getID("input_dir", "Dir_ID", "Dir_NM", $Dir_NM);

            $Input_Date = filter_var($_POST["Input_Date"], FILTER_SANITIZE_STRING);
            $Practice_NO = filter_var($_POST["Practice_NO"], FILTER_SANITIZE_STRING);
            $Type_ID = filter_var($_POST["Type_ID"], FILTER_SANITIZE_NUMBER_INT);
            if (!isAllowedDeviceType($Type_ID, false)) {
                http_response_code(400);
                die("الفئة المختارة غير تابعة لمنظومة الأجهزة.");
            }
            if (isset($_POST["Model_ID"])) {
                $Model_ID = filter_var($_POST["Model_ID"], FILTER_SANITIZE_NUMBER_INT);
            } else {
                $Model_NM = filter_var($_POST["Model_NM"], FILTER_SANITIZE_STRING);
                $Model_ID = return_Device_Model_ID($Model_NM, $Type_ID);
            }
            if (!isAllowedDeviceModel($Model_ID, $Type_ID, false)) {
                http_response_code(400);
                die("الموديل المختار غير تابع لمنظومة الأجهزة أو لا يطابق الفئة المختارة.");
            }
//
            $NO_1_Store = filter_var($_POST["NO_1_Store"], FILTER_SANITIZE_STRING);
            $NO_2_Store = filter_var($_POST["NO_2_Store"], FILTER_SANITIZE_STRING);
            $Maintainance_CO_NM = isset($_POST["Maintainance_CO_NM"]) ? trim(filter_var($_POST["Maintainance_CO_NM"], FILTER_SANITIZE_STRING)) : "";
            $Maintainance_CO_ID = ($Maintainance_CO_NM !== "") ? getID("Maintainance_CO", "Maintainance_CO_ID", "Maintainance_CO_NM", $Maintainance_CO_NM) : null;
            $Maintainance_CO_SQL = ($Maintainance_CO_ID !== null && $Maintainance_CO_ID !== "" && (int) $Maintainance_CO_ID > 0)
                ? "'" . (int) $Maintainance_CO_ID . "'"
                : "NULL";
            if ($Maintainance_CO_SQL === "NULL") {
                require_once "../../../../config/save_success.php";
                ensureDeviceMaintenanceNullable();
            }
            $Serial_NO = filter_var($_POST["Serial_NO"], FILTER_SANITIZE_STRING);
            $Screen_NO = filter_var($_POST["Screen_NO"], FILTER_SANITIZE_STRING);
            if (isset($_POST["Supply_Notes"]) && is_string($_POST["Supply_Notes"])) {
                $NotesText = trim($_POST["Supply_Notes"]);
                $CurrentNotes = getName("device", "Notes", "Device_ID", $Device_ID);
                if ($NotesText === "" && trim((string) $CurrentNotes) !== "") {
                    die("لا يمكن مسح الملاحظة من هذا النموذج.");
                }
                $Notes = mysql_real_escape_string($NotesText);
            } else {
                $Notes = mysql_real_escape_string(getName("device", "Notes", "Device_ID", $Device_ID));
            }

            if (!empty($_FILES['Input_PDF']['name'])) {
                $filename = generateRandomString();
                $extenision = strtolower(pathinfo($_FILES['Input_PDF']['name'], PATHINFO_EXTENSION));
                /* ===> */ $Input_PDF = "config/attachments/input_pdf/" . $filename . "." . $extenision;

                if (move_uploaded_file($_FILES['Input_PDF']['tmp_name'], "../../../../" . $Input_PDF)) {
                    echo " تم رفع الملف : " . basename($_FILES['Input_PDF']['name']) . "<br>";
                } else {
                    die("مشكلة فى تحميل الاخطار ");
                }
            } else {
                /* ===> */ $Input_PDF = $_POST["Input_PDF"];
            }

            $sql = "update device set Dir_ID='$Dir_ID',Type_ID='$Type_ID',Model_ID='$Model_ID',Serial_NO='$Serial_NO',Practice_NO='$Practice_NO',Input_Date='$Input_Date',NO_1_Store='$NO_1_Store',NO_2_Store='$NO_2_Store',Input_PDF='$Input_PDF',Screen_NO='$Screen_NO',"
                    . "Maintainance_CO_ID=$Maintainance_CO_SQL,Notes='$Notes' WHERE Device_ID=$Device_ID";
            $result = mysql_query($sql);
            if (!$result) {
                die("Database access failed: " . mysql_error());
            }
            echo 'تم تعديل  بيانات التوريد بنجاح' . "<br>";


            if (isset($_POST["state"])) {

                $Output_Date = filter_var($_POST["Output_Date"], FILTER_SANITIZE_STRING);
                $OUT_NO_1_Store = filter_var($_POST["OUT_NO_1_Store"], FILTER_SANITIZE_STRING);
                $OUT_NO_2_Store = filter_var($_POST["OUT_NO_2_Store"], FILTER_SANITIZE_STRING);
                if (isset($_POST["Dir1_ID"])) {
                    $Dir1_ID = filter_var($_POST["Dir1_ID"], FILTER_SANITIZE_NUMBER_INT);
                } else {
                    $Dir1_NM = filter_var($_POST["Dir1_NM"], FILTER_SANITIZE_STRING);
                    $Dir1_ID = getID("dir1_output", "Dir1_ID", "Dir1_NM", $Dir1_NM);
                }
                $Dir2_NM = filter_var($_POST["Dir2_NM"], FILTER_SANITIZE_STRING);
                $Dir2_ID = return_dir2_ID($Dir2_NM, $Dir1_ID);

                if (!empty($_FILES['Output_PDF']['name'])) {
                    $filename = generateRandomString();
                    $extenision = strtolower(pathinfo($_FILES['Output_PDF']['name'], PATHINFO_EXTENSION));
                    /* ===> */ $Output_PDF = "config/attachments/output_pdf/" . $filename . "." . $extenision;

                    if (move_uploaded_file($_FILES['Output_PDF']['tmp_name'], "../../../../" . $Output_PDF)) {
                        echo " تم رفع الملف : " . basename($_FILES['Output_PDF']['name']) . "<br>";
                    } else {
                        die("مشكلة فى تحميل الاخطار ");
                    }
                } else {
                    /* ===> */ $Output_PDF = $_POST["Output_PDF"];
                }

                if (isset($_POST["Output_Notes"]) && is_string($_POST["Output_Notes"])) {
                    $OutputNotesText = trim($_POST["Output_Notes"]);
                    $CurrentOutputNotes = getName("output", "Notes", "Device_ID", $Device_ID);
                    if ($OutputNotesText === "" && trim((string) $CurrentOutputNotes) !== "") {
                        die("لا يمكن مسح ملاحظة الصرف من هذا النموذج.");
                    }
                    $OutputNotes = mysql_real_escape_string($OutputNotesText);
                } else {
                    $OutputNotes = mysql_real_escape_string(getName("output", "Notes", "Device_ID", $Device_ID));
                }

                    $outputRecordId = (int) getName("output", "Output_ID", "Device_ID", $Device_ID);
                    $oldOutputRecord = activityLogReadRecord("output", $outputRecordId);
                    $sql = "update output set Output_Date='$Output_Date',Output_PDF='$Output_PDF',OUT_NO_1_Store='$OUT_NO_1_Store',OUT_NO_2_Store='$OUT_NO_2_Store',Dir1_ID='$Dir1_ID',Dir2_ID='$Dir2_ID',Notes='$OutputNotes' WHERE Device_ID=$Device_ID";
                $result = mysql_query($sql);
                if (!$result) {
                    die("Database access failed: " . mysql_error());
                }
                $sql = "update device set Dir1_ID='$Dir1_ID',Dir2_ID='$Dir2_ID' WHERE Device_ID=$Device_ID";
                $result = mysql_query($sql);
                if (!$result) {
                    die("Database access failed: " . mysql_error());
                }
                writeActivityLog(
                    "update",
                    "output",
                    $outputRecordId,
                    "تم تعديل سجل صرف الجهاز",
                    $oldOutputRecord,
                    activityLogReadRecord("output", $outputRecordId),
                    $Device_ID
                );
                writeActivityLog(
                    "update",
                    "device",
                    $Device_ID,
                    "تم تعديل بيانات توريد الجهاز وموقعه الحالي",
                    $oldDeviceRecord,
                    activityLogReadRecord("device", $Device_ID),
                    $Device_ID
                );
                
                echo 'تم تعديل  بيانات الصرف بنجاح' . "<br>";
            }
            if (!isset($_POST["state"])) {
                writeActivityLog(
                    "update",
                    "device",
                    $Device_ID,
                    "تم تعديل بيانات توريد الجهاز",
                    $oldDeviceRecord,
                    activityLogReadRecord("device", $Device_ID),
                    $Device_ID
                );
            }
            
            $q = "SELECT Device_ID,Dir_ID,Type_ID,Model_ID,Serial_NO,Practice_NO,Input_Date,NO_1_Store,NO_2_Store,Input_PDF,Screen_NO,Maintainance_CO_ID,state,Dir1_ID,Dir2_ID,Notes FROM device WHERE Device_ID = '$Device_ID'";
            displayAllDeviceTable($q,"edit");
        }
        ?>




        <script type="text/javascript">

            function loadDeviceNoteHistory(serialNo) {
                var history = document.getElementById("device_notes_history");
                if (!history || !serialNo) {
                    return;
                }
                var request = new XMLHttpRequest();
                request.onreadystatechange = function () {
                    if (this.readyState === 4) {
                        if (this.status === 200) {
                            history.innerHTML = this.responseText;
                        } else {
                            history.textContent = "تعذر تحميل الملاحظات السابقة: " + this.responseText;
                        }
                    }
                };
                request.open("GET", "../../../../config/device_note_history.php?Serial_NO=" + encodeURIComponent(serialNo), true);
                request.send();
            }

            var deviceNotesHistory = document.getElementById("device_notes_history");
            if (deviceNotesHistory) {
                loadDeviceNoteHistory(deviceNotesHistory.getAttribute("data-serial-no"));
                var serialInput = document.querySelector("input[name='Serial_NO']");
                if (serialInput) {
                    serialInput.addEventListener("change", function () {
                        loadDeviceNoteHistory(this.value);
                    });
                }
            }

            function SelectDir2() {
                var Dir1_ID = document.getElementById("Dir1_ID").value;
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("dir2").innerHTML = xmlhttp.responseText;
                    }
                };
                xmlhttp.open("GET", "../../../../config/step2Select.php?Dir1_ID=" + Dir1_ID, true);
                xmlhttp.send();
            }


            function SelectModel() {
                var Type_ID = document.getElementById("Type_ID").value;
                var xmlhttp1 = new XMLHttpRequest();
                xmlhttp1.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("model").innerHTML = xmlhttp1.responseText;

                    }
                };

                xmlhttp1.open("GET", "../../../../config/step2Select.php?Type_ID=" + Type_ID, true);
                xmlhttp1.send();
            }
            function Select_SerialNo() {

            }

        </script>
        <footer id="pageFooter">
            <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>         
            <p  align="center" >جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى  2025 &copy;</p> 
        </footer>
    <script src="../../../../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>
</html>