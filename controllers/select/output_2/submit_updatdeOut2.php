<?php
session_start();
if (!isset($_SESSION['3ohda_userstate']) || !in_array($_SESSION['3ohda_userstate'], array("admin", "dataEntry"), true)) {
    http_response_code(403);
    die("نقل العهدة متاح للمدير ومدخل البيانات فقط.");
}
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Submitted</title>
    <link href="../../../config/_css/select_consumed.css?v=20261201_v5" rel="stylesheet" media="screen">
    <style type="text/css">
    select {
        width: 300px
    }

    fieldset {
        background: #f1f1f1;
        border: 1px solid #ccc;
        padding: 10px;
        width: 300px
    }

    legend {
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
        <p style=" font-size : 15pt; padding-right: 20px">الادارة العامة لأمانة القطاع</p>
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
                <li><a href="../../../index.php">الصفحة الرئيسية</a></li>
                <li><a href="../../../views/logout.php" style="position: absolute;left: 25px;">تسجيل الخروج</a></li>
            </ul>
        </nav>
    </header>

    <?php
            require_once "../../../config/connect.php";
            require_once "../../../config/used_functions.php";
            require_once "../../../config/activity_logger.php";


// =============================================================================   
            if (isset($_POST["update"])) {

//                echo '<pre>';
//                print_r($_POST);
//                echo '<pre>';


                 if ($_POST["upadteOut2_device"] == "نقل العهدة كاملة") {
                    $oldReceiverValue = isset($_POST["old_out2_receiver_ID"]) && is_string($_POST["old_out2_receiver_ID"])
                        ? $_POST["old_out2_receiver_ID"]
                        : "";
                    if (!ctype_digit($oldReceiverValue) || (int) $oldReceiverValue < 1) {
                        die("اختر المستلم القديم الذي سيتم نقل العهدة منه.");
                    }
                    $old_out2_receiver_ID = (int) $oldReceiverValue;
                    $oldDir1Value = isset($_POST["old_Dir1_ID"]) && is_string($_POST["old_Dir1_ID"]) ? $_POST["old_Dir1_ID"] : "";
                    $oldDir2Value = isset($_POST["old_Dir2_ID"]) && is_string($_POST["old_Dir2_ID"]) ? $_POST["old_Dir2_ID"] : "";
                    if (!ctype_digit($oldDir1Value) || !ctype_digit($oldDir2Value)) {
                        die("اختر جهة المستلم القديم.");
                    }
                    $oldDir1Selection = (int) $oldDir1Value;
                    $oldDir2Selection = (int) $oldDir2Value;
                    $oldReceiverResult = mysql_query("SELECT receiver.out2_receiver_ID
                        FROM out2_receiver AS receiver
                        JOIN output_2 ON output_2.out2_receiver_ID = receiver.out2_receiver_ID
                        WHERE receiver.out2_receiver_ID = $old_out2_receiver_ID
                            AND receiver.Dir1_ID = $oldDir1Selection
                            AND receiver.Dir2_ID = $oldDir2Selection
                        LIMIT 1");
                    if (!$oldReceiverResult) {
                        die("Database access failed: " . mysql_error());
                    }
                    if (mysql_num_rows($oldReceiverResult) === 0) {
                        die("المستلم القديم لا يملك عهدة مسجلة في الجهة المحددة.");
                    }
                    $condition = "out2_receiver_ID='$old_out2_receiver_ID'";
                    $historyCondition = "output_2.out2_receiver_ID='$old_out2_receiver_ID'";
                 } elseif ($_POST["upadteOut2_device"] == "نقل") {
                    $Device_ID = (int) filter_var($_POST["Device_ID"], FILTER_SANITIZE_NUMBER_INT);
                    $condition = "Device_ID='$Device_ID'";
                    $historyCondition = "output_2.Device_ID='$Device_ID'";
                 } else {
                    die("نوع نقل العهدة غير صحيح");
                }
                    
                 
                 
                 
                    $OUT_2_NO_2_Store = filter_var($_POST["OUT_2_NO_2_Store"], FILTER_SANITIZE_STRING);
                    $OUT_2_DT = filter_var($_POST["OUT_2_DT"], FILTER_SANITIZE_STRING);
                    $Notes = isset($_POST["Notes"]) && is_string($_POST["Notes"])
                        ? mysql_real_escape_string(trim($_POST["Notes"]))
                        : "";
                    $newReceiverValue = isset($_POST["out2_receiver_ID"]) && is_string($_POST["out2_receiver_ID"])
                        ? $_POST["out2_receiver_ID"]
                        : "";
                    if (!ctype_digit($newReceiverValue) || (int) $newReceiverValue < 1) {
                        die("اختر المستلم الجديد الذي ستُنقل إليه العهدة.");
                    }
                    $out2_receiver_ID = (int) $newReceiverValue;
                    if ($_POST["upadteOut2_device"] == "نقل العهدة كاملة"
                        && $out2_receiver_ID === $old_out2_receiver_ID) {
                        die("يجب اختيار مستلم جديد مختلف عن المستلم القديم.");
                    }
                    $newDir1Value = isset($_POST["Dir1_ID"]) && is_string($_POST["Dir1_ID"]) ? $_POST["Dir1_ID"] : "";
                    $newDir2Value = isset($_POST["Dir2_ID"]) && is_string($_POST["Dir2_ID"]) ? $_POST["Dir2_ID"] : "";
                    if (!ctype_digit($newDir1Value) || !ctype_digit($newDir2Value)) {
                        die("اختر جهة المستلم الجديد.");
                    }
                    $newDir1Selection = (int) $newDir1Value;
                    $newDir2Selection = (int) $newDir2Value;
                    $receiverResult = mysql_query("SELECT out2_receiver_ID FROM out2_receiver
                        WHERE out2_receiver_ID = $out2_receiver_ID
                            AND Dir1_ID = $newDir1Selection
                            AND Dir2_ID = $newDir2Selection
                        LIMIT 1");
                    if (!$receiverResult) {
                        die("Database access failed: " . mysql_error());
                    }
                    if (mysql_num_rows($receiverResult) === 0) {
                        die("المستلم الجديد غير صحيح.");
                    }
                    if (!empty($OUT_2_DT) && !empty($out2_receiver_ID)) {
                        $new_Dir1_ID = (int) getName("out2_receiver", "Dir1_ID", "out2_receiver_ID", $out2_receiver_ID);
                        $new_Dir2_ID = (int) getName("out2_receiver", "Dir2_ID", "out2_receiver_ID", $out2_receiver_ID);
//                -------------------FILES UPLOAD------------------
    $update_pdf = "";
    if (!isset($_POST["OUTPUT_2_PDF"])) {
        if (!empty($_FILES['OUT_2_PDF']['name'])) {
            $filename = generateRandomString();
            $extenision = strtolower(pathinfo($_FILES['OUT_2_PDF']['name'], PATHINFO_EXTENSION));
            $OUT_2_PDF = "config/attachments/output2_pdf/" . $filename . "." . $extenision;

            if (move_uploaded_file($_FILES['OUT_2_PDF']['tmp_name'], "../../../" . $OUT_2_PDF)) {
                echo " تم رفع الملف : " . basename($_FILES['OUT_2_PDF']['name']) . "<br>";
                $update_pdf = ", OUT_2_PDF='$OUT_2_PDF'";
            } else {
                die("مشكلة فى تحميل الاخطار ");
            }
        } else {
//            بكبر دماغي لو محطش تحديث للملف
            // die("برجاء تحميل الاخطار<br>");
        }
    }

// =========================================================================================

                        if (!mysql_query("START TRANSACTION")) {
                            die("Database access failed: " . mysql_error());
                        }

                        $oldOutputRecords = array();
                        $oldDeviceRecords = array();
                        $recordsResult = mysql_query(
                            "SELECT output_2_ID, Device_ID FROM output_2 WHERE $condition"
                        );
                        if (!$recordsResult) {
                            $databaseError = mysql_error();
                            mysql_query("ROLLBACK");
                            die("Database access failed while reading transfer snapshots: " . $databaseError);
                        }
                        while ($record = mysql_fetch_assoc($recordsResult)) {
                            $outputRecordId = (int) $record["output_2_ID"];
                            $deviceRecordId = (int) $record["Device_ID"];
                            $oldOutputRecords[$outputRecordId] = array(
                                "old" => activityLogReadRecord("output_2", $outputRecordId),
                                "device_id" => $deviceRecordId
                            );
                            if (!isset($oldDeviceRecords[$deviceRecordId])) {
                                $oldDeviceRecords[$deviceRecordId] = activityLogReadRecord("device", $deviceRecordId);
                            }
                        }
                        if (count($oldOutputRecords) === 0) {
                            mysql_query("ROLLBACK");
                            die("لا توجد عهدة مسجلة لهذا الجهاز أو المستلم لنقلها");
                        }

                        $historySql = "INSERT INTO past_out_dir
                            (Past_Dir1_ID, Past_Dir2_ID, Past_OUT_NO_1_Store, Past_OUT_NO_2_Store,
                             Past_Output_PDF, Past_Output_Date, Device_ID, Past_Notes)
                            SELECT device.Dir1_ID, device.Dir2_ID, 0, output_2.OUT_2_NO_2_Store,
                                   output_2.OUT_2_PDF, output_2.OUT_2_DT, device.Device_ID,
                                   TRIM(CONCAT_WS(CHAR(10), NULLIF(device.Notes, ''),
                                       NULLIF(output.Notes, ''), NULLIF(output_2.Notes, '')))
                            FROM output_2
                            JOIN device ON device.Device_ID = output_2.Device_ID
                            LEFT JOIN output ON output.Device_ID = device.Device_ID
                            WHERE $historyCondition";
                        $historyResult = mysql_query($historySql);
                        if (!$historyResult) {
                            $databaseError = mysql_error();
                            mysql_query("ROLLBACK");
                            die("Database access failed while saving the previous location: " . $databaseError);
                        }
                        if (mysql_affected_rows() == 0) {
                            mysql_query("ROLLBACK");
                            die("لا توجد عهدة مسجلة لهذا الجهاز أو المستلم لنقلها");
                        }
                        $historyRowCount = mysql_affected_rows();

                        // حفظ الجهة السابقة قبل تحديث جهة الجهاز.
                        if (isset($Device_ID)) {
                            $updateDeviceSql = "UPDATE device
                                SET Dir1_ID='$new_Dir1_ID', Dir2_ID='$new_Dir2_ID'
                                WHERE Device_ID='$Device_ID'";
                            $updateDeviceResult = mysql_query($updateDeviceSql);
                            if (!$updateDeviceResult) {
                                $databaseError = mysql_error();
                                mysql_query("ROLLBACK");
                                die("Database access failed while updating the device location: " . $databaseError);
                            }
                        } else {
                            $updateDeviceSql = "UPDATE device
                                JOIN output_2 ON output_2.Device_ID = device.Device_ID
                                SET device.Dir1_ID='$new_Dir1_ID', device.Dir2_ID='$new_Dir2_ID'
                                WHERE output_2.out2_receiver_ID='$old_out2_receiver_ID'";
                            $updateDeviceResult = mysql_query($updateDeviceSql);
                            if (!$updateDeviceResult) {
                                $databaseError = mysql_error();
                                mysql_query("ROLLBACK");
                                die("Database access failed while updating device locations: " . $databaseError);
                            }
                        }

                        $sql = "UPDATE output_2
                            SET OUT_2_NO_2_Store='$OUT_2_NO_2_Store',
                                OUT_2_DT='$OUT_2_DT',
                                out2_receiver_ID='$out2_receiver_ID',
                                Notes='$Notes' $update_pdf
                            WHERE $condition";
                        $result = mysql_query($sql);
                        if (!$result) {
                            $databaseError = mysql_error();
                            mysql_query("ROLLBACK");
                            die("Database access failed while updating the secondary issue: " . $databaseError);
                        }
                        if ($_POST["upadteOut2_device"] == "نقل العهدة كاملة"
                            && mysql_affected_rows() !== $historyRowCount) {
                            mysql_query("ROLLBACK");
                            die("لم يتم تحديث جميع سجلات العهدة؛ تم إلغاء النقل.");
                        }
                        if (!mysql_query("COMMIT")) {
                            die("Database access failed while completing the transfer: " . mysql_error());
                        }

                        foreach ($oldDeviceRecords as $deviceRecordId => $oldDeviceRecord) {
                            writeActivityLog(
                                "update",
                                "device",
                                $deviceRecordId,
                                "تم تغيير موقع الجهاز أثناء نقل العهدة",
                                $oldDeviceRecord,
                                activityLogReadRecord("device", $deviceRecordId),
                                $deviceRecordId
                            );
                        }
                        foreach ($oldOutputRecords as $outputRecordId => $row) {
                            writeActivityLog(
                                "update",
                                "output_2",
                                $outputRecordId,
                                "تم تغيير مستلم الجهاز أثناء نقل العهدة",
                                $row["old"],
                                activityLogReadRecord("output_2", $outputRecordId),
                                $row["device_id"]
                            );
                        }

                        if ($_POST["upadteOut2_device"] == "نقل العهدة كاملة") {
                            echo "<br>تم نقل " . $historyRowCount . " جهازًا، وحفظ الجهة السابقة لكل جهاز بنجاح.<br><br>";
                        } else {
                            echo "<br> تم ادراج البيانات بنجاح" . "<br><br><br>";
                        }
                    } else {
                        echo "<br> ERROR: خطأ فى ادخال البيانات";
                    }
                }
            }
        
        ?>
    <br>
    <h2 style="position : relative;left : -500px"> عميد / </h2>
    <h2 style="position : relative;left : -600px"> أحمد بهاء الدين </h2>
    <h2 style="position : relative;left : -610px"> مدير ادارة تكنولوجيا المعلومات</h2>
    <br>
    <footer id="pageFooter">
        <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>
        <p align="center">جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى 2025 &copy;</p>
    </footer>
    <script src="../../../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>

</html>