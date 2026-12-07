<?php
if (session_id() === "") {
    session_start();
}
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Submitted</title>
        <link href="../../../config/_css/select_consumed.css?v=20261201_v5" rel="stylesheet" media="screen">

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
                <nav  class="main-nav">
                    <ul>
                        <li><a href="../../../index.php" >الصفحة الرئيسية</a></li>

                        <li><a href="../input/insert_in.php"  >توريد جهاز</a></li>
                        <li><a href="../output/insert_out.php"  class="current">صرف جهاز</a></li> 
                        <li><a href="../output_2/insert_out2.php">صرف ثاني</a></li> 
                        <li><a href="../output/edit_out_1.php"  >نقل داخلى</a></li> 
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


                $sql = "select max(Output_ID) from output";
                $result = mysql_query($sql);
                if (!$result) {
                    die("Database access failed: " . mysql_error());
                }
                $row_data = mysql_fetch_row($result);
                $Output_ID = $row_data[0] + 1;

                echo"<br> رقم الاصدار : " . $Output_ID . "<br>";


                $OUT_NO_1_Store = filter_var($_POST["OUT_NO_1_Store"], FILTER_SANITIZE_STRING);
                echo " رقم سند 1 مخازن: " . $OUT_NO_1_Store . "<br>";

                $OUT_NO_2_Store = filter_var($_POST["OUT_NO_2_Store"], FILTER_SANITIZE_STRING);
                echo " رقم سند 2 مخازن: " . $OUT_NO_2_Store . "<br>";

                $Output_Date = filter_var($_POST["Output_Date"], FILTER_SANITIZE_STRING);
                $Notes = isset($_POST["Notes"]) && is_string($_POST["Notes"])
                    ? mysql_real_escape_string(trim($_POST["Notes"]))
                    : "";
                echo " تاريخ الصرف : " . $Output_Date . "<br>";
                $Stock_Dir2_ID = isset($_POST["Stock_Dir2_ID"]) ? (int) $_POST["Stock_Dir2_ID"] : 0;
                if (!in_array($Stock_Dir2_ID, array(436, 437), true)) {
                    failSaveOperation("برجاء اختيار صرف جهاز جديد أو مستعمل من المخزن الصحيح.", "insert_out.php");
                }

                $stockQuery = mysql_query(
                    "SELECT Dir2_ID FROM dir2_output
                     WHERE Dir1_ID=24 AND Dir2_ID=$Stock_Dir2_ID AND is_active=1
                       AND Dir1_ID IN (SELECT Dir1_ID FROM dir1_output WHERE is_active=1)
                     LIMIT 1"
                );
                if (!$stockQuery) {
                    die("Database access failed: " . mysql_error());
                }
                if (mysql_num_rows($stockQuery) == 0) {
                    failSaveOperation("مخزن الصرف المختار غير موجود أو غير مفعل.", "insert_out.php");
                }

                if (isset($_POST["Dir1_ID"])) {
                    $Dir1_ID = filter_var($_POST["Dir1_ID"], FILTER_SANITIZE_NUMBER_INT);
                    $Dir1_NM = getName("dir1_output", "Dir1_NM", "Dir1_ID", $Dir1_ID);
                } else {
                    $Dir1_NM = filter_var($_POST["Dir1_NM"], FILTER_SANITIZE_STRING);
                    $Dir1_ID = getID("dir1_output", "Dir1_ID", "Dir1_NM", $Dir1_NM);
                }
                echo " الجهة الرئيسية: " . $Dir1_NM . "<br>";

                $Dir2_NM = filter_var($_POST["Dir2_NM"], FILTER_SANITIZE_STRING);
                $Dir2_ID = return_dir2_ID($Dir2_NM, $Dir1_ID);

                echo "الجهة الفرعية : " . $Dir2_NM . "<br>";


