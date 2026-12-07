<?php
require_once "../../../config/connect.php";
require_once "../../../config/used_functions.php";

if(isset($_GET['Type_ID']) && isset($_GET['Model_ID'])) {
    $Type_ID = mysql_real_escape_string($_GET['Type_ID']);
    $Model_ID = mysql_real_escape_string($_GET['Model_ID']);
    
    // Get quantity for specific Type_ID and Model_ID
    $sql = "SELECT Quantity 
            FROM consumed_store 
            WHERE Type_ID = '$Type_ID' 
            AND Model_ID = (SELECT Model_ID 
                           FROM device_model 
                           WHERE Model_NM = '$Model_ID')";
    
    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }
    
    $row_data = mysql_fetch_row($result);
    if (empty($row_data)) {
        echo '0';
    } else {
        echo $row_data[0];
    }
}
?>