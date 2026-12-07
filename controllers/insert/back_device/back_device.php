<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Entry_Form</title>
        <link href="../../../config/_css/select_consumed.css?v=20261201_v5" rel="stylesheet" media="screen">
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
        <!-- =================================================== -->
        <?php
        require_once "../../../config/connect.php";
        require_once "../../../config/used_functions.php";

        function selectView_onChange1($table, $attribute) {
            if ($table == "device_type") {
                $sql = "select $attribute from $table WHERE item_scope = 'device' AND is_active = 1 ORDER BY $attribute ASC";
            } elseif ($table == "dir1_output") {
                $sql = "select $attribute from $table WHERE is_active = 1 AND Dir1_ID!=20 and Dir1_ID!=21 ORDER BY $attribute ASC"; // to not display the rubish or discount as a diraction
            }
            $result = mysql_query($sql);
            if (!$result) {
                die("Database access failed: " . mysql_error());
            }
            $row_count = mysql_num_rows($result);

            if ($table == "device_type") {
                echo "<select name='Type_ID' id='Type_ID' onchange='SelectModel()' onclick='SelectModel()' >";
            } elseif ($table == "dir1_output") {
                echo "<select name='Dir1_ID' id='Dir1_ID' onchange='SelectDir2()' onclick='SelectDir2()' >";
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
                    <li><a href="../output/insert_out.php" >صرف جهاز</a></li> 
                    <li><a href="../output_2/insert_out2.php">صرف ثاني</a></li> 
                    <li><a href="../output/edit_out_1.php"  >نقل داخلى</a></li> 
                    <li><a href="../rubish/insert_rubish.php"  >تخريد جهاز</a></li> 
                    <li><a href="../discount/insert_discount.php"   >خصم جهاز</a></li>   
                    <li><a href="../back_device/back_device.php"  class="current">ارتجاع جهاز</a></li> 
                    <li><a href="../../../views/logout.php" style="position: absolute;left: 25px;" >تسجيل الخروج</a></li>
                </ul>
            </nav>
        </header>
        <form class="form_output2" action="submit_back_device.php" method ="post" DIR="rtl" enctype="multipart/form-data">
            <div style="width: 40%">
                    <fieldset id="serial_num_select"><legend>تحديد مسلسل الجهاز</legend>
                        <table>
                            <tr><td><b>الجهة الرئيسية السابقة</td> <td><?php selectView_onChange1("dir1_output", "Dir1_NM") //call SelectDir2()               ?> </td></tr>
                            <tr><td><b>الجهة الفرعية السابقة</td><td id="dir2"><?php selectView("dir2_output", "Dir2_NM") ?></td></tr>
                            <tr><td><b>الفئة</td> <td id="type"><?php selectView_onChange1("device_type", "Type_NM"); //call selectmodel()                  ?> </td></tr>
                            <tr><td><b>الماركة و الموديل</td><td id="model"><?php selectView("device_model", "Model_NM"); ?></td></tr>
                            <tr><td><b>رقم الجهاز</td><td id="Serial_NO"></td></tr>
                        </table>
                    </fieldset> 
                    <fieldset><legend>ملاحظات الجهاز السابقة</legend><div id="device_notes_history"></div></fieldset>
                    <div class="submit">
                        <input type="submit" name="update" value ="متابعة" align="top" onclick="return confirm('تأكيد');">
                    </div>
                </div>
                <div style="width: 30%" id="attr_order">
                    <fieldset> <legend>بيانات  الارتجاع</legend>
                        <table>
                            <tr><td><b>الجهة المستلمة</b></td><td>مخازن الإدارة - مخزن ادارة المعلومات مستعمل</td></tr>
                            <tr><td><b>رقم سند 8 مخازن</td><td><input type="text"  name="NO_8_Store" ></td></tr>
                            <tr><td><b>تاريخ الارتجاع</td><td><input type="date"  name="Back_DT" ></td></tr>
                            <tr><td><b> مرفق سند الارتجاع</td><td><input type="file" name="Back_PDF" > </td> </tr>
                            <tr><td><b>ملاحظات الارتجاع</b></td><td><textarea name="Notes" rows="3" cols="30"></textarea></td></tr>
                        </table>
                    </fieldset>
                </div>
                <br>
            
        </form>

        <script type="text/javascript">
            document.addEventListener("change", function (event) {
                if (event.target && event.target.id === "Serial_NO") {
                    var request = new XMLHttpRequest();
                    request.onreadystatechange = function () {
                        if (this.readyState === 4) {
                            var history = document.getElementById("device_notes_history");
                            if (this.status === 200) {
                                history.innerHTML = this.responseText;
                            } else {
                                history.textContent = "تعذر تحميل ملاحظات الجهاز.";
                            }
                        }
                    };
                    request.open("GET", "../../../config/device_note_history.php?Serial_NO=" + encodeURIComponent(event.target.value), true);
                    request.send();
                }
            });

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

        <footer id="pageFooter">

            <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>         
            <p  align="center" >جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى  2025 &copy;</p> 

        </footer>
    <script src="../../../config/required_form_validation.js?v=20261202_v1" defer></script>
    <script src="../../../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>
</html>