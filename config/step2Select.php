<?php

require_once "connect.php";
require_once "used_functions.php";

$isConsumedRequest = isset($_GET["consumed"]) && $_GET["consumed"] === "1";

if ($isConsumedRequest) {
    $consumedTypeID = isset($_GET["Type_ID"]) && is_scalar($_GET["Type_ID"]) ? intval($_GET["Type_ID"]) : 0;
    if ($consumedTypeID <= 0 || !isAllowedConsumedDeviceType($consumedTypeID)) {
        http_response_code(400);
        die("الفئة المختارة غير متاحة للمستهلك.");
    }
}

if ((isset($_GET["devices_num"]) || isset($_GET["Type_ID"])) && isset($_GET["state"])) {

    if ($_GET["state"] == "Model") {
        $Type_ID = intval($_GET["Type_ID"]);
        if ($isConsumedRequest) {
            $storeOnly = isset($_GET["store_only"]) && $_GET["store_only"] === "1";
            $valueMode = (isset($_GET["value_mode"]) && $_GET["value_mode"] === "name") ? "name" : "id";
            selectConsumedModelView($Type_ID, 0, 0, true, $valueMode, "Select_SerialNo()", $storeOnly);
        } else {
            if (!isAllowedDeviceType($Type_ID)) {
                http_response_code(400);
                die("الفئة المختارة غير متاحة للأجهزة.");
            }
            selectView("device_model", "Model_NM", $Type_ID, "", "out");
        }
    } elseif ($_GET["state"] == "rub") {
        $Type_ID = intval($_GET["Type_ID"]);
        if (!isAllowedDeviceType($Type_ID)) {
            http_response_code(400);
            die("الفئة المختارة غير متاحة للأجهزة.");
        }
        selectView("device_model", "Model_NM", $Type_ID, "", "Rubish");
    } elseif (!$isConsumedRequest) {
        $devices_num = intval($_GET["devices_num"]);
        $Type_ID = intval($_GET["Type_ID"]);

        if ($Type_ID == 5) {
            for ($i = 1; $i <= $devices_num; $i++) {
                echo ' <tr><td><b>رقم مسلسل' . $i . '</td> <td><input type="text" class="serial-number-input" oninput="resizeSerialInput(this)" name="Serial_NO' . $i . '" ></td> ';
                echo ' <td><b> مسلسل الشاشة' . $i . '</td> <td><input type="text" class="serial-number-input" oninput="resizeSerialInput(this)" name="Screen_NO' . $i . '" ></td> ';
                echo '</tr>';
            }
        } else {
            for ($i = 1; $i <= $devices_num; $i++) {
                echo ' <tr><td><b>رقم مسلسل' . $i . '</td> <td><input type="text" class="serial-number-input" oninput="resizeSerialInput(this)" name="Serial_NO' . $i . '" ></td> ';
                echo '</tr>';
            }
        }
    }
}

if (isset($_GET["Dir1_ID"]) && !isset($_GET["state"])) {

    $Dir1_ID = (int) $_GET["Dir1_ID"];
    $internalTransfer = isset($_GET["internal_transfer"]) && $_GET["internal_transfer"] == "1";
    if ($internalTransfer && in_array($Dir1_ID, array(3, 5, 17, 20, 21), true)) {
        die("الجهة الرئيسية المختارة غير متاحة للنقل الداخلي.");
    }
    selectView("dir2_output", "Dir2_NM", $Dir1_ID, "", $internalTransfer ? "internal_transfer" : "false");
}

if (isset($_GET["Model_ID"]) && !isset($_GET["state"])) {
    $Model_ID = intval($_GET["Model_ID"]);
    if (!isAllowedDeviceModel($Model_ID, 0, false)) {
        http_response_code(400);
        die("الموديل المختار غير تابع لمنظومة الأجهزة.");
    }

    if (isset($_GET["Rubish"])) {
        $sql = "SELECT d.Serial_NO
                FROM device d
                INNER JOIN device_model dm ON dm.Model_ID = d.Model_ID AND dm.item_scope = 'device'
                INNER JOIN device_type dt ON dt.Type_ID = d.Type_ID AND dt.item_scope = 'device'
                WHERE d.Model_ID = $Model_ID
                AND d.state NOT IN (2,3)
                ORDER BY d.Serial_NO";

        $result = mysql_query($sql);
        if (!$result) die("Database access failed: " . mysql_error());

        echo '<select name="Serial_NO" id="Serial_NO">';
        while ($row = mysql_fetch_array($result)) {
            $serial = htmlspecialchars($row['Serial_NO'], ENT_QUOTES, 'UTF-8');
            echo '<option value="' . $serial . '">' . $serial . '</option>';
        }
        echo '</select>';
    } elseif (isset($_GET["discount"])) {
        // كود خاص بالخصم
        $sql = "SELECT d.Serial_NO
                FROM device d
                INNER JOIN device_model dm ON dm.Model_ID = d.Model_ID AND dm.item_scope = 'device'
                INNER JOIN device_type dt ON dt.Type_ID = d.Type_ID AND dt.item_scope = 'device'
                WHERE d.Model_ID = $Model_ID
                AND d.state NOT IN (3)
                ORDER BY d.Serial_NO";

        $result = mysql_query($sql);
        if (!$result) die("Database access failed: " . mysql_error());

        echo '<select name="Serial_NO" id="Serial_NO">';
        while ($row = mysql_fetch_array($result)) {
            $serial = htmlspecialchars($row['Serial_NO'], ENT_QUOTES, 'UTF-8');
            echo '<option value="' . $serial . '">' . $serial . '</option>';
        }
        echo '</select>';
    } else {
        selectView("device", "Serial_NO", $Model_ID, "", "out");
    }
}

if (isset($_GET["Type_ID"]) && !isset($_GET["state"]) && !$isConsumedRequest) {
    $Type_ID = intval($_GET["Type_ID"]);
    if (!isAllowedDeviceType($Type_ID)) {
        http_response_code(400);
        die("الفئة المختارة غير متاحة للأجهزة.");
    }
    selectView("device_model", "Model_NM", $Type_ID, "", "out");
}


