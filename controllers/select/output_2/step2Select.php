<?php

function selectView_out2($table, $attribute, $ID = 0, $Model_ID = 0) {
    // condition selected depend on the table and ID
    if ($table == "dir2_output") {
        $Dir1_I = $ID;
        $condition = "Dir1_ID =" . $Dir1_I;
        $sql = "select $attribute from $table where $condition ORDER BY $attribute ASC";
    } elseif ($table == "out2_receiver") {
        $Dir2_ID = $ID;
        $condition = "Dir2_ID =" . $Dir2_ID;
        $sql = "select $attribute from $table where $condition ORDER BY $attribute ASC";
    } elseif ($table == "device_model") {
        $Type_ID = $ID;
        $condition = "Type_ID =" . $Type_ID;
        $sql = "select $attribute from $table where $condition ORDER BY $attribute ASC";
    } elseif ($table == "device") {
        $Dir2_ID = $ID;
        $condition = "Dir2_ID =" . $Dir2_ID;
        $condition = $condition . " AND state=1 AND Model_ID =" . $Model_ID;
        $sql = "select $attribute from $table ,output_2  where $condition AND device.Device_ID!=output_2.Device_ID ORDER BY $attribute ASC";
    }
    //=========================
    $result = mysql_query($sql);
    if (!$result) {
        die("");
    }
    $row_count = mysql_num_rows($result);

    if ($table == "dir2_output") {
        echo "<select name='Dir2_ID' id='Dir2_ID' onchange='Select_receiver_NM()' onclick='Select_receiver_NM()'>";
    } elseif ($table == "out2_receiver") {
        echo "<select name='out2_receiver_NM' id='out2_receiver_NM'>";
    } elseif ($table == "device_model") {
        echo "<select name='Model_ID' id='Model_ID' onchange='Select_SerialNo()' onclick='Select_SerialNo()'>";
    } elseif ($table == "device") {
        echo "<select name='Serial_NO' id='Serial_NO'>";
    }
    echo "<option value =''></option>";

    if ($table == "dir2_output") {
        for ($i = 0; $i < $row_count; $i++) {
            $Dir2_NM = mysql_result($result, $i, 0);
            $Dir1_ID = $ID;
            $Dir2_ID = return_dir2_ID($Dir2_NM, $Dir1_ID);
            echo "<option value ='$Dir2_ID'> $Dir2_NM </option>";
        }
    } elseif ($table == "device_model") {
        $Type_ID = $ID;
        for ($i = 0; $i < $row_count; $i++) {
            $Model_NM = mysql_result($result, $i, 0);
            $Model_ID = return_Model_ID($Model_NM, $Type_ID);
            echo "<option value ='$Model_ID'> $Model_NM </option>";
        }
    } else { //if $table == "out2_receiver"||$table == "device"
        for ($i = 0; $i < $row_count; $i++) {
            $Item = mysql_result($result, $i, 0);
            echo "<option value ='$Item'> $Item </option>";
        }
    }
    echo "</select>";
}

require_once "../../../config/connect.php";
require_once "../../../config/used_functions.php";

function getTransferRequestID($key) {
    if (!isset($_GET[$key]) || !is_string($_GET[$key]) || !ctype_digit($_GET[$key])) {
        return 0;
    }

    return (int) $_GET[$key];
}

function renderTransferDir2($dir1ID, $recipientType) {
    $result = mysql_query("SELECT Dir2_ID, Dir2_NM FROM dir2_output WHERE Dir1_ID = $dir1ID ORDER BY Dir2_NM");
    if (!$result) {
        http_response_code(500);
        die("Database access failed: " . mysql_error());
    }

    $fieldPrefix = $recipientType === "old" ? "old_" : "";
    echo '<select name="' . $fieldPrefix . 'Dir2_ID" id="' . $fieldPrefix . 'Dir2_ID" onchange="loadTransferReceivers(\'' . $recipientType . '\')" required>';
    echo '<option value="">اختر الجهة الفرعية</option>';
    while ($row = mysql_fetch_assoc($result)) {
        echo '<option value="' . (int) $row["Dir2_ID"] . '">' . htmlspecialchars($row["Dir2_NM"], ENT_QUOTES, 'UTF-8') . '</option>';
    }
    echo '</select>';
}

