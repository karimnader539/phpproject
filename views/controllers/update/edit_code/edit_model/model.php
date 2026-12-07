<html>

<head>
    <meta charset="utf-8">
    <title>الماركة والموديل</title>
    <link href="../../../../config/_css/edit_code.css" rel="stylesheet" media="screen">

</head>

<body dir="rtl">

    <header id="mainHeader">
        <img src="../../../../config/_images/لوجو ألوان جديد.png" alt="شعار 0" class="main-logo">
        <p style=" font-size : 25pt; color : #2c56ba "><b>0</b></p>
        <p style=" font-size : 15pt; padding-right: 20px">0</p>
        <p style=" font-size : 15pt; padding-right: 20px"> 0</p>

        <nav class="main-nav">
            <ul>
                <li><a href="../../../../index.php">الصفحة الرئيسية</a></li>
                <li><a href="../edit_input_dir/dir.php"> جهات التوريد</a></li>
                <li><a href="../edit_maintainance_co/maintainance_co.php"> شركات الصيانة</a></li>
                <li><a href="../edit_type/type.php"> الانواع</a></li>
                <li><a href="../edit_model/model.php" class="current"> الماركة والموديل</a></li>
                <li><a href="../edit_output_dir/dir.php"> جهات الصرف</a></li>
                <li><a href="../edit_out2_receiver/out2_receiver.php"> ضباط العهدة </a></li>

                <li><a href="" style="position: absolute;left: 25px;">تسجيل الخروج</a></li>
            </ul>
        </nav>
    </header>

    <?php
        require_once "../../../../config/connect.php";
        require_once "../../../../config/used_functions.php";


// <<<<<-----DIR_EDIT------->>>>>>>>>
        if (isset($_POST["editmodel"])) {
            $val = $_POST["editmodel"];

            if ($val == "تفعيل" || $val == "إلغاء التفعيل") {
                $Model_ID = isset($_POST["Model_ID"]) && is_scalar($_POST["Model_ID"])
                    ? filter_var($_POST["Model_ID"], FILTER_VALIDATE_INT)
                    : false;
                if ($Model_ID !== false) {
                    $is_active = $val == "تفعيل" ? 1 : 0;
                    $sql = "update device_model set is_active = $is_active where Model_ID = $Model_ID";
                    $result = mysql_query($sql);
                    if (!$result)
                        die("Database access failed: " . mysql_error());
                    echo ($is_active ? "تم تفعيل الموديل " : "تم إلغاء تفعيل الموديل ") . "<br><br>";
                } else {
                    echo 'خطأ فى تغيير حالة الموديل' . "<br><br>";
                }
            } elseif ($val == "تعديل") {
                $Model_ID = isset($_POST["Model_ID"]) && is_scalar($_POST["Model_ID"])
                    ? filter_var($_POST["Model_ID"], FILTER_VALIDATE_INT)
                    : false;
                $Model_NM = isset($_POST["Model_NM"]) && is_string($_POST["Model_NM"]) ? trim($_POST["Model_NM"]) : "";
                $Type_NM = isset($_POST["Type_NM"]) && is_string($_POST["Type_NM"]) ? trim($_POST["Type_NM"]) : "";
                if ($Model_ID !== false && $Model_NM !== "" && $Type_NM !== "") {
                    $Model_NM = mysql_real_escape_string($Model_NM);
                    $Type_NM = mysql_real_escape_string($Type_NM);
                    $Type_ID = filter_var(getID("device_type", "Type_ID", "Type_NM", $Type_NM), FILTER_VALIDATE_INT);
                    if ($Type_ID === false) {
                        echo 'خطأ فى  التعديل' . "<br><br>";
                    } else {
                        $sql = "update device_model set Model_NM = '$Model_NM', Type_ID = $Type_ID where Model_ID = $Model_ID";
                        $result = mysql_query($sql);
                        if (!$result)
                            die("Database access failed: " . mysql_error());
                        echo "تم تعديل الموديل " . "<br><br>";
                    }
                } else {
                    echo 'خطأ فى  التعديل' . "<br><br>";
                }
            } elseif ($val == "اضافة") {

                $sql = "select max(Model_ID) from device_model";
                $result = mysql_query($sql);
                if (!$result)
                    die("Database access failed: " . mysql_error());
                $row_data = mysql_fetch_row($result);
                $Model_ID = $row_data[0] + 1;

                $Model_NM = isset($_POST["Model_NM"]) && is_string($_POST["Model_NM"]) ? trim($_POST["Model_NM"]) : "";
                $Type_NM = isset($_POST["Type_NM"]) && is_string($_POST["Type_NM"]) ? trim($_POST["Type_NM"]) : "";
                if ($Model_NM !== "" && $Type_NM !== "") {
                    $Model_NM = mysql_real_escape_string($Model_NM);
                    $Type_NM = mysql_real_escape_string($Type_NM);
                    $Type_ID = filter_var(getID("device_type", "Type_ID", "Type_NM", $Type_NM), FILTER_VALIDATE_INT);
                    if ($Type_ID === false) {
                        echo 'خطأ فى الاضافة' . "<br><br>";
                    } else {
                        $sql = "insert into device_model (Model_ID, Model_NM, Type_ID, is_active) values ('$Model_ID', '$Model_NM', '$Type_ID', 1)";
                        $result = mysql_query($sql);
                        if (!$result)
                            die("Database access failed: " . mysql_error());
                        echo "تم اضافة الموديل " . "<br><br>";
                    }
                } else {
                    echo 'خطأ فى الاضافة' . "<br><br>";
                }
            }
        }
        $sql = "select Model_ID, Model_NM, Type_ID, CASE WHEN is_active = 1 THEN 'مفعل' ELSE 'غير مفعل' END as activation_status from device_model ORDER BY Model_ID ASC";

        echo '<p align="center"> <FONT FACE="arial" SIZE="6" ><B> جدول موديلات الأجهزة</B></FONT></p>';

        echo '<P><form action="editmodel.php" method="post" DIR="rtl">
               <table>
    <tr>
        <td style="text-align: center;">
            <input type="submit" name="update" value="تفعيل / إلغاء تفعيل موديل" style="display: block; margin: auto;">
        </td>
        <td style="text-align: center;">
            <input type="submit" name="update" value="تعديل موديل" style="display: block; margin: auto;">
        </td>
        <td style="text-align: center;">
            <input type="submit" name="update" value="اضافة موديل" style="display: block; margin: auto;">
        </td>
    </tr>
</table>

            </form>';


        echo '<form><table border="3" size="50%"><thead><tr><th>كود</th><th>الموديل</th><th>النوع</th><th>الحالة</th></tr></thead>';
        displayTableBody($sql, "device_type", 2);
        echo '</table></form>';
        ?>




    <footer id="pageFooter">

        <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>
        <p>جميع الحقوق محفوظة ل0 0 2018 &copy;
        </p>

    </footer>

</body>

</html>