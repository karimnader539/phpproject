<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Submitted</title>
        <link href="../../../config/_css/select_consumed.css" rel="stylesheet" media="screen">
        <style>
            .submit{
                margin: 10px auto ;
                min-width: 50px;
                max-width: 200px;
                text-align: center;
            }
            .submit input{
                text-align: center;
            }
        </style>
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
                    $sql = "select $attribute from $table WHERE Dir1_ID!=20 and Dir1_ID!=21"; // to not display the rubish or discount as a diraction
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
                        <li><a href="../output/edit_out_1.php" >نقل داخلى</a></li> 
                        <li><a href="../rubish/insert_rubish.php"  >تخريد جهاز</a></li> 
                        <li><a href="../discount/insert_discount.php"   >خصم جهاز</a></li>    
                        <li><a href="../back_device/back_device.php"  class="current">ارتجاع جهاز</a></li> 
                        <li><a href="../../../views/logout.php" style="position: absolute;left: 25px;" >تسجيل الخروج</a></li>
                    </ul>
                </nav>
            </header>
            <?php
            require_once "../../../config/connect.php";
            require_once "../../../config/used_functions.php";
// =============================================================================   
            if (isset($_POST["update"])) {
            
                $Serial_NO = filter_var($_POST["Serial_NO"], FILTER_SANITIZE_STRING);
                $Device_ID = getID("device", "Device_ID", "Serial_NO", "$Serial_NO");
                if (empty($Device_ID)) {
                    die("برجاء تحديد مسلسل الجهاز");
                }

                $returnLocationQuery = mysql_query(
                    "SELECT d2.Dir2_ID
                     FROM dir2_output d2
                     INNER JOIN dir1_output d1 ON d1.Dir1_ID=d2.Dir1_ID
                     WHERE d1.Dir1_ID=24 AND d2.Dir2_ID=437
                       AND d1.is_active=1 AND d2.is_active=1
                     LIMIT 1"
                );
                if (!$returnLocationQuery) {
                    die("Database access failed: " . mysql_error());
                }
                if (mysql_num_rows($returnLocationQuery) == 0) {
                    die("جهة الارتجاع (مخازن الإدارة - مخزن ادارة المعلومات مستعمل) غير موجودة أو غير مفعلة.");
                }

                $sql = "select max(Back_Process_ID) from back_process";
                $result = mysql_query($sql);
                if (!$result)
                    die("Database access failed: " . mysql_error());
                $row_data = mysql_fetch_row($result);


                $Back_Process_ID = $row_data[0] + 1;
                $NO_8_Store = filter_var($_POST["NO_8_Store"], FILTER_SANITIZE_STRING);
                $Back_DT = filter_var($_POST["Back_DT"], FILTER_SANITIZE_STRING);


                $Past_OUT_NO_1_Store = getName("output", "OUT_NO_1_Store", "Device_ID", $Device_ID);
                $Past_OUT_NO_2_Store = getName("output", "OUT_NO_2_Store", "Device_ID", $Device_ID);
                $Past_Dir1_ID = getName("output", "Dir1_ID", "Device_ID", $Device_ID);
                $Past_Dir2_ID = getName("output", "Dir2_ID", "Device_ID", $Device_ID);
                $Past_Output_PDF = getName("output", "Output_PDF", "Device_ID", $Device_ID);
                $Past_Output_Date = getName("output", "Output_Date", "Device_ID", $Device_ID);

                $output_2_ID = getName("output_2", "output_2_ID", "Device_ID", $Device_ID);
                $OUT_2_NO_2_Store = getName("output_2", "OUT_2_NO_2_Store", "Device_ID", $Device_ID);
                $OUT_2_DT = getName("output_2", "OUT_2_DT", "Device_ID", $Device_ID);
                $out2_receiver_ID = getName("output_2", "out2_receiver_ID", "Device_ID", $Device_ID);
                $OUT_2_PDF = getName("output_2", "OUT_2_PDF", "Device_ID", $Device_ID);

//----------------------------------------------------FILE UPLOAD--------------------------------------
                if (!isset($_POST["Back_PDF"])) {
                    $filename = generateRandomString();
                    $extenision = strtolower(pathinfo($_FILES['Back_PDF']['name'], PATHINFO_EXTENSION));
                    /* =======> */ $Back_PDF = "config/attachments/output_pdf/" . $filename . "." . $extenision;
                    if (move_uploaded_file($_FILES['Back_PDF']['tmp_name'], "../../../" . $Back_PDF)) {
                        echo " تم رفع الملف : " . basename($_FILES['Back_PDF']['name']) . "<br>";
                    } else {
                        die("مشكلة فى تحميل الاخطار ");
                    }
                } else {
                    /* ===> */ $Back_PDF = $_POST["Back_PDF"];
                }
// ===========================================UPDATE TABLES==============================================
                $sql = "insert into back_process values ('','$NO_8_Store','$Back_DT','$Back_PDF','$Device_ID','$Past_Dir1_ID','$Past_Dir2_ID')";
                $result = mysql_query($sql);
                if (!$result) {
                    die("Database access failed: " . mysql_error());
                }
                $sql = "insert into past_out_dir values ('','$Past_Dir1_ID','$Past_Dir2_ID','$Past_OUT_NO_1_Store','$Past_OUT_NO_2_Store','$Past_Output_PDF','$Past_Output_Date','$Device_ID')";
                $result = mysql_query($sql);
                if (!$result) {
                    die("Database access failed: " . mysql_error());
                }
                $sql = "delete from output where Device_ID = $Device_ID";
                $result = mysql_query($sql);
                if (!$result) {
                    die("Database access failed: " . mysql_error());
                }
                $sql = "update device set Dir1_ID=24,Dir2_ID=437,state=0 WHERE Device_ID=$Device_ID";
                $result = mysql_query($sql);
                if (!$result) {
                    die("Database access failed: " . mysql_error());
                }
                if (!empty($output_2_ID)) {
                    $sql = "insert into output_2_backup (OUT_2_NO_2_Store, OUT_2_DT, Device_ID, out2_receiver_ID, OUT_2_PDF) values ('$OUT_2_NO_2_Store','$OUT_2_DT','$Device_ID','$out2_receiver_ID','$OUT_2_PDF')";
                    $result = mysql_query($sql);
                    if (!$result) {
                        die("Database access failed: " . mysql_error());
                    }
                    $sql = "delete from output_2 where Device_ID = $Device_ID";
                    $result = mysql_query($sql);
                    if (!$result) {
                        die("Database access failed: " . mysql_error());
                    }
                }
                echo "<br> تم ارتجاع الجهاز بنجاح";
            }
            ?>

            <form class="form_output2" style="max-width:350px;" action="submit_back_device.php" method ="post" DIR="rtl" enctype="multipart/form-data">
                <input type="hidden" name="NO_8_Store" value="<?php echo $NO_8_Store; ?>">
                <input type="hidden" name="Back_DT" value="<?php echo $Back_DT; ?>">
                <input type="hidden" name="Back_PDF" value="<?php echo $Back_PDF; ?>">
                <div style="min-height: 200px;">
                    <div style="width: 50%;" >
                        <fieldset id="serial_num_select"><legend>تحديد مسلسل الجهاز</legend>
                            <table>
                                <tr><td><b>الجهة الرئيسية السابقة</td> <td><?php selectView_onChange1("dir1_output", "Dir1_NM") //call SelectDir2()                      ?> </td></tr>
                                <tr><td><b>الجهة الفرعية السابقة</td><td id="dir2"><?php selectView("dir2_output", "Dir2_NM") ?></td></tr>
                                <tr><td><b>الفئة</td> <td id="type"><?php selectView_onChange1("device_type", "Type_NM"); //call selectmodel()                         ?> </td></tr>
                                <tr><td><b>الماركة و الموديل</td><td id="model"><?php selectView("device_model", "Model_NM"); ?></td></tr>
                                <tr><td><b>رقم الجهاز</td><td id="Serial_NO"></td></tr>
                            </table>
                        </fieldset> 
                    </div>
                </div>
                <div class="submit">
                            <input type="submit" name="update" value ="حفظ" align="top" onclick="return confirm('تأكيد');">
                        </div>
            </form>
            <?php
        }
        ?>
        <footer id="pageFooter">
            <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>         
            <p  align="center" >جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى  2025 &copy;</p> 
        </footer>
        <script type="text/javascript">
            function SelectDir2() {
                var Dir1_ID = document.getElementById("Dir1_ID").value;
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("dir2").innerHTML = xmlhttp.responseText;
                    }
                };
                xmlhttp.open("GET", "../../../config/step3Select.php?Dir1_ID=" + Dir1_ID, true); //execut selectView("dir2_output", "Dir2_NM", $Dir1_ID);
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
                xmlhttp.open("GET", "../../../config/step3Select.php?Dir2_ID=" + Dir2_ID, true); //execut   selectView("device_model", "Model_NM", $Type_ID,"","out"); then call  Select_SerialNo() 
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
                xmlhttp.open("GET", "../../../config/step3Select.php?Type_ID=" + Type_ID + "&Dir2_ID=" + Dir2_ID, true);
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
                xmlhttp.open("GET", "../../../config/step3Select.php?Model_ID=" + Model_ID + "&Dir2_ID=" + Dir2_ID, true);
                xmlhttp.send();
            }
        </script>



    </body>
</html>
