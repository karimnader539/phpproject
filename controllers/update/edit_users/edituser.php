<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Edit_Users</title>
        <link href="../../../config/_css/edit_code.css?v=20261201_v5" rel="stylesheet" media="screen">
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
                        <li><a href="../../../views/main_page.php"  >الصفحة الرئيسية</a></li>
                        <li><a href="user.php" title="editDir" class="current">ادارة المستخدمين</a></li>
                        <li class="dropdown"><a href="../edit_code/code.php" class="dropbtn" >تعديل اكواد</a>
                            <div class="dropdown-content">
                                <a href="../edit_code/edit_input_dir/dir.php" >تعديل جهات التوريد</a>
                                <a href="../edit_code/edit_maintainance_co/maintainance_co.php" >تعديل شركات الصيانة</a>
                                <a href="../edit_code/edit_type/type.php">تعديل النوع</a>
                                <a href="../edit_code/edit_model/model.php" >تعديل الماركة والموديل</a>
                                <a href="../edit_code/edit_output_dir/dir.php" >تعديل جهات الصرف</a>  
                            </div>
                        </li>
                        <li><a href="../../../views/logout.php" style="position: absolute;left: 25px;">تسجيل الخروج</a></li>
                    </ul>
                </nav>
            </header>
            <?php
            require_once "../../../config/connect.php";
            require_once "../../../config/used_functions.php";


            if ($_POST["update"] == "حذف مستخدم") {
                echo '<p DIR="rtl" align="center"> <FONT FACE="arial" SIZE="6" ><B>حذف مستخدم </B></FONT></p>';
                echo '<form action="user.php" method="post" DIR="rtl"> <table>
                    <tr><td><label> ادخل كود المستخدم المراد حذفه </label></td><td><input type="text" name="User_ID" size="2"></td></tr>
                    <tr><td><input type="submit" name="edit" value="حذف" onclick="return confirm(\'تأكيد\');"></td></tr></table></form>';
            } elseif ($_POST["update"] == "تعديل مستخدم") {
                echo '<p DIR="rtl" align="center"> <FONT FACE="arial" SIZE="6" ><B>تعديل مستخدم </B></FONT></p>';
                echo '<form action="user.php" method="post" DIR="rtl"> <table>
                    <tr><td><label> ادخل كود المستخدم المراد تعديل </label></td><td><input type="text" name="User_ID"></td></tr>
                    <tr><td><label> ادخل اسم المستخدم الجديد</label></td><td><input type="text" name="UserName"></td></tr>
                    <tr><td><label>ادخل كلمة المرور الجديدة</label></td><td><input type="text" name="Password"></td></tr>
                    <tr><td><label>ادخل الحالة الجديدة</label></td><td>';
                selectstate();
                echo '</td></tr><tr><td><input type="submit" name="edit" value="تعديل" onclick="return confirm(\'تأكيد\');"></td></tr></table></form>';
            } elseif ($_POST["update"] == "اضافة مستخدم") {
                echo '<p DIR="rtl" align="center"> <FONT FACE="arial" SIZE="6" ><B>اضافة مستخدم </B></FONT></p>';
                echo '<form action="user.php" method="post" DIR="rtl"><table>
                <tr><td><label> ادخل الكود : اختيارى</label></td><td><input type="text" name="User_ID" size="2"></td></tr>
		<tr><td><label> ادخل اسم المستخدم </label></td><td><input type="text" name="UserName"></td></tr>
                <tr><td><label>ادخل كلمة المرور </label></td><td><input type="text" name="Password"></td></tr>
                <tr><td><label>ادخل الحالة </label></td><td>';
                selectstate();
                echo '</td></tr><tr><td><input type="submit" name="edit" value="اضافة" onclick="return confirm(\'تأكيد\');"></td></tr></table></form>';
            }
        }
        ?>
        <footer id="pageFooter">

            <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>         
            <p  align="center" >جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى  2025 &copy;</p> 

        </footer>
    <script src="../../../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>
</html>