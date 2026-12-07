<?php
session_start();
if (!isset($_SESSION['3ohda_userstate'])) {
    http_response_code(403);
    exit("يلزم تسجيل الدخول لعرض ملاحظات الجهاز.");
}

require_once "connect.php";

$serialNo = isset($_GET["Serial_NO"]) && is_string($_GET["Serial_NO"])
    ? trim($_GET["Serial_NO"])
    : "";
if ($serialNo === "") {
    exit;
}

$serialNoSql = mysql_real_escape_string($serialNo);
$sql = "SELECT note_type, note_date, note_text FROM (
            SELECT 'توريد' AS note_type, device.Input_Date AS note_date, device.Notes AS note_text
            FROM device WHERE device.Serial_NO='$serialNoSql' AND device.Notes <> ''
            UNION ALL
            SELECT 'صرف' AS note_type, output.Output_Date AS note_date, output.Notes AS note_text
            FROM output JOIN device USING (Device_ID)
            WHERE device.Serial_NO='$serialNoSql' AND output.Notes <> ''
            UNION ALL
            SELECT 'صرف ثاني' AS note_type, output_2.OUT_2_DT AS note_date, output_2.Notes AS note_text
            FROM output_2 JOIN device USING (Device_ID)
            WHERE device.Serial_NO='$serialNoSql' AND output_2.Notes <> ''
            UNION ALL
            SELECT 'صرف ثاني سابق' AS note_type, output_2_backup.OUT_2_DT AS note_date, output_2_backup.Notes AS note_text
            FROM output_2_backup JOIN device USING (Device_ID)
            WHERE device.Serial_NO='$serialNoSql' AND output_2_backup.Notes <> ''
            UNION ALL
            SELECT 'ارتجاع' AS note_type, back_process.Back_DT AS note_date, back_process.Notes AS note_text
            FROM back_process JOIN device USING (Device_ID)
            WHERE device.Serial_NO='$serialNoSql' AND back_process.Notes <> ''
            UNION ALL
            SELECT 'الجهات السابقة' AS note_type, Past_Output_Date AS note_date, Past_Notes AS note_text
            FROM past_out_dir JOIN device USING (Device_ID)
            WHERE device.Serial_NO='$serialNoSql' AND past_out_dir.Past_Notes <> ''
        ) AS device_note_history
        ORDER BY note_date DESC";
$result = mysql_query($sql);
if (!$result) {
    http_response_code(500);
    exit("Database access failed: " . htmlspecialchars(mysql_error(), ENT_QUOTES, "UTF-8"));
}

if (mysql_num_rows($result) === 0) {
    echo "<p>لا توجد ملاحظات سابقة مسجلة لهذا الجهاز.</p>";
    exit;
}

echo "<h4>ملاحظات سابقة على الجهاز</h4><ul>";
while ($row = mysql_fetch_assoc($result)) {
    echo "<li><b>" . htmlspecialchars($row["note_type"], ENT_QUOTES, "UTF-8") . " - "
        . htmlspecialchars($row["note_date"], ENT_QUOTES, "UTF-8") . ":</b> "
        . nl2br(htmlspecialchars($row["note_text"], ENT_QUOTES, "UTF-8")) . "</li>";
}
echo "</ul>";
