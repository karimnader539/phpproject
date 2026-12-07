<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>الماركة والموديل</title>
<link href="../../../../config/_css/edit_code.css" rel="stylesheet" media="screen">    </head>
    <body  bgcolor="8FDFEF" dir="rtl">
        <header id="mainHeader">
            <img src="../../../../config/_images/لوجو ألوان جديد.png" alt="شعار 0" class="main-logo">
            <p style=" font-size : 25pt; color : #2c56ba "><b>0</b></p>
            <p style=" font-size : 15pt; padding-right: 20px">0</p>
            <p style=" font-size : 15pt; padding-right: 20px"> 0</p>
            <?php
            if ($_SERVER['REQUEST_METHOD'] != "POST") {
                echo '</header>';
                echo "<h1 align='center'>لا يمكن الدخول الى هذه الصفحة مباشرة</h1>";
                echo "<p align='center'>you can't access this page directly</p>";
            } else {
                ?>
                <nav class="main-nav">
                    <ul>  
                        <li><a href="../../../../index.php">الصفحة الرئيسية</a></li>
                    <li><a href="../edit_input_dir/dir.php" > جهات التوريد</a></li>
                    <li><a href="../edit_maintainance_co/maintainance_co.php" > شركات الصيانة</a></li>
                    <li><a href="../edit_type/type.php" > النوع</a></li>
                    <li><a href="../edit_model/model.php" class="current"> الماركة والموديل</a></li>
                    <li><a href="../edit_output_dir/dir.php" > جهات الصرف</a></li> 
                    <li><a href="../edit_out2_receiver/out2_receiver.php"> ضباط العهدة </a></li>                                  

                        <li><a href="" style="position: absolute;left: 25px;">تسجيل الخروج</a></li>

                    </ul>
                </nav>
            </header>
            <?php
            require_once "../../../../config/connect.php";
            require_once "../../../../config/used_functions.php";

//Model_ID	Model_NM	Type_ID    device_model


            if ($_POST["update"] == "تفعيل / إلغاء تفعيل موديل") {
                echo '<p DIR="rtl" align="center"> <FONT FACE="arial" SIZE="6" ><B> تفعيل أو إلغاء تفعيل موديل</B></FONT></p>';
                echo '<form action="model.php" method="post" DIR="rtl"> <table>
                <tr><td><label> ادخل كود الموديل </label></td><td><input type="text" name="Model_ID" size="2"></td></tr>
                <tr><td><input type="submit" name="editmodel" value="تفعيل" onclick="return confirm(\'تأكيد التفعيل\');">
                <input type="submit" name="editmodel" value="إلغاء التفعيل" onclick="return confirm(\'تأكيد إلغاء التفعيل\');"></td></tr></table></form>';
            } elseif ($_POST["update"] == "تعديل موديل") {
                echo '<p DIR="rtl" align="center"> <FONT FACE="arial" SIZE="6" ><B> تعديل الموديل </B></FONT></p>';
                echo '<form action="model.php" method="post" DIR="rtl"><table>
                <tr><td><label> ادخل كود الموديل المراد تعديله </label></td><td><input type="text" name="Model_ID" size="2"></td></tr>
		<tr><td><label> ادخل الموديل الجديد</label></td><td><input type="text" name="Model_NM"></td></tr>
                <tr><td><label>نوع الجهاز التابع له هذا الموديل </label></td><td>';
                selectView("device_type", "Type_NM");
                echo '</td></tr>
		<tr><td><input type="submit" name="editmodel" value="تعديل" onclick="return confirm(\'تأكيد\');"></td></tr></table></form>';
            } elseif ($_POST["update"] == "اضافة موديل") {
                echo '<p DIR="rtl" align="center"> <FONT FACE="arial" SIZE="6" ><B> اضافة الموديل </B></FONT></p>';

                echo '<form action="model.php" method="post" DIR="rtl"> <table>
              
		<tr><td><label> ادخل اسم الموديل </label></td><td><input type="text" name="Model_NM"></td></tr>
                <tr><td><label>نوع الجهاز التابع له هذا الموديل </label></td><td>';
                selectView("device_type", "Type_NM");
                echo '</td></tr>
		<tr><td><input type="submit" name="editmodel" value="اضافة" onclick="return confirm(\'تأكيد\');"></td></tr></table>';
            }
        }
        ?>

        <footer id="pageFooter">

            <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>         
            <p  align="center" >جميع الحقوق محفوظة ل0 0  2025 &copy;</p> 

        </footer>
    </body>
</html>