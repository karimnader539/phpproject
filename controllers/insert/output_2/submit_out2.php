<?php
session_start();
if (!isset($_SESSION['3ohda_userstate']) || !in_array($_SESSION['3ohda_userstate'], array("admin", "dataEntry"), true)) {
    http_response_code(403);
    die("الصرف متاح للمدير ومدخل البيانات فقط.");
}
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Submitted</title>
        <link href="../../../config/_css/select_consumed.css?v=20261201_v5" rel="stylesheet" media="screen">
         <style type="text/css">
            select{ width: 300px}
            fieldset{
                background: #f1f1f1;
                border: 1px solid #ccc;
                padding: 10px;
                width: 300px
            }
             legend{
                background: #f1f1f1;
                border: 1px solid #ccc;
                padding: 10px;
            }
         </style>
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
                        <li><a href="../../../index.php" >الصفحة الرئيسية</a></li>
                        <li><a href="../input/insert_in.php"  >توريد جهاز</a></li>
                        <li><a href="../output/insert_out.php">صرف جهاز</a></li> 
                        <li><a href="../output_2/insert_out2.php"  class="current">صرف ثاني</a></li> 
                        <li><a href="../output/edit_out_1.php" >نقل داخلى</a></li> 
                        <li><a href="../rubish/insert_rubish.php"  >تخريد جهاز</a></li> 
                        <li><a href="../discount/insert_discount.php"   >خصم جهاز</a></li>
                        <li><a href="../back_device/back_device.php" >ارتجاع جهاز</a></li> 
                        
                        <li><a href="../../../views/logout.php" style="position: absolute;left: 25px;" >تسجيل الخروج</a></li>
                    </ul>
                </nav>
            </header>
            <?php
            require_once "../../../config/connect.php";
            require_once "../../../config/used_functions.php";
            require_once "../../../config/activity_logger.php";
            require_once "../../../config/save_success.php";


