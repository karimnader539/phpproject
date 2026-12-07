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
                    <li><a href="../input/insert_in.php"  >توريد جهاز</a></li>
                    <li><a href="../output/insert_out.php"  class="current">صرف جهاز</a></li> 
                    <li><a href="../output_2/insert_out2.php">صرف ثاني</a></li> 
                    <li><a href="../output/edit_out_1.php" >نقل داخلى</a></li> 
                    <li><a href="../rubish/insert_rubish.php"  >تخريد جهاز</a></li> 
                    <li><a href="../discount/insert_discount.php"   >خصم جهاز</a></li>
                    <li><a href="../back_device/back_device.php" >ارتجاع جهاز</a></li> 

                    <li><a href="../../../views/logout.php" style="position: absolute;left: 25px;" >تسجيل الخروج</a></li>
                </ul>
            </nav>
        </header>
        <form class="form_output2"  action="submit_out.php" method ="post" DIR="rtl" enctype="multipart/form-data">
            <fieldset style="width: 35%">
                <legend>بيانات الصرف</legend>
                <table>
                    <tr><td><b>تاريخ الصرف </td><td> <input type="date" name="Output_Date"  > </td> </tr>
                    <tr><td><b>الجهة الرئيسية</td> <td><?php selectView_onChange("dir1_output", "Dir1_NM") ?> </td></tr>
                    <tr><td><b>الجهة الفرعية</td><td id="dir2"><?php selectView("dir2_output", "Dir2_NM") ?></td></tr>
                    <tr><td><b>سند رقم  1 مخازن</td><td><input type="text" size="5" name="OUT_NO_1_Store" ></td></tr>
                    <tr><td><b>سند رقم 2 مخازن</td><td><input type="text" size="5" name="OUT_NO_2_Store" ></td></tr>
                    <tr><td><b>  مرفق سند الصرف</td><td><input type="file" name="Output_PDF" > </td> </tr>
                    <tr><td><b>ملاحظات</b></td><td><textarea name="Notes" rows="3" cols="35"></textarea></td></tr>
                </table> 
            </fieldset>

            <fieldset id="serial_num_select" style="top : 310px ; left : 50px; width: 25%; height: fit-content;">
                <div id="device_notes_history"></div>

                <table>
                    <tr><td><b>المخزن</b></td><td>
                        <select name="Stock_Dir2_ID" id="Stock_Dir2_ID" onchange="SelectStockTypes()" required>
                            <option value="">اختر حالة الجهاز</option>
                            <option value="436">جديد - مخزن ادارة المعلومات جديد</option>
                            <option value="437">مستعمل - مخزن ادارة المعلومات مستعمل</option>
                        </select>
                    </td></tr>
                    <tr><td><b>الفئة</b></td><td id="type"></td></tr>
                    <tr><td><b>الماركة و الموديل</b></td><td id="model">
                        </td></tr><tr><td><b>رقم الجهاز</td><td id="Serial_NO" >
                        </td></tr></table>

            </fieldset> <br><br>   
            <table>
                <tr>
                    <td><input type="submit" name="update" value ="حفظ" align="top" onclick="return confirm('تأكيد');"> </td>
                    <td><input type="submit" name="add" value ="اضافة صنف"  onclick="return confirm('تأكيد');"> </td>                
                </tr>
            </table>                          
        </form>


        <script type="text/javascript">
            function SelectStockTypes() {
                var stockDir2Id = document.getElementById("Stock_Dir2_ID").value;
                document.getElementById("model").innerHTML = "";
                document.getElementById("Serial_NO").innerHTML = "";
                document.getElementById("type").innerHTML = "";
                if (stockDir2Id === "") {
                    return;
                }
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("type").innerHTML = xmlhttp.responseText;
                    }
                };
                xmlhttp.open("GET", "../../../config/stockSelect.php?Stock_Dir2_ID=" + stockDir2Id, true);
                xmlhttp.send();
            }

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
                var Stock_Dir2_ID = document.getElementById("Stock_Dir2_ID").value;
                document.getElementById("Serial_NO").innerHTML = "";
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("model").innerHTML = xmlhttp.responseText;
                    }
                };
                xmlhttp.open("GET", "../../../config/stockSelect.php?Stock_Dir2_ID=" + Stock_Dir2_ID + "&Type_ID=" + Type_ID, true);
                xmlhttp.send();
            }

            function Select_SerialNo() {
                var Model_ID = document.getElementById("Model_ID").value;
                var Stock_Dir2_ID = document.getElementById("Stock_Dir2_ID").value;
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("Serial_NO").innerHTML = xmlhttp.responseText;
                    }
                };
                xmlhttp.open("GET", "../../../config/stockSelect.php?Stock_Dir2_ID=" + Stock_Dir2_ID + "&Model_ID=" + Model_ID, true);
                xmlhttp.send();
            }

            document.addEventListener("change", function (event) {
                if (event.target && event.target.id === "Serial_NO") {
                    var serialNo = encodeURIComponent(event.target.value);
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
                    request.open("GET", "../../../config/device_note_history.php?Serial_NO=" + serialNo, true);
                    request.send();
                }
            });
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