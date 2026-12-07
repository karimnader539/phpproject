<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Submitted</title>
        <link href="../../../config/_css/select_consumed.css" rel="stylesheet" media="screen">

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
                        
                        <li><a href="../input_consumed/insert_in_consumed.php"  class="current">توريد مستهلك</a></li>
                        <li><a href="../output_consumed/insert_out_consumed.php"  >صرف مستهلك</a></li> 
                        <li><a href="../output_consumed_2/insert_out2_consumed.php">صرف ثاني مستهلك</a></li> 
                       
                        <li><a href="../../../views/logout.php" style="position: absolute;left: 25px;" >تسجيل الخروج</a></li>
                    </ul>
                </nav>
            </header>
            <?php
            require_once "../../../config/connect.php";
            require_once "../../../config/used_functions.php";


// =============================================================================   
            if (isset($_POST["update"]) || isset($_POST["add"])) {



                $Dir_NM = filter_var($_POST["Dir_NM"], FILTER_SANITIZE_STRING);
                $Dir_ID = getID("input_dir", "Dir_ID", "Dir_NM", $Dir_NM);
                $Input_Date = filter_var($_POST["Input_Date"], FILTER_SANITIZE_STRING);
                $Practice_NO = filter_var($_POST["Practice_NO"], FILTER_SANITIZE_STRING);
                $Type_ID = filter_var($_POST["Type_ID"], FILTER_SANITIZE_NUMBER_INT);


                if (isset($_POST["Model_ID"])) {
                    $Model_ID = filter_var($_POST["Model_ID"], FILTER_SANITIZE_NUMBER_INT);
                } else {
                    $Model_NM = filter_var($_POST["Model_NM"], FILTER_SANITIZE_STRING);
                    $Model_ID = return_Model_ID($Model_NM, $Type_ID);
                }

                $devices_num = filter_var($_POST["devices_num"], FILTER_SANITIZE_NUMBER_INT);

                $NO_1_Store = filter_var($_POST["NO_1_Store"], FILTER_SANITIZE_STRING);
                $NO_2_Store = filter_var($_POST["NO_2_Store"], FILTER_SANITIZE_STRING);
                $Maintainance_CO_NM = filter_var($_POST["Maintainance_CO_NM"], FILTER_SANITIZE_STRING);
                $Maintainance_CO_ID = getID("Maintainance_CO", "Maintainance_CO_ID", "Maintainance_CO_NM", $Maintainance_CO_NM);





                if (!empty($_POST["Input_Date"]) && $devices_num > 0 && !empty($_POST["NO_1_Store"])) {

//-----------------------------------------------FILE UPLOAD------------------
                    if (!isset($_POST["Input_PDF"])) {
                        if (!empty($_FILES['Input_PDF']['name'])) {
                            $filename = generateRandomString(20);
                            $extenision = strtolower(pathinfo($_FILES['Input_PDF']['name'], PATHINFO_EXTENSION));
                            $Input_PDF = "config/attachments/input_pdf/" . $filename . "." . $extenision;
                            if (move_uploaded_file($_FILES['Input_PDF']['tmp_name'], "../../../" . $Input_PDF)) {
                                echo " تم رفع الملف : " . basename($_FILES['Input_PDF']['name']) . "<br>";
                            } else {
                                die("مشكلة فى تحميل الاخطار <br>");
                            }
                        } else {
                            die("برجاء تحميل الاخطار <br>");
                        }
                    } else {
                        $Input_PDF = $_POST["Input_PDF"];
                    }

// =========================================================================================          
                    $Quantity = $devices_num;
                    $Unit = filter_var($_POST["unit"], FILTER_SANITIZE_STRING);

                    $sql = "insert into consumed_device values ('','$Dir_ID','$Type_ID','$Model_ID','$Practice_NO','$Input_Date','$NO_1_Store','$NO_2_Store','$Input_PDF','$Maintainance_CO_ID',0,'$Quantity','$Unit')";
                    $result = mysql_query($sql);
                    if (!$result) {
                        die("Database access failed: " . mysql_error());
                    }


                    
                    $store_condition = " Model_ID='$Model_ID' AND Type_ID='$Type_ID' AND Unit='$Unit' ";
                    $sql = "select Quantity,Consumed_Device_ID from consumed_store where $store_condition ";
//                    echo $sql;
                    $result = mysql_query($sql);
                    if (!$result) {
                        die("Database access failed: " . mysql_error());
                    }
                    $row_data = mysql_fetch_row($result);
                    if (empty($row_data)) {
                        // this model in not found in the store
                        $sql = "insert into consumed_store values ('','$Type_ID','$Model_ID','$Quantity','$Unit')";
                        $result = mysql_query($sql);
                        if (!$result) {
                            die("Database access failed: " . mysql_error());
                        }
                           echo 'تم ادراج الصنف فى المخزن';
                    } else {
                        $Quantity = $row_data[0] + $Quantity;
                        $Consumed_Device_ID=$row_data[1];
                        $sql = "update consumed_store set Quantity = '$Quantity' WHERE Consumed_Device_ID='$Consumed_Device_ID' ";
                        $result = mysql_query($sql);
                        if (!$result) {
                            die("Database access failed: " . mysql_error());
                        }
                            echo '<br>'.'تم تعديل عدد الصنف فى المخزن  ';
                    }
                     echo "<br> تم ادراج البيانات بنجاح";
                    $q = "select * from consumed_device where $store_condition ";
                    display_All_Consumed_Table($q);
                   
                } else {
                    die("<br> ERROR: خطأ فى ادخال البيانات");
                }



                if (isset($_POST["add"])) {
                    echo'                        
                    <form  action="submit_in_consumed.php" method ="post" DIR="rtl" enctype="multipart/form-data">
                    <fieldset style="width: 50%"> <legend>بيانات التوريد</legend>
                    <table width="100%">                    
                    <tr><td><b>جهة التوريد</td> <td>' . $Dir_NM . '</td></tr>  <input type="hidden" name="Dir_NM" value="' . $Dir_NM . '">';
                    echo' <tr><td><b>تاريخ التوريد </td><td> ' . $Input_Date . '</td></tr> <input type="hidden" name="Input_Date" value="' . $Input_Date . '">';
                    echo'<tr><td><b>رقم الممارسة</td><td>' . $Practice_NO . '</td></tr> <input type="hidden" name="Practice_NO" value="' . $Practice_NO . '">';
                    echo'<tr><td><b>رقم سند 1 مخازن</td><td>' . $NO_1_Store . '</td></tr><input type="hidden" name="NO_1_Store" value="' . $NO_1_Store . '">';
                    echo' <tr><td><b>رقم سند 2 مخازن</td><td>' . $NO_2_Store . '</td></tr><input type="hidden" name="NO_2_Store" value="' . $NO_2_Store . '">';
                    echo' <tr><td><b>الشركة القائمة بالصيانة</td><td>' . $Maintainance_CO_NM . '</td></tr> <input type="hidden" name="Maintainance_CO_NM" value="' . $Maintainance_CO_NM . '">';
                    echo'<tr><td><b> مرفق سند الصرف</td><td>' . $Input_PDF . '</td></tr><input type="hidden" name="Input_PDF" value="' . $Input_PDF . '">';
                    echo'<tr><td><b>الفئة</td> <td>';
                    selectView_onChange("device_type", "Type_NM", "search");
                    echo'</td></tr>
                                 <tr><td><b>الماركة و الموديل</td><td id="model">';
                    selectView("device_model", "Model_NM", 0, "search");
                    echo'</td></tr></table></fieldset>';
                    echo '<br><br>
                           <table>                                
                                <tr>
                                    <td><input type="submit" name="update" value ="حفظ" align="top" onclick=""> </td>	
                                    <td><input type="submit" name="add" value ="اضافة صنف" align="top" onclick=""> </td>	
                                </tr>
                            </table>';
                    echo ' <div style="position : relative ; top : -350px ; left : -700px; width: 30%" id="device_input_num"> ';
                    echo '              <fieldset > <legend> تحديد عدد الاجهزة</legend>
                                                    <table>
                                                        <tr>
                                                            <td><b>الوحدة</b></td> <td><select name="unit"><option value="بالعدد">بالعدد</option><option value="بالمتر">بالمتر</option></select></td>
                                                        </tr>
                                                        <tr>
                                                            <td><b>عدد الوحدات</b></td><td><input type="text" name="devices_num" id="devices_num" ></td>
                                                        </tr>                    
                                                   </table>
                                                </fieldset>
                                                <div id="serial_num"></div>
                     </div> </form> ';
                }
            }
        }
        ?>


        <script type="text/javascript">

            function SelectModel() {

                var Type_ID = document.getElementById("Type_ID").value;
                var devices_num = document.getElementById("devices_num").value;
                var xmlhttp1 = new XMLHttpRequest();
                xmlhttp1.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("model").innerHTML = xmlhttp1.responseText;

                    }
                };

                xmlhttp1.open("GET", "../../../config/step2Select.php?Type_ID=" + Type_ID + "&devices_num=" + devices_num + "&state=Model", true);
                xmlhttp1.send();


                var devices_num = document.getElementById("devices_num").value;
                var Type_ID = document.getElementById("Type_ID").value;

                var xmlhttp2 = new XMLHttpRequest();
                xmlhttp2.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("serial_num").innerHTML = xmlhttp2.responseText;
                    }
                };

                xmlhttp2.open("GET", "../../../config/step2Select.php?devices_num=" + devices_num + "&Type_ID=" + Type_ID + "&state=dev_num", true);
                xmlhttp2.send();
            }


            function devices_num_display() {

                var devices_num = document.getElementById("devices_num").value;
                var Type_ID = document.getElementById("Type_ID").value;

                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("serial_num").innerHTML = xmlhttp.responseText;
//                        console.log(xmlhttp.responseText);
                    }
                };

                xmlhttp.open("GET", "../../../config/step2Select.php?devices_num=" + devices_num + "&Type_ID=" + Type_ID + "&state=devices_num", true);
                xmlhttp.send();
            }

        </script>

        <footer id="pageFooter">

            <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>         
            <p  align="center" >جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى  2025 &copy;</p> 

        </footer>
    </body>
</html>
