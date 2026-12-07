<?php
session_start();
if (!isset($_SESSION['3ohda_userstate']) || !in_array($_SESSION['3ohda_userstate'], array("admin", "dataEntry"), true)) {
    http_response_code(403);
    die("نقل العهدة متاح للمدير ومدخل البيانات فقط.");
}
if (isset($_POST["deleteOut2_consumed_device"]) && $_SESSION['3ohda_userstate'] !== "admin") {
    http_response_code(403);
    die("حذف العهدة المستهلكة متاح للمدير فقط.");
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Entry_Form</title>
    <style type="text/css">
    select {
        width: 300px
    }

    fieldset {
        background: #f1f1f1;
        border: 1px solid #ccc;
        padding: 10px;

    }

    legend {
        background: #f1f1f1;
        border: 1px solid #ccc;
        padding: 10px;
    }

    body {
        font-family: Arial, Tahoma;
    }
    </style>
    <link href="../../../config/_css/select_consumed.css?v=20261201_v5" rel="stylesheet" media="screen">

</head>

<body dir="rtl">

    <!-- =================================================== -->
    <?php
        require_once "../../../config/connect.php";
        require_once "../../../config/used_functions.php";
        require_once "../../../config/activity_logger.php";

        function selectView_onChange_out2($table, $attribute) {

            echo "<select name='Dir1_ID' id='Dir1_ID' onchange='SelectDir2()' onclick='SelectDir2()'>";
            echo "<option value =''></option>";
            echo "<option value =3 > رئاسه القطاع </option>";
            echo "<option value =5 > ا.ع لرئاسه القوات </option>";
            echo "<option value =17 > ا.ع للامانه العامه</option>";
            echo "</select>";
        }

        function selectTransferDir1($recipientType, $selectName) {
            $result = mysql_query("SELECT Dir1_ID, Dir1_NM
                FROM dir1_output
                WHERE Dir1_ID IN (3, 5, 17)
                ORDER BY Dir1_NM");
            if (!$result) {
                die("Database access failed: " . mysql_error());
            }

            echo '<select name="' . htmlspecialchars($selectName, ENT_QUOTES, 'UTF-8') . '" id="' . htmlspecialchars($selectName, ENT_QUOTES, 'UTF-8')
                . '" onchange="loadTransferDir2(\'' . htmlspecialchars($recipientType, ENT_QUOTES, 'UTF-8') . '\')" required>';
            echo '<option value="">اختر الجهة الرئيسية</option>';
            while ($row = mysql_fetch_assoc($result)) {
                echo '<option value="' . (int) $row["Dir1_ID"] . '">' . htmlspecialchars($row["Dir1_NM"], ENT_QUOTES, 'UTF-8') . '</option>';
            }
            echo '</select>';
        }

//        echo '<pre>';
//        print_r($_POST);
//        echo '<pre>';

    if (isset($_POST["upadteOut2_device"])) {
        if ($_POST["upadteOut2_device"] == "نقل العهدة كاملة") {
            $header = "<h2>نقل العهدة كاملة من المستلم المحدد إلى المستلم الجديد:</h2>";
            $hidden_input2 = '<input type="hidden" name="upadteOut2_device" value="' . $_POST["upadteOut2_device"] . '">';
        } elseif ($_POST["upadteOut2_device"] == "نقل") {
            $Serial_NO = $_POST["Serial_NO"];
            $Device_ID = getName("device", "Device_ID", "Serial_NO", "$Serial_NO");

            $header = "<h2>نقل عهدة الجهاز :  " . $Serial_NO . " </h2>";
            $hidden_input1 = '<input type="hidden" name="Device_ID" value="' . $Device_ID . '">';
            $hidden_input2 = '<input type="hidden" name="upadteOut2_device" value="' . $_POST["upadteOut2_device"] . '">';
        } else {
            http_response_code(400);
            die("نوع نقل العهدة غير صحيح.");
        }
    }
        ?>
    <!-- =================================================== -->
    <header id="mainHeader">
        <img src="../../../config/_images/لوجو ألوان جديد.png" alt="شعار الأمن المركزي" class="main-logo">
        <p style=" font-size : 25pt; color : #2c56ba "><b>قطاع الأمن المركزى</b></p>
        <p style=" font-size : 15pt; padding-right: 20px">الادارة العامة لأمانة القطاع</p>
        <p style=" font-size : 15pt; padding-right: 20px"> ادارة تكنولوجيا المعلومات</p>

        <nav class="main-nav">
            <ul>
                <li><a href="../../../index.php">الصفحة الرئيسية</a></li>
                <li><a href="../../../views/logout.php" style="position: absolute;left: 25px;">تسجيل الخروج</a></li>
            </ul>
        </nav>
    </header>


    <?php 
        if (isset($_POST["deleteOut2_consumed_device"])) {
            $output_2_ID = $_POST["output_2_ID"];
            $oldConsumedOutput2Record = activityLogReadRecord("consumed_output2", $output_2_ID);
            $Quantity = getName("consumed_output2", "Quantity", "output_2_ID", $output_2_ID);
            $Type_ID = getName("consumed_output2", "Type_ID", "output_2_ID", $output_2_ID);
            $Model_ID = getName("consumed_output2", "Model_ID", "output_2_ID", $output_2_ID);
            $out2_receiver_ID = getName("consumed_output2", "out2_receiver_ID", "output_2_ID", $output_2_ID);
            $Dir1_ID = getName("out2_receiver", "Dir1_ID", "out2_receiver_ID", $out2_receiver_ID);
            $Dir2_ID = getName("out2_receiver", "Dir2_ID", "out2_receiver_ID", $out2_receiver_ID);
//==================================================================================
            $dir_3ohda_condition = " Model_ID='$Model_ID' AND Type_ID='$Type_ID' AND Dir1_ID='$Dir1_ID' AND Dir2_ID='$Dir2_ID' ";
            $sql = "select Quantity from consumed_dir_3ohda where $dir_3ohda_condition ";
            $result = mysql_query($sql);
            if (!$result) {
                die("Database access failed: " . mysql_error());
            }
            $row_data = mysql_fetch_row($result);
            $dir_3ohda_Quantity = $row_data[0] + $Quantity;

            $sql = "update  consumed_dir_3ohda set Quantity = $dir_3ohda_Quantity WHERE $dir_3ohda_condition ";
            $result = mysql_query($sql);
            if (!$result) {
                die("Database access failed: " . mysql_error());
            }
            echo '<h4>' . 'تم تعديل عدد الصنف فى عهدة الجهة ' . '</h4>';
//==================================================================================
            $sql = "delete from consumed_output2 where output_2_ID=$output_2_ID";
            $result = mysql_query($sql);
            if (!$result) {
                die("Database access failed: " . mysql_error());
            }
            writeActivityLog("delete", "consumed_output2", $output_2_ID, "تم حذف سجل تسليم المستهلك إلى المستلم", $oldConsumedOutput2Record, null);
            echo '<h4>' . 'تم حذف التسجيل' . '</h4>';
            goto footer;
        } else {
            echo $header;
        }

        ?>
    <br>

    <form action="submit_updatdeOut2.php" method="post" DIR="rtl" enctype="multipart/form-data">
        <?php
            if (isset($hidden_input1)) {
                echo $hidden_input1;
            }
            echo $hidden_input2;
            ?>
        <fieldset style="width: 50%">
            <legend>بيانات نقل العهدة</legend>
            <table width="100%">
            <?php if (isset($_POST["upadteOut2_device"]) && $_POST["upadteOut2_device"] == "نقل العهدة كاملة") { ?>
            <tr>
                <td><b>جهة المستلم القديم</b></td>
                <td><?php selectTransferDir1("old", "old_Dir1_ID"); ?></td>
            </tr>
            <tr>
                <td><b>الجهة الفرعية</b></td>
                <td id="old_dir2"><select name="old_Dir2_ID" id="old_Dir2_ID" disabled><option value="">اختر الجهة الرئيسية أولاً</option></select></td>
            </tr>
            <?php } ?>
                <?php if (isset($_POST["upadteOut2_device"]) && $_POST["upadteOut2_device"] == "نقل العهدة كاملة") { ?>
                <tr>
                    <td><b>المستلم القديم (منه العهدة)</b></td>
                    <td id="old_receiver"><select name="old_out2_receiver_ID" id="old_out2_receiver_ID" required disabled><option value="">اختر الجهة الفرعية أولاً</option></select></td>
                </tr>
                <tr>
                    <td colspan="2"><div id="transfer_devices">اختر المستلم القديم لعرض الأجهزة المسجلة على عهدته.</div></td>
                </tr>
                <?php } ?>
                <tr>
                    <td><b>جهة المستلم الجديد</b></td>
                    <td><?php selectTransferDir1("new", "Dir1_ID"); ?></td>
                </tr>
                <tr>
                    <td><b>الجهة الفرعية للمستلم الجديد</b></td>
                    <td id="dir2"><select name="Dir2_ID" id="Dir2_ID" disabled><option value="">اختر الجهة الرئيسية أولاً</option></select></td>
                </tr>
                <tr>
                    <td><b>المستلم الجديد (إليه العهدة)</b></td>
                    <td id="reciever_NM"><select></select></td>
                </tr>
                <tr>
                    <td><b>تاريخ الاستلام </td>
                    <td> <input type="date" name="OUT_2_DT"> </td>
                </tr>
                <tr>
                    <td><b>سند رقم 2 مخازن</td>
                    <td><input type="text" size="5" name="OUT_2_NO_2_Store" required></td>
                </tr>
                <tr>
                    <td><b> مرفق سند الاستلام</td>
                    <td><input type="file" name="OUT_2_PDF" data-optional="true"> </td>
                </tr>
                <tr>
                    <td><b>ملاحظات النقل</b></td>
                    <td><textarea name="Notes" rows="3" cols="30"></textarea></td>
                </tr>
            </table>
        </fieldset>

        <br><br>
        <table>
            <tr>
                <td><input type="submit" name="update" value="حفظ" align="top" onclick="return confirm('تأكيد');"> </td>
            </tr>
        </table>
    </form>


    <script type="text/javascript">
    function loadTransferDir2(recipientType) {
        var dir1Select = document.getElementById(recipientType === "old" ? "old_Dir1_ID" : "Dir1_ID");
        var dir2Container = document.getElementById(recipientType === "old" ? "old_dir2" : "dir2");
        var receiverContainer = document.getElementById(recipientType === "old" ? "old_receiver" : "reciever_NM");
        var devicesContainer = document.getElementById("transfer_devices");
        receiverContainer.innerHTML = "<select disabled><option>اختر الجهة الفرعية أولاً</option></select>";
        if (devicesContainer && recipientType === "old") {
            devicesContainer.textContent = "اختر المستلم القديم لعرض الأجهزة المسجلة على عهدته.";
        }
        var request = new XMLHttpRequest();
        request.onreadystatechange = function() {
            if (this.readyState === 4) {
                if (this.status === 200) {
                    dir2Container.innerHTML = request.responseText;
                } else {
                    dir2Container.textContent = "تعذر تحميل الجهات الفرعية.";
                }
            }
        };
        request.open("GET", "step2Select.php?transfer_dir2=" + recipientType + "&Dir1_ID=" + encodeURIComponent(dir1Select.value), true);
        request.send();
    }

    function loadTransferReceivers(recipientType) {
        var dir2Select = document.getElementById(recipientType === "old" ? "old_Dir2_ID" : "Dir2_ID");
        var receiverContainer = document.getElementById(recipientType === "old" ? "old_receiver" : "reciever_NM");
        var devicesContainer = document.getElementById("transfer_devices");
        if (devicesContainer && recipientType === "old") {
            devicesContainer.textContent = "اختر المستلم القديم لعرض الأجهزة المسجلة على عهدته.";
        }
        var request = new XMLHttpRequest();
        request.onreadystatechange = function() {
            if (this.readyState === 4) {
                if (this.status === 200) {
                    receiverContainer.innerHTML = request.responseText;
                } else {
                    receiverContainer.textContent = "تعذر تحميل المستلمين.";
                }
            }
        };
        request.open("GET", "step2Select.php?transfer_receivers=" + recipientType + "&Dir1_ID=" +
            encodeURIComponent(document.getElementById(recipientType === "old" ? "old_Dir1_ID" : "Dir1_ID").value) +
            "&Dir2_ID=" + encodeURIComponent(dir2Select.value), true);
        request.send();
    }

    function loadTransferDevices(receiverID) {
        var devicesContainer = document.getElementById("transfer_devices");
        if (!receiverID) {
            devicesContainer.textContent = "اختر المستلم القديم لعرض الأجهزة المسجلة على عهدته.";
            return;
        }
        var request = new XMLHttpRequest();
        request.onreadystatechange = function() {
            if (this.readyState === 4) {
                if (this.status === 200) {
                    devicesContainer.innerHTML = request.responseText;
                } else {
                    devicesContainer.textContent = "تعذر تحميل الأجهزة.";
                }
            }
        };
        request.open("GET", "step2Select.php?transfer_devices=1&out2_receiver_ID=" + encodeURIComponent(receiverID), true);
        request.send();
    }
    </script>
    <?php
        footer:
        ?>
    <br><br>
    <footer id="pageFooter">
        <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>
        <p align="center">جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى 2025 &copy;</p>
    </footer>
    <script src="../../../config/required_form_validation.js?v=20261202_v1" defer></script>
    <script src="../../../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>

</html>