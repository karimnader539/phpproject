<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Entry_Form</title>
        <link href="../../../config/_css/select_consumed.css?v=20261201_v5" rel="stylesheet" media="screen">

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

                    <li><a href="../input/insert_in.php"  class="current">توريد جهاز</a></li>
                    <li><a href="../output/insert_out.php"  >صرف جهاز</a></li> 
                    <li><a href="../output_2/insert_out2.php">صرف ثاني</a></li> 
                    <li><a href="../output/edit_out_1.php" >نقل داخلى</a></li> 
                    <li><a href="../rubish/insert_rubish.php"  >تخريد جهاز</a></li> 
                    <li><a href="../discount/insert_discount.php"   >خصم جهاز</a></li> 
                    <li><a href="../back_device/back_device.php" >ارتجاع جهاز</a></li> 


                    <li><a href="../../../views/logout.php" style="position: absolute;left: 25px;" >تسجيل الخروج</a></li>
                </ul>
            </nav>

        </header>

        <form class="form_output2" action="submit_in.php" method ="post" DIR="rtl" enctype="multipart/form-data">
                        
            <div style ="width:50%">
                <fieldset > <legend>بيانات التوريد</legend>
                    <table>
                        <tr><td><b>جهة التوريد</td> <td><?php selectView("input_dir", "Dir_NM", 0, "search") ?></td></tr>
                        <tr><td><b>تاريخ التوريد </td><td> <input type="date" name="Input_Date"  > </td> </tr>
                        <tr><td><b>رقم الممارسة</td><td><input type="text" name="Practice_NO" ></td></tr>
                        <tr><td><b>الفئة</td> <td><?php selectView_onChange("device_type", "Type_NM", "search") ?></td></tr>
                        <tr><td><b>الماركة و الموديل</td><td id="model"><?php selectView("device_model", "Model_NM", 0, "search") ?></td></tr>
                        <tr><td><b>رقم سند 1 مخازن</td><td><input type="text"  name="NO_1_Store" ></td></tr>
                        <tr><td><b>رقم سند 2 مخازن</td><td><input type="text"  name="NO_2_Store" ></td></tr>
                        <tr><td><b> مرفق سند الصرف</td><td><input type="file" name="Input_PDF" > </td> </tr>
                        <tr><td><b>الشركة القائمة بالصيانة</b></td><td>
                            <select name="Maintainance_CO_NM" id="Maintainance_CO_NM" data-optional="true">
                                <option value=""></option>
                                <?php
                                $mcoRes = mysql_query("SELECT Maintainance_CO_NM FROM maintainance_co WHERE is_active = 1 ORDER BY Maintainance_CO_NM ASC");
                                if ($mcoRes) {
                                    while ($mcoRow = mysql_fetch_row($mcoRes)) {
                                        $mcoName = htmlspecialchars($mcoRow[0], ENT_QUOTES, "UTF-8");
                                        echo "<option value='$mcoName'>$mcoName</option>";
                                    }
                                }
                                ?>
                            </select>
                        </td></tr>
                        <tr><td><b>ملاحظات</b></td><td><textarea name="Notes" rows="3" cols="35"></textarea></td></tr>
                        <tr><td><b>حالة الجهاز</b></td><td>
                            <select name="Dir2_ID" required>
                                <option value="436" selected>جديد</option>
                                <option value="437">مستعمل</option>
                            </select>
                        </td></tr>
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

            <div style="top : -0px ; left : -0px; width: 35%">
                <fieldset > <legend> تحديد عدد الاجهزة</legend>
                    <table>
                        <tr><td><b>عدد الاجهزة</b></td><td><input type="text" name="devices_num" style="width: 40%" id="devices_num" oninput="devices_num_display()" value="1"></td></tr></table>
                    <table id="serial_num"><tr><td><b>رقم مسلسل1</td> <td><input type="text" class="serial-number-input" oninput="resizeSerialInput(this)" name="Serial_NO1" ></td></tr></table>
                </fieldset>
            </div>



        </form>





        <script type="text/javascript">

            function resizeSerialInput(input) {
                var width = Math.max(18, input.value.length + 1);
                if (width > 40) {
                    width = 40;
                }
                input.style.width = width + "ch";
            }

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

                xmlhttp2.open("GET", "../../../config/step2Select.php?devices_num=" + devices_num + "&Type_ID=" + Type_ID + "&state=devices_num", true);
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

                xmlhttp.open("GET", "../../../config/step2Select.php?devices_num=" + devices_num + "&Type_ID=" + Type_ID + "&state=devices_num", true);
                xmlhttp.send();
            }
            
           function Select_SerialNo(){}


        </script>
        <br><br>    <br><br>
        <footer id="pageFooter">

            <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>         
            <p  align="center" >جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى  2025 &copy;</p> 

        </footer>
    <script src="../../../config/required_form_validation.js?v=20261202_v1" defer></script>
    <script src="../../../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>
</html>