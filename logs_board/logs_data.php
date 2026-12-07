<?php
require_once __DIR__ . "/../dashboard/_common.php";

header("Content-Type: application/json; charset=utf-8");

if ($_SERVER["REQUEST_METHOD"] !== "GET") {
    http_response_code(405);
    echo json_encode(array("error" => "طريقة الطلب غير مسموح بها."));
    exit;
}

function activityLogsRespondWithError($message, $statusCode) {
    http_response_code($statusCode);
    echo json_encode(array("error" => $message));
    exit;
}

function activityLogsValidDate($value) {
    if ($value === "") {
        return true;
    }
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
        return false;
    }
    $parts = explode("-", $value);
    return checkdate((int) $parts[1], (int) $parts[2], (int) $parts[0]);
}

function activityLogsRunQuery($connection, $sql, $types, $params) {
    $statement = mysqli_prepare($connection, $sql);
    if (!$statement) {
        error_log("Activity logs query prepare failed: " . mysqli_error($connection));
        activityLogsRespondWithError("تعذر تحميل سجل النشاطات.", 500);
    }
    if ($types !== "") {
        $arguments = array(&$types);
        foreach ($params as $index => $value) {
            $arguments[] = &$params[$index];
        }
        if (!call_user_func_array(array($statement, "bind_param"), $arguments)) {
            error_log("Activity logs parameter binding failed: " . mysqli_stmt_error($statement));
            mysqli_stmt_close($statement);
            activityLogsRespondWithError("تعذر تطبيق فلاتر سجل النشاطات.", 500);
        }
    }
    if (!mysqli_stmt_execute($statement)) {
        error_log("Activity logs query execution failed: " . mysqli_stmt_error($statement));
        mysqli_stmt_close($statement);
        activityLogsRespondWithError("تعذر تحميل سجل النشاطات.", 500);
    }
    $result = mysqli_stmt_get_result($statement);
    if (!$result) {
        error_log("Activity logs result retrieval failed: " . mysqli_stmt_error($statement));
        mysqli_stmt_close($statement);
        activityLogsRespondWithError("تعذر قراءة سجل النشاطات.", 500);
    }
    $rows = array();
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    mysqli_free_result($result);
    mysqli_stmt_close($statement);
    return $rows;
}

function activityLogsBuildLookups($connection) {
    $sources = array(
        "input_dir" => "SELECT Dir_ID AS id, Dir_NM AS label FROM input_dir",
        "device_type" => "SELECT Type_ID AS id, Type_NM AS label FROM device_type",
        "brands" => "SELECT Brand_ID AS id, Brand_NM AS label FROM brands",
        "device_model" => "SELECT Model_ID AS id, Model_NM AS label FROM device_model",
        "maintainance_co" => "SELECT Maintainance_CO_ID AS id, Maintainance_CO_NM AS label FROM maintainance_co",
        "dir1_output" => "SELECT Dir1_ID AS id, Dir1_NM AS label FROM dir1_output",
        "dir2_output" => "SELECT d.Dir2_ID AS id, CONCAT(p.Dir1_NM, ' - ', d.Dir2_NM) AS label
                          FROM dir2_output d LEFT JOIN dir1_output p ON p.Dir1_ID = d.Dir1_ID",
        "out2_receiver" => "SELECT out2_receiver_ID AS id, CONCAT(Rank_NM, ' - ', out2_receiver_NM) AS label FROM out2_receiver",
        "device" => "SELECT Device_ID AS id, Serial_NO AS label FROM device",
        "device_state" => "SELECT Device_State_ID AS id, Device_State_NM AS label FROM device_state"
    );
    $lookups = array();
    foreach ($sources as $name => $sql) {
        $rows = dashboardFetchRows($connection, $sql);
        $lookups[$name] = array();
        foreach ($rows as $row) {
            $lookups[$name][(string) $row["id"]] = $row["label"];
        }
    }
    return $lookups;
}

