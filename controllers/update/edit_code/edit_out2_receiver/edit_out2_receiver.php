<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>ضباط العهدة</title>
        <link href="../../../../config/_css/edit_code.css?v=20261201_v5" rel="stylesheet" media="screen">
        <style>
            select{
                width: 400px
            }

        </style>
    </head>
    <body dir="rtl">
        <header id="mainHeader">
            <img src="../../../../config/_images/لوجو ألوان جديد.png" alt="شعار الأمن المركزي" class="main-logo">
            <p style=" font-size : 25pt; color : #2c56ba "><b>قطاع الأمن المركزى</b></p>
            <p style=" font-size : 15pt; padding-right: 20px"> الادارة العامة للأمانة العامة </p>
            <p style=" font-size : 15pt; padding-right: 20px"> ادارة تكنولوجيا المعلومات</p>
            <?php

            function selectView_onChange_out2($table, $attribute, $Dir1_ID = 0) {

                echo "<select name='Dir1_ID' id='Dir1_ID' onclick='SelectDir2()'>";
                echo "<option value =''></option>";
                if ($Dir1_ID == 0) {
                    echo "<option value ='3' > رئاسه القطاع </option>";
                    echo "<option value ='5' > ا.ع لرئاسه القوات </option>";
                    echo "<option value ='17' > ا.ع للامانه العامه</option>";
                } else {
                    if ($Dir1_ID == 3) {
                        echo "<option value ='3' SELECTED> رئاسه القطاع </option>";
                        echo "<option value ='5' > ا.ع لرئاسه القوات </option>";
                        echo "<option value ='17' > ا.ع للامانه العامه</option>";
                    }
                    if ($Dir1_ID == 5) {
                        echo "<option value ='3' > رئاسه القطاع </option>";
                        echo "<option value ='5' SELECTED> ا.ع لرئاسه القوات </option>";
                        echo "<option value ='17' > ا.ع للامانه العامه</option>";
                    }
                    if ($Dir1_ID == 17) {
                        echo "<option value ='3' > رئاسه القطاع </option>";
                        echo "<option value ='5' > ا.ع لرئاسه القوات </option>";
                        echo "<option value ='17' SELECTED> ا.ع للامانه العامه</option>";
                    }
                }
                echo '</select>';
            }

            function selectView_rank($table, $attribute, $Receiver_Rank_NM) {
                $sql = "select Rank_NM from rank ORDER BY Rank_ID ASC  ";
                $result = mysql_query($sql);
                if (!$result) {
                    die("Database access failed: " . mysql_error());
                }
                $row_count = mysql_num_rows($result);
                echo "<select name='$attribute' id='$attribute' >";
                
                echo "<option value =''></option>";
                for ($i = 0; $i < $row_count; $i++) {
                    $Rank_NM = mysql_result($result, $i, 0);
                    if ($Receiver_Rank_NM == $Rank_NM) {
                        echo "<option value ='$Rank_NM' SELECTED> $Rank_NM </option>";
                    } else {
                        echo "<option value ='$Rank_NM'> $Rank_NM </option>";
                    }
                }
                echo "</select>";
            }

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
                        <li><a href="../edit_output_dir/dir.php" > جهات الصرف</a></li>                                      
                        <li><a href="../edit_out2_receiver/out2_receiver.php" class="current"> ضباط العهدة </a></li>                                      

                        <li><a href="" style="position: absolute;left: 25px;">تسجيل الخروج</a></li>

                    </ul>
                </nav>
            </header>
            <?php
            require_once "../../../../config/connect.php";
            require_once "../../../../config/used_functions.php";

