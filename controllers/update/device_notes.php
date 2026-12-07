<?php
session_start();
if (!isset($_SESSION['3ohda_userstate'])) {
    die("رجاء تسجيل الدخول أولا.");
}
if ($_SESSION['3ohda_userstate'] !== "admin") {
    http_response_code(403);
    die("تعديل الملاحظات متاح للمدير فقط.");
}

require_once "../../config/connect.php";

$noteTargets = array(
    "supply" => array("device", "Notes", "Device_ID", "ملاحظة التوريد"),
    "issue" => array("output", "Notes", "Output_ID", "ملاحظة الصرف"),
    "secondary_issue" => array("output_2", "Notes", "output_2_ID", "ملاحظة الصرف الثاني"),
    "secondary_issue_archive" => array("output_2_backup", "Notes", "output_2_ID", "ملاحظة الصرف الثاني المؤرشفة"),
    "return" => array("back_process", "Notes", "Back_Process_ID", "ملاحظة الارتجاع"),
    "past_location" => array("past_out_dir", "Past_Notes", "Past_out_dir_ID", "ملاحظة الجهة السابقة")
);

$serialNo = isset($_REQUEST["Serial_NO"]) && is_string($_REQUEST["Serial_NO"])
    ? trim($_REQUEST["Serial_NO"])
    : "";
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["save_note"])) {
    $operation = isset($_POST["operation"]) && is_string($_POST["operation"]) ? $_POST["operation"] : "";
    $recordId = isset($_POST["record_id"]) ? filter_var($_POST["record_id"], FILTER_VALIDATE_INT) : false;
    if (!isset($noteTargets[$operation]) || $recordId === false || $recordId < 1 ||
        !isset($_POST["Notes"]) || !is_string($_POST["Notes"])) {
        die("بيانات تعديل الملاحظة غير صحيحة.");
    }

    $target = $noteTargets[$operation];
    $noteText = trim($_POST["Notes"]);
    if ($noteText === "") {
        die("لا يمكن مسح الملاحظة؛ احذف السجل بالكامل إذا كان ذلك مطلوبا.");
    }
    $noteSql = mysql_real_escape_string($noteText);
    $updateSql = "UPDATE " . $target[0] . " SET " . $target[1] . "='$noteSql' WHERE " . $target[2] . "=" . (int) $recordId;
    $updateResult = mysql_query($updateSql);
    if (!$updateResult) {
        die("Database access failed: " . mysql_error());
    }
    if (mysql_affected_rows() === 0) {
        $checkResult = mysql_query("SELECT " . $target[2] . " FROM " . $target[0] . " WHERE " . $target[2] . "=" . (int) $recordId);
        if (!$checkResult) {
            die("Database access failed: " . mysql_error());
        }
        if (mysql_num_rows($checkResult) === 0) {
            die("السجل المطلوب غير موجود.");
        }
    }
    $serialNo = isset($_POST["Serial_NO"]) && is_string($_POST["Serial_NO"])
        ? trim($_POST["Serial_NO"])
        : "";
    $message = "تم تعديل الملاحظة.";
}

