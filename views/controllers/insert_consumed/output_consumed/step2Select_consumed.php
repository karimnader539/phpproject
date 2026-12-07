<?php

require_once "../../../config/connect.php";
require_once "../../../config/used_functions.php";

if (isset($_GET["Model_ID"])) {

    $Model_ID = $_GET["Model_ID"];
    $sql = "SELECT Quantity from consumed_store WHERE Model_ID='$Model_ID'";
    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }
    $row_data = mysql_fetch_row($result);
    if (empty($row_data)) {
        echo '0';
    } else {
        $Quantity = $row_data[0];
        echo $Quantity;
    }
} 