//Model_ID	Model_NM	Type_ID    device_model


            if (isset($_POST["update"])) {
                if ($_POST["update"] == "حذف شخص") {
                    echo '<p dir="rtl" align="center"><span style="font-size:2rem;color:#2c56ba;font-weight:bold;">حذف شخص</span></p>';
                    echo '<form action="out2_receiver.php" method="post" dir="rtl" style="margin-bottom:30px;">
                        <table style="width:100%;margin:0 auto;">
                            <colgroup>
                                <col style="width:40%">
                                <col style="width:60%">
                            </colgroup>
                            <tr>
                                <td><label for="delete_receiver_id">اختر الشخص المراد حذفه</label></td>
                                <td><select name="out2_receiver_ID" id="delete_receiver_id" required><option value="">-- اختر الشخص --</option>';
                    $receiverResult = mysql_query(
                        "SELECT r.out2_receiver_ID, r.out2_receiver_NM, rk.Rank_NM, d1.Dir1_NM, d2.Dir2_NM
                         FROM out2_receiver r
                         LEFT JOIN rank rk ON rk.Rank_NM = r.Rank_NM
                         LEFT JOIN dir1_output d1 ON d1.Dir1_ID = r.Dir1_ID
                         LEFT JOIN dir2_output d2 ON d2.Dir2_ID = r.Dir2_ID
                         ORDER BY r.out2_receiver_NM, r.out2_receiver_ID"
                    );
                    if (!$receiverResult) {
                        die("Database access failed: " . mysql_error());
                    }
                    while ($receiver = mysql_fetch_assoc($receiverResult)) {
                        $receiverName = htmlspecialchars($receiver["out2_receiver_NM"], ENT_QUOTES, "UTF-8");
                        $receiverRank = htmlspecialchars($receiver["Rank_NM"], ENT_QUOTES, "UTF-8");
                        $receiverDir1 = htmlspecialchars($receiver["Dir1_NM"], ENT_QUOTES, "UTF-8");
                        $receiverDir2 = htmlspecialchars($receiver["Dir2_NM"], ENT_QUOTES, "UTF-8");
                        echo '<option value="' . (int) $receiver["out2_receiver_ID"] . '">' .
                            $receiverName . ' - ' . $receiverRank . ' (' . $receiverDir1 . ' / ' . $receiverDir2 . ')</option>';
                    }
                    echo '</select></td>
                            </tr>
                            <tr>
                                <td colspan="2" style="text-align:center;padding-top:15px;">
                                    <input type="submit" name="edit_out2_receiver" value="حذف" onclick="return confirm(\'تأكيد\');">
                                </td>
                            </tr>
                        </table>
                    </form>';
                } elseif ($_POST["update"] == "اضافة شخص") {
                    echo '<p dir="rtl" align="center"><span style="font-size:2rem;color:#2c56ba;font-weight:bold;">اضافة شخص</span></p>';
                    echo '<form action="out2_receiver.php" method="post" dir="rtl" style="margin-bottom:30px;">
                        <table style="width:100%;margin:0 auto;">
                            <colgroup>
                                <col style="width:40%">
                                <col style="width:60%">
                            </colgroup>
                            <tr><td><label>ادخل اسم الشخص</label></td><td><input type="text" name="out2_receiver_NM"></td></tr>
                            <tr><td><label>ادخل رقم الاقدمية</label></td><td><input type="text" name="Oldest_NUM" placeholder="الرقم/السنة"></td></tr>
                            <tr><td><label>ادخل الرتبة</label></td><td>';
                                selectView_rank("rank", "Rank_NM","");
                    echo        '</td></tr>
                            <tr><td><label>ادخل الرقم القومي (اختياري)</label></td><td><input type="text" name="out2_receiver_SSN"></td></tr>
                            <tr><td><label>ادخل الجهة الرئيسية</label></td><td>';
                                selectView_onChange_out2("dir1_output", "Dir1_NM");
                    echo        '</td></tr>
                            <tr><td><label>ادخل الجهة الفرعية</label></td><td id="dir2"><select></select></td></tr>
                            <tr><td><label>ادخل رقم الموبايل1 (اختياري)</label></td><td><input type="text" name="mobile_num1"></td></tr>
                            <tr><td><label>ادخل رقم الموبايل2 (اختياري)</label></td><td><input type="text" name="mobile_num2"></td></tr>
                            <tr>
                                <td colspan="2" style="text-align:center;padding-top:15px;">
                                    <input type="submit" name="edit_out2_receiver" value="اضافة" onclick="return confirm(\'تأكيد\');">
                                </td>
                            </tr>
                        </table>
                    </form>';
                } elseif ($_POST["update"] == "تعديل بيانات شخص") {
                    echo '<p dir="rtl" align="center"><span style="font-size:2rem;color:#2c56ba;font-weight:bold;">تعديل بيانات شخص</span></p>';
                    echo '<form action="edit_out2_receiver.php" method="post" dir="rtl" style="margin-bottom:30px;">
                        <table style="width:100%;margin:0 auto;">
                            <colgroup>
                                <col style="width:40%">
                                <col style="width:60%">
                            </colgroup>
                            <tr>
                                <td><label for="edit_receiver_id">اختر الشخص المراد تعديل بياناته</label></td>
                                <td><select name="out2_receiver_ID" id="edit_receiver_id" required><option value="">-- اختر الشخص --</option>';
                    $receiverResult = mysql_query(
                        "SELECT r.out2_receiver_ID, r.out2_receiver_NM, rk.Rank_NM, d1.Dir1_NM, d2.Dir2_NM
                         FROM out2_receiver r
                         LEFT JOIN rank rk ON rk.Rank_NM = r.Rank_NM
                         LEFT JOIN dir1_output d1 ON d1.Dir1_ID = r.Dir1_ID
                         LEFT JOIN dir2_output d2 ON d2.Dir2_ID = r.Dir2_ID
                         ORDER BY r.out2_receiver_NM, r.out2_receiver_ID"
                    );
                    if (!$receiverResult) {
                        die("Database access failed: " . mysql_error());
                    }
                    while ($receiver = mysql_fetch_assoc($receiverResult)) {
                        $receiverName = htmlspecialchars($receiver["out2_receiver_NM"], ENT_QUOTES, "UTF-8");
                        $receiverRank = htmlspecialchars($receiver["Rank_NM"], ENT_QUOTES, "UTF-8");
                        $receiverDir1 = htmlspecialchars($receiver["Dir1_NM"], ENT_QUOTES, "UTF-8");
                        $receiverDir2 = htmlspecialchars($receiver["Dir2_NM"], ENT_QUOTES, "UTF-8");
                        echo '<option value="' . (int) $receiver["out2_receiver_ID"] . '">' .
                            $receiverName . ' - ' . $receiverRank . ' (' . $receiverDir1 . ' / ' . $receiverDir2 . ')</option>';
                    }
                    echo '</select></td>
                            </tr>
                            <tr>
                                <td colspan="2" style="text-align:center;padding-top:15px;">
                                    <input type="submit" name="update_receiver" value="تعديل" onclick="return confirm(\'تأكيد\');">
                                </td>
                            </tr>
                        </table>
                    </form>';
                } elseif ($_POST["update"] == "نقل شخص") {
                    echo '<p dir="rtl" align="center"><span style="font-size:2rem;color:#2c56ba;font-weight:bold;">نقل شخص</span></p>';
                    echo '<form action="edit_out2_receiver.php" method="post" dir="rtl" style="margin-bottom:30px;">
                        <table style="width:100%;margin:0 auto;">
                            <colgroup>
                                <col style="width:40%">
                                <col style="width:60%">
                            </colgroup>
                            <tr>
                                <td><label>ادخل كود الشخص المراد نقله</label></td>
                                <td><input type="text" name="out2_receiver_ID" size="2"></td>
                            </tr>
                            <tr>
                                <td colspan="2" style="text-align:center;padding-top:15px;">
                                    <input type="submit" name="move_reciever" value="متابعة" onclick="return confirm(\'تأكيد\');">
                                </td>
                            </tr>
                        </table>
                    </form>';
                }
                
            } elseif (isset($_POST["update_receiver"])) {

                $out2_receiver_ID = isset($_POST["out2_receiver_ID"]) && is_scalar($_POST["out2_receiver_ID"])
                    ? filter_var($_POST["out2_receiver_ID"], FILTER_VALIDATE_INT)
                    : false;
                if ($out2_receiver_ID === false || $out2_receiver_ID <= 0) {
                    echo 'اختيار الشخص غير صحيح' . "<br><br>";
                } else {
                    $receiverResult = mysql_query(
                        "SELECT out2_receiver_ID FROM out2_receiver WHERE out2_receiver_ID = " . (int) $out2_receiver_ID . " LIMIT 1"
                    );
                    if (!$receiverResult) {
                        die("Database access failed: " . mysql_error());
                    }
                    if (mysql_num_rows($receiverResult) === 0) {
                        echo 'الشخص المحدد غير موجود' . "<br><br>";
                    } else {
                        $Rank_NM = getName("out2_receiver", "Rank_NM", "out2_receiver_ID", $out2_receiver_ID);
                        $Dir1_ID = getName("out2_receiver", "Dir1_ID", "out2_receiver_ID", $out2_receiver_ID);
                        $Dir2_ID = getName("out2_receiver", "Dir2_ID", "out2_receiver_ID", $out2_receiver_ID);

                        echo '<p DIR="rtl" align="center"> <FONT FACE="arial" SIZE="6" ><B> تعديل شخص </B></FONT></p>';
                        echo '<form action="out2_receiver.php" method="post" DIR="rtl"> <table>     
                    <input type="hidden" name="out2_receiver_ID" value="';
                        echo (int) $out2_receiver_ID;
                        echo '">';
                        echo '<input type="hidden" name="Dir2_ID" value="';
                        echo (int) $Dir2_ID;
                        echo '">';
                        echo'<tr><td><label>  اسم الشخص </label></td><td><input type="text" name="out2_receiver_NM" value="';
                        printName("out2_receiver", "out2_receiver_NM", "out2_receiver_ID", $out2_receiver_ID);
                        echo'"></td></tr>
                <tr><td><label> ادخل رقم الاقدمية</label></td><td><input type="text" name="Oldest_NUM" placeholder="الرقم/السنة" value="';
                        printName("out2_receiver", "Oldest_NUM", "out2_receiver_ID", $out2_receiver_ID);
                        echo'"></td></tr>
                <tr><td><label> ادخل الرتبة </label></td><td>';
                        selectView_rank("rank", "Rank_NM", $Rank_NM);
                        echo '</td></tr>
                <tr><td><label>ادخل الرقم القومي</label></td><td><input type="text" name="out2_receiver_SSN" value="';
                        printName("out2_receiver", "out2_receiver_SSN", "out2_receiver_ID", $out2_receiver_ID);
                        echo'"></td></tr>
                <tr><td><label>ادخل  الجهة الرئيسية</label></td><td>';
                        selectView_onChange_out2("dir1_output", "Dir1_NM", $Dir1_ID);
                        echo '</td></tr>
                <tr><td><label>ادخل  الجهة الفرعية</label></td><td id="dir2">';
                        echo getName("dir2_output", "Dir2_NM", "Dir2_ID", $Dir2_ID) . " (*لتعديل الجهة الفرعية برجاء تحديد الجهة الرئيسية اولا)";
                        echo '</td></tr>
                <tr><td><label>ادخل رقم الموبايل1 </label></td><td><input type="text" name="mobile_num1" value="';
                        printName("out2_receiver", "mobile_num1", "out2_receiver_ID", $out2_receiver_ID);
                        echo'"></td></tr>
                <tr><td><label>ادخل  رقم الموبايل2</label></td><td><input type="text" name="mobile_num2" value="';
                        printName("out2_receiver", "mobile_num2", "out2_receiver_ID", $out2_receiver_ID);
                        echo'"></td></tr>
		<tr><td><input type="submit" name="edit_out2_receiver" value="تعديل" onclick="return confirm(\'تأكيد\');"></td></tr></table>';
                    }
                }
            }elseif (isset($_POST["move_reciever"])) {
                $out2_receiver_ID = $_POST["out2_receiver_ID"];
                $Rank_NM = getName("out2_receiver", "Rank_NM", "out2_receiver_ID", $out2_receiver_ID);
                $Dir1_ID = getName("out2_receiver", "Dir1_ID", "out2_receiver_ID", $out2_receiver_ID);
                $Dir1_NM = getName("dir1_output", "Dir1_NM", "Dir1_ID", $Dir1_ID);
                $Dir2_ID = getName("out2_receiver", "Dir2_ID", "out2_receiver_ID", $out2_receiver_ID);
                $Dir2_NM = getName("dir2_output", "Dir2_NM", "Dir2_ID", $Dir2_ID);

                echo '<h1>نقل شخص </h1>';
                echo '<h2>نقل : ' . getName("out2_receiver", "out2_receiver_NM", "out2_receiver_ID", $out2_receiver_ID) . " من : " . $Dir1_NM . " - " . $Dir2_NM . " الي : " . "</h2>";
                echo '<form action="out2_receiver.php" method="post" DIR="rtl"> <table>';
                echo '<input type="hidden" name="out2_receiver_ID" value="' . $out2_receiver_ID . '">';
                echo'<tr><td><label>  الجهة الرئيسية</label></td><td>';
                selectView_onChange_out2("dir1_output", "Dir1_NM");
                echo '</td></tr>
                <tr><td><label>  الجهة الفرعية</label></td><td id="dir2"><select></select>
                <tr><td><input type="submit" name="move_out2_receiver" value="نقل" onclick="return confirm(\'تأكيد النقل\');"></td></tr></table>';
            }
        }
        ?>

        <footer id="pageFooter">

            <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>         
            <p  align="center" >جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى  2025 &copy;</p> 

            <input type="hidden" value="">
        </footer>

        <script type="text/javascript">
            function SelectDir2() {
                var Dir1_ID = document.getElementById("Dir1_ID").value;
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("dir2").innerHTML = xmlhttp.responseText;
                    }
                };
                xmlhttp.open("GET", "../../../../config/step2Select.php?Dir1_ID=" + Dir1_ID, true);
                xmlhttp.send();
            }

        </script>
    <script src="../../../../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>
</html>