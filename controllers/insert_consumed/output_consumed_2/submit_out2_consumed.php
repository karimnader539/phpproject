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

                        <li><a href="../input_consumed/insert_in_consumed.php"  >توريد مستهلك</a></li>
                        <li><a href="../output_consumed/insert_out_consumed.php" >صرف مستهلك</a></li> 
                        <li><a href="../output_consumed_2/insert_out2_consumed.php" class="current" >صرف ثاني مستهلك</a></li> 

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


                $sql = "select max(output_2_ID) from consumed_output2";
                $result = mysql_query($sql);
                if (!$result) {
                    die("Database access failed: " . mysql_error());
                }
                $row_data = @mysql_fetch_row($result);
                $output_2_ID = $row_data[0] + 1;


                $Dir1_ID = filter_var($_POST["Dir1_ID"], FILTER_SANITIZE_NUMBER_INT);
                $Dir1_NM = getName("dir1_output", "Dir1_NM", "Dir1_ID", $Dir1_ID);
                $Dir2_ID = filter_var($_POST["Dir2_ID"], FILTER_SANITIZE_NUMBER_INT);
                $Dir2_NM = getName("dir2_output", "Dir2_NM", "Dir2_ID", $Dir2_ID);




                $OUT_2_NO_2_Store = filter_var($_POST["OUT_2_NO_2_Store"], FILTER_SANITIZE_STRING);
                $OUT_2_DT = filter_var($_POST["OUT_2_DT"], FILTER_SANITIZE_STRING);
                $out2_receiver_NM = filter_var($_POST["out2_receiver_NM"], FILTER_SANITIZE_STRING);
                $out2_receiver_ID = getID("out2_receiver", "out2_receiver_ID", "out2_receiver_NM", $out2_receiver_NM);
                $Quantity = filter_var($_POST["Quantity"], FILTER_SANITIZE_STRING);



                $Type_ID = filter_var($_POST["Type_ID"], FILTER_SANITIZE_NUMBER_INT);
                $Model_ID = filter_var($_POST["Model_ID"], FILTER_SANITIZE_NUMBER_INT);
                if (!isAllowedConsumedDeviceType((string) $Type_ID)) {
                    http_response_code(400);
                    failSaveOperation("الفئة المختارة غير متاحة للمستهلك.", "insert_out2_consumed.php");
                }
                if (!isAllowedConsumedModel($Model_ID, $Type_ID, true)) {
                    http_response_code(400);
                    failSaveOperation("الموديل المختار غير متاح أو لا يتبع منظومة المستهلكات.", "insert_out2_consumed.php");
                }


//                $store_condition = " Model_ID='$Model_ID' AND Type_ID='$Type_ID'";
//                $sql = "select Consumed_Device_ID from consumed_store where $store_condition ";
//                $result = mysql_query($sql);
//                if (!$result) {
//                    die("Database access failed: " . mysql_error());
//                }
//                $row_data = mysql_fetch_row($result);
//                if (empty($row_data)) {
//                    die("هذا الصنف غير موجود بالمخزن");
//                }
//                $Consumed_Device_ID = $row_data[0];

                $condition = " Type_ID=$Type_ID AND Model_ID=$Model_ID AND Dir1_ID=$Dir1_ID AND Dir2_ID=$Dir2_ID ";

                $sql = "select Quantity,consumed_dir_3ohda_ID from consumed_dir_3ohda where $condition ";
              
                $result = mysql_query($sql);
                if (!$result) {
                    // die("Database access failed: " . mysql_error());
                }
                $row_data = mysql_fetch_row($result);
                if (empty($row_data)) {
                    failSaveOperation("هذا الصنف غير متاح لهذه الجهة", "insert_out2_consumed.php");
                }
                $dir_Quantity = $row_data[0];
                $consumed_dir_3ohda_ID = $row_data[1];
                $oldCustodyRecord = activityLogReadRecord("consumed_dir_3ohda", $consumed_dir_3ohda_ID);
                if ($dir_Quantity < $Quantity) {
                    failSaveOperation("الكمية غير متوفرة", "insert_out2_consumed.php");
                }
                
                
                
                $new_dir_quantity = $dir_Quantity - $Quantity;

                if (!empty($OUT_2_DT) && !empty($out2_receiver_ID) ) {
                    rejectDuplicateMovement(
                        "SELECT o.output_2_ID FROM consumed_output2 o
                         INNER JOIN out2_receiver r ON r.out2_receiver_ID=o.out2_receiver_ID
                         WHERE o.OUT_2_NO_2_Store=" . (int) $OUT_2_NO_2_Store . "
                           AND o.OUT_2_DT='" . mysql_real_escape_string($OUT_2_DT) . "'
                           AND o.Type_ID=" . (int) $Type_ID . "
                           AND o.Model_ID=" . (int) $Model_ID . "
                           AND r.Dir1_ID=(SELECT current_receiver.Dir1_ID FROM out2_receiver current_receiver
                                         WHERE current_receiver.out2_receiver_ID=" . (int) $out2_receiver_ID . " LIMIT 1)
                           AND r.Dir2_ID=(SELECT current_receiver.Dir2_ID FROM out2_receiver current_receiver
                                         WHERE current_receiver.out2_receiver_ID=" . (int) $out2_receiver_ID . " LIMIT 1)
                         LIMIT 1",
                        false,
                        "insert_out2_consumed.php"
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
                                // die("مشكلة فى تحميل الاخطار ");
                            }
                        } else {
                            failSaveOperation("برجاء تحميل الاخطار", "insert_out2_consumed.php");
                        }
                    } else {
                        $OUT_2_PDF = $_POST["OUTPUT_2_PDF"];
                    }