function activityLogsFieldLabels() {
    return array(
        "Dir_ID" => "جهة التوريد",
        "Type_ID" => "نوع الجهاز أو المستهلك",
        "Brand_ID" => "الماركة",
        "Brand_NM" => "اسم الماركة",
        "item_scope" => "المنظومة",
        "Model_ID" => "الموديل",
        "Maintainance_CO_ID" => "شركة الصيانة",
        "Dir1_ID" => "الجهة الرئيسية",
        "Dir2_ID" => "الجهة الفرعية",
        "Back_Dir1_ID" => "جهة الإرجاع الرئيسية",
        "Back_Dir2_ID" => "جهة الإرجاع الفرعية",
        "Past_Dir1_ID" => "الجهة السابقة الرئيسية",
        "Past_Dir2_ID" => "الجهة السابقة الفرعية",
        "Device_ID" => "الرقم المسلسل للجهاز",
        "out2_receiver_ID" => "المستلم",
        "Serial_NO" => "الرقم المسلسل للجهاز",
        "Screen_NO" => "الرقم المسلسل للشاشة",
        "Practice_NO" => "رقم الممارسة",
        "Input_Date" => "تاريخ التوريد",
        "Output_Date" => "تاريخ الصرف",
        "OUT_2_DT" => "تاريخ التسليم",
        "Back_DT" => "تاريخ الإرجاع",
        "Discount_Date" => "تاريخ الخصم",
        "Rubish_Date" => "تاريخ التخريد",
        "Past_Output_Date" => "تاريخ الجهة السابقة",
        "NO_1_Store" => "رقم سند التوريد الأول",
        "NO_2_Store" => "رقم سند التوريد الثاني",
        "OUT_NO_1_Store" => "رقم سند الصرف الأول",
        "OUT_NO_2_Store" => "رقم سند الصرف الثاني",
        "OUT_2_NO_2_Store" => "رقم سند التسليم",
        "NO_8_Store" => "رقم سند الإرجاع أو التخريد",
        "NO_9_Store" => "رقم سند الخصم",
        "Past_OUT_NO_1_Store" => "رقم سند الصرف السابق الأول",
        "Past_OUT_NO_2_Store" => "رقم سند الصرف السابق الثاني",
        "state" => "الحالة",
        "is_active" => "حالة التفعيل",
        "Quantity" => "الكمية",
        "Quantity_Output" => "الكمية المنصرفة",
        "Remain_Quantity" => "الكمية المتبقية",
        "Unit" => "وحدة القياس",
        "Rank_NM" => "الرتبة",
        "out2_receiver_NM" => "اسم المستلم",
        "Oldest_NUM" => "رقم الأقدمية",
        "Notes" => "ملاحظات",
        "Past_Notes" => "ملاحظات الصرف السابق",
        "Action" => "العملية",
        "UserName" => "اسم المستخدم"
    );
}

