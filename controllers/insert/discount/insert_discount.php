<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Entry_Form</title>
        <style type="text/css"></style>
        <link href="../../../config/_css/select_consumed.css?v=20261201_v5" rel="stylesheet" media="screen">

    </head>


    <body dir="rtl">

        <!-- =================================================== -->
        <?php
        require_once "../../../config/connect.php";
        require_once "../../../config/used_functions.php";
        ?>
        <!-- =================================================== -->
        <?php
        session_start();
        if (isset($_SESSION['3ohda_userstate'])) {
            ?>
            <header id="mainHeader">
                 <img src="../../../config/_images/لوجو ألوان جديد.png" alt="شعار الأمن المركزي" class="main-logo">
                <p style=" font-size : 25pt; color : #2c56ba "><b>قطاع الأمن المركزى</b></p>
                <p style=" font-size : 15pt; padding-right: 20px">الادارة العامة للأمانة القطاع</p>
                <p style=" font-size : 15pt; padding-right: 20px"> ادارة تكنولوجيا المعلومات</p>


                <nav class="main-nav">
                    <ul>                                  
                        <li><a href="../../../index.php" >الصفحة الرئيسية</a></li>

                        <li><a href="../input/insert_in.php"  >توريد جهاز</a></li>
                        <li><a href="../output/insert_out.php"  >صرف جهاز</a></li> 
                        <li><a href="../output_2/insert_out2.php">صرف ثاني</a></li> 
                        <li><a href="../output/edit_out_1.php" >نقل داخلى</a></li> 
                        <li><a href="../rubish/insert_rubish.php" >تخريد جهاز</a></li> 
                        <li><a href="../discount/insert_discount.php"   class="current" >خصم جهاز</a></li>  
                        <li><a href="../back_device/back_device.php" >ارتجاع جهاز</a></li> 
      

                        <li><a href="../../../views/logout.php" style="position: absolute;left: 25px;" >تسجيل الخروج</a></li>
                    </ul>
                </nav>
            </header>


            <form class="form_output2"  action="submit_discount.php" method ="post" DIR="rtl" enctype="multipart/form-data">


                <fieldset style="width: 35%"><legend>بيانات التوريد</legend>
                    <table>
                        <tr><td><b>تاريخ الخصم </td><td> <input type="date" name="Discount_Date"> </td> </tr>
                        <tr><td><b>السند (رقم 9 مخازن)</td><td><input type="text"  name="NO_9_Store" ></td></tr>
                        <tr><td><b>  مرفق السند </td><td><input type="file" name="Discount_PDF" > </td> </tr>
                    </table> 
                </fieldset>


                <fieldset id="test" style="top : 320px ; left : 50px; width: 30% ;height:fit-content;">
                    <table>
                        <tr>
                            <td><b>الفئة</td><td><?php selectView_onChange("device_type", "Type_NM"); ?></td>
                        </tr>
                        <tr>
                            <td><b>الماركة و الموديل</td><td id="model"> <?php //selectView("device_model", "Model_NM");  ?></td>
                        </tr>
                        <tr>
                            <td><b>رقم الجهاز</td><td id="Serial_NO" ></td>
                        </tr>
                    </table>
                </fieldset>


                <br><br>
                <table>
                    <tr>
                        <td><input type="submit" name="update" value ="حفظ" align="top" onclick="return confirm('تأكيد');"> </td>
                    </tr>		
                </table>                          
            </form>


            <?php
        } else {
            echo '<header id="mainHeader">
                <p style=" font-size : 25pt; color : #2c56ba "><b>قطاع الأمن المركزى</b></p>
                <p style=" font-size : 15pt; ">الادارة العامة للأمانة القطاع&nbsp&nbsp&nbsp </p>
                <p style=" font-size : 15pt; "> ادارة تكنولوجيا المعلومات&nbsp&nbsp&nbsp&nbsp&nbsp</p></header>';
            echo "<h1 align='center'>رجاء تسجيل الدخول أولا" . " <br><a href='../../index.php' >تسجيل الدخول</a></h1>";
        }
        ?>

        <script type="text/javascript">


            function SelectModel() {
                var Type_ID = document.getElementById("Type_ID").value;
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("model").innerHTML = xmlhttp.responseText;
                        console.log(xmlhttp.responseText);
                    }
                };

                xmlhttp.open("GET", "../../../config/step2Select.php?Type_ID=" + Type_ID, true);
                xmlhttp.send();
            }


            function Select_SerialNo() {
                var Model_ID = document.getElementById("Model_ID").value;
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("Serial_NO").innerHTML = xmlhttp.responseText;
                        console.log(xmlhttp.responseText);
                    }
                };

                xmlhttp.open("GET", "../../../config/step2Select.php?Model_ID=" + Model_ID + "&discount=1", true);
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