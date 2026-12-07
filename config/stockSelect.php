<?php

require_once "connect.php";

$stockDir2Id = isset($_GET["Stock_Dir2_ID"]) ? (int) $_GET["Stock_Dir2_ID"] : 0;
if (!in_array($stockDir2Id, array(436, 437), true)) {
    die("المخزن المختار غير صحيح.");
}

$locationQuery = mysql_query(
    "SELECT Dir2_ID FROM dir2_output
     WHERE Dir1_ID=24 AND Dir2_ID=$stockDir2Id AND is_active=1
       AND Dir1_ID IN (SELECT Dir1_ID FROM dir1_output WHERE is_active=1)
     LIMIT 1"
);
if (!$locationQuery) {
    die("Database access failed: " . mysql_error());
}
if (mysql_num_rows($locationQuery) == 0) {
    die("المخزن المختار غير موجود أو غير مفعل.");
}

$inventoryFilter = "d.Dir1_ID=24 AND d.Dir2_ID=$stockDir2Id AND d.state=0";

if (isset($_GET["Model_ID"])) {
    $modelId = (int) $_GET["Model_ID"];
    $sql = "SELECT d.Serial_NO
            FROM device d
            INNER JOIN device_model dm ON dm.Model_ID=d.Model_ID AND dm.item_scope='device' AND dm.is_active=1
            INNER JOIN device_type dt ON dt.Type_ID=dm.Type_ID AND dt.item_scope='device' AND dt.is_active=1
            WHERE $inventoryFilter AND d.Model_ID=$modelId
            ORDER BY d.Serial_NO";
    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }

    echo "<select name='Serial_NO' id='Serial_NO' required><option value=''></option>";
    while ($row = mysql_fetch_assoc($result)) {
        $serialNo = htmlspecialchars($row["Serial_NO"], ENT_QUOTES, "UTF-8");
        echo "<option value='$serialNo'>$serialNo</option>";
    }
    echo "</select>";
} elseif (isset($_GET["Type_ID"])) {
    $typeId = (int) $_GET["Type_ID"];
    $sql = "SELECT DISTINCT dm.Model_NM, dm.Model_ID
            FROM device d
            INNER JOIN device_model dm ON dm.Model_ID=d.Model_ID AND dm.item_scope='device' AND dm.is_active=1
            INNER JOIN device_type dt ON dt.Type_ID=dm.Type_ID AND dt.item_scope='device' AND dt.is_active=1
            WHERE $inventoryFilter AND dm.Type_ID=$typeId
            ORDER BY dm.Model_NM";
    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }

    echo "<select name='Model_ID' id='Model_ID' onchange='Select_SerialNo()' required><option value=''></option>";
    while ($row = mysql_fetch_assoc($result)) {
        $modelName = htmlspecialchars($row["Model_NM"], ENT_QUOTES, "UTF-8");
        $modelId = (int) $row["Model_ID"];
        echo "<option value='$modelId'>$modelName</option>";
    }
    echo "</select>";
} else {
    $sql = "SELECT DISTINCT dt.Type_NM, dt.Type_ID
            FROM device d
            INNER JOIN device_model dm ON dm.Model_ID=d.Model_ID AND dm.item_scope='device' AND dm.is_active=1
            INNER JOIN device_type dt ON dt.Type_ID=dm.Type_ID AND dt.item_scope='device' AND dt.is_active=1
            WHERE $inventoryFilter
            ORDER BY dt.Type_NM";
    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }

    echo "<select name='Type_ID' id='Type_ID' onchange='SelectModel()' required><option value=''></option>";
    while ($row = mysql_fetch_assoc($result)) {
        $typeName = htmlspecialchars($row["Type_NM"], ENT_QUOTES, "UTF-8");
        $typeId = (int) $row["Type_ID"];
        echo "<option value='$typeId'>$typeName</option>";
    }
    echo "</select>";
}