function activityLogsRelations() {
    return array(
        "device" => array("Dir_ID" => "input_dir", "Type_ID" => "device_type", "Model_ID" => "device_model", "Maintainance_CO_ID" => "maintainance_co", "Dir1_ID" => "dir1_output", "Dir2_ID" => "dir2_output"),
        "output" => array("Dir1_ID" => "dir1_output", "Dir2_ID" => "dir2_output", "Device_ID" => "device"),
        "output_2" => array("Device_ID" => "device", "out2_receiver_ID" => "out2_receiver"),
        "consumed_device" => array("Dir_ID" => "input_dir", "Type_ID" => "device_type", "Model_ID" => "device_model", "Maintainance_CO_ID" => "maintainance_co"),
        "consumed_store" => array("Type_ID" => "device_type", "Brand_ID" => "brands", "Model_ID" => "device_model"),
        "consumed_output" => array("Dir1_ID" => "dir1_output", "Dir2_ID" => "dir2_output", "Type_ID" => "device_type", "Model_ID" => "device_model"),
        "consumed_output2" => array("Type_ID" => "device_type", "Model_ID" => "device_model", "out2_receiver_ID" => "out2_receiver"),
        "consumed_dir_3ohda" => array("Dir1_ID" => "dir1_output", "Dir2_ID" => "dir2_output", "Type_ID" => "device_type", "Model_ID" => "device_model"),
        "back_process" => array("Device_ID" => "device", "Back_Dir1_ID" => "dir1_output", "Back_Dir2_ID" => "dir2_output"),
        "discount" => array("Device_ID" => "device"),
        "rubish" => array("Device_ID" => "device"),
        "past_out_dir" => array("Device_ID" => "device", "Past_Dir1_ID" => "dir1_output", "Past_Dir2_ID" => "dir2_output"),
        "out2_receiver" => array("Dir1_ID" => "dir1_output", "Dir2_ID" => "dir2_output"),
        "device_model" => array("Type_ID" => "device_type", "Brand_ID" => "brands"),
        "dir2_output" => array("Dir1_ID" => "dir1_output")
    );
}

function activityLogsPrimaryKeys() {
    return array(
        "device" => array("Device_ID"),
        "output" => array("Output_ID"),
        "output_2" => array("output_2_ID"),
        "consumed_device" => array("Device_ID"),
        "consumed_store" => array("Consumed_Device_ID"),
        "consumed_output" => array("Output_ID"),
        "consumed_output2" => array("output_2_ID"),
        "consumed_dir_3ohda" => array("consumed_dir_3ohda_ID"),
        "back_process" => array("Back_Process_ID"),
        "discount" => array("Discount_ID"),
        "rubish" => array("Rubish_ID"),
        "past_out_dir" => array("Past_out_dir_ID"),
        "out2_receiver" => array("out2_receiver_ID"),
        "device_type" => array("Type_ID"),
        "brands" => array("Brand_ID"),
        "device_model" => array("Model_ID"),
        "input_dir" => array("Dir_ID"),
        "maintainance_co" => array("Maintainance_CO_ID"),
        "dir1_output" => array("Dir1_ID"),
        "dir2_output" => array("Dir2_ID"),
        "user" => array("User_ID")
    );
}

function activityLogsReadableSnapshot($json, $tableName, $lookups) {
    if ($json === null || $json === "") {
        return array();
    }
    $values = json_decode($json, true);
    if (!is_array($values)) {
        return array();
    }

    $relations = activityLogsRelations();
    $primaryKeys = activityLogsPrimaryKeys();
    $fieldLabels = activityLogsFieldLabels();
    $readable = array();
    foreach ($values as $field => $value) {
        if (in_array($field, isset($primaryKeys[$tableName]) ? $primaryKeys[$tableName] : array(), true)) {
            continue;
        }

        if (isset($relations[$tableName][$field])) {
            $lookupName = $relations[$tableName][$field];
            if ($value === null || $value === "") {
                $lookupValue = "غير مسجل";
            } else {
                $lookupValue = is_scalar($value) && isset($lookups[$lookupName][(string) $value])
                    ? $lookups[$lookupName][(string) $value]
                    : "غير متاح";
            }
            $value = $lookupValue;
        } elseif (($tableName === "device" || $tableName === "consumed_device") &&
                  $field === "state" && isset($lookups["device_state"][(string) $value])) {
            $value = $lookups["device_state"][(string) $value];
        } elseif ($field === "is_active") {
            $value = (string) $value === "1" ? "مفعل" : "غير مفعل";
        } elseif (preg_match('/(^|_)ID$/', $field)) {
            continue;
        }

        $readable[] = array(
            "label" => isset($fieldLabels[$field]) ? $fieldLabels[$field] : $field,
            "value" => $value === null || $value === "" ? "غير مسجل" : $value
        );
    }
    return $readable;
}

