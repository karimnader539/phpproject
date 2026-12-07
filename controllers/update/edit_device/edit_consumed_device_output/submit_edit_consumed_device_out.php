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
    <body  dir="rtl">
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
                    <li><a href="../../../../index.php" >الصفحة الرئيسية</a></li>

                    <li><a href="../../../../views/logout.php" style="position: absolute;left: 25px;" >تسجيل الخروج</a></li>
                </ul>
            </nav>
        </header>
        <?php
        if (isset($_POST["upadte_consumed_out"])) {
            $Output_ID = $_POST["Output_ID"];
            $Type_ID = getName("consumed_output", "Type_ID", "Output_ID", $Output_ID);
            $Model_ID = getName("consumed_output", "Model_ID", "Output_ID", $Output_ID);
            $Dir1_ID = getName("consumed_output", "Dir1_ID", "Output_ID", $Output_ID);
            $Dir2_ID = getName("consumed_output", "Dir2_ID", "Output_ID", $Output_ID);
            ?>
            <form class="form_output2"  action="submit_edit_consumed_device_out.php" method ="post" DIR="rtl" enctype="multipart/form-data">
                <input type="hidden" name="Output_ID" value="<?php echo $Output_ID; ?>">
                <input type="hidden" name="Old_Quantity" value="<?php echo getName("consumed_output", "Quantity_Output", "Output_ID", $Output_ID); ?>">

                <fieldset style="width: 50%"><legend>بيانات الصرف</legend>
                    <table width="100%">
                        <tr><td><b>تاريخ الصرف </td><td> <input type="date" name="Output_Date" value=<?php echo getName("consumed_output", "Output_Date", "Output_ID", $Output_ID); ?>> </td> </tr>
                        <tr><td><b>الجهة الرئيسية</td> <td><?php selectView_onChange_for_edit("dir1_output", "Dir1_NM", $Dir1_ID) ?> </td></tr>
                        <tr><td><b>الجهة الفرعية</td><td id="dir2"><?php selectView_for_edit("dir2_output", "Dir2_NM", $Dir2_ID, $Dir1_ID) ?></td></tr>
                        <tr><td><b>سند رقم  1 مخازن</td><td><input type="text" size="5" name="OUT_NO_1_Store" value="<?php echo getName("consumed_output", "OUT_NO_1_Store", "Output_ID", $Output_ID); ?>"></td></tr>
                        <tr><td><b>سند رقم 2 مخازن</td><td><input type="text" size="5" name="OUT_NO_2_Store" value="<?php echo getName("consumed_output", "OUT_NO_2_Store", "Output_ID", $Output_ID); ?>"></td></tr>
                        <tr><td><b>  مرفق سند الصرف</td><td><input type="file" name="Output_PDF" > </td> </tr>
                        <tr><td><b>الفئة</td> <td><?php selectView_onChange_for_edit("device_type", "Type_NM", $Type_ID) ?></td></tr>
                        <tr><td><b>الماركة و الموديل</td><td id="model"><?php selectView_for_edit("device_model", "Model_NM", $Model_ID, $Type_ID) ?></td></tr>
                        <tr><td><b>الكمية</b></td><td><input type="text" name="Quantity" value="<?php echo getName("consumed_output", "Quantity_Output", "Output_ID", $Output_ID); ?>"></td></tr>
                        <tr><td><input type="hidden" name="Output_PDF" value="<?php echo getName("consumed_output", "Output_PDF", "Output_ID", $Output_ID); ?>"></td> <tr>
                    </table> 
                </fieldset>

                <br>
                <table>
                    <tr>                   
                        <td><input type="submit" name="save_update" value ="حفظ" align="top" onclick="return confirm('تأكيد');"> </td>
                        <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                        <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                        <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
                        <td><input type="submit" name="delete" value ="حذف التسجيل" align="top" onclick="return confirm('تأكيد الحذف');"> </td>
                    </tr>       
                </table>                          
            </form>

            <?php
        } elseif (isset($_POST["save_update"])) {
            $Output_ID = $_POST["Output_ID"];
            $oldConsumedOutputRecord = activityLogReadRecord("consumed_output", $Output_ID);
            $OUT_NO_1_Store = filter_var($_POST["OUT_NO_1_Store"], FILTER_SANITIZE_STRING);
            $OUT_NO_2_Store = filter_var($_POST["OUT_NO_2_Store"], FILTER_SANITIZE_STRING);
            $Output_Date = filter_var($_POST["Output_Date"], FILTER_SANITIZE_STRING);
            if (isset($_POST["Dir1_ID"])) {
                $Dir1_ID = filter_var($_POST["Dir1_ID"], FILTER_SANITIZE_NUMBER_INT);
            } else {
                $Dir1_NM = filter_var($_POST["Dir1_NM"], FILTER_SANITIZE_STRING);
                $Dir1_ID = getID("dir1_output", "Dir1_ID", "Dir1_NM", $Dir1_NM);
            }
            $Dir2_NM = filter_var($_POST["Dir2_NM"], FILTER_SANITIZE_STRING);
            $Dir2_ID = return_dir2_ID($Dir2_NM, $Dir1_ID);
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
            $Quantity = filter_var($_POST["Quantity"], FILTER_SANITIZE_NUMBER_INT);
            $Remain_Quantity = $Quantity;
            $Old_Quantity = filter_var($_POST["Old_Quantity"], FILTER_SANITIZE_NUMBER_INT);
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
            $sql = "update consumed_output set OUT_NO_1_Store='$OUT_NO_1_Store',OUT_NO_2_Store='$OUT_NO_2_Store',Output_PDF='$Output_PDF',Output_Date='$Output_Date',Dir1_ID='$Dir1_ID',Dir2_ID='$Dir2_ID',Type_ID='$Type_ID',Model_ID='$Model_ID',Quantity_Output='$Quantity',Remain_Quantity='$Quantity' WHERE Output_ID=$Output_ID";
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
                $Quantity = $row_data[0] + $Old_Quantity - $Quantity;
                $Consumed_Device_ID = $row_data[1];
                $sql = "update consumed_store set Quantity = '$Quantity' WHERE Consumed_Device_ID='$Consumed_Device_ID' ";
                $result = mysql_query($sql);
                if (!$result) {
                    die("Database access failed: " . mysql_error());
                }
                echo '<br>' . 'تم تعديل عدد الصنف فى المخزن  ' . "<br>";
            }

            writeActivityLog("update", "consumed_output", $Output_ID, "تم تعديل سجل صرف المستهلك", $oldConsumedOutputRecord, activityLogReadRecord("consumed_output", $Output_ID));
            echo 'تم تعديل  بيانات التوريد بنجاح' . "<br>";
        } elseif (isset($_POST["delete"])) {
            $Output_ID = $_POST["Output_ID"];
            $oldConsumedOutputRecord = activityLogReadRecord("consumed_output", $Output_ID);

            $Quantity_Output = getName("consumed_output", "Quantity_Output", "Output_ID", $Output_ID);

            $Type_ID = getName("consumed_output", "Type_ID", "Output_ID", $Output_ID);
            $Model_ID = getName("consumed_output", "Model_ID", "Output_ID", $Output_ID);
            $Dir1_ID = getName("consumed_output", "Dir1_ID", "Output_ID", $Output_ID);
            $Dir2_ID = getName("consumed_output", "Dir2_ID", "Output_ID", $Output_ID);
//==================================================================================
            $dir_3ohda_condition = " Model_ID='$Model_ID' AND Type_ID='$Type_ID' AND Dir1_ID='$Dir1_ID' AND Dir2_ID='$Dir2_ID' ";
            $sql = "select Quantity from consumed_dir_3ohda where $dir_3ohda_condition ";
            $result = mysql_query($sql);
            if (!$result) {
                die("Database access failed: " . mysql_error());
            }
            $row_data = mysql_fetch_row($result);
            $dir_3ohda_Quantity = $row_data[0] - $Quantity_Output;
            if ($dir_3ohda_Quantity < 0) {
            $dir_3ohda_Quantity=0;
            }
            $sql = "update consumed_dir_3ohda set Quantity = '$dir_3ohda_Quantity' WHERE  $dir_3ohda_condition";
            $result = mysql_query($sql);
            if (!$result) {
                die("Database access failed: " . mysql_error());
                }
            echo '<h4>' . 'تم تعديل عدد الصنف فى عهدة الجهة ' . '</h4>';
//==================================================================================
            $store_condition = "Model_ID='$Model_ID' AND Type_ID='$Type_ID' ";
            $sql = "select Quantity from consumed_store where $store_condition ";
            $result = mysql_query($sql);
            if (!$result) {
                die("Database access failed: " . mysql_error());
            }
            $row_data = mysql_fetch_row($result);
            $old_store_Quantity = $row_data[0];
            $new_store_Quantity = $old_store_Quantity + $Quantity_Output;
            $sql = "update consumed_store set Quantity='$new_store_Quantity' where $store_condition ";
            $result = mysql_query($sql);
            if (!$result) {
                die("Database access failed: " . mysql_error());
            }
            echo '<h4>' . 'تم تعديل  الكمية فى المخزن' . '</h4>';
//==================================================================================
            $sql = "delete from consumed_output  where Output_ID=$Output_ID";
            $result = mysql_query($sql);
            if (!$result) {
                die("Database access failed: " . mysql_error());
            }
            writeActivityLog("delete", "consumed_output", $Output_ID, "تم حذف سجل صرف المستهلك", $oldConsumedOutputRecord, null);
            echo '<h4>' . 'تم حذف التسجيل بنجاح' . '</h4>';
        }
        ?>
        <script type="text/javascript">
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
            <p  align="center" >جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى  2025 &copy;</p> 
        </footer>
    <script src="../../../../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>
</html>