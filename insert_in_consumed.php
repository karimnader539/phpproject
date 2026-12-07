<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Entry_Form</title>
        <link href="../../../config/_css/select_consumed.css" rel="stylesheet" media="screen">
    </head>
    <body dir="rtl">
        <!-- =================================================== -->
        <?php
        require_once "../../../config/connect.php";
        require_once "../../../config/used_functions.php";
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

                    <li><a href="../input_consumed/insert_in_consumed.php"  class="current">توريد مستهلك</a></li>
                    <li><a href="../output_consumed/insert_out_consumed.php"  >صرف مستهلك</a></li> 
                    <li><a href="../output_consumed_2/insert_out2_consumed.php">صرف ثاني مستهلك</a></li> 

                    <li><a href="../../../views/logout.php" style="position: absolute;left: 25px;" >تسجيل الخروج</a></li>
                </ul>
            </nav>
        </header>

        <form class="form_output2" style="justify-content: space-between" action="submit_in_consumed.php" method ="post" DIR="rtl" enctype="multipart/form-data">
            <div style="width: 25%">
                <fieldset > <legend>بيانات التوريد</legend>
                    <table>
                        <tr><td><b>جهة التوريد</td> <td><?php selectView("input_dir", "Dir_NM", 0, "search") ?></td></tr>
                        <tr><td><b>تاريخ التوريد </td><td> <input type="date" name="Input_Date"  > </td> </tr>
                        <tr><td><b>رقم الممارسة</td><td><input type="text" name="Practice_NO" ></td></tr>
                        <tr><td><b>الفئة</td> <td><?php selectConsumedDeviceType(); ?></td></tr>
                        <tr><td><b>الماركة و الموديل</td><td id="model"><?php selectView("device_model", "Model_NM", 0, "search") ?></td></tr>
                        <tr><td><b>رقم سند 1 مخازن</td><td><input type="text"  name="NO_1_Store" ></td></tr>
                        <tr><td><b>رقم سند 2 مخازن</td><td><input type="text"  name="NO_2_Store" ></td></tr>
                        <tr><td><b> مرفق سند الصرف</td><td><input type="file" name="Input_PDF" > </td> </tr>
                        <tr><td><b>الشركة القائمة بالصيانة</td><td><?php selectView("Maintainance_CO", "Maintainance_CO_NM", 0, "search") ?></td></tr>
                    </table>
                </fieldset>
                <br>
                <table>
                    <tr>
                        <td><input type="submit" name="update" value ="حفظ"  onclick="return confirm('تأكيد');"> </td>
                        <td><input type="submit" name="add" value ="اضافة صنف"  onclick="return confirm('تأكيد');"> </td>
                    </tr>
                </table> 
            </div>

            <div style="width: 45%" id="device_input_num">
                <fieldset > <legend> تحديد عدد الاجهزة</legend>
                    <table>
                        <tr>
                            <td><b>الوحدة</b></td> <td><select name="unit"><option value="بالعدد">بالعدد</option><option value="بالمتر">بالمتر</option></select></td>
                        </tr>
                        <tr>
                            <td><b>عدد الوحدات</b></td><td><input type="text" name="devices_num" id="devices_num" ></td>
                        </tr>                
                        
                    </table>
                </fieldset>
            </div>
        </form>


        <script type="text/javascript">

            function SelectModel() {

                var Type_ID = document.getElementById("Type_ID").value;
                var devices_num = document.getElementById("devices_num").value;
                //               document.getElementById("model").innerHTML = Type_ID;
                var xmlhttp1 = new XMLHttpRequest();
                xmlhttp1.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("model").innerHTML = xmlhttp1.responseText;

                    }
                };

                xmlhttp1.open("GET", "../../../config/step2Select.php?Type_ID=" + Type_ID + "&devices_num=" + devices_num + "&state=Model&consumed=1", true);
                xmlhttp1.send();

                var devices_num = document.getElementById("devices_num").value;
                var Type_ID = document.getElementById("Type_ID").value;

                var xmlhttp2 = new XMLHttpRequest();
                xmlhttp2.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("serial_num").innerHTML = xmlhttp2.responseText;
                    }
                };

                xmlhttp2.open("GET", "../../../config/step2Select.php?devices_num=" + devices_num + "&Type_ID=" + Type_ID + "&state=devices_num&consumed=1", true);
                xmlhttp2.send();

            }

            function devices_num_display() {

                var devices_num = document.getElementById("devices_num").value;
                var Type_ID = document.getElementById("Type_ID").value;

                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("serial_num").innerHTML = xmlhttp.responseText;
                    }
                };

                xmlhttp.open("GET", "../../../config/step2Select.php?devices_num=" + devices_num + "&Type_ID=" + Type_ID + "&state=devices_num&consumed=1", true);
                xmlhttp.send();
            }

            function Select_SerialNo() {
            }


        </script>
        <br><br>    <br><br>
        <footer id="pageFooter">

            <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>         
            <p  align="center" >جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى  2025 &copy;</p> 

        </footer>
    </body>
</html>