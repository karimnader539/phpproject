<html>
    <head>
        <meta charset="utf-8">
        <title>ضباط العهدة</title>
        <link href="../../../../config/_css/edit_code.css?v=20261201_v5" rel="stylesheet" media="screen">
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
                require_once "../../../../config/activity_logger.php";

// <<<<<-----DIR_EDIT------->>>>>>>>>
                if (isset($_POST["move_out2_receiver"])) {
                    $out2_receiver_ID = filter_var($_POST["out2_receiver_ID"], FILTER_SANITIZE_STRING);
                    if (!empty($_POST["Dir1_ID"]) && !empty($_POST["Dir2_NM"])) {
                        $Dir1_ID = filter_var($_POST["Dir1_ID"], FILTER_SANITIZE_NUMBER_INT);
                        $oldReceiverRecord = activityLogReadRecord("out2_receiver", $out2_receiver_ID);
                        $removedConsumableRows = array();
                        $removedRowsQuery = mysql_query(
                            "SELECT output_2_ID FROM consumed_output2 WHERE out2_receiver_ID='" . mysql_real_escape_string($out2_receiver_ID) . "'"
                        );
                        if (!$removedRowsQuery) {
                            die("Database access failed: " . mysql_error());
                        }
                        while ($removedRow = mysql_fetch_assoc($removedRowsQuery)) {
                            $removedId = (int) $removedRow["output_2_ID"];
                            $removedConsumableRows[$removedId] = activityLogReadRecord("consumed_output2", $removedId);
                        }
                        $removedDeviceRows = array();
                        $removedRowsQuery = mysql_query(
                            "SELECT output_2_ID, Device_ID FROM output_2 WHERE out2_receiver_ID='" . mysql_real_escape_string($out2_receiver_ID) . "'"
                        );
                        if (!$removedRowsQuery) {
                            die("Database access failed: " . mysql_error());
                        }
                        while ($removedRow = mysql_fetch_assoc($removedRowsQuery)) {
                            $removedId = (int) $removedRow["output_2_ID"];
                            $removedDeviceRows[$removedId] = array(
                                "record" => activityLogReadRecord("output_2", $removedId),
                                "device_id" => (int) $removedRow["Device_ID"]
                            );
                        }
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
                                foreach ($removedConsumableRows as $removedId => $oldRecord) {
                                    writeActivityLog(
                                        "delete",
                                        "consumed_output2",
                                        $removedId,
                                        "تم حذف سجل تسليم المستهلك أثناء تغيير جهة المستلم",
                                        $oldRecord,
                                        null
                                    );
                                }

                                $sql = " delete from output_2  where out2_receiver_ID='$out2_receiver_ID' ";
                                $result = mysql_query($sql);
                                if (!$result) {
                                    die("<br>Database access failed: " . mysql_error());
                                }
                                foreach ($removedDeviceRows as $removedId => $row) {
                                    writeActivityLog(
                                        "delete",
                                        "output_2",
                                        $removedId,
                                        "تم حذف سجل تسليم الجهاز أثناء تغيير جهة المستلم",
                                        $row["record"],
                                        null,
                                        $row["device_id"]
                                    );
                                }
                                $sql = " update out2_receiver set Dir1_ID='$Dir1_ID', Dir2_ID='$Dir2_ID' where out2_receiver_ID='$out2_receiver_ID' ";
                                $result = mysql_query($sql);
                                if (!$result) {
                                    die("<br>Database access failed: " . mysql_error());
                                }
                                writeActivityLog(
                                    "update",
                                    "out2_receiver",
                                    $out2_receiver_ID,
                                    "تم نقل المستلم إلى جهة جديدة",
                                    $oldReceiverRecord,
                                    activityLogReadRecord("out2_receiver", $out2_receiver_ID)
                                );
                                echo "<h2>تم اخلاء العهدة بنجاح</h2>";
                                echo "<h2>تم النقل بنجاح</h2>";
                            }
                        }
                    }
                }elseif (isset($_POST["edit_out2_receiver"])) {
                    $val = $_POST["edit_out2_receiver"];
                    if ($val == "حذف") {

                        $out2_receiver_ID = isset($_POST["out2_receiver_ID"]) && is_scalar($_POST["out2_receiver_ID"])
                            ? filter_var($_POST["out2_receiver_ID"], FILTER_VALIDATE_INT)
                            : false;
                        if ($out2_receiver_ID !== false && $out2_receiver_ID > 0) {
                            $receiverResult = mysql_query(
                                "SELECT out2_receiver_ID FROM out2_receiver WHERE out2_receiver_ID = " . (int) $out2_receiver_ID . " LIMIT 1"
                            );
                            if (!$receiverResult) {
                                die("Database access failed: " . mysql_error());
                            }
                            if (mysql_num_rows($receiverResult) === 0) {
                                echo 'الشخص المحدد غير موجود' . "<br><br>";
                            } else {
                                $custodyResult = mysql_query(
                                    "SELECT
                                        (SELECT COUNT(*) FROM output_2 WHERE out2_receiver_ID = " . (int) $out2_receiver_ID . ") AS device_count,
                                        (SELECT COUNT(*) FROM consumed_output2 WHERE out2_receiver_ID = " . (int) $out2_receiver_ID . ") AS consumable_count"
                                );
                                if (!$custodyResult) {
                                    die("Database access failed: " . mysql_error());
                                }
                                $custody = mysql_fetch_assoc($custodyResult);
                                $deviceCount = (int) $custody["device_count"];
                                $consumableCount = (int) $custody["consumable_count"];
                                if ($deviceCount > 0 || $consumableCount > 0) {
                                    echo 'لا يمكن حذف الشخص لوجود عهدة مسجلة عليه: ' .
                                        $deviceCount . ' جهاز و' . $consumableCount . ' سجل مستهلكات. ' .
                                        'يجب تسوية العهدة أو نقلها أولاً.' . "<br><br>";
                                } else {
                                    $oldReceiverRecord = activityLogReadRecord("out2_receiver", $out2_receiver_ID);
                                    $result = mysql_query("delete from out2_receiver where out2_receiver_ID = " . (int) $out2_receiver_ID);
                                    if (!$result) {
                                        die("Database access failed: " . mysql_error());
                                    }
                                    writeActivityLog(
                                        "delete",
                                        "out2_receiver",
                                        $out2_receiver_ID,
                                        "تم حذف سجل المستلم",
                                        $oldReceiverRecord,
                                        null
                                    );
                                    echo "تم حذف الشخص " . "<br><br>";
                                }
                            }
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
                        $out2_receiver_SSN = isset($_POST["out2_receiver_SSN"]) ? trim(filter_var($_POST["out2_receiver_SSN"], FILTER_SANITIZE_STRING)) : '';
                        $out2_receiver_SSN_SQL = $out2_receiver_SSN === '' ? 'NULL' : "'$out2_receiver_SSN'";
                        $Dir1_ID = filter_var($_POST["Dir1_ID"], FILTER_SANITIZE_NUMBER_INT);
                        $Dir2_NM = filter_var($_POST["Dir2_NM"], FILTER_SANITIZE_STRING);
                        $Dir2_ID = return_dir2_ID($Dir2_NM, $Dir1_ID);
                        $mobile_num1 = isset($_POST["mobile_num1"]) ? filter_var($_POST["mobile_num1"], FILTER_SANITIZE_STRING) : '';
                        $mobile_num2 = isset($_POST["mobile_num2"]) ? filter_var($_POST["mobile_num2"], FILTER_SANITIZE_STRING) : '';

                        $sql = " insert into out2_receiver values ('$out2_receiver_ID','$Rank_NM','$out2_receiver_NM','$Oldest_NUM','$Dir1_ID','$Dir2_ID','$mobile_num1','$mobile_num2',$out2_receiver_SSN_SQL)";
                        $result = mysql_query($sql);
                        if (!$result)
                            die("Database access failed: " . mysql_error());
                        writeActivityLog(
                            "create",
                            "out2_receiver",
                            $out2_receiver_ID,
                            "تمت إضافة سجل مستلم",
                            null,
                            activityLogReadRecord("out2_receiver", $out2_receiver_ID)
                        );
                        echo "تم اضافة الشخص " . "<br><br>";
                    } elseif ($val == "تعديل") {

                        $out2_receiver_ID = filter_var($_POST["out2_receiver_ID"], FILTER_SANITIZE_STRING);
                        $out2_receiver_NM = filter_var($_POST["out2_receiver_NM"], FILTER_SANITIZE_STRING);
                        $Oldest_NUM = filter_var($_POST["Oldest_NUM"], FILTER_SANITIZE_STRING);
                        $Rank_NM = filter_var($_POST["Rank_NM"], FILTER_SANITIZE_STRING);

                        $out2_receiver_SSN = isset($_POST["out2_receiver_SSN"]) ? trim(filter_var($_POST["out2_receiver_SSN"], FILTER_SANITIZE_STRING)) : '';
                        $out2_receiver_SSN_SQL = $out2_receiver_SSN === '' ? 'NULL' : "'$out2_receiver_SSN'";

                        $Dir1_ID = filter_var($_POST["Dir1_ID"], FILTER_SANITIZE_NUMBER_INT);

                        if (isset($_POST["Dir2_NM"])) {
                            $Dir2_NM = filter_var($_POST["Dir2_NM"], FILTER_SANITIZE_STRING);
                            $Dir2_ID = return_dir2_ID($Dir2_NM, $Dir1_ID);
                        } else {
                            $Dir2_ID = filter_var($_POST["Dir2_ID"], FILTER_SANITIZE_STRING);
                        }

                        $mobile_num1 = isset($_POST["mobile_num1"]) ? filter_var($_POST["mobile_num1"], FILTER_SANITIZE_STRING) : '';
                        $mobile_num2 = isset($_POST["mobile_num2"]) ? filter_var($_POST["mobile_num2"], FILTER_SANITIZE_STRING) : '';

                        $oldReceiverRecord = activityLogReadRecord("out2_receiver", $out2_receiver_ID);
                        $sql = " update out2_receiver set Rank_NM='$Rank_NM',out2_receiver_NM='$out2_receiver_NM',Oldest_NUM='$Oldest_NUM', Dir1_ID='$Dir1_ID', Dir2_ID='$Dir2_ID', mobile_num1='$mobile_num1',mobile_num2='$mobile_num2',out2_receiver_SSN=$out2_receiver_SSN_SQL where out2_receiver_ID='$out2_receiver_ID' ";
                        $result = mysql_query($sql);
                        if (!$result) {
                            die("<br>Database access failed: " . mysql_error());
                        }
                        writeActivityLog(
                            "update",
                            "out2_receiver",
                            $out2_receiver_ID,
                            "تم تعديل سجل المستلم",
                            $oldReceiverRecord,
                            activityLogReadRecord("out2_receiver", $out2_receiver_ID)
                        );
                        echo "تم تعديل البيانات " . "<br><br>";
                    }
                }
                // <td><input type="submit" name="update" value="نقل شخص"></td> put it in line 295 - 6

                $sql = "select * from out2_receiver ORDER BY out2_receiver_ID ASC";

                echo '<p align="center"> <FONT FACE="arial" SIZE="6" ><B>جدول الاشخاص  </B></FONT></p>';

                echo '<P><form action="edit_out2_receiver.php" method="post" DIR="rtl">
                <table >
                    <tr>
                        <td><input type="submit" name="update" value="حذف شخص"></td>
                        <td><input type="submit" name="update" value="اضافة شخص"></td>
                        <td><input type="submit" name="update" value="تعديل بيانات شخص"></td>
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

    <script src="../../../../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>

</html>