$dateFrom = isset($_GET["date_from"]) && is_string($_GET["date_from"]) ? trim($_GET["date_from"]) : "";
$dateTo = isset($_GET["date_to"]) && is_string($_GET["date_to"]) ? trim($_GET["date_to"]) : "";
$actionType = isset($_GET["action_type"]) && is_string($_GET["action_type"]) ? trim($_GET["action_type"]) : "";
$tableName = isset($_GET["table_name"]) && is_string($_GET["table_name"]) ? trim($_GET["table_name"]) : "";
$username = isset($_GET["username"]) && is_string($_GET["username"]) ? trim($_GET["username"]) : "";
$search = isset($_GET["q"]) && is_string($_GET["q"]) ? trim($_GET["q"]) : "";
$page = isset($_GET["page"]) && ctype_digit((string) $_GET["page"]) ? (int) $_GET["page"] : 1;
$pageSize = 25;

if (!activityLogsValidDate($dateFrom) || !activityLogsValidDate($dateTo)) {
    activityLogsRespondWithError("صيغة التاريخ غير صحيحة.", 400);
}
if ($dateFrom !== "" && $dateTo !== "" && $dateFrom > $dateTo) {
    activityLogsRespondWithError("تاريخ البداية يجب ألا يتجاوز تاريخ النهاية.", 400);
}
if (strlen($search) > 150) {
    activityLogsRespondWithError("نص البحث أطول من الحد المسموح.", 400);
}
if (!in_array($actionType, array("", "create", "update", "delete", "login", "logout", "approve", "reject"), true)) {
    activityLogsRespondWithError("نوع العملية المحدد غير صحيح.", 400);
}
if ($page < 1) {
    $page = 1;
}

$conditions = array();
$types = "";
$params = array();
if ($dateFrom !== "") {
    $conditions[] = "created_at >= ?";
    $types .= "s";
    $params[] = $dateFrom . " 00:00:00";
}
if ($dateTo !== "") {
    $conditions[] = "created_at < DATE_ADD(?, INTERVAL 1 DAY)";
    $types .= "s";
    $params[] = $dateTo;
}
if ($actionType !== "") {
    $conditions[] = "action_type = ?";
    $types .= "s";
    $params[] = $actionType;
}
if ($tableName !== "") {
    $conditions[] = "table_name = ?";
    $types .= "s";
    $params[] = $tableName;
}
if ($username !== "") {
    $conditions[] = "username_snapshot = ?";
    $types .= "s";
    $params[] = $username;
}
if ($search !== "") {
    $conditions[] = "(description LIKE ? OR username_snapshot LIKE ? OR ip_address LIKE ? OR old_values LIKE ? OR new_values LIKE ? OR EXISTS (SELECT 1 FROM device searchable_device WHERE searchable_device.Device_ID = activity_logs_3ohda.device_id AND searchable_device.Serial_NO LIKE ?))";
    $searchValue = "%" . $search . "%";
    $types .= "ssssss";
    for ($index = 0; $index < 6; $index++) {
        $params[] = $searchValue;
    }
}
$whereSql = count($conditions) > 0 ? " WHERE " . implode(" AND ", $conditions) : "";

$connection = dashboardConnect();
$countRows = activityLogsRunQuery(
    $connection,
    "SELECT COUNT(*) AS total FROM activity_logs_3ohda" . $whereSql,
    $types,
    $params
);
$total = (int) $countRows[0]["total"];
$totalPages = max(1, (int) ceil($total / $pageSize));
$page = min($page, $totalPages);
$offset = ($page - 1) * $pageSize;

