<?php
session_start();
if (!isset($_SESSION['3ohda_userstate']) || !in_array($_SESSION['3ohda_userstate'], array("admin", "dataEntry"), true)) {
    http_response_code(403);
    die("الصرف متاح للمدير ومدخل البيانات فقط.");
}
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Entry_Form</title>
        <style type="text/css">

            select{ width: 300px}
            fieldset{
                background: #f1f1f1;
                border: 1px solid #ccc;
                padding: 10px;

            }
            legend{
                background: #f1f1f1;
                border: 1px solid #ccc;
                padding: 10px;
            }


            body{
                font-family: Arial,Tahoma;
            }
        </style>
        <link href="../../../config/_css/select_consumed.css?v=20261201_v5" rel="stylesheet" media="screen">

    </head>

    <body dir="rtl">

        <!-- =================================================== -->
        <?php
        require_once "../../../config/connect.php";
        require_once "../../../config/used_functions.php";

        $selectedDeviceID = isset($_GET['Device_ID']) ? (int) $_GET['Device_ID'] : 0;
        $selectedDevice = false;
        if ($selectedDeviceID > 0) {
            $selectedDeviceSql = "SELECT
                    device.Device_ID,
                    device.Serial_NO,
                    device.Dir1_ID,
                    device.Dir2_ID,
                    device_type.Type_NM,
                    device_model.Model_NM,
                    dir1_output.Dir1_NM,
                    dir2_output.Dir2_NM
                FROM device
                JOIN device_model ON device.Model_ID = device_model.Model_ID
                JOIN device_type ON device_model.Type_ID = device_type.Type_ID
                JOIN dir1_output ON device.Dir1_ID = dir1_output.Dir1_ID
                JOIN dir2_output ON device.Dir2_ID = dir2_output.Dir2_ID
                WHERE device.Device_ID = $selectedDeviceID
                    AND device_type.item_scope = 'device'
                    AND device_model.item_scope = 'device'
                    AND device.state = 1
                    AND NOT EXISTS (
                        SELECT 1
                        FROM output_2
                        WHERE output_2.Device_ID = device.Device_ID
                    )";
            $selectedDeviceResult = mysql_query($selectedDeviceSql);
            if (!$selectedDeviceResult) {
                die("Database access failed: " . mysql_error());
            }
            $selectedDevice = mysql_fetch_assoc($selectedDeviceResult);
            if (!$selectedDevice) {
                die("هذا الجهاز غير متاح للصرف");
            }
        }

        function selectView_onChange_out2($table, $attribute) {

            echo "<select name='Dir1_ID' id='Dir1_ID' onchange='SelectDir2()' onclick='SelectDir2()'>";
            echo "<option value =''></option>";
            echo "<option value =3 > رئاسه القطاع </option>";
            echo "<option value =5 > ا.ع لرئاسه القوات </option>";
            echo "<option value =17 > ا.ع للامانه العامه</option>";
            echo "</select>";
        }
        ?>
        <!-- =================================================== -->
        <header id="mainHeader">
            <img src="../../../config/_images/لوجو ألوان جديد.png" alt="شعار الأمن المركزي" class="main-logo">
            <p style=" font-size : 25pt; color : #2c56ba "><b>قطاع الأمن المركزى</b></p>
            <p style=" font-size : 15pt; padding-right: 20px">الادارة العامة للأمانة القطاع</p>
            <p style=" font-size : 15pt; padding-right: 20px"> ادارة تكنولوجيا المعلومات</p>

            <nav class="main-nav">
                <ul>                                  
                    <li><a href="../../../index.php" >الصفحة الرئيسية</a></li>
                    <li><a href="../input/insert_in.php"  >توريد جهاز</a></li>
                    <li><a href="../output/insert_out.php">صرف جهاز</a></li> 
                    <li><a href="../output_2/insert_out2.php"  class="current">صرف ثاني</a></li> 
                    <li><a href="../output/edit_out_1.php" >نقل داخلى</a></li> 
                    <li><a href="../rubish/insert_rubish.php"  >تخريد جهاز</a></li> 
                    <li><a href="../discount/insert_discount.php"   >خصم جهاز</a></li>
                    <li><a href="../back_device/back_device.php" >ارتجاع جهاز</a></li> 
                    <li><a href="../../../views/logout.php" style="position: absolute;left: 25px;" >تسجيل الخروج</a></li>
                </ul>
            </nav>
        </header>

        <form class="form_output2" action="submit_out2.php" method ="post" DIR="rtl" enctype="multipart/form-data">
            <fieldset style="width: 35%">
                <legend>بيانات الصرف</legend>
                <table>

                    <?php if ($selectedDevice) { ?>
                    <tr>
                        <td><b>الجهة الرئيسية</b></td>
                        <td><?php echo htmlspecialchars($selectedDevice['Dir1_NM'], ENT_QUOTES, 'UTF-8'); ?><input type="hidden" name="Dir1_ID" value="<?php echo (int) $selectedDevice['Dir1_ID']; ?>"></td>
                    </tr>
                    <tr>
                        <td><b>الجهة الفرعية</b></td>
                        <td><?php echo htmlspecialchars($selectedDevice['Dir2_NM'], ENT_QUOTES, 'UTF-8'); ?><input type="hidden" id="Dir2_ID" name="Dir2_ID" value="<?php echo (int) $selectedDevice['Dir2_ID']; ?>"></td>
                    </tr>
                    <tr>
                        <td><b>اسم المستلم</b></td>
                        <td>
                            <select name="out2_receiver_NM" id="out2_receiver_NM" required>
                                <option value=""></option>
                                <?php
                                    $receiverSql = "SELECT out2_receiver_NM
                                        FROM out2_receiver
                                        WHERE Dir1_ID = " . (int) $selectedDevice['Dir1_ID'] . "
                                            AND Dir2_ID = " . (int) $selectedDevice['Dir2_ID'] . "
                                        ORDER BY out2_receiver_NM ASC";
                                    $receiverResult = mysql_query($receiverSql);
                                    if (!$receiverResult) {
                                        die("Database access failed: " . mysql_error());
                                    }
                                    while ($receiver = mysql_fetch_assoc($receiverResult)) {
                                        echo '<option value="' . htmlspecialchars($receiver['out2_receiver_NM'], ENT_QUOTES, 'UTF-8') . '">'
                                            . htmlspecialchars($receiver['out2_receiver_NM'], ENT_QUOTES, 'UTF-8') . '</option>';
                                    }
                                ?>
                            </select>
                        </td>
                    </tr>
                    <?php } else { ?>
                    <tr><td><b>الجهة الرئيسية</td> <td><?php selectView_onChange_out2("dir1_output", "Dir1_NM") ?> </td></tr>
                    <tr><td><b>الجهة الفرعية</td><td id="dir2"><select></select></td></tr>                             
                    <tr><td><b>اسم المستلم</td><td id="reciever_NM"><select></select></td></tr> 
                    <?php } ?>

                    <tr><td><b>تاريخ  الاستلام </td><td> <input type="date" name="OUT_2_DT"  > </td> </tr>
                    <tr><td><b>سند رقم 2 مخازن</td><td><input type="text" size="5" name="OUT_2_NO_2_Store" required></td></tr>
                    <tr><td><b>  مرفق سند الاستلام</td><td><input type="file" name="OUT_2_PDF" > </td> </tr>
                    <tr><td><b>ملاحظات</b></td><td><textarea name="Notes" rows="3" cols="35"></textarea></td></tr>

                </table> 
            </fieldset>


            <fieldset id="serial_num_select" style="top : 310px ; left : 50px; width: 30% ;height: fit-content;">
                <legend>بيانات  الجهاز</legend>
                <div id="device_notes_history"></div>
                <table>
                    <?php if ($selectedDevice) { ?>
                    <tr><td><b>الفئة</b></td><td><?php echo htmlspecialchars($selectedDevice['Type_NM'], ENT_QUOTES, 'UTF-8'); ?></td></tr>
                    <tr><td><b>الماركة والموديل</b></td><td><?php echo htmlspecialchars($selectedDevice['Model_NM'], ENT_QUOTES, 'UTF-8'); ?></td></tr>
                    <tr><td><b>رقم الجهاز</b></td><td><?php echo htmlspecialchars($selectedDevice['Serial_NO'], ENT_QUOTES, 'UTF-8'); ?><input type="hidden" name="Serial_NO" value="<?php echo htmlspecialchars($selectedDevice['Serial_NO'], ENT_QUOTES, 'UTF-8'); ?>"></td></tr>
                    <?php } else { ?>
                    <tr>
                        <td><b>الفئة</td> <td><?php selectView_onChange("device_type", "Type_NM"); //call selectmodel()?> </td>
                    </tr>
                    <tr>
                        <td><b>الماركة و الموديل</td><td id="model"><?php //selectView("device_model", "Model_NM");?></td>
                    </tr>
                    <tr>
                        <td><b>رقم الجهاز</td><td id="Serial_NO" ></td>
                    </tr>
                    <?php } ?>
                </table>

            </fieldset>
            <br><br>   
            <table>
                <tr>
                    <td><input type="submit" name="update" value ="حفظ" align="top" onclick="return confirm('تأكيد');"> </td>
                    <td><input type="submit" name="add" value ="اضافة صنف" align="top" onclick="return confirm('تأكيد');"> </td>
                </tr>
            </table>                          
        </form>


        <script type="text/javascript">
            function SelectDir2() {
                var Dir1_ID = document.getElementById("Dir1_ID").value;
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("dir2").innerHTML = xmlhttp.responseText;
                    }
                };
                xmlhttp.open("GET", "step2Select.php?Dir1_ID=" + Dir1_ID, true);
                xmlhttp.send();
            }

            function Select_receiver_NM() {
                var Dir2_ID = document.getElementById("Dir2_ID").value;
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("reciever_NM").innerHTML = xmlhttp.responseText;
                    }
                };
                xmlhttp.open("GET", "step2Select.php?Dir2_ID=" + Dir2_ID, true);
                xmlhttp.send();
            }

            function SelectModel() {
                var Type_ID = document.getElementById("Type_ID").value;
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("model").innerHTML = xmlhttp.responseText;
                    }
                };
                xmlhttp.open("GET", "step2Select.php?Type_ID=" + Type_ID, true);
                xmlhttp.send();
            }

            function Select_SerialNo() {
                var Model_ID = document.getElementById("Model_ID").value;
                var Dir2_ID = document.getElementById("Dir2_ID").value;
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("Serial_NO").innerHTML = xmlhttp.responseText;
                    }
                };
                xmlhttp.open("GET", "step2Select.php?Model_ID=" + Model_ID + "&Dir2_ID=" + Dir2_ID, true);
                xmlhttp.send();
            }

            function loadDeviceNotes(serialNo) {
                var request = new XMLHttpRequest();
                request.onreadystatechange = function () {
                    if (this.readyState === 4) {
                        if (this.status === 200) {
                            document.getElementById("device_notes_history").innerHTML = this.responseText;
                        } else {
                            document.getElementById("device_notes_history").textContent = "تعذر تحميل ملاحظات الجهاز.";
                        }
                    }
                };
                request.open("GET", "../../../config/device_note_history.php?Serial_NO=" + encodeURIComponent(serialNo), true);
                request.send();
            }

            document.addEventListener("change", function (event) {
                if (event.target && event.target.id === "Serial_NO") {
                    loadDeviceNotes(event.target.value);
                }
            });
            <?php if ($selectedDevice) { ?>
                loadDeviceNotes(<?php echo json_encode($selectedDevice['Serial_NO']); ?>);
            <?php } ?>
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