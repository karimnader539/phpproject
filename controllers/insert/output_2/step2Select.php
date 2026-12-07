<?php

function selectView_out2($table, $attribute, $ID = 0, $Model_ID = 0) {
    // condition selected depend on the table and ID


    if ($table == "dir2_output") {
        $Dir1_ID = $ID;
        $condition = "Dir1_ID =" . $Dir1_ID;
        $sql = "select $attribute from $table where $condition ORDER BY $attribute ASC  ";
    } elseif ($table == "out2_receiver") {
        $Dir2_ID = $ID;
        $condition = "Dir2_ID =" . $Dir2_ID;
        $sql = "select $attribute from $table where $condition ORDER BY $attribute ASC  ";
    } elseif ($table == "device_model") {
        $Type_ID = intval($ID);
        $condition = "Type_ID =" . $Type_ID . " AND item_scope = 'device' AND is_active = 1 AND Type_ID IN (SELECT Type_ID FROM device_type WHERE item_scope = 'device' AND is_active = 1)";
        $sql = "select $attribute from $table where $condition ORDER BY $attribute ASC  ";
    } elseif ($table == "device") {
        $Dir2_ID = intval($ID);
        $Model_ID = intval($Model_ID);
        $condition = "Dir2_ID =" . $Dir2_ID;
        $condition = $condition . " AND state=1 AND Model_ID =" . $Model_ID . " AND Model_ID IN (SELECT Model_ID FROM device_model WHERE item_scope = 'device') AND Type_ID IN (SELECT Type_ID FROM device_type WHERE item_scope = 'device')";
        $sql = "select $attribute from $table  where $condition AND device.Device_ID NOT IN (select Device_ID from output_2)  ORDER BY $attribute ASC  ";
    }
//    echo $sql;
    //=========================

    $result = mysql_query($sql);
    if (!$result) {
        die();
    }
    $row_count = mysql_num_rows($result);

    if ($table == "dir2_output") {
        echo "<select name='Dir2_ID' id='Dir2_ID' onclick='Select_receiver_NM()' >";
    } elseif ($table == "out2_receiver") {
        echo "<select name='out2_receiver_NM' id='out2_receiver_NM'>";
    } elseif ($table == "device_model") {
        echo "<select name='Model_ID' id='Model_ID' onchange='Select_SerialNo()' onclick='Select_SerialNo()'>";
    } elseif ($table == "device") {
        echo "<select name='Serial_NO' id='Serial_NO'>";
    }
    echo "<option value =''></option>";

    if ($table == "dir2_output") {
        $Dir1_ID=$ID;
        for ($i = 0; $i < $row_count; $i++) {
            $Dir2_NM = mysql_result($result, $i, 0); 
            $Dir2_ID = return_dir2_ID($Dir2_NM, $Dir1_ID);
            echo "<option value ='$Dir2_ID'> $Dir2_NM </option>";
        }
    } elseif ($table == "device_model") {
        $Type_ID=$ID;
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

function selectTransferReceivers($Dir2_ID) {
    $Dir2_ID = (int) $Dir2_ID;
    $sql = "SELECT out2_receiver_ID, Rank_NM, out2_receiver_NM, Oldest_NUM
        FROM out2_receiver
        WHERE Dir2_ID = $Dir2_ID
        ORDER BY out2_receiver_NM ASC";
    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }

    echo "<select name='out2_receiver_ID' id='out2_receiver_ID' required>";
    echo "<option value=''></option>";
    while ($receiver = mysql_fetch_assoc($result)) {
        $receiverID = (int) $receiver["out2_receiver_ID"];
        $receiverLabel = trim($receiver["Rank_NM"] . " / " . $receiver["out2_receiver_NM"]);
        if ($receiver["Oldest_NUM"] !== "") {
            $receiverLabel .= " / " . $receiver["Oldest_NUM"];
        }
        echo '<option value="' . $receiverID . '">' . htmlspecialchars($receiverLabel, ENT_QUOTES, 'UTF-8') . '</option>';
    }
    echo "</select>";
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
    if (isset($_GET["receiver_ids"]) && $_GET["receiver_ids"] === "1") {
        selectTransferReceivers($Dir2_ID);
    } else {
        selectView_out2("out2_receiver", "out2_receiver_NM", $Dir2_ID);
    }
}

if (isset($_GET["Type_ID"])) {
    $Type_ID = intval($_GET["Type_ID"]);
    if ($Type_ID > 0) {
        if (!isAllowedDeviceType($Type_ID)) {
            http_response_code(400);
            die("الفئة المختارة غير متاحة للأجهزة.");
        }
        selectView_out2("device_model", "Model_NM", $Type_ID);
    }
}