//                echo '<pre>';
//                print_r($_POST);
//                echo '<pre>';

                if (!empty($_POST["Serial_NO"]) && !empty($_POST["Output_Date"])) {

                    $Serial_NO = trim($_POST["Serial_NO"]);
                    $escapedSerialNo = mysql_real_escape_string($Serial_NO);
                    $deviceQuery = mysql_query(
                        "SELECT Device_ID FROM device
                         WHERE Serial_NO='$escapedSerialNo' AND state=0
                           AND Dir1_ID=24 AND Dir2_ID=$Stock_Dir2_ID
                         LIMIT 1"
                    );
                    if (!$deviceQuery) {
                        die("Database access failed: " . mysql_error());
                    }
                    $device = mysql_fetch_assoc($deviceQuery);
                    if (!$device) {
                        failSaveOperation("الجهاز المحدد غير موجود في المخزن المختار أو تم صرفه بالفعل.", "insert_out.php");
                    }
                    $Device_ID = (int) $device["Device_ID"];
                    $oldDeviceRecord = activityLogReadRecord("device", $Device_ID);

                    $targetDir1Id = (int) $Dir1_ID;
                    $escapedDir2Name = mysql_real_escape_string($Dir2_NM);
                    $targetQuery = mysql_query(
                        "SELECT d2.Dir2_ID FROM dir2_output d2
                         INNER JOIN dir1_output d1 ON d1.Dir1_ID=d2.Dir1_ID
                         WHERE d1.Dir1_ID=$targetDir1Id AND d2.Dir2_NM='$escapedDir2Name'
                           AND d1.is_active=1 AND d2.is_active=1
                         LIMIT 1"
                    );
                    if (!$targetQuery) {
                        die("Database access failed: " . mysql_error());
                    }
                    $targetLocation = mysql_fetch_assoc($targetQuery);
                    if ($targetDir1Id <= 0 || !$targetLocation) {
                        failSaveOperation("برجاء اختيار الجهة الرئيسية والفرعية المستلمة.", "insert_out.php");
                    }
                    $targetDir2Id = (int) $targetLocation["Dir2_ID"];

                    rejectDuplicateMovement(
                        "SELECT o.Output_ID
                         FROM output o
                         INNER JOIN device d ON d.Device_ID=o.Device_ID
                         WHERE d.Model_ID=(
                               SELECT current_device.Model_ID FROM device current_device
                               WHERE current_device.Serial_NO='$escapedSerialNo' LIMIT 1
                           )
                           AND o.Output_Date='" . mysql_real_escape_string($Output_Date) . "'
                           AND o.OUT_NO_1_Store=" . (int) $OUT_NO_1_Store . "
                           AND o.OUT_NO_2_Store=" . (int) $OUT_NO_2_Store . "
                           AND o.Dir1_ID=$targetDir1Id
                           AND o.Dir2_ID=$targetDir2Id
                         LIMIT 1",
                        false,
                        "insert_out.php"
                    );

//                -------------------FILES UPLOAD------------------
                    if (!isset($_POST["Output_PDF"])) {
                        if (!empty($_FILES['Output_PDF']['name'])) {
                            $filename = generateRandomString();
                            $extenision = strtolower(pathinfo($_FILES['Output_PDF']['name'], PATHINFO_EXTENSION));
                            $Output_PDF = "config/attachments/output_pdf/" . $filename . "." . $extenision;
                            $upload_file = move_uploaded_file($_FILES['Output_PDF']['tmp_name'], "../../../" . $Output_PDF);
                            if ($upload_file) {
                                echo " تم رفع الملف : " . basename($_FILES['Output_PDF']['name']) . "<br>";
                            } else {
                                failSaveOperation("مشكلة فى تحميل الاخطار", "insert_out.php");
                            }
                        } else {
                            failSaveOperation("برجاء تحميل الاخطار", "insert_out.php");
                        }
                    } else {
                        $Output_PDF = $_POST["Output_PDF"];
                    }

                    echo " مسلسل الجهاز :" . $Serial_NO . "<br>";
                    echo " رقم توريد الجهاز : " . $Device_ID . "<br>";

                    $sql = "INSERT INTO output (Output_ID, OUT_NO_1_Store, OUT_NO_2_Store, Output_PDF, Output_Date, Dir1_ID, Dir2_ID, Device_ID, Notes) VALUES ('$Output_ID','$OUT_NO_1_Store','$OUT_NO_2_Store','$Output_PDF','$Output_Date','$targetDir1Id','$targetDir2Id','$Device_ID','$Notes')";
                    $result = mysql_query($sql);
                    if (!$result) {
                        die("Database access failed: " . mysql_error());
                    }

                    $sql = "update device set state=1,Dir1_ID='$targetDir1Id',Dir2_ID='$targetDir2Id' WHERE Device_ID=$Device_ID";
                    $result = mysql_query($sql);
                    if (!$result) {
                        die("Database access failed: " . mysql_error());
                    }

                    $outputRecordId = (int) $Output_ID;
                    $outputRecord = activityLogReadRecord("output", $outputRecordId);
                    $newDeviceRecord = activityLogReadRecord("device", $Device_ID);
                    writeActivityLog(
                        "create",
                        "output",
                        $outputRecordId,
                        "تم صرف الجهاز من المخزن",
                        null,
                        $outputRecord,
                        $Device_ID
                    );
                    writeActivityLog(
                        "update",
                        "device",
                        $Device_ID,
                        "تم تحديث حالة الجهاز وموقعه بعد الصرف",
                        $oldDeviceRecord,
                        $newDeviceRecord,
                        $Device_ID
                    );

                    echo "<br> تم ادراج البيانات بنجاح";
                    showSaveSuccessNotice("insert_out.php", 5, "تم صرف الجهاز بنجاح", !isset($_POST["add"]));
                } else {
                    failSaveOperation("خطأ فى ادخال البيانات", "insert_out.php");
                }


                if (isset($_POST["add"])) {
                    echo'<form class="form_output2"  action="submit_out.php" method ="post" DIR="rtl" >
                        <fieldset style="width: 50%"><legend>بيانات التوريد</legend>
                        <table>';

                    echo' <tr><td><b>تاريخ الصرف </td><td>' . $Output_Date . '</td></tr> <input type="hidden" name="Output_Date"  value="' . $Output_Date . '">';
                    echo'<tr><td><b>سند رقم 1 مخازن</td><td>' . $OUT_NO_1_Store . '</td></tr><input type="hidden" name="OUT_NO_1_Store"  value="' . $OUT_NO_1_Store . '">';
                    echo'<tr><td><b>سند رقم 2 مخازن</td><td>' . $OUT_NO_2_Store . '</td></tr><input type="hidden" name="OUT_NO_2_Store"  value="' . $OUT_NO_2_Store . '">';
                    echo'<tr><td><b> مرفق سند الصرف</td><td>' . $Output_PDF . ' </td> </tr><input type="hidden" name="Output_PDF"  value="' . $Output_PDF . '">';
                    echo '<tr><td><b>ملاحظات</b></td><td>' . htmlspecialchars(isset($_POST["Notes"]) ? $_POST["Notes"] : "", ENT_QUOTES, "UTF-8") . '</td></tr><input type="hidden" name="Notes" value="' . htmlspecialchars(isset($_POST["Notes"]) ? $_POST["Notes"] : "", ENT_QUOTES, "UTF-8") . '">';

                    echo'<tr><td><b>الجهة الرئيسية</td><td>' . $Dir1_NM . ' </td></tr><input type="hidden" name="Dir1_NM"  value="' . $Dir1_NM . '">';
                    echo'<tr><td><b>الجهة الفرعية</td><td id="dir2">';
                    selectView("dir2_output", "Dir2_NM", $Dir1_ID);
                    echo'</td></tr></table></fieldset> ';

                    echo '<fieldset id="serial_num_select" style="top : 310px ; left : 50px; width: 30% ;height: fit-content;">

                            <table><tr><td><b>المخزن</b></td><td>
                                <select name="Stock_Dir2_ID" id="Stock_Dir2_ID" onchange="SelectStockTypes()" required>
                                    <option value="436" ' . ($Stock_Dir2_ID === 436 ? "selected" : "") . '>جديد - مخزن ادارة المعلومات جديد</option>
                                    <option value="437" ' . ($Stock_Dir2_ID === 437 ? "selected" : "") . '>مستعمل - مخزن ادارة المعلومات مستعمل</option>
                                </select>
                            </td></tr><tr><td><b>الفئة</td><td id="type"></td></tr>
                            <tr><td><b>الماركة و الموديل</td><td id="model"></td></tr>
                            <tr><td><b>رقم الجهاز</td><td id="Serial_NO"></td></tr></table></fieldset>
                                <br><br>
                                <table>
                                    <tr>
                                        <td><input type="submit" name="update" value ="حفظ" align="top" onclick=return confirm();> </td>
                                        <td><input type="submit" name="add" value ="اضافة صنف"  onclick="return confirm();"> </td>
                                        
                                    </tr>
                                </table>                          
                            </form>';
                }
            }
        }
        ?>

        <script type="text/javascript">

            function SelectStockTypes() {
                var stockDir2Id = document.getElementById("Stock_Dir2_ID").value;
                document.getElementById("model").innerHTML = "";
                document.getElementById("Serial_NO").innerHTML = "";
                document.getElementById("type").innerHTML = "";
                if (stockDir2Id === "") {
                    return;
                }
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("type").innerHTML = xmlhttp.responseText;
                    }
                };
                xmlhttp.open("GET", "../../../config/stockSelect.php?Stock_Dir2_ID=" + stockDir2Id, true);
                xmlhttp.send();
            }

            function SelectModel() {
                var Type_ID = document.getElementById("Type_ID").value;
                var Stock_Dir2_ID = document.getElementById("Stock_Dir2_ID").value;
                document.getElementById("Serial_NO").innerHTML = "";
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("model").innerHTML = xmlhttp.responseText;
                    }
                };
                xmlhttp.open("GET", "../../../config/stockSelect.php?Stock_Dir2_ID=" + Stock_Dir2_ID + "&Type_ID=" + Type_ID, true);
                xmlhttp.send();
            }

            function Select_SerialNo() {
                var Model_ID = document.getElementById("Model_ID").value;
                var Stock_Dir2_ID = document.getElementById("Stock_Dir2_ID").value;
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function () {
                    if (this.readyState == 4 && this.status == 200) {
                        document.getElementById("Serial_NO").innerHTML = xmlhttp.responseText;
                    }
                };
                xmlhttp.open("GET", "../../../config/stockSelect.php?Stock_Dir2_ID=" + Stock_Dir2_ID + "&Model_ID=" + Model_ID, true);
                xmlhttp.send();
            }

            if (document.getElementById("Stock_Dir2_ID")) {
                SelectStockTypes();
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
