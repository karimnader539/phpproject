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
    <link href="../../../../config/_css/select_consumed.css?v=20261201_v5" rel="stylesheet" media="screen">
</head>

<body dir="rtl">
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
                $condition .= " AND item_scope = 'consumable' AND Type_ID IN (SELECT Type_ID FROM device_type WHERE item_scope = 'consumable' AND is_active = 1)";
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
                $sql = "select $attribute from $table WHERE item_scope = 'consumable' AND is_active = 1 ORDER BY $attribute ASC";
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
                <li><a href="../../../../index.php">الصفحة الرئيسية</a></li>
                <li><a href="../../../../views/logout.php" style="position: absolute;left: 25px;">تسجيل الخروج</a></li>
            </ul>
        </nav>
    </header>
    <?php
        if (isset($_POST["update_consumed"])) {
            $Device_ID = $_POST["Device_ID"];
            $Type_ID = getName("consumed_device", "Type_ID", "Device_ID", $Device_ID);
            $Model_ID = getName("consumed_device", "Model_ID", "Device_ID", $Device_ID);
            ?>
    <form class="form_output2" action="submit_edit_consumed_device.php" method="post" DIR="rtl" enctype="multipart/form-data">
        <input type="hidden" name="Device_ID" value="<?php echo $Device_ID; ?>">
        <input type="hidden" name="Old_Quantity"
            value="<?php echo getName("consumed_device", "Quantity", "Device_ID", $Device_ID); ?>">

        <fieldset style="width: 50%">
            <legend>بيانات التوريد</legend>
            <table width="100%">
                <tr>
                    <td><b>جهة التوريد</td>
                    <td><?php selectView_for_edit("input_dir", "Dir_NM", getName("consumed_device", "Dir_ID", "Device_ID", $Device_ID)) ?>
                    </td>
                </tr>
                <tr>
                    <td><b>تاريخ التوريد</td>
                    <td> <input type="date" name="Input_Date"
                            value=<?php echo getName("consumed_device", "Input_Date", "Device_ID", $Device_ID); ?>>
                    </td>
                </tr>
                <tr>
                    <td><b>رقم الممارسة</td>
                    <td><input type="text" name="Practice_NO"
                            value="<?php echo getName("consumed_device", "Practice_NO", "Device_ID", $Device_ID); ?>">
                    </td>
                </tr>
                <tr>
                    <td><b>الفئة</td>
                    <td><?php selectView_onChange_for_edit("device_type", "Type_NM", $Type_ID) ?></td>
                </tr>
                <tr>
                    <td><b>الماركة و الموديل</td>
                    <td id="model"><?php selectView_for_edit("device_model", "Model_NM", $Model_ID, $Type_ID) ?></td>
                </tr>
                <tr>
                    <td><b>رقم سند 1 مخازن</td>
                    <td><input type="text" name="NO_1_Store"
                            value="<?php echo getName("consumed_device", "NO_1_Store", "Device_ID", $Device_ID); ?>">
                    </td>
                </tr>
                <tr>
                    <td><b>رقم سند 2 مخازن</td>
                    <td><input type="text" name="NO_2_Store"
                            value="<?php echo getName("consumed_device", "NO_2_Store", "Device_ID", $Device_ID); ?>">
                    </td>
                </tr>
                <tr>
                    <td><b> مرفق سند الصرف</td>
                    <td><input type="file" name="Input_PDF"> </td>
                </tr>

                <tr>
                    <td><b>الشركة القائمة بالصيانة</td>
                    <td><?php selectView_for_edit("Maintainance_CO", "Maintainance_CO_NM", getName("consumed_device", "Maintainance_CO_ID", "Device_ID", $Device_ID)) ?>
                    </td>
                </tr>
                <tr>
                    <td><b>الوحدة</b></td>
                    <?php $currentUnit = getName("consumed_device", "Unit", "Device_ID", $Device_ID); ?>
                    <td><select name="unit">
                            <option value="بالعدد"<?php echo ($currentUnit == "بالعدد" ? " selected" : ""); ?>>بالعدد</option>
                            <option value="بالمتر"<?php echo ($currentUnit == "بالمتر" ? " selected" : ""); ?>>بالمتر</option>
                        </select></td>
                </tr>
                <tr>
                    <td><b>عدد الوحدات</b></td>
                    <td><input type="text" name="devices_num"
                            value="<?php echo getName("consumed_device", "Quantity", "Device_ID", $Device_ID); ?>"></td>
                </tr>
                <tr>
                    <td><input type="hidden" name="Input_PDF"
                            value="<?php echo getName("consumed_device", "Input_PDF", "Device_ID", $Device_ID); ?>">
                    </td>
                <tr>
            </table>
        </fieldset>

        <br>
        <table>
            <tr>
                <td><input type="submit" name="save_update" value="حفظ" align="top" onclick="return confirm('تأكيد');">
                </td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                </td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                </td>
                <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                </td>

                <td><input type="submit" name="delete" value="حذف التسجيل" align="top"
                        onclick="return confirm('تأكيد الحذف');"> </td>
            </tr>
        </table>
    </form>

    <?php
        } elseif (isset($_POST["save_update"])) {
            $Device_ID = $_POST["Device_ID"];
            $oldConsumedDeviceRecord = activityLogReadRecord("consumed_device", $Device_ID);
            $Dir_NM = filter_var($_POST["Dir_NM"], FILTER_SANITIZE_STRING);
            $Dir_ID = getID("input_dir", "Dir_ID", "Dir_NM", $Dir_NM);
            $Input_Date = filter_var($_POST["Input_Date"], FILTER_SANITIZE_STRING);
            $Practice_NO = filter_var($_POST["Practice_NO"], FILTER_SANITIZE_STRING);
            $Type_ID = filter_var($_POST["Type_ID"], FILTER_SANITIZE_NUMBER_INT);
            if (!isAllowedConsumedDeviceType($Type_ID, false)) {
                http_response_code(400);
                die("الفئة المختارة غير تابعة لمنظومة المستهلكات.");
            }
            if (isset($_POST["Model_ID"])) {
                $Model_ID = filter_var($_POST["Model_ID"], FILTER_SANITIZE_NUMBER_INT);
            } else {
                $Model_NM = filter_var($_POST["Model_NM"], FILTER_SANITIZE_STRING);
                $Model_ID = return_Consumed_Model_ID($Model_NM, $Type_ID);
            }
            if (!isAllowedConsumedModel($Model_ID, $Type_ID, false)) {
                http_response_code(400);
                die("الموديل المختار غير تابع لمنظومة المستهلكات أو لا يطابق الفئة المختارة.");
            }
            $devices_num = filter_var($_POST["devices_num"], FILTER_SANITIZE_NUMBER_INT);
            $Old_Quantity = filter_var($_POST["Old_Quantity"], FILTER_SANITIZE_NUMBER_INT);
            $Quantity = $devices_num;
            $Unit = filter_var($_POST["unit"], FILTER_SANITIZE_STRING);

            $NO_1_Store = filter_var($_POST["NO_1_Store"], FILTER_SANITIZE_STRING);
            $NO_2_Store = filter_var($_POST["NO_2_Store"], FILTER_SANITIZE_STRING);
            $Maintainance_CO_NM = filter_var($_POST["Maintainance_CO_NM"], FILTER_SANITIZE_STRING);
            $Maintainance_CO_ID = getID("Maintainance_CO", "Maintainance_CO_ID", "Maintainance_CO_NM", $Maintainance_CO_NM);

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

            $sql = "update consumed_device set Dir_ID='$Dir_ID',Type_ID='$Type_ID',Model_ID='$Model_ID',Practice_NO='$Practice_NO',Input_Date='$Input_Date',NO_1_Store='$NO_1_Store',NO_2_Store='$NO_2_Store',Input_PDF='$Input_PDF',state='0',"
                    . "Maintainance_CO_ID='$Maintainance_CO_ID',Quantity='$Quantity',Unit='$Unit' WHERE Device_ID=$Device_ID";
            $result = mysql_query($sql);
            if (!$result) {
                die("Database access failed: " . mysql_error());
            }
            if ($Old_Quantity != $Quantity) {
                $store_condition = " Model_ID='$Model_ID' AND Type_ID='$Type_ID' ";
                $sql = "select Quantity,Consumed_Device_ID from consumed_store where $store_condition ";
                $result = mysql_query($sql);
                if (!$result) {
                    die("Database access failed: " . mysql_error());
                }
                $row_data = mysql_fetch_row($result);

                $Quantity = $row_data[0] + $Quantity - $Old_Quantity;
                $Consumed_Device_ID = $row_data[1];
                $sql = "update consumed_store set Quantity = '$Quantity' WHERE Consumed_Device_ID='$Consumed_Device_ID' ";
                $result = mysql_query($sql);
                if (!$result) {
                    die("Database access failed: " . mysql_error());
                }
                echo '<br>' . 'تم تعديل عدد الصنف فى المخزن  ' . "<br>";
            }
            writeActivityLog("update", "consumed_device", $Device_ID, "تم تعديل سجل توريد المستهلك", $oldConsumedDeviceRecord, activityLogReadRecord("consumed_device", $Device_ID));
            echo 'تم تعديل  بيانات التوريد بنجاح' . "<br>";
        } elseif (isset($_POST["delete"])) {
            $Device_ID = $_POST["Device_ID"];
            $oldConsumedDeviceRecord = activityLogReadRecord("consumed_device", $Device_ID);
            $record_Quantity = getName("consumed_device", "Quantity", "Device_ID", $Device_ID);
            $Type_ID = getName("consumed_device", "Type_ID", "Device_ID", $Device_ID);
            $Model_ID = getName("consumed_device", "Model_ID", "Device_ID", $Device_ID);
            $Unit = getName("consumed_device", "Unit", "Device_ID", $Device_ID);

            $store_condition = " Model_ID='$Model_ID' AND Type_ID='$Type_ID' AND Unit='$Unit' ";
            $sql = "select Quantity from consumed_store where $store_condition ";
            $result = mysql_query($sql);
            if (!$result) {
                die("Database access failed: " . mysql_error());
            }
            $row_data = mysql_fetch_row($result);
            $old_store_Quantity = $row_data[0];
            $new_store_Quantity = $old_store_Quantity - $record_Quantity;

            $sql = "update consumed_store set Quantity='$new_store_Quantity' where $store_condition ";
            $result = mysql_query($sql);
            if (!$result) {
                die("Database access failed: " . mysql_error());
            }
            echo '<h4>' . 'تم تعديل  الكمية فى المخزن' . '</h4>';

            $sql = "delete from consumed_device  where Device_ID=$Device_ID";
            $result = mysql_query($sql);
            if (!$result) {
                die("Database access failed: " . mysql_error());
            }
            writeActivityLog("delete", "consumed_device", $Device_ID, "تم حذف سجل توريد المستهلك", $oldConsumedDeviceRecord, null);
            echo '<h4>' . 'تم حذف التسجيل' . '</h4>';
        }
        ?>
    <script type="text/javascript">
        function SelectModel() {
            var Type_ID = document.getElementById("Type_ID").value;
            if (!Type_ID) {
                document.getElementById("model").innerHTML = "<select name='Model_ID' id='Model_ID'><option value=''>اختر موديل المستهلك</option></select>";
                return;
            }
            var xmlhttp = new XMLHttpRequest();
            xmlhttp.onreadystatechange = function () {
                if (this.readyState == 4 && this.status == 200) {
                    document.getElementById("model").innerHTML = xmlhttp.responseText;
                }
            };
            xmlhttp.open("GET", "../../../../config/step2Select.php?Type_ID=" + Type_ID + "&state=Model&consumed=1", true);
            xmlhttp.send();
        }
        function Select_SerialNo() {}
    </script>
    <footer id="pageFooter">
        <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>
        <p align="center">جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى 2025 &copy;</p>
    </footer>
    <script src="../../../../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>

</html>