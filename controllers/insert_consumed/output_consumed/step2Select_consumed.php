<?php

require_once "../../../config/connect.php";
require_once "../../../config/used_functions.php";

if (isset($_GET["Model_ID"])) {

    $Model_ID = intval($_GET["Model_ID"]);
    if ($Model_ID <= 0 || !isAllowedConsumedModel($Model_ID, 0, false)) {
        echo '0';
        exit;
    }
    $sql = "SELECT COALESCE(SUM(Quantity), 0) from consumed_store WHERE Model_ID=$Model_ID AND is_active = 1";
    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }
    $row_data = mysql_fetch_row($result);
    if (empty($row_data)) {
        echo '0';
    } else {
        $Quantity = (int) $row_data[0];
        echo $Quantity;
    }
} 





