<html>

<head>
    <meta charset="utf-8">
    <title>الفئات</title>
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
                <li><a href="../edit_type/type.php" class="current"> الانواع</a></li>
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



        if (isset($_POST["edittype"])) {
            $val = $_POST["edittype"];

            if ($val == "تفعيل" || $val == "إلغاء التفعيل") {

                $Type_ID = isset($_POST["Type_ID"]) && is_scalar($_POST["Type_ID"])
                    ? filter_var($_POST["Type_ID"], FILTER_VALIDATE_INT)
                    : false;

                if ($Type_ID !== false) {
                    $is_active = $val == "تفعيل" ? 1 : 0;
                    $sql = "update device_type set is_active = $is_active where Type_ID = $Type_ID";
                    $result = mysql_query($sql);
                    if (!$result)
                        die("Database access failed: " . mysql_error());
                    echo ($is_active ? "تم تفعيل النوع " : "تم إلغاء تفعيل النوع ") . "<br><br>";
                } else {
                    echo 'خطأ فى تغيير حالة النوع' . "<br><br>";
                }
            } elseif ($val == "تعديل") {
                $Type_ID = isset($_POST["Type_ID"]) && is_scalar($_POST["Type_ID"])
                    ? filter_var($_POST["Type_ID"], FILTER_VALIDATE_INT)
                    : false;
                $Type_NM = isset($_POST["Type_NM"]) && is_string($_POST["Type_NM"])
                    ? trim($_POST["Type_NM"])
                    : "";

                if ($Type_ID !== false && $Type_NM !== "") {
                    $Type_NM = mysql_real_escape_string($Type_NM);
                    $sql = "update device_type set Type_NM = '$Type_NM' where Type_ID = $Type_ID ";
                    $result = mysql_query($sql);
                    if (!$result)
                        die("Database access failed: " . mysql_error());
                    echo "تم تعديل النوع " . "<br><br>";
                } else {
                    echo 'خطأ فى  التعديل' . "<br><br>";
                }
            } elseif ($val == "اضافة") {
                $entered_type_id = isset($_POST["Type_ID"]) && is_string($_POST["Type_ID"])
                    ? trim($_POST["Type_ID"])
                    : "";
                if ($entered_type_id !== "") {
                    $Type_ID = filter_var($entered_type_id, FILTER_VALIDATE_INT);
                } else {
                    $sql = "select max(Type_ID) from device_type";
                    $result = mysql_query($sql);
                    if (!$result)
                        die("Database access failed: " . mysql_error());
                    $row_data = mysql_fetch_row($result);
                    $Type_ID = $row_data[0] + 1;
                }
                $Type_NM = isset($_POST["Type_NM"]) && is_string($_POST["Type_NM"])
                    ? trim($_POST["Type_NM"])
                    : "";
                if ($Type_ID !== false && $Type_NM !== "") {
                    $Type_NM = mysql_real_escape_string($Type_NM);
                    $sql = "insert into device_type (Type_ID, Type_NM, is_active) values ('$Type_ID', '$Type_NM', 1)";
                    $result = mysql_query($sql);
                    if (!$result)
                        die("Database access failed: " . mysql_error());
                    echo "تم اضافة النوع " . "<br><br>";
                } else {
                    echo 'خطأ فى الاضافة' . "<br><br>";
                }
            }
        }
        $sql = "select Type_ID, Type_NM, is_active from device_type ORDER BY Type_ID ASC";

        echo '<p align="center"> <FONT FACE="arial" SIZE="6" ><B> جدول أنواع الأجهزة</B></FONT></p>';
        
        echo '<P><form action="edit_type.php" method="post" DIR="rtl">
                <table>
    <tr>
        <td style="text-align: center;">
            <input type="submit" name="update" value="إلغاء تفعيل نوع" style="display: block; margin: auto;">
        </td>
        <td style="text-align: center;">
            <input type="submit" name="update" value="تفعيل نوع" style="display: block; margin: auto;">
        </td>
        <td style="text-align: center;">
            <input type="submit" name="update" value="تعديل نوع" style="display: block; margin: auto;">
        </td>
        <td style="text-align: center;">
            <input type="submit" name="update" value="اضافة نوع" style="display: block; margin: auto;">
        </td>
    </tr>
</table>

            </form>';
        
        
        echo '<form><table border="3" width="50%"><thead><tr><th>كود</th><th>النوع</th><th>الحالة</th></tr></thead><tbody>';
        $result = mysql_query($sql);
        if (!$result)
            die("Database access failed: " . mysql_error());
        while ($row_data = mysql_fetch_row($result)) {
            $Type_NM = htmlspecialchars($row_data[1], ENT_QUOTES, 'UTF-8');
            $status = (int) $row_data[2] === 1 ? "مفعل" : "غير مفعل";
            echo "<tr><td>" . $row_data[0] . "</td><td>" . $Type_NM . "</td><td>" . $status . "</td></tr>";
        }
        echo '</table></form>';


        
        ?>




    <footer id="pageFooter">

        <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>
        <p>جميع الحقوق محفوظة ل0 0 2018 &copy;
        </p>

    </footer>

</body>

</html>