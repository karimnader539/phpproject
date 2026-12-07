<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>الفئات</title>
    <link href="../../../../config/_css/edit_code.css" rel="stylesheet" media="screen">
</head>

<body bgcolor="8FDFEF" dir="rtl">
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
                <li><a href="../edit_input_dir/dir.php"> جهات التوريد</a></li>
                <li><a href="../edit_maintainance_co/maintainance_co.php"> شركات الصيانة</a></li>
                <li><a href="../edit_type/type.php" class="current"> النوع</a></li>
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


            if ($_POST["update"] == "إلغاء تفعيل نوع" || $_POST["update"] == "تفعيل نوع") {
                $action = $_POST["update"] == "تفعيل نوع" ? "تفعيل" : "إلغاء التفعيل";
                $action_label = $action == "تفعيل" ? "تفعيل" : "إلغاء تفعيل";
                echo '<p DIR="rtl" align="center"> <FONT FACE="arial" SIZE="6" ><B>' . $action_label . ' النوع</B></FONT></p>';
                echo '<form action="type.php" method="post" DIR="rtl"> <table>
                <tr><td><label> ادخل كود النوع المراد ' . $action_label . 'ه </label></td><td><input type="text" name="Type_ID" size="2"></td></tr>
		<tr><td><input type="submit" name="edittype" value="' . $action . '" onclick="return confirm(\'تأكيد\');"></td></tr></table></form>';
            } elseif ($_POST["update"] == "تعديل نوع") {
                echo '<p DIR="rtl" align="center"> <FONT FACE="arial" SIZE="6" ><B> تعديل النوع </B></FONT></p>';
                echo '<form action="type.php" method="post" DIR="rtl"><table>
                <tr><td><label> ادخل كود النوع المراد تعديله </label></td><td><input type="text" name="Type_ID" size="2"></td></tr>
		<tr><td><label> ادخل الاسم الجديد</label></td><td><input type="text" name="Type_NM"></td></tr>
		<tr><td><input type="submit" name="edittype" value="تعديل" onclick="return confirm(\'تأكيد\');"></td></tr></table></form>';
            } elseif ($_POST["update"] == "اضافة نوع") {
                echo '<p DIR="rtl" align="center"> <FONT FACE="arial" SIZE="6" ><B> اضافة النوع </B></FONT></p>';

                echo '<form action="type.php" method="post" DIR="rtl"> <table>
                <tr><td><label> ادخل الكود : اختيارى</label></td><td><input type="text" name="Type_ID" size="2"></td></tr>
		<tr><td><label> ادخل اسم النوع </label></td><td><input type="text" name="Type_NM"></td></tr>
		<tr><td><input type="submit" name="edittype" value="اضافة" onclick="return confirm(\'تأكيد\');"></td></tr></table>';
            }
        }
        ?>

    <footer id="pageFooter">

        <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>
        <p align="center">جميع الحقوق محفوظة ل0 0 2025 &copy;</p>

    </footer>
</body>

</html>