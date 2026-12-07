<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>جهات الصرف</title>
    <link href="../../../../config/_css/edit_code.css?v=20261201_v5" rel="stylesheet" media="screen">
</head>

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
        <nav>
            <ul>
                <li><a href="../../../../index.php">الصفحة الرئيسية</a></li>
                <li><a href="../edit_input_dir/dir.php"> جهات التوريد</a></li>
                <li><a href="../edit_maintainance_co/maintainance_co.php"> شركات الصيانة</a></li>
                <li><a href="../edit_type/type.php"> النوع</a></li>
                <li><a href="../edit_model/model.php"> الماركة والموديل</a></li>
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
                echo '<p DIR="rtl" align="center"> <FONT FACE="arial" SIZE="6" ><B> تفعيل أو إلغاء تفعيل جهة الصرف الفرعية </B></FONT></p>';
                echo '<form action="dir.php" method="post" DIR="rtl"><table>
                <tr><td><label for="activation_dir1_filter">اختر الجهة الرئيسية</label></td><td><select name="Dir1_ID" id="activation_dir1_filter" required><option value="">-- اختر الجهة الرئيسية --</option>';
                $result = mysql_query("select Dir1_ID, Dir1_NM from dir1_output order by Dir1_NM");
                if (!$result) {
                    die("Database access failed: " . mysql_error());
                }
                while ($row = mysql_fetch_assoc($result)) {
                    echo '<option value="' . (int) $row["Dir1_ID"] . '">' . htmlspecialchars($row["Dir1_NM"], ENT_QUOTES, "UTF-8") . '</option>';
                }
                echo '</select></td></tr>
                <tr><td><label for="activation_dir2_id">اختر الجهة الفرعية</label></td><td><select name="Dir2_ID" id="activation_dir2_id" required disabled><option value="">-- اختر الجهة الرئيسية أولا --</option>';
                $result = mysql_query("select Dir2_ID, Dir2_NM, Dir1_ID, is_active from dir2_output order by Dir2_NM");
                if (!$result) {
                    die("Database access failed: " . mysql_error());
                }
                while ($row = mysql_fetch_assoc($result)) {
                    $status = (int) $row["is_active"] === 1 ? "مفعل" : "غير مفعل";
                    echo '<option value="' . (int) $row["Dir2_ID"] . '" data-dir1-id="' . (int) $row["Dir1_ID"] . '">' .
                        (int) $row["Dir2_ID"] . ' - ' . htmlspecialchars($row["Dir2_NM"], ENT_QUOTES, "UTF-8") . ' (' . $status . ')</option>';
                }
                echo '</select></td></tr><tr><td colspan="2"><input type="submit" name="editdir2" value="تفعيل" onclick="return confirm(\'تأكيد التفعيل\');">
                <input type="submit" name="editdir2" value="إلغاء التفعيل" onclick="return confirm(\'تأكيد إلغاء التفعيل\');"></td></tr></table></form>';
                echo '<script>
                    (function () {
                        var parentSelect = document.getElementById("activation_dir1_filter");
                        var childSelect = document.getElementById("activation_dir2_id");
                        var childOptions = childSelect.getElementsByTagName("option");

                        parentSelect.addEventListener("change", function () {
                            var selectedParent = this.value;
                            childSelect.value = "";
                            childSelect.disabled = selectedParent === "";
                            childOptions[0].text = selectedParent ? "-- اختر جهة فرعية --" : "-- اختر الجهة الرئيسية أولا --";

                            for (var i = 1; i < childOptions.length; i++) {
                                childOptions[i].hidden = childOptions[i].getAttribute("data-dir1-id") !== selectedParent;
                            }
                        });
                    }());
                </script>';
            } elseif ($_POST["update"] == "تعديل جهة") {
                echo '<p DIR="rtl" align="center"> <FONT FACE="arial" SIZE="6" ><B> تعديل قطاع </B></FONT></p>';
                echo '<form action="dir.php" method="post" DIR="rtl"> <table>
                <tr><td><label for="edit_dir1_filter">اختر الجهة الرئيسية</label></td><td><select name="Dir1_ID" id="edit_dir1_filter" required><option value="">-- اختر الجهة الرئيسية --</option>';
                $result = mysql_query("select Dir1_ID, Dir1_NM from dir1_output order by Dir1_NM");
                if (!$result) {
                    die("Database access failed: " . mysql_error());
                }
                while ($row = mysql_fetch_assoc($result)) {
                    echo '<option value="' . (int) $row["Dir1_ID"] . '">' . htmlspecialchars($row["Dir1_NM"], ENT_QUOTES, "UTF-8") . '</option>';
                }
                echo '</select></td></tr>
                <tr><td><label for="edit_dir2_id">اختر الجهة الفرعية المراد تعديلها</label></td><td><select name="Dir2_ID" id="edit_dir2_id" required disabled><option value="">-- اختر الجهة الرئيسية أولا --</option>';
                $result = mysql_query("select Dir2_ID, Dir2_NM, Dir1_ID from dir2_output order by Dir2_ID");
                if (!$result) {
                    die("Database access failed: " . mysql_error());
                }
                while ($row = mysql_fetch_assoc($result)) {
                    echo '<option value="' . (int) $row["Dir2_ID"] . '" data-dir1-id="' . (int) $row["Dir1_ID"] . '">' .
                        (int) $row["Dir2_ID"] . ' - ' . htmlspecialchars($row["Dir2_NM"], ENT_QUOTES, "UTF-8") . '</option>';
                }
                echo '</select></td></tr>
		<tr><td><label> ادخل الاسم الجديد</label></td><td><input type="text" name="Dir2_NM" ></td></tr>
                <tr><td><label> الجهة الرئيسية التابعة لها</label></td><td>';
                selectView("dir1_output", "Dir1_NM");
                echo '</td></tr>
		<tr><td><input type="submit" name="editdir2" value="تعديل" onclick="return confirm(\'تأكيد\');"></td></tr></table></form>';
                echo '<script>
                    (function () {
                        var parentSelect = document.getElementById("edit_dir1_filter");
                        var childSelect = document.getElementById("edit_dir2_id");
                        var childOptions = childSelect.getElementsByTagName("option");

                        parentSelect.addEventListener("change", function () {
                            var selectedParent = this.value;
                            childSelect.value = "";
                            childSelect.disabled = selectedParent === "";
                            childOptions[0].text = selectedParent ? "-- اختر جهة فرعية --" : "-- اختر الجهة الرئيسية أولا --";

                            for (var i = 1; i < childOptions.length; i++) {
                                childOptions[i].hidden = childOptions[i].getAttribute("data-dir1-id") !== selectedParent;
                            }
                        });
                    }());
                </script>';
            } elseif ($_POST["update"] == "اضافة جهة") {
                echo '<p DIR="rtl" align="center"> <FONT FACE="arial" SIZE="6" ><B>اضافة قطاع </B></FONT></p>';
                echo '<form action="dir.php" method="post" DIR="rtl"><table>
                <tr><td><label> ادخل الكود : اختيارى</label></td><td><input type="text" name="Dir2_ID" size="2"></td></tr>
		<tr><td><label> ادخل اسم القطاع </label></td><td><input type="text" name="Dir2_NM"></td></tr>
                <tr><td><label> القطاع الرئيسى التابع له</label></td><td>';
                selectView("dir1_output", "Dir1_NM");
                echo '</td></tr>
              
                <tr><td><input type="submit" name="editdir2" value="اضافة" onclick="return confirm(\'تأكيد\');"></td></tr></table></form>';
            }
        }
        ?>

    <footer id="pageFooter">

        <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>
        <p align="center">جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى 2025 &copy;</p>

    </footer>
    <script src="../../../../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>

</html>