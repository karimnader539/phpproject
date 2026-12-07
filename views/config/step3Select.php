<?php

require_once "connect.php";

//========================================================================
//
//
// list view of dir2
if (isset($_GET["Dir1_ID"])) {
    $Dir1_ID = (int) $_GET["Dir1_ID"];
    $internalTransfer = isset($_GET["internal_transfer"]) && $_GET["internal_transfer"] == "1";
    if ($internalTransfer && in_array($Dir1_ID, array(3, 5, 17, 20, 21), true)) {
        die("الجهة الرئيسية المختارة غير متاحة للنقل الداخلي.");
    }
    $condition = "Dir1_ID =" . $Dir1_ID;
    $sql = "select Dir2_NM,Dir2_ID from dir2_output where $condition AND is_active = 1 AND Dir1_ID IN (SELECT Dir1_ID FROM dir1_output WHERE is_active = 1)";
    if ($internalTransfer) {
        $sql .= " AND Dir1_ID NOT IN (3,5,17,20,21)";
    }
    $sql .= " ORDER BY Dir2_NM DESC";
//    echo $sql."<br>";
    $result = mysql_query($sql);
    if (!$result)
        die();
    $row_count = mysql_num_rows($result);

    echo "<select name='Dir2_ID' id='Dir2_ID' onclick='SelectType()'>";
    echo "<option value =''></option>";
    for ($i = 0; $i < $row_count; $i++) {
        $Dir2_NM = mysql_result($result, $i, 0);
        $Dir2_ID = mysql_result($result, $i, 1);
        echo "<option value ='$Dir2_ID'> $Dir2_NM </option>";
    }
    echo "</select>";
}

// list view of device_models
elseif (isset($_GET["Type_ID"])) {

    $Type_ID = (int) $_GET["Type_ID"];
    $Dir2_ID = (int) $_GET["Dir2_ID"];
    $internalTransfer = isset($_GET["internal_transfer"]) && $_GET["internal_transfer"] == "1";

    $condition = "Type_ID =" . $Type_ID . " AND Dir2_ID=" . $Dir2_ID;

    $internalTransferFilter = $internalTransfer ? " AND active_dir1.Dir1_ID NOT IN (3,5,17,20,21)" : "";
    $sql = "select DISTINCT(Model_NM),Model_ID from device natural join device_model natural join device_type where $condition AND device_model.is_active = 1 AND device_type.is_active = 1 AND EXISTS (SELECT 1 FROM dir2_output active_dir2 JOIN dir1_output active_dir1 ON active_dir1.Dir1_ID = active_dir2.Dir1_ID WHERE active_dir2.Dir2_ID = $Dir2_ID AND active_dir2.is_active = 1 AND active_dir1.is_active = 1$internalTransferFilter) ORDER BY Model_NM DESC ";

    $result = mysql_query($sql);
    if ($result) {
        $row_count = mysql_num_rows($result);
        echo "<select name='Model_ID' id='Model_ID' onclick='Select_SerialNo()'>";
        echo "<option value =''></option>";
        for ($i = 0; $i < $row_count; $i++) {
            $Model_NM = mysql_result($result, $i, 0);
            $Model_ID = mysql_result($result, $i, 1);
            echo "<option value ='$Model_ID'> $Model_NM </option>";
        }
        echo "</select>";
    }
}
// list view of device_serials
elseif (isset($_GET["Model_ID"])) {

    $Model_ID = (int) $_GET["Model_ID"];
    $Dir2_ID = (int) $_GET["Dir2_ID"];
    $internalTransfer = isset($_GET["internal_transfer"]) && $_GET["internal_transfer"] == "1";

    $condition = "Model_ID =" . $Model_ID . " AND Dir2_ID=" . $Dir2_ID;
    if ($internalTransfer) {
        $condition .= " AND EXISTS (SELECT 1 FROM dir2_output transfer_dir2 WHERE transfer_dir2.Dir2_ID=device.Dir2_ID AND transfer_dir2.Dir1_ID=device.Dir1_ID AND transfer_dir2.Dir1_ID NOT IN (3,5,17,20,21) AND transfer_dir2.is_active=1)";
    }

    $sql = "select Serial_NO from device where $condition ORDER BY Serial_NO DESC ";

//    echo $sql;
    $result = mysql_query($sql);
    if (!$result)
        die();
    $row_count = mysql_num_rows($result);

    echo "<select name='Serial_NO' id='Serial_NO'>";

    echo "<option value =''></option>";
    for ($i = 0; $i < $row_count; $i++) {
        $Serial_NO = mysql_result($result, $i, 0);
        echo "<option value ='$Serial_NO'> $Serial_NO </option>";
    }
    echo "</select>";
}

// list view of device_types
elseif (isset($_GET["Dir2_ID"])) {

    $Dir2_ID = (int) $_GET["Dir2_ID"];
    $internalTransfer = isset($_GET["internal_transfer"]) && $_GET["internal_transfer"] == "1";
  
    $condition = "Dir2_ID =" . $Dir2_ID;

    $internalTransferFilter = $internalTransfer ? " AND active_dir1.Dir1_ID NOT IN (3,5,17,20,21)" : "";
    $sql = "select DISTINCT(Type_NM),Type_ID from device natural join device_type where $condition AND device_type.is_active = 1 AND EXISTS (SELECT 1 FROM dir2_output active_dir2 JOIN dir1_output active_dir1 ON active_dir1.Dir1_ID = active_dir2.Dir1_ID WHERE active_dir2.Dir2_ID = $Dir2_ID AND active_dir2.is_active = 1 AND active_dir1.is_active = 1$internalTransferFilter) ORDER BY Type_NM DESC ";
//    echo $sql;
    $result = mysql_query($sql);
    if (!$result)
        die();
    $row_count = mysql_num_rows($result);

    echo "<select name='Type_ID' id='Type_ID' onclick='SelectModel()'>";
    echo "<option value =''></option>";
    for ($i = 0; $i < $row_count; $i++) {
        $Type_NM = mysql_result($result, $i, 0);
        $Type_ID = mysql_result($result, $i, 1);
        echo "<option value ='$Type_ID'> $Type_NM </option>";
    }
    echo "</select>";
}
