<html>
    <head>
        <meta charset="utf-8">
        <title>ضباط العهدة</title>
        <link href="../../../../config/_css/edit_code.css" rel="stylesheet" media="screen">
        <style>
            table{
                margin-bottom: 20px 
            }
        </style>
    </head>
    <body dir="rtl" >
        <?php
        session_start();
        if (isset($_SESSION['3ohda_userstate'])) {
            ?>
            <header id="mainHeader">
             <img src="../../../../config/_images/لوجو ألوان جديد.png" alt="شعار الأمن المركزي" class="main-logo">
                <p style=" font-size : 25pt; color : #2c56ba "><b>قطاع الأمن المركزى</b></p>
                <p style=" font-size : 15pt; padding-right: 20px"> الادارة العامة للأمانة العامة </p>
                <p style=" font-size : 15pt; padding-right: 20px"> ادارة تكنولوجيا المعلومات</p>
                <?php if ($_SESSION['3ohda_userstate'] == "admin") { ?>

                    <nav class="main-nav">
                        <ul>
                            <li><a href="../../../../index.php">الصفحة الرئيسية</a></li>
                            <li><a href="../edit_input_dir/dir.php" > جهات التوريد</a></li>
                            <li><a href="../edit_maintainance_co/maintainance_co.php" > شركات الصيانة</a></li>
                            <li><a href="../edit_type/type.php" > الانواع</a></li>
                            <li><a href="../edit_model/model.php" > الماركة والموديل</a></li>
                            <li><a href="../edit_output_dir/dir.php" > جهات الصرف</a></li>                                      
                            <li><a href="../edit_out2_receiver/out2_receiver.php" class="current"> ضباط العهدة </a></li>

                            <li><a href="" style="position: absolute;left: 25px;">تسجيل الخروج</a></li>
                        </ul>
                    </nav>
                </header>
                الترتيب : 
                <select name="order_attribute" id="order_attribute" style="width: 200px" onclick="Select_ordered_table()">
                    <option value="out2_receiver_ID">الاكواد</option>
                    <option value="Rank_ID">الرتبة</option>
                    <option value="out2_receiver_NM">الاسم</option>
                    <option value="Dir1_ID,Dir2_ID">الجهة الرئيسية</option>
                </select>

                <?php

                function displayTableBody_out2($sql, $table_name) {
                    $result = mysql_query($sql);
                    if (!$result) {
                        die("Database access failed: " . mysql_error());
                    }
                    $row_count = mysql_num_rows($result);
                    echo '<tbody>';
                    for ($i = 0; $i < $row_count; $i++) {
                        $row_data = mysql_fetch_row($result);
                        echo"<tr>";
                        for ($j = 0; $j < count($row_data); $j++) {
                            echo"<td>" . $row_data[$j] . "</td>";
                        }
                        echo"</tr>";
                    }
                    echo '</tbody>';
                }

                require_once "../../../../config/connect.php";
                require_once "../../../../config/used_functions.php";

// <<<<<-----DIR_EDIT------->>>>>>>>>
                if (isset($_POST["move_out2_receiver"])) {
                    $out2_receiver_ID = filter_var($_POST["out2_receiver_ID"], FILTER_SANITIZE_STRING);
                    if (!empty($_POST["Dir1_ID"]) && !empty($_POST["Dir2_NM"])) {
                        $Dir1_ID = filter_var($_POST["Dir1_ID"], FILTER_SANITIZE_NUMBER_INT);
                        if (isset($_POST["Dir1_ID"])) {
                            if (isset($_POST["Dir2_NM"])) {
                                $Dir2_NM = filter_var($_POST["Dir2_NM"], FILTER_SANITIZE_STRING);
                                $Dir2_ID = return_dir2_ID($Dir2_NM, $Dir1_ID);

                                $sql = " INSERT INTO consumed_output2_backup SELECT * FROM consumed_output2 WHERE out2_receiver_ID='$out2_receiver_ID' ";
                                $result = mysql_query($sql);
                                if (!$result) {
                                    die("<br>Database access failed: " . mysql_error());
                                }

                                $sql = " delete from consumed_output2 where out2_receiver_ID='$out2_receiver_ID' ";
                                $result = mysql_query($sql);
                                if (!$result) {
                                    die("<br>Database access failed: " . mysql_error());
                                }

                                $sql = " delete from output_2  where out2_receiver_ID='$out2_receiver_ID' ";
                                $result = mysql_query($sql);
                                if (!$result) {
                                    die("<br>Database access failed: " . mysql_error());
                                }
                                echo "<h2>تم اخلاء العهدة بنجاح</h2>";

                                $sql = " update out2_receiver set  Dir1_ID='$Dir1_ID', Dir2_ID='$Dir2_ID' where out2_receiver_ID='$out2_receiver_ID' ";
                                $result = mysql_query($sql);
                                if (!$result) {
                                    die("<br>Database access failed: " . mysql_error());
                                }
                                echo "<h2>تم النقل بنجاح</h2>";
                            }
                        }
                    }
                }elseif (isset($_POST["edit_out2_receiver"])) {
                    $val = $_POST["edit_out2_receiver"];
                    if ($val == "حذف") {

                        if (filter_var($_POST["out2_receiver_ID"], FILTER_VALIDATE_INT)) {
                            $out2_receiver_ID = $_POST["out2_receiver_ID"];
                            $sql = "delete from out2_receiver where out2_receiver_ID = $out2_receiver_ID ";
                            $result = mysql_query($sql);
                            if (!$result) {
                                die("Database access failed: " . mysql_error());
                            }
                            echo "تم حذف الشخص " . "<br><br>";
                        } else {
                            echo 'خطأ فى الحذف' . "<br><br>";
                        }
                    } elseif ($val == "اضافة") {

                        $sql = "select max(out2_receiver_ID) from out2_receiver";
                        $result = mysql_query($sql);
                        if (!$result) {
                            die("Database access failed: " . mysql_error());
                        }
                        $row_data = mysql_fetch_row($result);
                        $out2_receiver_ID = $row_data[0] + 1;

                        $out2_receiver_NM = filter_var($_POST["out2_receiver_NM"], FILTER_SANITIZE_STRING);
                        $Oldest_NUM = filter_var($_POST["Oldest_NUM"], FILTER_SANITIZE_STRING);
                        $Rank_NM = filter_var($_POST["Rank_NM"], FILTER_SANITIZE_STRING);
                        $out2_receiver_SSN = filter_var($_POST["out2_receiver_SSN"], FILTER_SANITIZE_STRING);
                        $Dir1_ID = filter_var($_POST["Dir1_ID"], FILTER_SANITIZE_NUMBER_INT);
                        $Dir2_NM = filter_var($_POST["Dir2_NM"], FILTER_SANITIZE_STRING);
                        $Dir2_ID = return_dir2_ID($Dir2_NM, $Dir1_ID);
                        $mobile_num1 = filter_var($_POST["mobile_num1"], FILTER_SANITIZE_STRING);
                        $mobile_num2 = filter_var($_POST["mobile_num2"], FILTER_SANITIZE_STRING);

                        $sql = " insert into out2_receiver values ('$out2_receiver_ID','$Rank_NM','$out2_receiver_NM','$Oldest_NUM','$Dir1_ID','$Dir2_ID','$mobile_num1','$mobile_num2','$out2_receiver_SSN')";
                        $result = mysql_query($sql);
                        if (!$result)
                            die("Database access failed: " . mysql_error());
                        echo "تم اضافة الشخص " . "<br><br>";
                    } elseif ($val == "تعديل") {

                        $out2_receiver_ID = filter_var($_POST["out2_receiver_ID"], FILTER_SANITIZE_STRING);
                        $out2_receiver_NM = filter_var($_POST["out2_receiver_NM"], FILTER_SANITIZE_STRING);
                        $Oldest_NUM = filter_var($_POST["Oldest_NUM"], FILTER_SANITIZE_STRING);
                        $Rank_NM = filter_var($_POST["Rank_NM"], FILTER_SANITIZE_STRING);

                        $out2_receiver_SSN = filter_var($_POST["out2_receiver_SSN"], FILTER_SANITIZE_STRING);

                        $Dir1_ID = filter_var($_POST["Dir1_ID"], FILTER_SANITIZE_NUMBER_INT);

                        if (isset($_POST["Dir2_NM"])) {
                            $Dir2_NM = filter_var($_POST["Dir2_NM"], FILTER_SANITIZE_STRING);
                            $Dir2_ID = return_dir2_ID($Dir2_NM, $Dir1_ID);
                        } else {
                            $Dir2_ID = filter_var($_POST["Dir2_ID"], FILTER_SANITIZE_STRING);
                        }

                        $mobile_num1 = filter_var($_POST["mobile_num1"], FILTER_SANITIZE_STRING);
                        $mobile_num2 = filter_var($_POST["mobile_num2"], FILTER_SANITIZE_STRING);

                        $sql = " update out2_receiver set Rank_NM='$Rank_NM',out2_receiver_NM='$out2_receiver_NM',Oldest_NUM='$Oldest_NUM', Dir1_ID='$Dir1_ID', Dir2_ID='$Dir2_ID', mobile_num1='$mobile_num1',mobile_num2='$mobile_num2',out2_receiver_SSN='$out2_receiver_SSN' where out2_receiver_ID='$out2_receiver_ID' ";
                        $result = mysql_query($sql);
                        if (!$result) {
                            die("<br>Database access failed: " . mysql_error());
                        }
                        echo "تم تعديل البيانات " . "<br><br>";
                    }
                }
                $sql = "select * from out2_receiver ORDER BY out2_receiver_ID ASC";

                echo '<p align="center"> <FONT FACE="arial" SIZE="6" ><B>جدول الاشخاص  </B></FONT></p>';

                echo '<P><form action="edit_out2_receiver.php" method="post" DIR="rtl">
                <table >
                    <tr>
                        <td><input type="submit" name="update" value="حذف شخص"></td>
                        <td><input type="submit" name="update" value="اضافة شخص"></td>
                        <td><input type="submit" name="update" value="تعديل بيانات شخص"></td>
                        <td><input type="submit" name="update" value="نقل شخص"></td>
                    </tr>
                </table>
            </form>';
                $sql = "select out2_receiver_ID,Rank_NM,out2_receiver_NM,Oldest_NUM,Dir1_NM,Dir2_NM,mobile_num1,mobile_num2,out2_receiver_SSN from out2_receiver  NATURAL JOIN dir1_output  NATURAL JOIN dir2_output ORDER BY out2_receiver_ID ASC";
                echo '<div id="out2_receiver_table">';
                echo '<table border="3" width=100% ><thead><tr><th>كود</th><th>الرتبة</th> <th>الاسم</th><th>رقم الاقدمية</th><th>الجهة الرئيسية</th><th>الجهة الفرعية</th><th>رقم الموبايل1</th><th>رقم الموبايل2</th><th>الرقم القومي</th></tr></thead>';
                displayTableBody($sql, "device_type");
                echo '</table>';
                echo '</div>';
                $sql = "SELECT Rank_NM,COUNT(out2_receiver_ID) FROM `out2_receiver` NATURAL JOIN rank GROUP BY Rank_NM ORDER by Rank_ID";
                echo '<table border="3" width=50% ><thead><tr><th>الرتبة</th> <th>العدد</th></tr></thead>';
                displayTableBody($sql, "total");
                echo '</table>';
            } else {
                echo "</header>";
                echo "<h1 align='center'> الصفحة غير متاحة لهذا المستخدم " . "<br></h1>";
            }
        } else {
            echo '<header id="mainHeader">
        <p style=" font-size : 25pt; color : #2c56ba "><b>قطاع الأمن المركزى</b></p>
        <p style=" font-size : 15pt; "> الادارة العامة للأمانة العامة &nbsp&nbsp&nbsp </p>
        <p style=" font-size : 15pt; "> ادارة تكنولوجيا المعلومات&nbsp&nbsp&nbsp&nbsp&nbsp</p></header>';
            echo "<h1 align='center'>رجاء تسجيل الدخول أولا" . " <br><a href='../../index.php' >تسجيل الدخول</a></h1>";
        }
        ?>

        <script>
            function Select_ordered_table() {
                var order_attribute = document.getElementById("order_attribute").value;
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("out2_receiver_table").innerHTML = xmlhttp.responseText;
                    }
                };
                xmlhttp.open("GET", "select_ordered_table.php?order_attribute=" + order_attribute, true);
                xmlhttp.send();
            }
        </script>
        <footer id = "pageFooter">
            <p class = "topLink"><a href = "#mainHeader">أعلى الصفحة</a></p>
            <p>جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى 2018 &copy;
            </p>
        </footer>

    </body>

</html>
