<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>جهات الصرف</title>
<link href="../../../../config/_css/edit_code.css?v=20261201_v5" rel="stylesheet" media="screen">    </head>
    <body dir="rtl">
        <header id="mainHeader">
             <img src="../../../../config/_images/لوجو ألوان جديد.png" alt="شعار الأمن المركزي" class="main-logo">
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
                    <li><a href="../../../../index.php">الصفحة الرئيسية</a></li>
                    <li><a href="../edit_input_dir/dir.php" > جهات التوريد</a></li>
                    <li><a href="../edit_maintainance_co/maintainance_co.php" > شركات الصيانة</a></li>
                    <li><a href="../edit_type/type.php" > النوع</a></li>
                    <li><a href="../edit_model/model.php" > الماركة والموديل</a></li>
                    <li><a href="../edit_output_dir/dir.php" class="current"> جهات الصرف</a></li>  
                    <li><a href="../edit_out2_receiver/out2_receiver.php"> ضباط العهدة </a></li>                                        
                   
                    <li><a href="" style="position: absolute;left: 25px;">تسجيل الخروج</a></li>
                </ul>
            </nav>
        </header>
        <?php
       
            require_once "../../../../config/connect.php";
            require_once "../../../../config/used_functions.php";


            if ($_POST["update"] == "تفعيل / إلغاء تفعيل جهة") {
                echo '<p DIR="rtl" align="center"> <FONT FACE="arial" SIZE="6" ><B> تفعيل أو إلغاء تفعيل جهة صرف رئيسية</B></FONT></p>';
                echo '<form action="dir.php" method="post" DIR="rtl"><table>
                <tr><td><label>اختر الجهة الرئيسية</label></td><td><select name="Dir1_ID" required><option value="">-- اختر جهة --</option>';
                $result = mysql_query("select Dir1_ID, Dir1_NM, is_active from dir1_output order by Dir1_ID");
                if (!$result) {
                    die("Database access failed: " . mysql_error());
                }
                while ($row = mysql_fetch_assoc($result)) {
                    $status = (int) $row["is_active"] === 1 ? "مفعل" : "غير مفعل";
                    echo '<option value="' . (int) $row["Dir1_ID"] . '">' . (int) $row["Dir1_ID"] . ' - ' . htmlspecialchars($row["Dir1_NM"], ENT_QUOTES, "UTF-8") . ' (' . $status . ')</option>';
                }
                echo '</select></td><td><input type="submit" name="editdir1" value="تفعيل" onclick="return confirm(\'تأكيد التفعيل\');">
                <input type="submit" name="editdir1" value="إلغاء التفعيل" onclick="return confirm(\'تأكيد إلغاء التفعيل\');"></td></tr></table></form>';
            } elseif ($_POST["update"] == "تعديل جهة") {
                echo '<p DIR="rtl" align="center"> <FONT FACE="arial" SIZE="6" ><B> تعديل قطاع </B></FONT></p>';
                echo '<form action="dir.php" method="post" DIR="rtl"><table>
                <tr><td><label>اختر الجهة المراد تعديلها</label></td><td><select name="Dir1_ID" required><option value="">-- اختر جهة --</option>';
                $result = mysql_query("select Dir1_ID, Dir1_NM from dir1_output order by Dir1_ID");
                if (!$result) {
                    die("Database access failed: " . mysql_error());
                }
                while ($row = mysql_fetch_assoc($result)) {
                    echo '<option value="' . (int) $row["Dir1_ID"] . '">' . (int) $row["Dir1_ID"] . ' - ' . htmlspecialchars($row["Dir1_NM"], ENT_QUOTES, "UTF-8") . '</option>';
                }
                echo '</select></td></tr>
		<tr><td><label> ادخل الاسم الجديد</label></td><td><input type="text" name="Dir1_NM"></td></tr>
		<tr><td><input type="submit" name="editdir1" value="تعديل" onclick="return confirm(\'تأكيد\');"></td></tr></table></form>';
            } elseif ($_POST["update"] == "اضافة جهة") {
                echo '<p DIR="rtl" align="center"> <FONT FACE="arial" SIZE="6" ><B> اضافة قطاع </B></FONT></p>';

                echo '<form action="dir.php" method="post" DIR="rtl"> <table>
                <tr><td><label> ادخل الكود : اختيارى</label></td><td><input type="text" name="Dir1_ID" size="2"></td></tr>
		<tr><td><label> ادخل اسم القطاع </label></td><td><input type="text" name="Dir1_NM"></td></tr>
		<tr><td><input type="submit" name="editdir1" value="اضافة" onclick="return confirm(\'تأكيد\');"></td></tr></table>';
            }
        }
        ?>

      <footer id="pageFooter">

            <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>         
            <p  align="center" >جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى  2025 &copy;</p> 

        </footer>
    <script src="../../../../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>
</html>