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
            /* select{
                min-width: 400px;
            } */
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
                    <li><a href="../device/device.php" >استعلام عن اجهزة</a></li>
                    <li> <a href="../rubish/rubish.php" >   الاجهزة فى التخريد</a></li>
                    <li> <a href="../discount/discount.php" >  الاجهزة المخصومة</a></li>   
                    <li><a href="../output_2/output_2.php" >    عهدة الضباط</a> </li>
                    <li><a href="../past_out_dir/past_out_dir.php" >  الجهات السابقة</a>
                    <li><a href="../back_device/back_device.php" class="current">مرتجع</a>
                    <li><a href="../../../views/logout.php" style="position: absolute;left: 25px;" >تسجيل الخروج</a></li>
                </ul>
            </nav>
        </header>
        <form class="form_output2" action="select_back_device.php" method ="post" DIR="rtl">
                    <fieldset style="width: 35%;" id="serial_num_select"><legend>تحديد مسلسل الجهاز</legend>
                        <table>
                            <tr><td><b>رقم مسلسل جهاز</td><td><input type="text" name="Serial_NO" ></td></tr>
                            <tr><td><b>رقم سند 8 مخازن</td><td><input type="text"  name="NO_8_Store" ></td></tr>
                            <tr><td><b>الجهة الرئيسية السابقة</td> <td><?php selectView_onChange1("dir1_output", "Dir1_NM") //call SelectDir2()                           ?> </td></tr>
                            <tr><td><b>الجهة الفرعية السابقة</td><td id="dir2"><?php selectView("dir2_output", "Dir2_NM") ?></td></tr>
                            <tr><td><b>الفئة</td> <td><?php selectView_onChange1("device_type", "Type_NM"); //call selectmodel()                              ?> </td></tr>
                            <tr><td><b>الماركة و الموديل</td><td id="model"><?php selectView("device_model", "Model_NM"); ?></td></tr>
                            <tr><td>الاستعلام بتاريخ الارتجاع </td>  <td> <select name="select_date" id="select_date" onclick="date_select()"><option value="date_ between">فترة زمنية </option><option value="date_equal">تاريخ يوم</option></select>
                                    <table id="date_choose">
                                        <tr><td>من</td><td><input type="date" name="Input_Date_AF" ></td></tr>
                                        <tr><td>الى</td><td><input type="date" name="Input_Date_BF" ></td></tr>
                                    </table></td></tr>
                        </table>
                    </fieldset> 
                    <fieldset style="height: fit-content;" > <legend> الاستعلام</legend>
                        <table>                
                            <tr><td><input type="submit" name="Submit_All" value="استعلام"></td><td>اضافة عنوان</td><td><input  name="report_title"></td></tr>
                            <tr><td><input type="reset" value="استعلام جديد"></td></tr>
                        </table>
                    </fieldset>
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
                xmlhttp.open("GET", "../device/step2Select.php?Dir1_ID=" + Dir1_ID, true); //execut selectView("dir2_output", "Dir2_NM", $Dir1_ID);
                xmlhttp.send();
            }
            function date_select() {
                var select_date = document.getElementById("select_date").value;
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("date_choose").innerHTML = xmlhttp.responseText;
                    }
                };
                xmlhttp.open("GET", "../device/step2Select.php?select_date=" + select_date, true);
                xmlhttp.send();
            }
            function SelectModel() {
                var Type_ID = document.getElementById("Type_ID").value;
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("model").innerHTML = xmlhttp.responseText;
                        console.log(xmlhttp.responseText);
                    }
                };
                xmlhttp.open("GET", "../device/step2Select.php?Type_ID=" + Type_ID, true);
                xmlhttp.send();
            }
        </script>

        <footer id="pageFooter">
            <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>         
            <p  align="center" >جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى  2025 &copy;</p> 
        </footer>
    <script src="../../../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>
</html>