// =============================================================================   
            if (isset($_POST["update"]) || isset($_POST["add"])) {

//                echo '<pre>';
//                print_r($_POST);
//                echo '<pre>';


                $sql = "select max(output_2_ID) from output_2";
                $result = mysql_query($sql);
                if (!$result) {
                    die("Database access failed: " . mysql_error());
                }
                $row_data = mysql_fetch_row($result);
                 $output_2_ID = $row_data[0] + 1;


                $Dir1_ID = filter_var($_POST["Dir1_ID"], FILTER_SANITIZE_NUMBER_INT);
                $Dir1_NM = getName("dir1_output", "Dir1_NM", "Dir1_ID", $Dir1_ID);
                $Dir2_ID = filter_var($_POST["Dir2_ID"], FILTER_SANITIZE_NUMBER_INT);
                $Dir2_NM = getName("dir2_output", "Dir2_NM", "Dir2_ID", $Dir2_ID);



               
                $OUT_2_NO_2_Store = filter_var($_POST["OUT_2_NO_2_Store"], FILTER_SANITIZE_STRING);
                $OUT_2_DT = filter_var($_POST["OUT_2_DT"], FILTER_SANITIZE_STRING);
                $Notes = isset($_POST["Notes"]) && is_string($_POST["Notes"])
                    ? mysql_real_escape_string(trim($_POST["Notes"]))
                    : "";

                $out2_receiver_NM = filter_var($_POST["out2_receiver_NM"], FILTER_SANITIZE_STRING);
                $out2_receiver_ID = getID("out2_receiver", "out2_receiver_ID", "out2_receiver_NM", $out2_receiver_NM);

                $Serial_NO = filter_var($_POST["Serial_NO"], FILTER_SANITIZE_STRING);
                $Device_ID = getID("device", "Device_ID", "Serial_NO", $Serial_NO);



                if (!empty($OUT_2_DT) && !empty($out2_receiver_ID) && !empty($Device_ID)) {

                    $escapedSerialNo = mysql_real_escape_string($Serial_NO);
                    rejectDuplicateMovement(
                        "SELECT o.output_2_ID FROM output_2 o
                         INNER JOIN device d ON d.Device_ID=o.Device_ID
                         INNER JOIN out2_receiver r ON r.out2_receiver_ID=o.out2_receiver_ID
                         WHERE d.Model_ID=(
                               SELECT current_device.Model_ID FROM device current_device
                               WHERE current_device.Serial_NO='$escapedSerialNo' LIMIT 1
                           )
                           AND o.OUT_2_NO_2_Store=" . (int) $OUT_2_NO_2_Store . "
                           AND o.OUT_2_DT='" . mysql_real_escape_string($OUT_2_DT) . "'
                           AND r.Dir1_ID=(SELECT current_receiver.Dir1_ID FROM out2_receiver current_receiver
                                         WHERE current_receiver.out2_receiver_ID=" . (int) $out2_receiver_ID . " LIMIT 1)
                           AND r.Dir2_ID=(SELECT current_receiver.Dir2_ID FROM out2_receiver current_receiver
                                         WHERE current_receiver.out2_receiver_ID=" . (int) $out2_receiver_ID . " LIMIT 1)
                         LIMIT 1",
                        false,
                        "insert_out2.php"
                    );

//                -------------------FILES UPLOAD------------------
                    if (!isset($_POST["OUTPUT_2_PDF"])) {
                        if (!empty($_FILES['OUT_2_PDF']['name'])) {
                            $filename = generateRandomString();
                            $extenision = strtolower(pathinfo($_FILES['OUT_2_PDF']['name'], PATHINFO_EXTENSION));
                            $OUT_2_PDF = "config/attachments/output2_pdf/" . $filename . "." . $extenision;

                            if (move_uploaded_file($_FILES['OUT_2_PDF']['tmp_name'], "../../../" . $OUT_2_PDF)) {
                                echo " تم رفع الملف : " . basename($_FILES['OUT_2_PDF']['name']) . "<br>";
                            } else {
                                failSaveOperation("مشكلة فى تحميل الاخطار", "insert_out2.php");
                            }
                        } else {
                            failSaveOperation("برجاء تحميل الاخطار", "insert_out2.php");
                        }
                    } else {
                        $OUT_2_PDF = $_POST["OUTPUT_2_PDF"];
                    }

// =========================================================================================
                    $deviceStateQuery = mysql_query("SELECT state FROM device WHERE Device_ID=" . (int) $Device_ID . " LIMIT 1");
                    if (!$deviceStateQuery) {
                        die("Database access failed: " . mysql_error());
                    }
                    $deviceState = mysql_fetch_assoc($deviceStateQuery);
                    if (!$deviceState || (int) $deviceState["state"] !== 1) {
                        failSaveOperation("لا يمكن تسجيل صرف ثانٍ إلا لجهاز مصروف بالفعل.", "insert_out2.php");
                    }

                    $sql = "INSERT INTO output_2 (output_2_ID, OUT_2_NO_2_Store, OUT_2_DT, Device_ID, out2_receiver_ID, OUT_2_PDF, Notes) VALUES ('$output_2_ID','$OUT_2_NO_2_Store','$OUT_2_DT','$Device_ID','$out2_receiver_ID','$OUT_2_PDF','$Notes')";
                    $result = mysql_query($sql);
                    if (!$result) {
                        die("Database access failed: " . mysql_error());
                    }

                    $output2RecordId = (int) $output_2_ID;
                    $output2Record = activityLogReadRecord("output_2", $output2RecordId);
                    writeActivityLog(
                        "create",
                        "output_2",
                        $output2RecordId,
                        "تم تسليم الجهاز إلى المستلم",
                        null,
                        $output2Record,
                        (int) $Device_ID
                    );

                    echo "<br> تم ادراج البيانات بنجاح"."<br><br><br>";
                    showSaveSuccessNotice("insert_out2.php", 5, "تم تسجيل الصرف الثاني بنجاح", !isset($_POST["add"]));
                } else {
                    failSaveOperation("خطأ فى ادخال البيانات", "insert_out2.php");
                }

                if (isset($_POST["add"])) {
                    echo'<form class="form_output2"  action="submit_out2.php" method ="post" DIR="rtl" >
                        <fieldset style="width: 50%"><legend>بيانات الصرف</legend>
                        <table>';
                    echo '<tr><td><b>الجهة الرئيسية</td> <td>' . $Dir1_NM . '</td></tr><input  type="hidden" name="Dir1_ID" value="' . $Dir1_ID . '">';
                    echo '<tr><td><b>الجهة الفرعية</td><td>' . $Dir2_NM . '</td></tr><input type="hidden" id="Dir2_ID" name="Dir2_ID" value="' . $Dir2_ID . '">';
                    echo '<tr><td><b>اسم المستلم</td><td>' . $out2_receiver_NM . '</td></tr><input type="hidden" name="out2_receiver_NM" value="' . $out2_receiver_NM . '">';
                    echo' <tr><td><b>تاريخ  الاستلام </td><td>' . $OUT_2_DT . '</td></tr><input type="hidden" name="OUT_2_DT" value="' . $OUT_2_DT . '">';
                    echo'<tr><td><b>سند رقم 2 مخازن</td><td>' . $OUT_2_NO_2_Store . '</td></tr><input type="hidden" name="OUT_2_NO_2_Store" value="' . $OUT_2_NO_2_Store . '">';
                    echo'<tr><td><b>  مرفق سند الاستلام</td><td>' . $OUT_2_PDF . ' </td></tr><input type="hidden" name="OUTPUT_2_PDF" value="' . $OUT_2_PDF . '">';
                    echo '<tr><td><b>ملاحظات</b></td><td>' . htmlspecialchars(isset($_POST["Notes"]) ? $_POST["Notes"] : "", ENT_QUOTES, "UTF-8") . '</td></tr><input type="hidden" name="Notes" value="' . htmlspecialchars(isset($_POST["Notes"]) ? $_POST["Notes"] : "", ENT_QUOTES, "UTF-8") . '">';
                    echo '</table> </fieldset>';

                    echo '<fieldset id="serial_num_select" style="top : 310px ; left : 50px; width: 30%">
                             <legend>بيانات  الجهاز</legend>
                                 <table>
                                    <tr>
                                        <td><b>الفئة</td> <td>';selectView_onChange("device_type", "Type_NM");echo' </td>
                                    </tr>
                                    <tr>
                                        <td><b>الماركة و الموديل</td><td id="model"></td>
                                    </tr>
                                    <tr>
                                        <td><b>رقم الجهاز</td><td id="Serial_NO"></td>
                                    </tr>
                                </table>
                         </fieldset>
                         <br><br>   
                 <table>
                <tr>
                    <td><input type="submit" name="update" value ="حفظ" align="top" onclick="return confirm();"> </td>
                    <td><input type="submit" name="add" value ="اضافة صنف" align="top" onclick="return confirm();"> </td>
                </tr>
            </table>                          
        </form>';
                }
            }
        }
        ?>

       <script type="text/javascript">

            function SelectModel() {
                var Type_ID = document.getElementById("Type_ID").value;
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("model").innerHTML = xmlhttp.responseText;
                    }
                };
                xmlhttp.open("GET", "step2Select.php?Type_ID=" + Type_ID, true);
                xmlhttp.send();
            }

            function Select_SerialNo() {
                var Model_ID = document.getElementById("Model_ID").value;
                var Dir2_ID = document.getElementById("Dir2_ID").value;
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("Serial_NO").innerHTML = xmlhttp.responseText;
                    }
                };
                xmlhttp.open("GET", "step2Select.php?Model_ID=" + Model_ID + "&Dir2_ID=" + Dir2_ID, true);
                xmlhttp.send();
            }

        </script>

        <footer id="pageFooter">
            <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>         
            <p  align="center" >جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى  2025 &copy;</p> 
        </footer>
    <script src="../../../config/required_form_validation.js?v=20261202_v1" defer></script>
    <script src="../../../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>
</html>
