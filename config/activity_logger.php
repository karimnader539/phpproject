<?php

require_once __DIR__ . "/database_config.php";

function activityLogConnection() {
    if (isset($GLOBALS["db_server"]) && is_resource($GLOBALS["db_server"])) {
        return $GLOBALS["db_server"];
    }

    require_once __DIR__ . "/connect.php";
    if (!isset($GLOBALS["db_server"]) || !is_resource($GLOBALS["db_server"])) {
        die("تعذر تهيئة اتصال قاعدة البيانات لسجل النشاطات.");
    }

    return $GLOBALS["db_server"];
}

function activityLogReadRecord($tableName, $recordId) {
    $keys = array(
        "device" => "Device_ID",
        "output" => "Output_ID",
        "output_2" => "output_2_ID",
        "consumed_device" => "Device_ID",
        "consumed_store" => "Consumed_Device_ID",
        "consumed_output" => "Output_ID",
        "consumed_output2" => "output_2_ID",
        "consumed_dir_3ohda" => "consumed_dir_3ohda_ID",
        "back_process" => "Back_Process_ID",
        "discount" => "Discount_ID",
        "rubish" => "Rubish_ID",
        "past_out_dir" => "Past_out_dir_ID",
        "out2_receiver" => "out2_receiver_ID",
        "device_type" => "Type_ID",
        "brands" => "Brand_ID",
        "device_model" => "Model_ID",
        "input_dir" => "Dir_ID",
        "maintainance_co" => "Maintainance_CO_ID",
        "dir1_output" => "Dir1_ID",
        "dir2_output" => "Dir2_ID",
        "user" => "User_ID"
    );
    $allowedColumns = array(
        "device" => array("Device_ID", "Dir_ID", "Type_ID", "Model_ID", "Serial_NO", "Practice_NO", "Input_Date", "NO_1_Store", "NO_2_Store", "Screen_NO", "state", "Dir1_ID", "Dir2_ID", "Notes"),
        "output" => array("Output_ID", "OUT_NO_1_Store", "OUT_NO_2_Store", "Output_Date", "Dir1_ID", "Dir2_ID", "Device_ID", "Notes"),
        "output_2" => array("output_2_ID", "OUT_2_NO_2_Store", "OUT_2_DT", "Device_ID", "out2_receiver_ID", "Notes"),
        "consumed_device" => array("Device_ID", "Dir_ID", "Type_ID", "Model_ID", "Practice_NO", "Input_Date", "NO_1_Store", "NO_2_Store", "Maintainance_CO_ID", "state", "Quantity", "Unit"),
        "consumed_store" => array("Consumed_Device_ID", "Type_ID", "Brand_ID", "Model_ID", "Quantity", "Unit", "is_active"),
        "consumed_output" => array("Output_ID", "OUT_NO_1_Store", "OUT_NO_2_Store", "Output_Date", "Dir1_ID", "Dir2_ID", "Type_ID", "Model_ID", "Quantity_Output", "Remain_Quantity"),
        "consumed_output2" => array("output_2_ID", "OUT_2_NO_2_Store", "OUT_2_DT", "Type_ID", "Model_ID", "out2_receiver_ID", "Quantity"),
        "consumed_dir_3ohda" => array("consumed_dir_3ohda_ID", "Dir1_ID", "Dir2_ID", "Type_ID", "Model_ID", "Quantity"),
        "back_process" => array("Back_Process_ID", "NO_8_Store", "Back_DT", "Device_ID", "Back_Dir1_ID", "Back_Dir2_ID", "Notes"),
        "discount" => array("Discount_ID", "Device_ID", "NO_9_Store", "Discount_Date"),
        "rubish" => array("Rubish_ID", "Device_ID", "NO_8_Store", "Rubish_Date"),
        "past_out_dir" => array("Past_out_dir_ID", "Past_Dir1_ID", "Past_Dir2_ID", "Past_OUT_NO_1_Store", "Past_OUT_NO_2_Store", "Past_Output_Date", "Device_ID", "Past_Notes"),
        "out2_receiver" => array("out2_receiver_ID", "Rank_NM", "out2_receiver_NM", "Oldest_NUM", "Dir1_ID", "Dir2_ID"),
        "device_type" => array("Type_ID", "Type_NM", "item_scope", "is_active"),
        "brands" => array("Brand_ID", "Brand_NM", "item_scope", "is_active"),
        "device_model" => array("Model_ID", "Model_NM", "Type_ID", "item_scope", "Brand_ID", "is_active"),
        "input_dir" => array("Dir_ID", "Dir_NM", "is_active"),
        "maintainance_co" => array("Maintainance_CO_ID", "Maintainance_CO_NM", "is_active"),
        "dir1_output" => array("Dir1_ID", "Dir1_NM", "is_active"),
        "dir2_output" => array("Dir2_ID", "Dir2_NM", "Dir1_ID", "is_active"),
        "user" => array("User_ID", "UserName", "state")
    );
    if (!isset($keys[$tableName]) || !is_numeric($recordId) || (int) $recordId <= 0) {
        die("Invalid activity log snapshot request.");
    }

    $connection = activityLogConnection();
    $keyColumn = $keys[$tableName];
    $id = (int) $recordId;
    $selectColumns = array();
    foreach ($allowedColumns[$tableName] as $column) {
        $selectColumns[] = "`$column`";
    }
    $result = mysql_query(
        "SELECT " . implode(", ", $selectColumns) . " FROM `$tableName` WHERE `$keyColumn`=$id LIMIT 1",
        $connection
    );
    if (!$result) {
        die("تعذر قراءة نسخة سجل النشاط: " . mysql_error($connection));
    }
    $record = mysql_fetch_assoc($result);
    mysql_free_result($result);
    if (!$record) {
        return null;
    }

    return $record;
}