$records = activityLogsRunQuery(
    $connection,
    "SELECT id, user_id, username_snapshot, action_type, table_name, record_id, device_id,
            description, old_values, new_values, ip_address, created_at
     FROM activity_logs_3ohda" . $whereSql . "
     ORDER BY created_at DESC, id DESC
     LIMIT " . (int) $pageSize . " OFFSET " . (int) $offset,
    $types,
    $params
);
$lookups = activityLogsBuildLookups($connection);
$readableRecords = array();
foreach ($records as $record) {
    $oldValues = activityLogsReadableSnapshot($record["old_values"], $record["table_name"], $lookups);
    $newValues = activityLogsReadableSnapshot($record["new_values"], $record["table_name"], $lookups);
    $changedValues = array();
    if ($record["action_type"] === "update") {
        $oldByLabel = array();
        $newByLabel = array();
        foreach ($oldValues as $value) {
            $oldByLabel[$value["label"]] = $value["value"];
        }
        foreach ($newValues as $value) {
            $newByLabel[$value["label"]] = $value["value"];
        }
        foreach (array_unique(array_merge(array_keys($oldByLabel), array_keys($newByLabel))) as $label) {
            $oldValue = isset($oldByLabel[$label]) ? $oldByLabel[$label] : "غير مسجل";
            $newValue = isset($newByLabel[$label]) ? $newByLabel[$label] : "غير مسجل";
            if ((string) $oldValue !== (string) $newValue) {
                $changedValues[] = array("label" => $label, "old" => $oldValue, "new" => $newValue);
            }
        }
    }

    $deviceSerial = "";
    if ($record["device_id"] !== null && isset($lookups["device"][(string) $record["device_id"]])) {
        $deviceSerial = $lookups["device"][(string) $record["device_id"]];
    } elseif ($record["table_name"] === "device") {
        $snapshots = $record["action_type"] === "delete"
            ? array($oldValues)
            : array($newValues, $oldValues);
        foreach ($snapshots as $deviceSnapshot) {
            foreach ($deviceSnapshot as $value) {
                if ($value["label"] === "الرقم المسلسل للجهاز") {
                    $deviceSerial = $value["value"];
                    break 2;
                }
            }
        }
    }

    $readableRecords[] = array(
        "created_at" => $record["created_at"],
        "username_snapshot" => $record["username_snapshot"],
        "action_type" => $record["action_type"],
        "description" => $record["description"],
        "device_serial" => $deviceSerial,
        "ip_address" => $record["ip_address"],
        "old_values" => $oldValues,
        "new_values" => $newValues,
        "changed_values" => $changedValues
    );
}
$actionRows = activityLogsRunQuery(
    $connection,
    "SELECT action_type AS label, COUNT(*) AS total FROM activity_logs_3ohda" . $whereSql . "
     GROUP BY action_type ORDER BY total DESC",
    $types,
    $params
);
$trendRows = activityLogsRunQuery(
    $connection,
    "SELECT DATE_FORMAT(created_at, '%Y-%m-%d') AS label, COUNT(*) AS total
     FROM activity_logs_3ohda" . $whereSql . "
     GROUP BY DATE(created_at) ORDER BY DATE(created_at) DESC LIMIT 31",
    $types,
    $params
);
mysqli_close($connection);

$trendRows = array_reverse($trendRows);
$actionLabels = array(
    "create" => "إنشاء",
    "update" => "تعديل",
    "delete" => "حذف",
    "login" => "تسجيل دخول",
    "logout" => "تسجيل خروج",
    "approve" => "اعتماد",
    "reject" => "رفض"
);
$translatedActionRows = array();
foreach ($actionRows as $row) {
    $translatedActionRows[] = array(
        "label" => isset($actionLabels[$row["label"]]) ? $actionLabels[$row["label"]] : $row["label"],
        "total" => (int) $row["total"]
    );
}

echo json_encode(array(
    "total" => $total,
    "page" => $page,
    "page_size" => $pageSize,
    "total_pages" => $totalPages,
    "records" => $readableRecords,
    "charts" => array(
        "actions" => array(
            "labels" => array_column($translatedActionRows, "label"),
            "data" => array_column($translatedActionRows, "total")
        ),
        "trend" => array(
            "labels" => array_column($trendRows, "label"),
            "data" => array_map("intval", array_column($trendRows, "total"))
        )
    )
));
