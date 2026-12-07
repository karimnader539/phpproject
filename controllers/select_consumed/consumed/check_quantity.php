<?php
require_once "../../../config/connect.php";
require_once "../../../config/used_functions.php";

if(isset($_GET['Type_ID']) && isset($_GET['Model_ID'])) {
    $Type_ID = intval($_GET['Type_ID']);
    $Model_NM = mysql_real_escape_string($_GET['Model_ID']);

    // Get quantity for specific consumable Type_ID and Model_NM
    $sql = "SELECT COALESCE(SUM(cs.Quantity), 0)
            FROM consumed_store cs
            INNER JOIN device_type dt ON dt.Type_ID = cs.Type_ID AND dt.item_scope = 'consumable'
            INNER JOIN device_model dm ON dm.Model_ID = cs.Model_ID AND dm.item_scope = 'consumable'
            WHERE cs.Type_ID = $Type_ID
              AND dm.Model_NM = '$Model_NM'";
    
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