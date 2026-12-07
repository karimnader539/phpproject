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

            <nav  class="main-nav">
                <ul>                                  
                    <li><a href="../../../index.php" >الصفحة الرئيسية</a></li>

                    <li><a href="../input_consumed/insert_in_consumed.php"  >توريد مستهلك</a></li>
                    <li><a href="../output_consumed/insert_out_consumed.php" class="current" >صرف مستهلك</a></li> 
                    <li><a href="../output_consumed_2/insert_out2_consumed.php">صرف ثاني مستهلك</a></li> 

                    <li><a href="../../../views/logout.php" style="position: absolute;left: 25px;" >تسجيل الخروج</a></li>
                </ul>
            </nav>
        </header>
        <form class="form_output2"  action="submit_out_consumed.php" method ="post" DIR="rtl" enctype="multipart/form-data">
            <fieldset style="width: 35%"><legend>بيانات الصرف</legend>
                <table>
                    <tr><td><b>تاريخ الصرف </td><td> <input type="date" name="Output_Date" > </td> </tr>
                    <tr><td><b>الجهة الرئيسية</td> <td><?php selectView_onChange("dir1_output", "Dir1_NM") ?> </td></tr>
                    <tr><td><b>الجهة الفرعية</td><td id="dir2"><?php selectView("dir2_output", "Dir2_NM") ?></td></tr>
                    <tr><td><b>سند رقم  1 مخازن</td><td><input type="text" size="5" name="OUT_NO_1_Store" ></td></tr>
                    <tr><td><b>سند رقم 2 مخازن</td><td><input type="text" size="5" name="OUT_NO_2_Store" ></td></tr>
                    <tr><td><b>  مرفق سند الصرف</td><td><input type="file" name="Output_PDF" > </td> </tr>
                </table> 
            </fieldset>

            <fieldset id="serial_num_select" style="top : 310px ; left : 50px; width: 30% ;height:fit-content;">
                <table>
                    <tr>
                        <td><b>الفئة</td><td><?php selectConsumedTypeView(); ?></td>
                    </tr>
                    <tr>
                        <td><b>الماركة و الموديل</td><td id="model"><select></select></td>
                    </tr>
                    <tr>
                        <td><b>الكمية</td><td><input type="text" name="Quantity" required></td>
                    </tr>
                    <tr>
                        <td><b>الكمية المتوفرة</td><td id="Serial_NO"></td>
                    </tr>
                </table>
            </fieldset>
            <br><br>   
            <table>
                <tr>
                    <td><input type="submit" name="update" value ="حفظ" align="top" onclick="return confirm('تأكيد');"> </td>
                    <td><input type="submit" name="add" value ="اضافة صنف"  onclick="return confirm('تأكيد');"> </td>                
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
                xmlhttp.open("GET", "../../../config/step2Select.php?Dir1_ID=" + Dir1_ID, true);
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
                xmlhttp.open("GET", "../../../config/step2Select.php?Type_ID=" + Type_ID + "&state=Model&consumed=1&store_only=1", true); // Load active registered consumables for the selected category.
                xmlhttp.send();
            }


            function Select_SerialNo() {
//                var Type_ID = document.getElementById("Type_ID").value;
                var Model_ID = document.getElementById("Model_ID").value;
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("Serial_NO").innerHTML = xmlhttp.responseText;
                    }
                };
                xmlhttp.open("GET", "step2Select_consumed.php?Model_ID=" + Model_ID, true);
                xmlhttp.send();
            }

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