$notes = array();
if ($serialNo !== "") {
    $serialNoSql = mysql_real_escape_string($serialNo);
    $sql = "SELECT operation, record_id, note_date, note_text FROM (
                SELECT 'supply' AS operation, device.Device_ID AS record_id,
                       device.Input_Date AS note_date, device.Notes AS note_text
                FROM device WHERE device.Serial_NO='$serialNoSql' AND device.Notes <> ''
                UNION ALL
                SELECT 'issue', output.Output_ID, output.Output_Date, output.Notes
                FROM output JOIN device USING (Device_ID)
                WHERE device.Serial_NO='$serialNoSql' AND output.Notes <> ''
                UNION ALL
                SELECT 'secondary_issue', output_2.output_2_ID, output_2.OUT_2_DT, output_2.Notes
                FROM output_2 JOIN device USING (Device_ID)
                WHERE device.Serial_NO='$serialNoSql' AND output_2.Notes <> ''
                UNION ALL
                SELECT 'secondary_issue_archive', output_2_backup.output_2_ID, output_2_backup.OUT_2_DT, output_2_backup.Notes
                FROM output_2_backup JOIN device USING (Device_ID)
                WHERE device.Serial_NO='$serialNoSql' AND output_2_backup.Notes <> ''
                UNION ALL
                SELECT 'return', back_process.Back_Process_ID, back_process.Back_DT, back_process.Notes
                FROM back_process JOIN device USING (Device_ID)
                WHERE device.Serial_NO='$serialNoSql' AND back_process.Notes <> ''
                UNION ALL
                SELECT 'past_location', past_out_dir.Past_out_dir_ID, past_out_dir.Past_Output_Date, past_out_dir.Past_Notes
                FROM past_out_dir JOIN device USING (Device_ID)
                WHERE device.Serial_NO='$serialNoSql' AND past_out_dir.Past_Notes <> ''
            ) AS device_notes
            ORDER BY note_date DESC";
    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }
    while ($row = mysql_fetch_assoc($result)) {
        $notes[] = $row;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>تعديل ملاحظات الأجهزة</title>
    <link href="../../config/_css/edit_code.css?v=20261201_v5" rel="stylesheet" media="screen">
</head>
<body dir="rtl">
    <header id="mainHeader">
        <p style="font-size:25pt;color:#2c56ba"><b>قطاع الأمن المركزى</b></p>
        <p>إدارة تكنولوجيا المعلومات</p>
        <nav class="main-nav">
            <ul>
                <li><a href="../../views/main_page.php">الصفحة الرئيسية</a></li>
                <li><a href="../../controllers/update/update.php">إدارة قواعد البيانات</a></li>
                <li><a href="../../views/logout.php">تسجيل الخروج</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <h1 align="center">ملاحظات الأجهزة</h1>
        <?php if ($message !== "") { echo "<p>" . htmlspecialchars($message, ENT_QUOTES, "UTF-8") . "</p>"; } ?>
        <form method="get" action="device_notes.php">
            <label for="Serial_NO">الرقم التسلسلي للجهاز</label>
            <input id="Serial_NO" name="Serial_NO" value="<?php echo htmlspecialchars($serialNo, ENT_QUOTES, "UTF-8"); ?>" required>
            <button type="submit">بحث</button>
        </form>
        <?php if ($serialNo !== "") { ?>
            <h2>سجل الملاحظات للجهاز: <?php echo htmlspecialchars($serialNo, ENT_QUOTES, "UTF-8"); ?></h2>
            <?php if (count($notes) === 0) { ?>
                <p>لا توجد ملاحظات مسجلة لهذا الجهاز.</p>
            <?php } ?>
            <?php foreach ($notes as $note) {
                $target = $noteTargets[$note["operation"]];
            ?>
                <fieldset>
                    <legend><?php echo htmlspecialchars($target[3], ENT_QUOTES, "UTF-8"); ?> - <?php echo htmlspecialchars($note["note_date"], ENT_QUOTES, "UTF-8"); ?></legend>
                    <form method="post" action="device_notes.php">
                        <input type="hidden" name="Serial_NO" value="<?php echo htmlspecialchars($serialNo, ENT_QUOTES, "UTF-8"); ?>">
                        <input type="hidden" name="operation" value="<?php echo htmlspecialchars($note["operation"], ENT_QUOTES, "UTF-8"); ?>">
                        <input type="hidden" name="record_id" value="<?php echo (int) $note["record_id"]; ?>">
                        <textarea name="Notes" rows="4" cols="80" required><?php echo htmlspecialchars($note["note_text"], ENT_QUOTES, "UTF-8"); ?></textarea>
                        <button type="submit" name="save_note" value="1" onclick="return confirm('حفظ تعديل الملاحظة؟');">تعديل الملاحظة</button>
                    </form>
                </fieldset>
            <?php } ?>
        <?php } ?>
    </main>
    <script src="../../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>
</html>
