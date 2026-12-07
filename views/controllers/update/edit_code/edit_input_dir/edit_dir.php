<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>جهات التوريد</title>
    <link href="../../../../config/_css/edit_code.css" rel="stylesheet" media="screen">

<body bgcolor="8FDFEF" dir="rtl">
    <header id="mainHeader">
         <img src="../../../../config/_images/لوجو ألوان جديد.png" alt="شعار الأمن المركزي" class="main-logo">
        <p style=" font-size : 25pt; color : #2c56ba "><b>قطاع الأمن المركزى</b></p>
        <p style=" font-size : 15pt; padding-right: 20px"> الادارة العامة للأمانة القطاع </p>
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
                <li><a href="../../../../index.php">الصفحة الرئيسية</a></li>
                <li><a href="../edit_input_dir/dir.php" class="current"> جهات التوريد</a></li>
                <li><a href="../edit_maintainance_co/maintainance_co.php"> شركات الصيانة</a></li>
                <li><a href="../edit_type/type.php"> النوع</a></li>
                <li><a href="../edit_model/model.php"> الماركة والموديل</a></li>
                <li><a href="../edit_output_dir/dir.php"> جهات الصرف</a></li>
                <li><a href="../edit_out2_receiver/out2_receiver.php"> ضباط العهدة </a></li>


                <li><a href="" style="position: absolute;left: 25px;">تسجيل الخروج</a></li>
            </ul>
        </nav>
    </header>
    <?php
            require_once "../../../../config/connect.php";
            require_once "../../../../config/used_functions.php";


            if ($_POST["update"] == "تفعيل / إلغاء تفعيل جهة") {
                echo '<p DIR="rtl" align="center"> <FONT FACE="arial" SIZE="6" ><B> تفعيل أو إلغاء تفعيل جهة التوريد</B></FONT></p>';
                echo '<form action="dir.php" method="post" DIR="rtl"> <table>
                <tr><td><label> ادخل كود الجهة </label></td><td><input type="text" name="Dir_ID" size="2"></td></tr>
		<tr><td><input type="submit" name="editinput" value="تفعيل" onclick="return confirm(\'تأكيد التفعيل\');">
                <input type="submit" name="editinput" value="إلغاء التفعيل" onclick="return confirm(\'تأكيد إلغاء التفعيل\');"></td></tr></table></form>';
            } elseif ($_POST["update"] == "تعديل جهة") {
                echo '<p DIR="rtl" align="center"> <FONT FACE="arial" SIZE="6" ><B> تعديل الجهة </B></FONT></p>';
                echo '<form action="dir.php" method="post" DIR="rtl"><table>
                <tr><td><label> ادخل كود المورد المراد تعديله </label></td><td><input type="text" name="Dir_ID" size="2"></td></tr>
		<tr><td><label> ادخل الاسم الجديد</label></td><td><input type="text" name="Dir_NM"></td></tr>
		<tr><td><input type="submit" name="editinput" value="تعديل" onclick="return confirm(\'تأكيد\');"></td></tr></table></form>';
            } elseif ($_POST["update"] == "اضافة جهة") {
                echo '<p DIR="rtl" align="center"> <FONT FACE="arial" SIZE="6" ><B> اضافة الجهة </B></FONT></p>';

                echo '<form action="dir.php" method="post" DIR="rtl"> <table>
                <tr><td><label> ادخل الكود : اختيارى</label></td><td><input type="text" name="Dir_ID" size="2"></td></tr>
		<tr><td><label> ادخل اسم المورد </label></td><td><input type="text" name="Dir_NM"></td></tr>
		<tr><td><input type="submit" name="editinput" value="اضافة" onclick="return confirm(\'تأكيد\');"></td></tr></table>';
            }
        }
        ?>

    <footer id="pageFooter">

        <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>
        <p align="center">جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى 2025 &copy;</p>

    </footer>
</body>

</html>