// =========================================================================================

                    $sql = "insert into consumed_output2 values ('$output_2_ID','$OUT_2_NO_2_Store','$OUT_2_DT','$Type_ID','$Model_ID','$out2_receiver_ID','$OUT_2_PDF','$Quantity')";
                    $result = mysql_query($sql);
                    if (!$result) {
                        die("Database access failed: " . mysql_error());
                    }
                    writeActivityLog(
                        "create",
                        "consumed_output2",
                        (int) $output_2_ID,
                        "تم تسليم مستهلك إلى المستلم",
                        null,
                        activityLogReadRecord("consumed_output2", (int) $output_2_ID)
                    );

                    $sql = "SELECT Output_ID FROM consumed_output WHERE $condition AND Remain_Quantity<>0";
                    $result = mysql_query($sql);
                    if (!$result) {
                        die("Database access failed: " . mysql_error());
                    }
                    $remainingSnapshots = array();
                    while ($remainingRow = mysql_fetch_assoc($result)) {
                        $remainingId = (int) $remainingRow["Output_ID"];
                        $remainingSnapshots[$remainingId] = activityLogReadRecord("consumed_output", $remainingId);
                    }

                    $sql = "update consumed_output set Remain_Quantity = Remain_Quantity-$Quantity WHERE $condition and Remain_Quantity !=0 ";
                    $result = mysql_query($sql);
                    if (!$result) {
                        die("Database access failed: " . mysql_error());
                    }
                    foreach ($remainingSnapshots as $remainingId => $oldRemainingRecord) {
                        writeActivityLog(
                            "update",
                            "consumed_output",
                            $remainingId,
                            "تم تخفيض كمية المستهلك المتبقية بعد التسليم",
                            $oldRemainingRecord,
                            activityLogReadRecord("consumed_output", $remainingId)
                        );
                    }

                    $sql = "update  consumed_dir_3ohda set Quantity = $new_dir_quantity WHERE $condition ";
                    $result = mysql_query($sql);
                    if (!$result) {
                        die("Database access failed: " . mysql_error());
                    }
                    writeActivityLog(
                        "update",
                        "consumed_dir_3ohda",
                        (int) $consumed_dir_3ohda_ID,
                        "تم تخفيض كمية المستهلكات بعهدة الجهة بعد التسليم",
                        $oldCustodyRecord,
                        activityLogReadRecord("consumed_dir_3ohda", $consumed_dir_3ohda_ID)
                    );
                    echo "<br> تم ادراج البيانات بنجاح" . "<br><br><br>";
                    showSaveSuccessNotice("insert_out2_consumed.php", 5, "تم تسجيل الصرف الثاني للمستهلك بنجاح", !isset($_POST["add"]));
                } else {
                    failSaveOperation("خطأ فى ادخال البيانات", "insert_out2_consumed.php");
                }



                if (isset($_POST["add"])) {
                    echo'<form class="form_output2"  action="submit_out2_consumed.php" method ="post" DIR="rtl" >
                        <fieldset style="width: 50%"><legend>بيانات الصرف</legend>
                        <table>';
                    echo '<tr><td><b>الجهة الرئيسية</td> <td>' . $Dir1_NM . '</td></tr><input  type="hidden" name="Dir1_ID" value="' . $Dir1_ID . '">';
                    echo '<tr><td><b>الجهة الفرعية</td><td>' . $Dir2_NM . '</td></tr><input type="hidden" id="Dir2_ID" name="Dir2_ID" value="' . $Dir2_ID . '">';
                    echo '<tr><td><b>اسم المستلم</td><td>' . $out2_receiver_NM . '</td></tr><input type="hidden" name="out2_receiver_NM" value="' . $out2_receiver_NM . '">';
                    echo' <tr><td><b>تاريخ  الاستلام </td><td>' . $OUT_2_DT . '</td></tr><input type="hidden" name="OUT_2_DT" value="' . $OUT_2_DT . '">';
                    echo'<tr><td><b>سند رقم 2 مخازن</td><td>' . $OUT_2_NO_2_Store . '</td></tr><input type="hidden" name="OUT_2_NO_2_Store" value="' . $OUT_2_NO_2_Store . '">';
                    echo'<tr><td><b>  مرفق سند الاستلام</td><td>' . $OUT_2_PDF . ' </td></tr><input type="hidden" name="OUTPUT_2_PDF" value="' . $OUT_2_PDF . '">';

                    echo '</table> </fieldset>';

                    echo '           
                        <fieldset id="serial_num_select" style="top : 310px ; left : 50px; width: 30%">
                                <legend>بيانات  المستهلك</legend>
                                <table>
                                    <tr>
                                        <td><b>الفئة</td> <td>';selectConsumedTypeView(); echo'</td>
                                    </tr>
                                    <tr>
                                        <td><b>الماركة و الموديل</td><td id="model"><?php //selectView("device_model", "Model_NM"); ?></td>
                                    </tr>
                                    <tr>
                                        <td><b>الكمية القابلة للصرف </td><td id="Serial_NO" ></td>
                                    </tr>
                                    <tr>
                                        <td><b>الكمية المستلمة </td><td><input type="text" name="Quantity"></td>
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