function renderTransferReceivers($dir1ID, $dir2ID, $recipientType) {
    $dir1ID = (int) $dir1ID;
    $dir2ID = (int) $dir2ID;
    $result = mysql_query("SELECT receiver.out2_receiver_ID, receiver.Rank_NM,
            receiver.out2_receiver_NM, receiver.Oldest_NUM,
            COUNT(output_2.Device_ID) AS device_count
        FROM out2_receiver AS receiver
        LEFT JOIN output_2 ON output_2.out2_receiver_ID = receiver.out2_receiver_ID
        WHERE receiver.Dir1_ID = $dir1ID AND receiver.Dir2_ID = $dir2ID
        GROUP BY receiver.out2_receiver_ID, receiver.Rank_NM,
            receiver.out2_receiver_NM, receiver.Oldest_NUM
        ORDER BY receiver.out2_receiver_NM");
    if (!$result) {
        http_response_code(500);
        die("Database access failed: " . mysql_error());
    }

    $isOldReceiver = $recipientType === "old";
    $fieldName = $isOldReceiver ? "old_out2_receiver_ID" : "out2_receiver_ID";
    $fieldID = $fieldName;
    echo '<select name="' . $fieldName . '" id="' . $fieldID . '"'
        . ($isOldReceiver ? ' onchange="loadTransferDevices(this.value)"' : '')
        . ' required>';
    echo '<option value="">اختر المستلم</option>';
    $receiverCount = 0;
    while ($receiver = mysql_fetch_assoc($result)) {
        $deviceCount = (int) $receiver["device_count"];
        if ($isOldReceiver && $deviceCount === 0) {
            continue;
        }
        $receiverCount++;
        $label = trim($receiver["Rank_NM"] . " / " . $receiver["out2_receiver_NM"]);
        if ($receiver["Oldest_NUM"] !== "") {
            $label .= " / " . $receiver["Oldest_NUM"];
        }
        $label .= " (" . $deviceCount . " جهاز)";
        echo '<option value="' . (int) $receiver["out2_receiver_ID"] . '">'
            . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '</option>';
    }
    echo '</select>';
    if ($isOldReceiver && $receiverCount === 0) {
        echo '<p>لا يوجد مستلمون لديهم أجهزة مسجلة في هذه الجهة.</p>';
    }
}

function renderTransferDevices($receiverID) {
    $receiverID = (int) $receiverID;
    $result = mysql_query("SELECT device.Device_ID, device.Serial_NO, device_type.Type_NM,
            device_model.Model_NM, output_2.OUT_2_DT, output_2.OUT_2_NO_2_Store,
            dir1_output.Dir1_NM, dir2_output.Dir2_NM
        FROM output_2
        JOIN device ON device.Device_ID = output_2.Device_ID
        JOIN device_model ON device.Model_ID = device_model.Model_ID
        JOIN device_type ON device_model.Type_ID = device_type.Type_ID
        JOIN dir1_output ON device.Dir1_ID = dir1_output.Dir1_ID
        JOIN dir2_output ON device.Dir2_ID = dir2_output.Dir2_ID
        WHERE output_2.out2_receiver_ID = $receiverID
        ORDER BY device_type.Type_NM, device_model.Model_NM, device.Serial_NO");
    if (!$result) {
        http_response_code(500);
        die("Database access failed: " . mysql_error());
    }

    $deviceCount = mysql_num_rows($result);
    if ($deviceCount === 0) {
        echo '<p>لا توجد أجهزة مسجلة على عهدة هذا المستلم.</p>';
        return;
    }

    echo '<h3>الأجهزة التي سيتم نقلها (' . $deviceCount . ' جهاز)</h3>';
    echo '<table border="1" width="100%"><thead><tr><th>م</th><th>نوع الجهاز</th><th>الماركة والموديل</th><th>السيريال</th><th>تاريخ الصرف</th><th>رقم السند</th><th>الجهة الحالية</th></tr></thead><tbody>';
    $index = 0;
    while ($device = mysql_fetch_assoc($result)) {
        $index++;
        echo '<tr><td>' . $index . '</td>'
            . '<td>' . htmlspecialchars($device["Type_NM"], ENT_QUOTES, 'UTF-8') . '</td>'
            . '<td>' . htmlspecialchars($device["Model_NM"], ENT_QUOTES, 'UTF-8') . '</td>'
            . '<td>' . htmlspecialchars($device["Serial_NO"], ENT_QUOTES, 'UTF-8') . '</td>'
            . '<td>' . htmlspecialchars($device["OUT_2_DT"], ENT_QUOTES, 'UTF-8') . '</td>'
            . '<td>' . htmlspecialchars($device["OUT_2_NO_2_Store"], ENT_QUOTES, 'UTF-8') . '</td>'
            . '<td>' . htmlspecialchars($device["Dir1_NM"] . " / " . $device["Dir2_NM"], ENT_QUOTES, 'UTF-8') . '</td></tr>';
    }
    echo '</tbody></table>';
}

if (isset($_GET["transfer_dir2"]) || isset($_GET["transfer_receivers"]) || isset($_GET["transfer_devices"])) {
    session_start();
    if (!isset($_SESSION['3ohda_userstate']) || !in_array($_SESSION['3ohda_userstate'], array("admin", "dataEntry"), true)) {
        http_response_code(403);
        die("غير مسموح.");
    }

    if (isset($_GET["transfer_dir2"])) {
        $dir1ID = getTransferRequestID("Dir1_ID");
        $recipientType = is_string($_GET["transfer_dir2"]) ? $_GET["transfer_dir2"] : "";
        if (!in_array($recipientType, array("old", "new"), true) || $dir1ID < 1) {
            http_response_code(400);
            die("الجهة الرئيسية غير صحيحة.");
        }
        renderTransferDir2($dir1ID, $recipientType);
    } elseif (isset($_GET["transfer_receivers"])) {
        $dir1ID = getTransferRequestID("Dir1_ID");
        $dir2ID = getTransferRequestID("Dir2_ID");
        $recipientType = is_string($_GET["transfer_receivers"]) ? $_GET["transfer_receivers"] : "";
        if (!in_array($recipientType, array("old", "new"), true) || $dir1ID < 1 || $dir2ID < 1) {
            http_response_code(400);
            die("الجهة غير صحيحة.");
        }
        renderTransferReceivers($dir1ID, $dir2ID, $recipientType);
    } else {
        $receiverID = getTransferRequestID("out2_receiver_ID");
        if ($receiverID < 1) {
            http_response_code(400);
            die("المستلم غير صحيح.");
        }
        renderTransferDevices($receiverID);
    }
    exit;
}

if (isset($_GET["Dir1_ID"])) {
    $Dir1_ID = $_GET["Dir1_ID"];
    selectView_out2("dir2_output", "Dir2_NM", $Dir1_ID);
}

if (isset($_GET["Model_ID"]) && isset($_GET["Dir2_ID"])) {
    $Dir2_ID = $_GET["Dir2_ID"];
    $Model_ID = $_GET["Model_ID"];
    selectView_out2("device", "Serial_NO", $Dir2_ID, $Model_ID);
} elseif (isset($_GET["Dir2_ID"])) {
    $Dir2_ID = $_GET["Dir2_ID"];
    selectView_out2("out2_receiver", "out2_receiver_NM", $Dir2_ID);
}

if (isset($_GET["Type_ID"])) {
    $Type_ID = $_GET["Type_ID"];
    if (!empty($Type_ID)) {
        selectView_out2("device_model", "Model_NM", $Type_ID);
    }
}