function activityLogEncodeValues($values) {
    if ($values === null) {
        return null;
    }

    $encoded = json_encode($values, JSON_UNESCAPED_UNICODE);
    if ($encoded === false) {
        die("Unable to encode activity log values.");
    }

    return $encoded;
}

function activityLogResolveActor($connection) {
    $userId = isset($_SESSION["3ohda_userid"]) && is_numeric($_SESSION["3ohda_userid"])
        ? (int) $_SESSION["3ohda_userid"]
        : null;
    $userName = isset($_SESSION["3ohda_username"]) && is_string($_SESSION["3ohda_username"]) && trim($_SESSION["3ohda_username"]) !== ""
        ? $_SESSION["3ohda_username"]
        : null;

    if ($userId !== null && $userId > 0 && $userName === null) {
        $result = mysql_query("SELECT UserName FROM `user` WHERE User_ID = " . (int) $userId . " LIMIT 1", $connection);
        if (!$result) {
            die("تعذر قراءة اسم المستخدم لسجل النشاطات: " . mysql_error($connection));
        }
        $row = mysql_fetch_assoc($result);
        mysql_free_result($result);
        if ($row) {
            $userName = $row["UserName"];
            $_SESSION["3ohda_username"] = $userName;
        }
    } elseif ($userId === null && $userName !== null) {
        $escapedUserName = mysql_real_escape_string($userName, $connection);
        $result = mysql_query("SELECT User_ID FROM `user` WHERE UserName = '$escapedUserName' LIMIT 1", $connection);
        if (!$result) {
            die("تعذر قراءة معرّف المستخدم لسجل النشاطات: " . mysql_error($connection));
        }
        $row = mysql_fetch_assoc($result);
        mysql_free_result($result);
        if ($row) {
            $userId = (int) $row["User_ID"];
            $_SESSION["3ohda_userid"] = $userId;
        }
    }

    if (isset($_SESSION["3ohda_userstate"]) && ($userId === null || $userId <= 0 || $userName === null)) {
        die("بيانات هوية الجلسة غير مكتملة. سجّل الخروج ثم ادخل مرة أخرى لتسجيل النشاط باسم المستخدم الصحيح.");
    }

    return array($userId, $userName);
}


function writeActivityLog($actionType, $tableName, $recordId, $description, $oldValues = null, $newValues = null, $deviceId = null, $connection = null) {
    $allowedActions = array("create", "update", "delete", "login", "logout", "approve", "reject");

    if (!in_array($actionType, $allowedActions, true)) {
        return false;
    }

    $connection = $connection === null ? activityLogConnection() : $connection;

    $recordId = $recordId === null ? null : (int) $recordId;
    $deviceId = $deviceId === null ? null : (int) $deviceId;

    $oldJson = activityLogEncodeValues($oldValues);
    $newJson = activityLogEncodeValues($newValues);

    $ipAddress = isset($_SERVER["REMOTE_ADDR"]) &&
        filter_var($_SERVER["REMOTE_ADDR"], FILTER_VALIDATE_IP)
        ? $_SERVER["REMOTE_ADDR"] : null;

    $quote = function ($value) use ($connection) {
        return "'" . mysql_real_escape_string($value, $connection) . "'";
    };

    $actor = activityLogResolveActor($connection);
    $userId = $actor[0];
    $userName = $actor[1];

    if ($userId === null || $userId <= 0) {
        return false;
    }

    $sql = "INSERT INTO activity_logs_3ohda
        (user_id, username_snapshot, table_name, action_type, record_id, description,
         old_values, new_values, ip_address, device_id)
        VALUES (
            " . (int)$userId . ",
            " . ($userName === null ? "NULL" : $quote($userName)) . ",
            " . $quote($tableName) . ",
            " . $quote($actionType) . ",
            " . ($recordId === null ? "NULL" : $recordId) . ",
            " . $quote($description) . ",
            " . ($oldJson === null ? "NULL" : $quote($oldJson)) . ",
            " . ($newJson === null ? "NULL" : $quote($newJson)) . ",
            " . ($ipAddress === null ? "NULL" : $quote($ipAddress)) . ",
            " . ($deviceId === null ? "NULL" : $deviceId) . "
        )";

    if (!mysql_query($sql, $connection)) {
        error_log("Activity log error: " . mysql_error($connection));
        return false;
    }

    return true;
}
