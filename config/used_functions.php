<?php

function return_dir2_ID($Dir2_NM, $Dir1_ID) {

    $dir2_sql = "select Dir2_ID from dir2_output where Dir2_NM = '$Dir2_NM' AND Dir1_ID=$Dir1_ID ";
    $dir2_result = mysql_query($dir2_sql);
    if (!$dir2_result) {
        die("Database access failed: " . mysql_error());
    }
    $dir2_row_data = mysql_fetch_row($dir2_result);
    $Dir2_ID = $dir2_row_data[0];
    return $Dir2_ID;
}

function return_Model_ID($Model_NM, $Type_ID, $scope = "") {
    $safeModel = mysql_real_escape_string($Model_NM);
    $Type_ID = intval($Type_ID);
    $scopeCondition = "";
    if ($scope === "device" || $scope === "consumable") {
        $scopeCondition = " AND item_scope = '" . $scope . "'";
    }
    $Model_ID_sql = "select Model_ID from device_model where Model_NM = '$safeModel' AND Type_ID=$Type_ID $scopeCondition LIMIT 1";
    $Model_ID_result = mysql_query($Model_ID_sql);
    if (!$Model_ID_result) {
        die("Database access failed: " . mysql_error());
    }
    $Model_ID_data = mysql_fetch_row($Model_ID_result);
    $Model_ID = $Model_ID_data ? $Model_ID_data[0] : 0;
    return $Model_ID;
}

function return_Device_Model_ID($Model_NM, $Type_ID) {
    return return_Model_ID($Model_NM, $Type_ID, "device");
}

function return_Consumed_Model_ID($Model_NM, $Type_ID) {
    return return_Model_ID($Model_NM, $Type_ID, "consumable");
}

function selectstate() {
    echo "<select name='state'>";

    echo "<option value ='admin'>admin</option>";
    echo "<option value ='dataEntry'>dataEntry</option>";
    echo "<option value ='globalView'>globalView</option>";

    echo "</select>";
}

function generateRandomString() {
    return date("Y_m_d_H_i_s"); 
}


function displayTableBody($sql, $table_name, $index = 0) {
    $total_count = 0;
    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }
    $row_count = mysql_num_rows($result);
    echo '<tbody>';
    for ($i = 0; $i < $row_count; $i++) {
        $row_data = mysql_fetch_row($result);
        echo"<tr>";
        if ($index == 0) {
            for ($j = 0; $j < count($row_data); $j++) {
                echo"<td>" . $row_data[$j] . "</td>";
            }
        }
        else {
            for ($j = 0; $j < count($row_data); $j++) {
                if ($j == $index) {
                    echo"<td>" . getNameFromID($table_name, $row_data[$j]) . "</td>";
                } else {
                    echo"<td>" . $row_data[$j] . "</td>";
                }
            }
        }
        $total_count = $total_count + $row_data[1];
        echo"</tr>";
    }
  
    
}

function getNameFromID($table, $keyValue) {

    if ($table == "device_model") {
        $returnAttr = "Model_NM";
        $keyAttr = "Model_ID";
    } elseif ($table == "device_type") {
        $returnAttr = "Type_NM";
        $keyAttr = "Type_ID";
    } elseif ($table == "dir1_output") {
        $returnAttr = "Dir1_NM";
        $keyAttr = "Dir1_ID";
    } elseif ($table == "dir2_output") {
        $returnAttr = "Dir2_NM";
        $keyAttr = "Dir2_ID";
    } elseif ($table == "input_dir") {
        $returnAttr = "Dir_NM";
        $keyAttr = "Dir_ID";
    } elseif ($table == "brands") {
        $returnAttr = "Brand_NM";
        $keyAttr = "Brand_ID";
    }

    $sql = "select $returnAttr from $table where $keyAttr = '$keyValue' ";
    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }
    $row_data = mysql_fetch_row($result);
    return $row_data[0];
}

function getName($table, $returnAttr, $keyAttr, $keyValue) {
    $sql = "select $returnAttr from $table where $keyAttr = '$keyValue' ";
    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }
    $row_data = mysql_fetch_row($result);
    return $row_data[0];
}

function printName($table, $returnAttr, $keyAttr, $keyValue) {
    $sql = "select $returnAttr from $table where $keyAttr = '$keyValue' ";
    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }
    $row_data = mysql_fetch_row($result);
    echo $row_data[0];
}

function getID($table, $returnAttr, $keyAttr, $keyValue) {
    $keyValue = '"' . $keyValue . '"';
    $sql = "select $returnAttr from $table where $keyAttr = $keyValue ";

    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }
    $row_data = mysql_fetch_row($result);

    return $row_data[0];
}

//================================================================
function selectView($table, $attribute, $ID = 0, $out_sql = "", $dev_state = 'false') {
    $lowerTable = strtolower($table);

    // condition selected depend on the table and ID
    if ($ID != 0 && $lowerTable == "device_model") {
        $Type_ID = intval($ID);
        $condition = "Type_ID =" . $Type_ID . " AND item_scope = 'device' AND is_active = 1 AND Type_ID IN (SELECT Type_ID FROM device_type WHERE item_scope = 'device' AND is_active = 1)";
        //  if state discount should select from rubish only
    } elseif ($lowerTable == "device_model") {
        $condition = "item_scope = 'device' AND is_active = 1 AND Type_ID IN (SELECT Type_ID FROM device_type WHERE item_scope = 'device' AND is_active = 1)";
    } elseif ($lowerTable == "device_type") {
        $condition = "item_scope = 'device' AND is_active = 1";
    } elseif ($ID != 0 && $lowerTable == "dir2_output") {
        $Dir1_ID = intval($ID);
        $condition = "Dir1_ID =" . $Dir1_ID . " AND is_active = 1 AND Dir1_ID IN (SELECT Dir1_ID FROM dir1_output WHERE is_active = 1)";
        if ($dev_state == 'internal_transfer') {
            $condition .= " AND Dir1_ID NOT IN (3,5,17,20,21)";
        }
    } elseif ($lowerTable == "dir2_output") {
        $condition = "is_active = 1 AND Dir1_ID IN (SELECT Dir1_ID FROM dir1_output WHERE is_active = 1)";
        if ($dev_state == 'internal_transfer') {
            $condition .= " AND Dir1_ID NOT IN (3,5,17,20,21)";
        }
    } elseif ($ID != 0 && $lowerTable == "device") {
        $Model_ID = intval($ID);
        $deviceScopeGuard = " AND Model_ID IN (SELECT Model_ID FROM device_model WHERE item_scope = 'device') AND Type_ID IN (SELECT Type_ID FROM device_type WHERE item_scope = 'device')";
        if ($dev_state == 'out') {
            $condition = "Model_ID =" . $Model_ID . " AND state=0" . $deviceScopeGuard;
        } elseif ($dev_state == 'discount') {
            $condition = "Model_ID =" . $Model_ID . " AND state=2" . $deviceScopeGuard;
        } elseif ($dev_state == 'Rubish') {
            $condition = "Model_ID =" . $Model_ID . " AND state=1" . $deviceScopeGuard;
        } else {
            $condition = "Model_ID =" . $Model_ID . $deviceScopeGuard;
        }
    } elseif ($lowerTable == "device") {
        $condition = "0";
    } elseif (in_array($lowerTable, array("input_dir", "maintainance_co", "dir1_output"), true)) {
        $condition = "is_active = 1";
    } else {
        $condition = "true";
    }
    //=========================

    $sql = "select $attribute from $table where $condition ORDER BY $attribute ASC  ";

    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }
    $row_count = mysql_num_rows($result);


    if (($dev_state == 'out' || $dev_state == 'discount' || $dev_state == 'Rubish') && $lowerTable != "device") {
        echo "<select name='Model_ID' id='Model_ID' onchange='Select_SerialNo()' onclick='Select_SerialNo()' >";
    } else {

        echo "<select name='$attribute' id='$attribute' >";
    }
    echo "<option value =''></option>";

    if (($dev_state == 'out' || $dev_state == 'discount' || $dev_state == 'Rubish') && $lowerTable != "device") {
        for ($i = 0; $i < $row_count; $i++) {
            $Model_NM = mysql_result($result, $i, 0);
            $Model_ID = return_Device_Model_ID($Model_NM, $Type_ID);
            echo "<option value ='$Model_ID'> " . htmlspecialchars($Model_NM, ENT_QUOTES, 'UTF-8') . " </option>";
        }
    } else {
        for ($i = 0; $i < $row_count; $i++) {
            $Item = mysql_result($result, $i, 0);
            $safeItem = htmlspecialchars($Item, ENT_QUOTES, 'UTF-8');
            echo "<option value ='$safeItem'> $safeItem </option>";
        }
    }
    echo "</select>";
}

//==========================================================================================
function selectView_onChange($table, $attribute) {

    if ($table == "device_type") {
        $sql = "select Type_ID, $attribute from device_type WHERE item_scope = 'device' AND is_active = 1 ORDER BY $attribute ASC";
    } elseif ($table == "dir1_output") {
        $sql = "select Dir1_ID, $attribute from dir1_output WHERE is_active = 1 AND Dir1_ID!=20 and Dir1_ID!=21 ORDER BY $attribute ASC"; // to not display the rubish or discount as a diraction
    }

    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }
    $row_count = mysql_num_rows($result);

    if ($table == "device_type") {
        echo "<select name='Type_ID' id='Type_ID' onchange='SelectModel()' onclick='SelectModel()'>";
    } elseif ($table == "dir1_output") {
        echo "<select name='Dir1_ID' id='Dir1_ID' onchange='SelectDir2()' onclick='SelectDir2()'>";
    }

    echo "<option value =''></option>";

    for ($i = 0; $i < $row_count; $i++) {
        $ID = mysql_result($result, $i, 0);
        $Item = mysql_result($result, $i, 1);
        echo "<option value ='$ID' > " . htmlspecialchars($Item, ENT_QUOTES, 'UTF-8') . " </option>";
    }
    echo "</select>";
}

//===============================================================================================
function displayAllDeviceTable($sql,$source="insert") {
    $parent_path="../../../";
    if ($source!="insert") {
        $parent_path="../../../../";
    }
    echo '<p align="center"> <FONT FACE="arial" SIZE="6" ><B></B></FONT></p>';
//    echo $sql;
    echo '<table border="3"><thead><tr><th>مسلسل</th><th>جهة التوريد</th><th>الفئة</th> <th>موديل الجهاز</th><th>رقم الجهاز</th><th>رقم الممارسة</th><th>تاريخ التوريد</th><th>رقم 1 مخازن</th><th>رقم 2 مخازن</th><th>صورة السند</th><th>رقم الشاشة</th><th>الشركة القائمة بالصيانة</th><th>الجهة الرئيسية</th><th>الجهة الفرعية</th></tr></thead>';
    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }
    $row_count = mysql_num_rows($result);
    echo '<tbody>';
    for ($i = 0; $i < $row_count; $i++) {
        $row_data = mysql_fetch_row($result);
        echo"<tr>";
        for ($j = 0; $j < count($row_data); $j++) {
            if ($j == 0) {
                $count = $i + 1;
                echo"<td>" . $count . "</td>";
            } elseif ($j == 1) {
                $Dir_NM = getName("input_dir", "Dir_NM", "Dir_ID", $row_data[1]);
                echo"<td>" . $Dir_NM . "</td>";
            } elseif ($j == 2) {
                $Type_NM = getName("device_type", "Type_NM", "Type_ID", $row_data[2]);
                echo"<td>" . $Type_NM . "</td>";
            } elseif ($j == 3) {
                $Model_NM = getName("device_model", "Model_NM", "Model_ID", $row_data[3]);
                echo"<td>" . $Model_NM . "</td>";
            } elseif ($j == 9) {
                echo"<td><a href='" . $parent_path . $row_data[9] . "' target='_blank'>تفصيلى</a></td>"; //Input_PDF path
            } elseif ($j == 11) {
                $Maintainance_CO_NM = ($row_data[11] !== null && $row_data[11] !== "")
                    ? getName("maintainance_co", "Maintainance_CO_NM", "Maintainance_CO_ID", $row_data[11])
                    : "غير محدد";
                echo"<td>" . $Maintainance_CO_NM . "</td>";
            } elseif ($j == 12) {
                $Device_State_NM = getName("device_state", "Device_State_NM", "Device_State_ID", $row_data[12]);
                // echo"<td>" . $Device_State_NM . "</td>";
            } elseif ($j == 13) {
                $Dir1_NM = getName("dir1_output", "Dir1_NM", "Dir1_ID", $row_data[13]);
                echo"<td>" . $Dir1_NM . "</td>";
            } elseif ($j == 14) {
                $Dir2_NM = getName("dir2_output", "Dir2_NM", "Dir2_ID", $row_data[14]);
                echo"<td>" . $Dir2_NM . "</td>";
            } else {
                echo"<td>" . $row_data[$j] . "</td>";
            }
        }
        echo"</tr>";
    }
    echo '</tbody>';
    echo '</table><br>';
}

function display_All_Consumed_Table($sql) {
    echo '<p align="center"> <FONT FACE="arial" SIZE="6" ><B></B></FONT></p>';
//    echo $sql;
    echo '<table border="3" width=100%><thead><tr><th>مسلسل</th><th>جهة التوريد</th><th>الفئة</th> <th>موديل الجهاز</th><th>رقم الممارسة</th><th>تاريخ التوريد</th><th>رقم 1 مخازن</th><th>رقم 2 مخازن</th><th>صورة السند</th><th>الشركة القائمة بالصيانة</th><th>حالة الصرف</th><th>الكمية</th><th>الوحدة</th></tr></thead>';

    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }
    $row_count = mysql_num_rows($result);
    echo '<tbody>';
    for ($i = 0; $i < $row_count; $i++) {
        $row_data = mysql_fetch_row($result);

        echo"<tr>";
        for ($j = 0; $j < count($row_data); $j++) {




            if ($j == 0) {
                $count = $i + 1;
                echo"<td>" . $count . "</td>";
            } elseif ($j == 1) {
                $Dir_NM = getName("input_dir", "Dir_NM", "Dir_ID", $row_data[1]);
                echo"<td>" . $Dir_NM . "</td>";
            } elseif ($j == 2) {
                $Type_NM = getName("device_type", "Type_NM", "Type_ID", $row_data[2]);
                echo"<td>" . $Type_NM . "</td>";
            } elseif ($j == 3) {
                $Model_NM = getName("device_model", "Model_NM", "Model_ID", $row_data[3]);
                echo"<td>" . $Model_NM . "</td>";
            } elseif ($j == 8) {
                echo"<td><a href='" . "../../../" . $row_data[8] . "' target='_blank'>تفصيلى</a></td>"; //Input_PDF path
            } elseif ($j == 9) {
                $Maintainance_CO_NM = getName("maintainance_co", "Maintainance_CO_NM", "Maintainance_CO_ID", $row_data[9]);
                echo"<td>" . $Maintainance_CO_NM . "</td>";
            } else {
                echo"<td>" . $row_data[$j] . "</td>";
            }
        }
        echo"</tr>";
    }

    echo '</tbody>';
    echo '</table><br>';
}

if (!function_exists("deviceNotesSummarySql")) {
    function deviceNotesSummarySql() {
        return "CONCAT_WS(' | ', "
            . "NULLIF(TRIM(device.Notes), ''), "
            . "(SELECT GROUP_CONCAT(NULLIF(TRIM(o_n.Notes), '') SEPARATOR ' | ') FROM output o_n WHERE o_n.Device_ID = device.Device_ID AND TRIM(COALESCE(o_n.Notes, '')) != ''), "
            . "(SELECT GROUP_CONCAT(NULLIF(TRIM(o2_n.Notes), '') SEPARATOR ' | ') FROM output_2 o2_n WHERE o2_n.Device_ID = device.Device_ID AND TRIM(COALESCE(o2_n.Notes, '')) != ''), "
            . "(SELECT GROUP_CONCAT(NULLIF(TRIM(bp_n.Notes), '') SEPARATOR ' | ') FROM back_process bp_n WHERE bp_n.Device_ID = device.Device_ID AND TRIM(COALESCE(bp_n.Notes, '')) != ''), "
            . "(SELECT GROUP_CONCAT(NULLIF(TRIM(p_n.Past_Notes), '') SEPARATOR ' | ') FROM past_out_dir p_n WHERE p_n.Device_ID = device.Device_ID AND TRIM(COALESCE(p_n.Past_Notes, '')) != '')"
            . ")";
    }
}

function displayALL($sql, $table_header, $attributes) {

    echo '<table border="3" width=100%><thead><tr>' . $table_header . '</tr></thead>';
    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }
    $row_count = mysql_num_rows($result);
    echo '<tbody>';
    for ($i = 0; $i < $row_count; $i++) {
        $row_data = mysql_fetch_row($result);

        echo"<tr>";

        $count_row_data = count($row_data);
        for ($j = 0; $j < $count_row_data; $j++) {

            if ($j == 0) {
                $count = $i + 1;
                echo"<td>" . $count . "</td>";
            } elseif (isset($attributes[$j]) && ($attributes[$j] === "Dir1_ID" || $attributes[$j] === "device.Dir1_ID AS Dir1_ID")) {
                $Dir1_ID = $row_data[$j];
                $Dir1_NM = getName("dir1_output", "Dir1_NM", "Dir1_ID", $Dir1_ID);
                echo"<td>" . $Dir1_NM . "</td>";
            } elseif (isset($attributes[$j]) && ($attributes[$j] === "Dir2_ID" || $attributes[$j] === "device.Dir2_ID AS Dir2_ID")) {
                $Dir2_ID = $row_data[$j];
                $Dir2_NM = getName("dir2_output", "Dir2_NM", "Dir2_ID", $Dir2_ID);
                echo"<td>" . $Dir2_NM . "</td>";
            } elseif ($j == array_search("Input_PDF", $attributes)) {
                echo"<td><a href='" . "../../../" . $row_data[$j] . "' target='_blank'>تفصيلى</a></td>"; //Input_PDF path
            } elseif ($j == array_search("Output_PDF", $attributes)) {
                echo"<td><a href='" . "../../../" . $row_data[$j] . "' target='_blank'>تفصيلى</a></td>"; //Input_PDF path
            } elseif ($j == array_search("Dir_ID", $attributes)) {
                echo "<td><form action='../../update/edit_device/edit_device_output/submit_edit_device_output.php' method='POST' style='margin:0;padding:0;border:0;box-shadow:none;max-width:none;background:transparent;display:inline;'><input type='submit' name='update_device' value='تعديل' style='text-align: center;'><input type='hidden' name='Device_ID' value='" . (int) $row_data[0] . "'></form></td>";
            } else {
                echo"<td>" . $row_data[$j] . "</td>";
            }
        }



        echo"</tr>";
    }
    echo '</tbody>';
    echo '</table>';
}

function display_dir_3ohda_Table($sql) {


    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }
    $row_count = mysql_num_rows($result);
    echo '<tbody>';
    for ($i = 0; $i < $row_count; $i++) {
        $row_data = mysql_fetch_row($result);

        echo"<tr>";


        for ($j = 0; $j < count($row_data); $j++) {

            if ($j == 0) {
                $count = $i + 1;
                echo"<td>" . $count . "</td>";
            } else {
                echo"<td>" . $row_data[$j] . "</td>";
            }
        }
        echo"</tr>";
    }
    echo '</tbody>';
    echo '</table></form>';
    echo '<br><table border="3"><thead><tr><th>الاجمالى العام</th></tr></thead><tr><td>' . $row_count . '</td></tr></table>';
}

function display_num_store($sql, $condition) {
    $counter = 0;
    echo '<p align="center"> <FONT FACE="arial" SIZE="6" ><B>يومية رصيد مخزن ادارة تكنولوجيا المعلومات</B></FONT></p>';

    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }
    $total = 0;
    $row_count = mysql_num_rows($result);
    for ($i = 0; $i < $row_count; $i++) {
        $row_data = mysql_fetch_row($result);
        echo '<table border="3" width=100%><thead><tr><th>مسلسل</th><th>' . $row_data[1] . '</th><th>' . $row_data[2] . '</th></tr></thead>';
        $total = $total + $row_data[2];
        $second_sql = "SELECT Model_NM,COUNT(device.Model_ID) FROM `device` join device_model on device.Model_ID=device_model.Model_ID WHERE device.Type_ID=$row_data[0] AND $condition GROUP by device.Model_ID";
        $second_result = mysql_query($second_sql);
        if (!$second_result) {
            die("Database access failed: " . mysql_error());
        }
        $second_row_count = mysql_num_rows($second_result);
        for ($j = 0; $j < $second_row_count; $j++) {
            $counter++;
            $second_row_data = mysql_fetch_row($second_result);
            echo '<tbody><tr><td>' . $counter . '</td><td>' . $second_row_data[0] . '</td><td>' . $second_row_data[1] . '</td></tr></tbody>';
        }

        echo '</table><br><br>';
    }
    echo '<br><table border="3"><thead><tr><th>الاجمالى العام</th></tr></thead><tr><td>' . $total . '</td></tr></table>';
}

function display_Device_num_3ohda_Table($sql, $Dir1_ID) {
    $Dir1_NM = getName("dir1_output", "Dir1_NM", "Dir1_ID", $Dir1_ID);
    echo '<p align="center"> <FONT FACE="arial" SIZE="6" ><B> عهدة الجهة الرئيسية ' . $Dir1_NM . '</B></FONT></p>';

    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }
    $total = 0;
    $row_count = mysql_num_rows($result);
    for ($i = 0; $i < $row_count; $i++) {
        $row_data = mysql_fetch_row($result);
        echo '<table border="1" width=100%><thead><tr><th>' . $row_data[1] . '</th><th>' . 'الرصيد المخزنى' . '</th></tr></thead>';
        $Dir2_ID = $row_data[0];
        $total = $total + $row_data[2];
        $second_sql = "SELECT `Type_NM`,COUNT(Device_ID) FROM `device` NATURAL JOIN device_type  WHERE Dir2_ID =$Dir2_ID AND device_type.item_scope='device' GROUP by `Type_NM`";
        $second_result = mysql_query($second_sql);
        if (!$second_result) {
            die("Database access failed: " . mysql_error());
        }
        $second_row_count = mysql_num_rows($second_result);
        for ($j = 0; $j < $second_row_count; $j++) {
            $second_row_data = mysql_fetch_row($second_result);
            echo '<tbody><tr><td>' . $second_row_data[0] . '</td><td>' . $second_row_data[1] . '</td></tr>';
        }
        echo '<tr><td><b>' . 'الاجمالى' . '</td><td><b>' . $row_data[2] . '</td></tr></tbody>';
        echo '</table><br>';
    }
    $sql = "select Type_NM,COUNT(Type_NM) from output  NATURAL JOIN device NATURAL JOIN device_type WHERE Dir1_ID =$Dir1_ID AND device_type.item_scope='device' GROUP by Type_NM order by Output_Date ASC ";
    displayTotalTable($sql);
//    echo '<br><table border="3"><thead><tr><th>الاجمالى العام</th></tr></thead><tr><td>' . $total . '</td></tr></table>';
}

function display_Device_details_3ohda_Table($sql, $Dir1_ID) {
    $Dir1_NM = getName("dir1_output", "Dir1_NM", "Dir1_ID", $Dir1_ID);
    echo '<p align="center"> <FONT FACE="arial" SIZE="6" ><B> عهدة الجهة الرئيسية ' . $Dir1_NM . '</B></FONT></p>';

    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }
    $row_count = mysql_num_rows($result);
    for ($i = 0; $i < $row_count; $i++) {
        $row_data = mysql_fetch_row($result);

        $Dir2_ID = $row_data[0];
        $Dir2_NM = $row_data[1];
        $count = $i + 1;
        echo '<h3 style="position : relative ; left : 0px">' . $count . '-' . $Dir2_NM . '</h2> ';
        echo '<table border="3" width=100%><thead>';
        echo '<tr><th>المسلسل</th><th>تاريخ الصرف</th><th> الفئة</th><th>الماركة والموديل</th><th>رقم المسلسل</th></tr></thead>';
        $second_sql = "SELECT Output_Date,`Type_NM`,Model_NM,Serial_NO FROM output NATURAL JOIN device  NATURAL JOIN device_type join device_model on device.Model_ID=device_model.Model_ID  WHERE Dir2_ID =$Dir2_ID AND device_type.item_scope='device' AND device_model.item_scope='device' order by Output_Date ASC";
        $second_result = mysql_query($second_sql);
        if (!$second_result) {
            die("Database access failed: " . mysql_error());
        }
        $second_row_count = mysql_num_rows($second_result);
        for ($j = 0; $j < $second_row_count; $j++) {
            $second_row_data = mysql_fetch_row($second_result);
            $count = $j + 1;
            echo '<tbody><tr><td>' . $count . '</td><td>' . $second_row_data[0] . '</td><td>' . $second_row_data[1] . '</td><td>' . $second_row_data[2] . '</td><td>' . $second_row_data[3] . '</td></tr></tbody>';
        }
        echo '</table><br><br>';
    }
    $sql = "select Type_NM,COUNT(Type_NM) from output  NATURAL JOIN device NATURAL JOIN device_type WHERE Dir1_ID =$Dir1_ID AND device_type.item_scope='device' GROUP by Type_NM order by Output_Date ASC ";
    displayTotalTable($sql);
}

function display_Device_type_balance_Table($sql) {
    echo '<p align="center"> <FONT FACE="arial" SIZE="6" ><B> تقرير تفصيلي برصيد صنف</B></FONT></p>';
    echo '<table border="3" width=100%><thead><tr><th>مسلسل</th><th>رقم الجهاز</th><th>رقم الشاشة</th> <th>الجهة الرئيسية</th><th>الجهة الفرعية</th></tr></thead>';

    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }
    $row_count = mysql_num_rows($result);
    echo '<tbody>';
    for ($i = 0; $i < $row_count; $i++) {
        $row_data = mysql_fetch_row($result);
        if ($i % 2 != 0) {
            echo"<tr BGCOLOR='#808080'>";
        } else {
            echo"<tr>";
        }

        for ($j = 0; $j < count($row_data); $j++) {
            if ($j == 0) {
                $count = $i + 1;
                echo"<td>" . $count . "</td>";
            } else {
                echo"<td>" . $row_data[$j] . "</td>";
            }
        }
        echo"</tr>";
    }
    echo '</tbody>';
    echo '</table></form>';
}

function display_dir2_3ohda_detail_able($sql) {

    echo '<table border="3" width=100%><thead><tr><th>مسلسل</th><th>تاريخ الصرف</th><th>نوع الجهاز</th><th>الماركة والموديل</th> <th>رقم الجهاز</th></tr></thead>';

    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }
    $row_count = mysql_num_rows($result);
    echo '<tbody>';
    for ($i = 0; $i < $row_count; $i++) {
        $row_data = mysql_fetch_row($result);

        echo"<tr>";


        for ($j = 0; $j < count($row_data); $j++) {
            if ($j == 0) {
                $count = $i + 1;
                echo"<td>" . $count . "</td>";
            } else {
                echo"<td>" . $row_data[$j] . "</td>";
            }
        }
        echo"</tr>";
    }
    echo '</tbody>';
    echo '</table></form>';
}

//===================================================================================

function display_officer_3ohda_table($sql) {
    $userState = isset($_SESSION['3ohda_userstate']) ? $_SESSION['3ohda_userstate'] : "";
    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }
    $numFields = mysql_num_fields($result);
    $hasNotes = ($numFields >= 7);
    $notesHeader = $hasNotes ? "<th>ملاحظات</th>" : "";
    $edit = ($userState == "admin") ? "<th>نقل عهدة</th><th>تعديل</th>" : "";

    echo '<table border="3" width=100%><thead><tr><th>مسلسل</th><th>نوع الجهاز</th><th>الماركة والموديل</th> <th>رقم الجهاز</th><th>تاريخ الاستلام</th><th>تفصيلي</th>' . $notesHeader . $edit . '</tr></thead>';
    $row_count = mysql_num_rows($result);
    echo '<tbody>';
    for ($i = 0; $i < $row_count; $i++) {
        $row_data = mysql_fetch_row($result);
        $serialNo = isset($row_data[3]) ? htmlspecialchars((string) $row_data[3], ENT_QUOTES, 'UTF-8') : '';
        $pdfPath = isset($row_data[5]) ? trim((string) $row_data[5]) : '';

        echo "<tr>";
        echo "<td>" . ($i + 1) . "</td>";
        echo "<td>" . htmlspecialchars(isset($row_data[1]) ? (string) $row_data[1] : '', ENT_QUOTES, 'UTF-8') . "</td>";
        echo "<td>" . htmlspecialchars(isset($row_data[2]) ? (string) $row_data[2] : '', ENT_QUOTES, 'UTF-8') . "</td>";
        echo "<td>" . $serialNo . "</td>";
        echo "<td>" . htmlspecialchars(isset($row_data[4]) ? (string) $row_data[4] : '', ENT_QUOTES, 'UTF-8') . "</td>";
        if ($pdfPath !== '') {
            echo "<td><a href='" . "../../../" . htmlspecialchars($pdfPath, ENT_QUOTES, 'UTF-8') . "' target='_blank'>تفصيلى</a></td>";
        } else {
            echo "<td>-</td>";
        }
        if ($hasNotes) {
            echo "<td>" . htmlspecialchars(isset($row_data[6]) ? (string) $row_data[6] : '', ENT_QUOTES, 'UTF-8') . "</td>";
        }
        if ($userState == "admin") {
            echo "<td><form action='upadteOut2.php' method='POST' style='margin:0;padding:0;border:0;box-shadow:none;max-width:none;background:transparent;display:inline;'><input type='submit' name='upadteOut2_device' value='نقل' style='text-align: center;'><input type='hidden' name='Serial_NO' value='" . $serialNo . "'></form></td>";
            echo "<td><form action='../../update/edit_device/edit_output2/submit_edit_ouput2.php' method='POST' style='margin:0;padding:0;border:0;box-shadow:none;max-width:none;background:transparent;display:inline;'><input type='submit' name='upadte_output_2' value='تعديل' style='text-align: center;'><input type='hidden' name='Serial_NO' value='" . $serialNo . "'></form></td>";
        }
        echo "</tr>";
    }
    echo '</tbody>';
    echo '</table>';
}
function display_officer_3ohda_table_with_name_of_receiver($sql) {
    $userState = isset($_SESSION['3ohda_userstate']) ? $_SESSION['3ohda_userstate'] : "";
    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }
    $numFields = mysql_num_fields($result);
    $hasNotes = ($numFields >= 8);
    $notesHeader = $hasNotes ? "<th>ملاحظات</th>" : "";
    $edit = ($userState == "admin") ? "<th>نقل عهدة</th><th>تعديل</th>" : "";

    echo '<table border="3" width=100%><thead><tr><th>مسلسل</th><th>نوع الجهاز</th><th>الماركة والموديل</th> <th>رقم الجهاز</th><th>تاريخ الاستلام</th><th>تفصيلي</th><th>اسم المستلم</th>' . $notesHeader . $edit . '</tr></thead>';
    $row_count = mysql_num_rows($result);
    echo '<tbody>';
    for ($i = 0; $i < $row_count; $i++) {
        $row_data = mysql_fetch_row($result);
        $serialNo = isset($row_data[3]) ? htmlspecialchars((string) $row_data[3], ENT_QUOTES, 'UTF-8') : '';
        $pdfPath = isset($row_data[5]) ? trim((string) $row_data[5]) : '';

        echo "<tr>";
        echo "<td>" . ($i + 1) . "</td>";
        echo "<td>" . htmlspecialchars(isset($row_data[1]) ? (string) $row_data[1] : '', ENT_QUOTES, 'UTF-8') . "</td>";
        echo "<td>" . htmlspecialchars(isset($row_data[2]) ? (string) $row_data[2] : '', ENT_QUOTES, 'UTF-8') . "</td>";
        echo "<td>" . $serialNo . "</td>";
        echo "<td>" . htmlspecialchars(isset($row_data[4]) ? (string) $row_data[4] : '', ENT_QUOTES, 'UTF-8') . "</td>";
        if ($pdfPath !== '') {
            echo "<td><a href='" . "../../../" . htmlspecialchars($pdfPath, ENT_QUOTES, 'UTF-8') . "' target='_blank'>تفصيلى</a></td>";
        } else {
            echo "<td>-</td>";
        }
        echo "<td>" . htmlspecialchars(isset($row_data[6]) ? (string) $row_data[6] : '', ENT_QUOTES, 'UTF-8') . "</td>";
        if ($hasNotes) {
            echo "<td>" . htmlspecialchars(isset($row_data[7]) ? (string) $row_data[7] : '', ENT_QUOTES, 'UTF-8') . "</td>";
        }
        if ($userState == "admin") {
            echo "<td><form action='upadteOut2.php' method='POST' style='margin:0;padding:0;border:0;box-shadow:none;max-width:none;background:transparent;display:inline;'><input type='submit' name='upadteOut2_device' value='نقل' style='text-align: center;'><input type='hidden' name='Serial_NO' value='" . $serialNo . "'></form></td>";
            echo "<td><form action='../../update/edit_device/edit_output2/submit_edit_ouput2.php' method='POST' style='margin:0;padding:0;border:0;box-shadow:none;max-width:none;background:transparent;display:inline;'><input type='submit' name='upadte_output_2' value='تعديل' style='text-align: center;'><input type='hidden' name='Serial_NO' value='" . $serialNo . "'></form></td>";
        }
        echo "</tr>";
    }
    echo '</tbody>';
    echo '</table>';
}
function display_consumed_3ohda_table($sql) {
    $userState = $_SESSION['3ohda_userstate'];
    $edit = "";
    if ($userState == "admin") {
        $edit = "<th>تعديل</th>";
    }
    echo '<table border="3" width=100%><thead><tr><th>مسلسل</th><th>نوع المستهلك</th><th>الماركة والموديل</th> <th>الكمية</th><th>تاريخ الاستلام</th><th>تفصيلي</th>' . $edit . '</tr></thead>';
    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }
    $row_count = mysql_num_rows($result);
    echo '<tbody>';
    for ($i = 0; $i < $row_count; $i++) {
        $row_data = mysql_fetch_row($result);
        $row_count1 = count($row_data);
        if ($userState == "admin") {
            $row_count1 = count($row_data) + 1;
        }
        echo"<tr>";
        for ($j = 0; $j < $row_count1; $j++) {
            if ($j == 0) {
                $count = $i + 1;
                echo"<td>" . $count . "</td>";
            } elseif ($j == 5) {
                echo"<td><a href='" . "../../../" . $row_data[$j] . "' target='_blank'>تفصيلى</a></td>"; //Discount_PDF path
            } elseif ($j == 6) {
                echo "<td><form action='../../select/output_2/upadteOut2.php' method='POST' style='margin:0;padding:0;border:0;box-shadow:none;max-width:none;background:transparent;display:inline;'><input type='submit' name='deleteOut2_consumed_device' value='حذف وارجاع فى عهدة الجهة' style='text-align: center;'><input type='hidden' name='output_2_ID' value='" . (int) $row_data[0] . "'></form></td>";
            } else {
                echo"<td>" . $row_data[$j] . "</td>";
            }
        }
        echo"</tr>";
    }
    echo '</tbody>';
    echo '</table>';
}

function display_discount_table($sql) {
    $userState = $_SESSION['3ohda_userstate'];
    $edit = "";
    if ($userState == "admin") {
        $edit = "<th>تعديل</th>";
    }

    echo '<table border="3" width=100%><thead><tr><th>مسلسل</th><th>رقم الاذن</th><th>تاريخ الخصم</th><th>نوع الجهاز</th><th>الماركة والموديل</th> <th>رقم الجهاز</th><th>تفصيلي</th>' . $edit . '</tr></thead>';
    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }
    $row_count = mysql_num_rows($result);
    echo '<tbody>';
    for ($i = 0; $i < $row_count; $i++) {
        $row_data = mysql_fetch_row($result);

        echo"<tr>";

        $count_row_data = count($row_data);
        if ($userState == "admin") {
            $count_row_data = count($row_data) + 1;
        }

        for ($j = 0; $j < $count_row_data; $j++) {
            if ($j == 0) {
                $count = $i + 1;
                echo"<td>" . $count . "</td>";
            } elseif ($j == 6) {
                echo"<td><a href='" . "../../../" . $row_data[$j] . "' target='_blank'>تفصيلى</a></td>"; //Discount_PDF path
            } elseif ($j == 7) {
                echo "<td><form action='../../update/edit_device/edit_discount/submit_edit_discount.php' method='POST' style='margin:0;padding:0;border:0;box-shadow:none;max-width:none;background:transparent;display:inline;'><input type='submit' name='upadte_discount' value='تعديل' style='text-align: center;'><input type='hidden' name='Device_ID' value='" . (int) $row_data[0] . "'></form></td>";
            } else {
                echo"<td>" . $row_data[$j] . "</td>";
            }
        }
        echo"</tr>";
    }
    echo '</tbody>';
    echo '</table>';
    echo '<br><table border="3"><thead><tr><th>الاجمالى</th></tr></thead><tr><td>' . $row_count . '</td></tr></table>';
}

function display_rubish_table($sql) {
    $userState = $_SESSION['3ohda_userstate'];
    $edit = "";
    if ($userState == "admin") {
        $edit = "<th>تعديل</th>";
    }

    echo '<table border="3" width=100%><thead><tr><th>مسلسل</th><th>نوع الجهاز</th><th>الماركة والموديل</th> <th>رقم الجهاز</th><th>تفصيلي</th>' . $edit . '</tr></thead>';
    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }
    $row_count = mysql_num_rows($result);
    echo '<tbody>';
    for ($i = 0; $i < $row_count; $i++) {
        $row_data = mysql_fetch_row($result);

        echo"<tr>";

        $count_row_data = count($row_data);

        if ($userState == "admin") {
            $count_row_data = count($row_data) + 1;
        }

        for ($j = 0; $j < $count_row_data; $j++) {
            if ($j == 0) {
                $count = $i + 1;
                echo"<td>" . $count . "</td>";
            } elseif ($j == 4) {
                echo"<td><a href='" . "../../../" . $row_data[$j] . " ' target='_blank'>تفصيلى</a></td>"; //Discount_PDF path
            } elseif ($j == 5) {
                echo "<td><form action='../../update/edit_device/edit_rubish/submit_edit_rubish.php' method='POST' style='margin:0;padding:0;border:0;box-shadow:none;max-width:none;background:transparent;display:inline;'><input type='submit' name='upadte_rubish' value='تعديل' style='text-align: center;'><input type='hidden' name='Device_ID' value='" . (int) $row_data[0] . "'></form></td>";
            } else {
                echo"<td>" . $row_data[$j] . "</td>";
            }
        }
        echo"</tr>";
    }
    echo '</tbody>';
    echo '</table>';

//    echo '<br><table border="3"><thead><tr><th>الاجمالى</th></tr></thead><tr><td>' . $row_count . '</td></tr></table>';
}

function display_rubish_table2($sql, $Condition) {
    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }
    $row_count = mysql_num_rows($result);

    for ($i = 0; $i < $row_count; $i++) {
        echo '<table border="3" width=50%><thead><tr><th>تاريخ التخريد</th><th>رقم الاذن</th></tr></thead>';
        echo '<tbody>';
        $row_data = mysql_fetch_row($result);
        $Rubish_Date = $row_data[0];
        $NO_8_Store = $row_data[1];
        echo"<tr>";
        for ($j = 0; $j < count($row_data); $j++) {

            echo"<td>" . $row_data[$j] . "</td>";
        }
        echo"</tr>";
        echo '</tbody></table>';

        $sql = "select Device_ID,Type_NM,Model_NM,Serial_NO,Rubish_PDF from device NATURAL JOIN rubish NATURAL JOIN device_type join device_model on device.Model_ID=device_model.Model_ID WHERE state=2 AND Rubish_Date='$Rubish_Date' AND NO_8_Store=$NO_8_Store AND $Condition";

        display_rubish_table($sql);
        echo '<br>';
        echo '<br>';
        echo '<br>';
    }




//    echo '<br><table border="3"><thead><tr><th>الاجمالى</th></tr></thead><tr><td>' . $row_count . '</td></tr></table>';
}

function display_past_out_dir_table($sql) {
    $userState = isset($_SESSION['3ohda_userstate']) ? $_SESSION['3ohda_userstate'] : "";
    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }
    $numFields = mysql_num_fields($result);
    $hasNotes = ($numFields >= 11);
    $notesHeader = $hasNotes ? "<th>ملاحظات</th>" : "";
    $edit = ($userState == "admin") ? "<th>تعديل</th>" : "";

    echo '<table border="3" width=100%><thead><tr><th>مسلسل</th><th>نوع الجهاز</th><th>الماركة والموديل</th> <th>رقم الجهاز</th><th>الجهة الرئيسية</th><th>الجهة الفرعية</th><th>رقم 1مخازن</th><th>رقم 2 مخازن</th><th>تاريخ الصرف</th><th>تفصيلي</th>' . $notesHeader . $edit . '</tr></thead>';
    $row_count = mysql_num_rows($result);
    echo '<tbody>';
    for ($i = 0; $i < $row_count; $i++) {
        $row_data = mysql_fetch_row($result);
        $Dir1_ID = isset($row_data[4]) ? $row_data[4] : 0;
        $Dir1_NM = $Dir1_ID ? getName("dir1_output", "Dir1_NM", "Dir1_ID", $Dir1_ID) : "";
        $Dir2_ID = isset($row_data[5]) ? $row_data[5] : 0;
        $Dir2_NM = $Dir2_ID ? getName("dir2_output", "Dir2_NM", "Dir2_ID", $Dir2_ID) : "";
        $pdfPath = isset($row_data[9]) ? trim((string) $row_data[9]) : '';
        $pastOutDirId = ($numFields >= 12 && isset($row_data[11])) ? (int) $row_data[11] : (int) $row_data[0];

        echo "<tr>";
        echo "<td>" . ($i + 1) . "</td>";
        echo "<td>" . htmlspecialchars(isset($row_data[1]) ? (string) $row_data[1] : '', ENT_QUOTES, 'UTF-8') . "</td>";
        echo "<td>" . htmlspecialchars(isset($row_data[2]) ? (string) $row_data[2] : '', ENT_QUOTES, 'UTF-8') . "</td>";
        echo "<td>" . htmlspecialchars(isset($row_data[3]) ? (string) $row_data[3] : '', ENT_QUOTES, 'UTF-8') . "</td>";
        echo "<td>" . htmlspecialchars((string) $Dir1_NM, ENT_QUOTES, 'UTF-8') . "</td>";
        echo "<td>" . htmlspecialchars((string) $Dir2_NM, ENT_QUOTES, 'UTF-8') . "</td>";
        echo "<td>" . htmlspecialchars(isset($row_data[6]) ? (string) $row_data[6] : '', ENT_QUOTES, 'UTF-8') . "</td>";
        echo "<td>" . htmlspecialchars(isset($row_data[7]) ? (string) $row_data[7] : '', ENT_QUOTES, 'UTF-8') . "</td>";
        echo "<td>" . htmlspecialchars(isset($row_data[8]) ? (string) $row_data[8] : '', ENT_QUOTES, 'UTF-8') . "</td>";
        if ($pdfPath !== '') {
            echo "<td><a href='" . "../../../" . htmlspecialchars($pdfPath, ENT_QUOTES, 'UTF-8') . "' target='_blank'>تفصيلى</a></td>";
        } else {
            echo "<td>-</td>";
        }
        if ($hasNotes) {
            echo "<td>" . htmlspecialchars(isset($row_data[10]) ? (string) $row_data[10] : '', ENT_QUOTES, 'UTF-8') . "</td>";
        }
        if ($userState == "admin") {
            echo "<td><form action='../../update/edit_device/edit_past_out_dir/submit_edit_past_out_dir.php' method='POST' style='margin:0;padding:0;border:0;box-shadow:none;max-width:none;background:transparent;display:inline;'><input type='submit' name='upadte_Past_out_dir' value='تعديل' style='text-align: center;'><input type='hidden' name='Past_out_dir_ID' value='" . $pastOutDirId . "'></form></td>";
        }
        echo "</tr>";
    }
    echo '</tbody>';
    echo '</table>';
    echo '<br><table border="3"><thead><tr><th>الاجمالى</th></tr></thead><tr><td>' . $row_count . '</td></tr></table>';
}

function displayDeviceTable($sql) {
    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }
    $notesTh = (mysql_num_fields($result) >= 11) ? '<th>ملاحظات</th>' : '';
    echo '<table border="3" width=100%><thead><tr><th>مسلسل</th><th>جهة التوريد</th><th>الفئة</th> <th>موديل الجهاز</th><th>رقم الجهاز</th><th>رقم الممارسة</th><th>تاريخ التوريد</th><th>رقم 1 مخازن</th><th>رقم 2 مخازن</th><th>صورة السند</th>' . $notesTh . '</tr></thead>';
    $row_count = mysql_num_rows($result);
    echo '<tbody>';
    for ($i = 0; $i < $row_count; $i++) {
        $row_data = mysql_fetch_row($result);

        echo"<tr>";

        for ($j = 0; $j < count($row_data); $j++) {
            if ($j == 9) {
                echo"<td><a href='" . "../../../" . $row_data[$j] . "' target='_blank'>تفصيلى</a></td>"; //Input_PDF path
            } elseif ($j == 0) {
                $count = $i + 1;
                echo"<td>" . $count . "</td>";
            } else {
                echo"<td>" . $row_data[$j] . "</td>";
            }
        }
        echo"</tr>";
    }
    echo '</tbody>';
    echo '</table></form>';
}

function display_CONSUMED_DEVICE_Table($sql) {
    $userState = $_SESSION['3ohda_userstate'];

    $edit = "";
    if ($userState == "admin") {
        $edit = "<th>تعديل</th>";
    }
    echo '<table border="3" width=100%><thead><tr><th>مسلسل</th><th>جهة التوريد</th><th>الفئة</th> <th>الموديل</th><th>الكمية</th><th>رقم الممارسة</th><th>تاريخ التوريد</th><th>رقم 1 مخازن</th><th>رقم 2 مخازن</th><th>صورة السند</th>' . $edit . '</tr></thead>';
    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }
    $row_count = mysql_num_rows($result);
    echo '<tbody>';
    for ($i = 0; $i < $row_count; $i++) {
        $row_data = mysql_fetch_row($result);

        $count_row_data = count($row_data);
        if ($userState == "admin") {
            $count_row_data = count($row_data) + 1;
        }
        echo"<tr>";

        for ($j = 0; $j < $count_row_data; $j++) {
            if ($j == 0) {
                $count = $i + 1;
                echo"<td>" . $count . "</td>";
            } elseif ($j == 9) {
                echo"<td><a href='" . "../../../" . $row_data[$j] . "' target='_blank'>تفصيلى</a></td>"; //Input_PDF path
            } elseif ($j == 10) {
                echo "<td><form action='../../update/edit_device/edit_consumed_device/submit_edit_consumed_device.php' method='POST' style='margin:0;padding:0;border:0;box-shadow:none;max-width:none;background:transparent;display:inline;'><input type='submit' name='update_consumed' value='تعديل' style='text-align: center;'><input type='hidden' name='Device_ID' value='" . (int) $row_data[0] . "'></form></td>";
            } else {
                echo"<td>" . $row_data[$j] . "</td>";
            }
        }
        echo"</tr>";
    }
    echo '</tbody>';
    echo '</table>';
}

function display_CONSUMED_output_Table($sql) {
    $userState = $_SESSION['3ohda_userstate'];

    $edit = "";
    if ($userState == "admin") {
        $edit = "<th>تعديل</th>";
    }
    echo '<table border="3" width=100%><thead><tr><th>مسلسل</th><th>الجهة الرئيسية</th><th>الجهة الفرعية</th><th>الفئة</th> <th>الموديل</th><th>الكمية</th><th>تاريخ الصرف</th><th>رقم 1 مخازن</th><th>رقم 2 مخازن</th><th>صورة السند</th>' . $edit . '</tr></thead>';
    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }
    $row_count = mysql_num_rows($result);
    echo '<tbody>';
    for ($i = 0; $i < $row_count; $i++) {
        $row_data = mysql_fetch_row($result);

        $count_row_data = count($row_data);
        if ($userState == "admin") {
            $count_row_data = count($row_data) + 1;
        }

        echo"<tr>";
        for ($j = 0; $j < $count_row_data; $j++) {
            if ($j == 0) {
                $count = $i + 1;
                echo"<td>" . $count . "</td>";
            } elseif ($j == 9) {
                echo"<td><a href='" . "../../../" . $row_data[$j] . "' target='_blank'>تفصيلى</a></td>"; //Input_PDF path
            } elseif ($j == 10) {
                echo "<td><form action='../../update/edit_device/edit_consumed_device_output/submit_edit_consumed_device_out.php' method='POST' style='margin:0;padding:0;border:0;box-shadow:none;max-width:none;background:transparent;display:inline;'><input type='submit' name='upadte_consumed_out' value='تعديل' style='text-align: center;'><input type='hidden' name='Output_ID' value='" . (int) $row_data[0] . "'></form></td>";
            } else {
                echo"<td>" . $row_data[$j] . "</td>";
            }
        }
        echo"</tr>";
    }
    echo '</tbody>';
    echo '</table>';
}

function displayTotalTable($sql) {
    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }
    $total = 0;
    $row_count = mysql_num_rows($result);
    echo '<br><table border="3" width=20%><thead><tr><th>الفئة</th><th>الرصيد</th></tr>';

    for ($i = 0; $i < $row_count; $i++) {
        $row_data = mysql_fetch_row($result);
        echo"<tr>";
        for ($j = 0; $j < count($row_data); $j++) {
            echo"<td>" . $row_data[$j] . "</td>";
        }
        $total = $total + $row_data[1];
        echo"</tr>";
    }
    echo '<tr><th>الاجمالى</th><th>' . $total . '</th></tr></table>';
    echo '</table>';
}

function display_consumed_store_Table($sql) {
    //    echo $sql;
    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }
    $total = 0;
    $row_count = mysql_num_rows($result);
    echo '<br><table border="3" width=100%><thead><tr><th>مسلسل</th><th>الفئة</th><th>الماركة والموديل</th><th>الكمية</th><th>الوحدة</th></tr>';

    for ($i = 0; $i < $row_count; $i++) {
        $row_data = mysql_fetch_row($result);
        echo"<tr>";
        for ($j = 0; $j < count($row_data); $j++) {

            if ($j == 0) {
                echo"<td>" . ($i + 1) . "</td>";
            } else {
                echo"<td>" . $row_data[$j] . "</td>";
            }
        }

        echo"</tr>";
    }

    echo '</table>';
}

function displayTotalTable2($table, $Condition) {

    $sql = "select Type_NM,COUNT(Type_NM) from $table WHERE $Condition  GROUP by Type_NM ";

    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }
    $total = 0;
    $row_count = mysql_num_rows($result);


    for ($i = 0; $i < $row_count; $i++) {
        $row_data = mysql_fetch_row($result);
        $Type_NM = $row_data[0];
        echo '<br><table border="3" width=30%><thead><tr><th>الفئة</th><td>' . $Type_NM . ' </td></tr></thead></table>';

        $total = $total + $row_data[1];
        $total_of_type = $row_data[1];

        $sql2 = "SELECT Model_NM,COUNT(*) FROM $table WHERE $Condition AND Type_NM='$Type_NM' GROUP BY Model_NM";
        $result2 = mysql_query($sql2);
        if (!$result) {
            die("Database access failed: " . mysql_error());
        }
        $row_count2 = mysql_num_rows($result2);

        echo '<table border="3" width=100%><thead><tr><th>الموديل</th><th>الرصيد</th></tr></thead>';
        for ($i2 = 0; $i2 < $row_count2; $i2++) {
            $row_data2 = mysql_fetch_row($result2);
            echo "<tr>";
            for ($j = 0; $j < count($row_data2); $j++) {
                echo"<td>" . $row_data2[$j] . "</td>";
            }
            echo"</tr>";
        }
        echo "<tr><td><b>الاجمالى </td><td>" . $total_of_type . "</td></tr>";
        echo"</table>";


//echo '<tr><th>الاجمالى</th><th>' . $total . '</th></tr></table>';
//    echo '</table>';
    }
    echo '<br><table border="3" width=30%><thead><tr><th>الاجمالى العام</th><th>' . $total . '</th></tr></thead></table>';
}

function display_follow_model($sql, $Condition) {

    $standard = array("0", "1", "2", "3", "4", "5", "6", "7", "8", "9");
    $eastern_arabic_symbols = array("٠", "١", "٢", "٣", "٤", "٥", "٦", "٧", "٨", "٩");

    $total_input = 0;
    $total_output = 0;

    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }
    $row_count = mysql_num_rows($result);

    $count_item = 0;

    for ($i = 0; $i < $row_count; $i++) {


        $count_item++;
        $row_data = mysql_fetch_row($result);
        $Input_Date = $row_data[0];
//        echo $sql;
        $Condition = $Condition . " AND state!=3";
        $sql2 = "SELECT Serial_NO,NO_1_Store,NO_2_Store FROM device WHERE  $Condition AND Input_Date='$Input_Date' ";
        $result2 = mysql_query($sql2);
        if (!$result2) {
            die("Database access failed: " . mysql_error());
        }
        $row_count2 = mysql_num_rows($result2);
        $row_data2 = mysql_fetch_row($result2);
        $no1_store = str_replace($standard, $eastern_arabic_symbols, $row_data2[1]);
        $no2_store = str_replace($standard, $eastern_arabic_symbols, $row_data2[2]);
        echo '<br><table border="3" width=30%><thead><tr><th>مسلسل</th><th>تاريخ التوريد</th><th>رقم 1 مخازن</th><th>رقم 2 مخازن</th><th>الاجمالى</th></tr></thead>'
        . '<tr style="color: red;"><td>' . str_replace($standard, $eastern_arabic_symbols, $count_item) . '</td><td>' . $Input_Date . '</td><td>' . $no1_store . '</td><td>' . $no2_store . '</td><td>' . str_replace($standard, $eastern_arabic_symbols, $row_count2) . '</td></tr></table>';
        $result2 = mysql_query($sql2);
        echo '<table border="3" width=100%><thead><tr><th>رقم الجهاز</th></tr></thead>';
        for ($i2 = 0; $i2 < $row_count2; $i2++) {
            $row_data2 = mysql_fetch_row($result2);
            echo "<tr>";
            echo"<td  style='color: red;'>" . $row_data2[0] . "</td>";
            echo"</tr>";
        }
        echo"</table>";
        $total_input = $total_input + $row_count2;


        $sql3 = "SELECT Output_Date FROM device NATURAL JOIN output WHERE  Input_Date='$Input_Date' AND  $Condition GROUP BY Output_Date";
        $result3 = mysql_query($sql3);

        if (!$result3) {
            die("Database access failed: " . mysql_error());
        }
        $row_count3 = mysql_num_rows($result3);
        for ($i3 = 0; $i3 < $row_count3; $i3++) {
//             echo $sql3;
            $row_data3 = mysql_fetch_row($result3);
            $Output_Date = $row_data3[0];
            echo '<br><table border="3" width=30%><thead><tr><th>تاريخ الصرف</th><td style="color: blue;">' . $Output_Date . ' </td></tr></thead></table>';
            $table_head = '<table border="3" width=100%><thead><tr><th>مسلسل</th><th>الجهة الرئيسية</th><th>الجهة الفرعية</th><th>رقم 1مخازن للصرف</th><th>رقم 2مخازن للصرف</th><th>رقم الجهاز</th></tr></thead>';
            $sql4 = "SELECT device.Device_ID,Dir1_ID,Dir2_ID,OUT_NO_1_Store,OUT_NO_2_Store,Serial_NO FROM device NATURAL JOIN output  WHERE Output_Date='$Output_Date' AND Input_Date='$Input_Date' AND $Condition  ";
//            echo $sql4;
            $result4 = mysql_query($sql4);
            if (!$result4) {
                die("Database access failed: " . mysql_error());
            }
            $row_count4 = mysql_num_rows($result4);
            for ($i4 = 0; $i4 < $row_count4; $i4++) {
                $row_data4 = mysql_fetch_row($result4);
                $count_item++;
                $Device_ID = $row_data4 [0];

                $query = "SELECT Past_Dir1_ID,Past_Dir2_ID from past_out_dir where Device_ID='$Device_ID'";
                $query_result = mysql_query($query);
                if (!$query_result) {
                    die("Database access failed: " . mysql_error());
                }
                $query_row_count = mysql_num_rows($query_result);



                for ($query_j = 0; $query_j < $query_row_count; $query_j++) {
                    $query_row_data = mysql_fetch_row($query_result);
                    $Dir1_ID = $query_row_data [0];
                    $Dir2_ID = $query_row_data [1];
                    $Dir1_NM = getName("dir1_output", "Dir1_NM", "Dir1_ID", $Dir1_ID);
                    $Dir2_NM = getName("dir2_output", "Dir2_NM", "Dir2_ID", $Dir2_ID);
                }



//                $query2 = "SELECT Rubish_ID from rubish where Device_ID='$Device_ID'";
//                $query_result2 = mysql_query($query2);
//                if (!$query_result2) {
//                    die("Database access failed: " . mysql_error());
//                }
//                $query_row_count2 = mysql_num_rows($query_result2);
//                if ($query_row_count2 != 0) { //the device is rubbished
//                    echo $table_head . "<tr style='color: darkorchid;'>";
//                }

                if ($query_row_count != 0) { // the device is trasnsported and not rubished
                    $table_head = '<table border="3" width=100%><thead><tr><th>مسلسل</th><th> الجهة الرئيسية الحالية</th><th>الجهة الفرعية الحالية</th><th>رقم 1مخازن للصرف</th><th>رقم 2مخازن للصرف</th><th>رقم الجهاز</th><th> الجهة الرئيسية السابقة</th><th>الجهة الفرعية السابقة</th></tr></thead>';
                    echo $table_head . "<tr style='color: green;'>";
                } else {
                    echo $table_head . "<tr style='color: blue;'>";
                }


                if ($query_row_count != 0) {

                    for ($j4 = 0; $j4 < 8; $j4++) {
                        echo "<td>";
                        if ($j4 == 0) {
                            echo str_replace($standard, $eastern_arabic_symbols, $count_item);
                        } elseif ($j4 == 1) {
                            echo getName("dir1_output", "Dir1_NM", "Dir1_ID", $row_data4 [1]);
                        } elseif ($j4 == 2) {
                            echo getName("dir2_output", "Dir2_NM", "Dir2_ID", $row_data4 [2]);
                        } elseif ($j4 == 5) {
                            echo $row_data4 [5];
                        } elseif ($j4 == 6) {
                            echo $Dir1_NM;
                        } elseif ($j4 == 7) {
                            echo $Dir2_NM;
                        } else {
                            echo str_replace($standard, $eastern_arabic_symbols, $row_data4 [$j4]);
                        }
                        echo "</td>";
                    }
                } else {
                    for ($j4 = 0; $j4 < 6; $j4++) {

                        echo "<td>";
                        if ($j4 == 0) {
                            echo str_replace($standard, $eastern_arabic_symbols, $count_item);
                        } elseif ($j4 == 1) {
                            echo getName("dir1_output", "Dir1_NM", "Dir1_ID", $row_data4 [1]);
                        } elseif ($j4 == 2) {
                            echo getName("dir2_output", "Dir2_NM", "Dir2_ID", $row_data4 [2]);
                        } elseif ($j4 == count($row_data4) - 1) {
                            echo $row_data4 [$j4];
                        } else {
                            echo str_replace($standard, $eastern_arabic_symbols, $row_data4 [$j4]);
                        }
                        echo "</td>";
                    }
                }

                echo"</tr>";
            }

            echo"</table>";
            $total_output = $total_output + $row_count4;
        }

        $sql3 = "SELECT Rubish_Date FROM device NATURAL JOIN rubish WHERE  Input_Date='$Input_Date' AND  $Condition GROUP BY Rubish_Date";
        $result3 = mysql_query($sql3);
        if (!$result3) {
            die("Database access failed: " . mysql_error());
        }
        $row_count3 = mysql_num_rows($result3);
        for ($i3 = 0; $i3 < $row_count3; $i3++) {
            $row_data3 = mysql_fetch_row($result3);
            $Rubish_Date = $row_data3[0];
            echo '<br><table border="3" width=30%><thead><tr><th>تاريخ التخريد</th><td style="color: peru ;">' . $Rubish_Date . ' </td></tr></thead></table>';
            $table_head = '<table border="3" width=100%><thead><tr><th>مسلسل</th><th>رقم 8 مخازن</th><th>رقم الجهاز</th></tr></thead>';
            $sql4 = "SELECT device.Device_ID,NO_8_Store,Serial_NO FROM device NATURAL JOIN rubish WHERE Rubish_Date='$Rubish_Date' AND Input_Date='$Input_Date' AND $Condition  ";

            $result4 = mysql_query($sql4);
            if (!$result4) {
                die("Database access failed: " . mysql_error());
            }
            $row_count4 = mysql_num_rows($result4);
            for ($i4 = 0; $i4 < $row_count4; $i4++) {
                $row_data4 = mysql_fetch_row($result4);
                $count_item++;
                $Device_ID = $row_data4 [0];


//                $query2 = "SELECT Rubish_ID from rubish where Device_ID='$Device_ID'";
//                $query_result2 = mysql_query($query2);
//                if (!$query_result2) {
//                    die("Database access failed: " . mysql_error());
//                }
//                $query_row_count2 = mysql_num_rows($query_result2);
//                if ($query_row_count2 != 0) { //the device is rubbished
//                    echo $table_head . "<tr style='color: darkorchid;'>";
//                }
//                if ($query_row_count != 0) { // the device is trasnsported and not rubished
//                    $table_head = '<table border="3" width=100%><thead><tr><th>مسلسل</th><th> الجهة الرئيسية الحالية</th><th>الجهة الفرعية الحالية</th><th>رقم 1مخازن للصرف</th><th>رقم 2مخازن للصرف</th><th>رقم الجهاز</th><th> الجهة الرئيسية السابقة</th><th>الجهة الفرعية السابقة</th></tr></thead>';
//                    echo $table_head . "<tr style='color: green;'>";
//                } else {
//                    echo $table_head . "<tr style='color: blue;'>";
//                }

                echo $table_head . "<tr style='color: peru;'>";


                for ($j4 = 0; $j4 < 3; $j4++) {
                    echo "<td>";
                    if ($j4 == 0) {
                        echo str_replace($standard, $eastern_arabic_symbols, $count_item);
                    } elseif ($j4 == 2) {
                        echo $row_data4 [$j4];
                    } else {
                        echo str_replace($standard, $eastern_arabic_symbols, $row_data4 [$j4]);
                    }
                    echo "</td>";
                }


                echo"</tr>";
            }

            echo"</table>";
            $total_output = $total_output + $row_count4;
        }

        echo '<br><br><br>';
        echo'<HR  size="5" WIDTH="100%"  style="background: #7f7f7f">';
    }

    $store = $total_input - $total_output;

    echo '<br><table border="3" width=30%><thead><tr><th>اجمالى الوارد</th><th>اجمالى المنصرف</th><th>رصيد المخزن</th></tr></thead>';
    echo '<tbody><tr><td>' . str_replace($standard, $eastern_arabic_symbols, $total_input) . '</td><td>' . str_replace($standard, $eastern_arabic_symbols, $total_output) . '</td><td>' . str_replace($standard, $eastern_arabic_symbols, $store) . '</td></tr></tbody>';
    echo '</table>';
}

function display_count_of_models($sql) {

    $result = mysql_query($sql);

    if (!$result) {
        die("Database access failed: " . mysql_error());
    }
    $total = 0;
    $row_count = mysql_num_rows($result);
    echo '<br><table border="3" width=100%><thead><tr><th>المسلسل</th><th>الماركة والموديل</th><th>الرصيد</th></tr>';
    for ($i = 0; $i < $row_count; $i++) {
        $row_data = mysql_fetch_row($result);
        echo"<tr>";
        for ($j = 0; $j < count($row_data); $j++) {
            if ($j == 0) {
                echo"<td>" . ($i + 1) . "</td>";
            } else {
                echo"<td>" . $row_data[$j] . "</td>";
            }
        }
        $total = $total + $row_data[2];
        echo"</tr>";
    }
    echo '<tr><th COLSPAN=2>الاجمالى</th><th>' . $total . '</th></tr></table>';
    echo '</table>';
}

function display_back_process_table($sql) {
    $userState = isset($_SESSION['3ohda_userstate']) ? $_SESSION['3ohda_userstate'] : "";
    $result = mysql_query($sql);
    if (!$result) {
        die("Database access failed: " . mysql_error());
    }
    $numFields = mysql_num_fields($result);
    $hasNotes = ($numFields >= 10);
    $notesHeader = $hasNotes ? "<th>ملاحظات</th>" : "";
    $edit = ($userState == "admin") ? "<th>تعديل</th>" : "";

    echo '<table border="3" width=100%><thead><tr><th>م</th><th>رقم 8 مخازن</th><th>تاريخ الارتجاع</th><th>نوع الجهاز</th><th>الماركة والموديل</th> <th>رقم الجهاز</th><th>الجهة الرئيسية</th><th>الجهة الفرعية</th><th>تفصيلي</th>' . $notesHeader . $edit . '</tr></thead>';
    $row_count = mysql_num_rows($result);
    echo '<tbody>';
    for ($i = 0; $i < $row_count; $i++) {
        $row_data = mysql_fetch_row($result);
        $pdfPath = isset($row_data[8]) ? trim((string) $row_data[8]) : '';
        echo "<tr>";
        echo "<td>" . ($i + 1) . "</td>";
        for ($j = 1; $j <= 7; $j++) {
            echo "<td>" . htmlspecialchars(isset($row_data[$j]) ? (string) $row_data[$j] : '', ENT_QUOTES, 'UTF-8') . "</td>";
        }
        if ($pdfPath !== '') {
            echo "<td><a href='" . "../../../" . htmlspecialchars($pdfPath, ENT_QUOTES, 'UTF-8') . "' target='_blank'>تفصيلى</a></td>";
        } else {
            echo "<td>-</td>";
        }
        if ($hasNotes) {
            echo "<td>" . htmlspecialchars(isset($row_data[9]) ? (string) $row_data[9] : '', ENT_QUOTES, 'UTF-8') . "</td>";
        }
        if ($userState == "admin") {
            echo "<td><form action='../../update/edit_device/edit_back_process/submit_edit_back_process.php' method='POST' style='margin:0;padding:0;border:0;box-shadow:none;max-width:none;background:transparent;display:inline;'><input type='submit' name='update_back_process' value='تعديل' style='text-align: center;'><input type='hidden' name='Back_Process_ID' value='" . (int) $row_data[0] . "'></form></td>";
        }
        echo "</tr>";
    }
    echo '</tbody>';
    echo '</table>';
    echo '<br><table border="3"><thead><tr><th>الاجمالى</th></tr></thead><tr><td>' . $row_count . '</td></tr></table>';
}

// ==================== دوال الفصل الكامل بين الأجهزة والمستهلكات ====================

function isAllowedDeviceType($Type_ID, $activeOnly = true) {
    $Type_ID = intval($Type_ID);
    if ($Type_ID <= 0) {
        return false;
    }
    $sql = "SELECT Type_ID
            FROM device_type
            WHERE Type_ID = $Type_ID
              AND item_scope = 'device'";
    if ($activeOnly) {
        $sql .= " AND is_active = 1";
    }
    $sql .= " LIMIT 1";
    $result = mysql_query($sql);
    return ($result && mysql_num_rows($result) > 0);
}

function isAllowedDeviceModel($Model_ID, $Type_ID = 0, $activeOnly = true) {
    $Model_ID = intval($Model_ID);
    $Type_ID = intval($Type_ID);
    if ($Model_ID <= 0) {
        return false;
    }
    $sql = "SELECT dm.Model_ID
            FROM device_model dm
            INNER JOIN device_type dt ON dt.Type_ID = dm.Type_ID
            WHERE dm.Model_ID = $Model_ID
              AND dm.item_scope = 'device'
              AND dt.item_scope = 'device'";
    if ($Type_ID > 0) {
        $sql .= " AND dm.Type_ID = $Type_ID";
    }
    if ($activeOnly) {
        $sql .= " AND dm.is_active = 1 AND dt.is_active = 1";
    }
    $sql .= " LIMIT 1";
    $result = mysql_query($sql);
    return ($result && mysql_num_rows($result) > 0);
}

function isAllowedBrand($Brand_ID, $scope, $activeOnly = true) {
    $Brand_ID = intval($Brand_ID);
    if ($Brand_ID <= 0 || !in_array($scope, array("device", "consumable"), true)) {
        return false;
    }
    $sql = "SELECT Brand_ID
            FROM brands
            WHERE Brand_ID = $Brand_ID
              AND item_scope = '$scope'";
    if ($activeOnly) {
        $sql .= " AND is_active = 1";
    }
    $sql .= " LIMIT 1";
    $result = mysql_query($sql);
    return ($result && mysql_num_rows($result) > 0);
}

// عرض فئات الأجهزة فقط (item_scope = 'device')
function selectDeviceTypeView($selectedId = 0, $onChange = "SelectModel()", $activeOnly = true, $selectName = "Type_ID", $selectId = "Type_ID") {
    $selectedId = intval($selectedId);
    $sql = "SELECT Type_ID, Type_NM
            FROM device_type
            WHERE item_scope = 'device'";
    if ($activeOnly) {
        $sql .= " AND is_active = 1";
    }
    $sql .= " ORDER BY Type_NM ASC";
    $result = mysql_query($sql);
    if (!$result) {
        die(mysql_error());
    }
    $onChangeAttr = $onChange !== "" ? " onchange='" . htmlspecialchars($onChange, ENT_QUOTES, 'UTF-8') . "'" : "";
    echo "<select name='" . htmlspecialchars($selectName, ENT_QUOTES, 'UTF-8') . "' id='" . htmlspecialchars($selectId, ENT_QUOTES, 'UTF-8') . "'$onChangeAttr>";
    echo "<option value=''>اختر فئة الجهاز</option>";
    while ($row = mysql_fetch_assoc($result)) {
        $id = (int) $row['Type_ID'];
        $selected = ($selectedId > 0 && $id === $selectedId) ? " selected" : "";
        echo "<option value='$id'$selected>" . htmlspecialchars($row['Type_NM'], ENT_QUOTES, 'UTF-8') . "</option>";
    }
    echo "</select>";
}

function selectDeviceModelView($Type_ID = 0, $selectedId = 0, $Brand_ID = 0, $activeOnly = true, $valueMode = "id", $onChange = "") {
    $Type_ID = intval($Type_ID);
    $selectedId = intval($selectedId);
    $Brand_ID = intval($Brand_ID);

    $sql = "SELECT dm.Model_ID, dm.Model_NM
            FROM device_model dm
            INNER JOIN device_type dt ON dt.Type_ID = dm.Type_ID
            WHERE dm.item_scope = 'device'
              AND dt.item_scope = 'device'";
    if ($activeOnly) {
        $sql .= " AND dm.is_active = 1 AND dt.is_active = 1";
    }
    if ($Type_ID > 0) {
        $sql .= " AND dm.Type_ID = $Type_ID";
    }
    if ($Brand_ID > 0) {
        $sql .= " AND dm.Brand_ID = $Brand_ID";
    }
    $sql .= " ORDER BY dm.Model_NM ASC";

    $result = mysql_query($sql);
    if (!$result) {
        die(mysql_error());
    }

    $nameAttr = $valueMode === "name" ? "Model_NM" : "Model_ID";
    $onChangeAttr = $onChange !== "" ? " onchange='" . htmlspecialchars($onChange, ENT_QUOTES, 'UTF-8') . "'" : "";
    echo "<select name='$nameAttr' id='$nameAttr'$onChangeAttr>";
    echo "<option value=''>اختر الموديل</option>";
    while ($row = mysql_fetch_assoc($result)) {
        $id = (int) $row['Model_ID'];
        $name = htmlspecialchars($row['Model_NM'], ENT_QUOTES, 'UTF-8');
        $optVal = $valueMode === "name" ? $name : $id;
        $selected = ($selectedId > 0 && $id === $selectedId) ? " selected" : "";
        echo "<option value='$optVal'$selected>$name</option>";
    }
    echo "</select>";
}

// عرض فئات المستهلكات فقط (item_scope = 'consumable')
function selectConsumedTypeView($selectedId = 0, $onChange = "SelectModel()", $activeOnly = true, $selectName = "Type_ID", $selectId = "Type_ID") {
    $selectedId = intval($selectedId);
    $sql = "SELECT Type_ID, Type_NM
            FROM device_type
            WHERE item_scope = 'consumable'";
    if ($activeOnly) {
        $sql .= " AND is_active = 1";
    }
    $sql .= " ORDER BY Type_NM ASC";

    $result = mysql_query($sql);
    if (!$result) {
        die(mysql_error());
    }

    $onChangeAttr = $onChange !== "" ? " onchange='" . htmlspecialchars($onChange, ENT_QUOTES, 'UTF-8') . "'" : "";
    echo "<select name='" . htmlspecialchars($selectName, ENT_QUOTES, 'UTF-8') . "' id='" . htmlspecialchars($selectId, ENT_QUOTES, 'UTF-8') . "'$onChangeAttr>";
    echo "<option value=''>اختر فئة المستهلك</option>";

    while ($row = mysql_fetch_assoc($result)) {
        $id = (int) $row['Type_ID'];
        $selected = ($selectedId > 0 && $id === $selectedId) ? " selected" : "";
        echo "<option value='" . $id . "'$selected>"
            . htmlspecialchars($row['Type_NM'], ENT_QUOTES, 'UTF-8')
            . "</option>";
    }

    echo "</select>";
}

function selectConsumedDeviceType($selectedId = 0, $onChange = "SelectModel()", $activeOnly = true) {
    selectConsumedTypeView($selectedId, $onChange, $activeOnly);
}

function selectConsumedBrandView($selectedId = 0, $activeOnly = true, $selectName = "Brand_ID", $selectId = "Brand_ID", $onChange = "") {
    $selectedId = intval($selectedId);
    $sql = "SELECT Brand_ID, Brand_NM
            FROM brands
            WHERE item_scope = 'consumable'";
    if ($activeOnly) {
        $sql .= " AND is_active = 1";
    }
    $sql .= " ORDER BY Brand_NM ASC";
    $result = mysql_query($sql);
    if (!$result) {
        die(mysql_error());
    }
    $onChangeAttr = $onChange !== "" ? " onchange='" . htmlspecialchars($onChange, ENT_QUOTES, 'UTF-8') . "'" : "";
    echo "<select name='" . htmlspecialchars($selectName, ENT_QUOTES, 'UTF-8') . "' id='" . htmlspecialchars($selectId, ENT_QUOTES, 'UTF-8') . "'$onChangeAttr>";
    echo "<option value=''>-- اختر ماركة المستهلك --</option>";
    while ($row = mysql_fetch_assoc($result)) {
        $id = (int) $row['Brand_ID'];
        $selected = ($selectedId > 0 && $id === $selectedId) ? " selected" : "";
        echo "<option value='$id'$selected>" . htmlspecialchars($row['Brand_NM'], ENT_QUOTES, 'UTF-8') . "</option>";
    }
    echo "</select>";
}

function isAllowedConsumedDeviceType($Type_ID, $activeOnly = true) {
    $Type_ID = intval($Type_ID);
    if ($Type_ID <= 0) {
        return false;
    }

    $sql = "SELECT Type_ID
            FROM device_type
            WHERE Type_ID = $Type_ID
              AND item_scope = 'consumable'";
    if ($activeOnly) {
        $sql .= " AND is_active = 1";
    }
    $sql .= " LIMIT 1";

    $result = mysql_query($sql);
    return ($result && mysql_num_rows($result) > 0);
}

function isAllowedConsumedModel($Model_ID, $Type_ID = 0, $activeOnly = true) {
    $Model_ID = intval($Model_ID);
    $Type_ID = intval($Type_ID);
    if ($Model_ID <= 0) {
        return false;
    }

    $sql = "SELECT dm.Model_ID
            FROM device_model dm
            INNER JOIN device_type dt ON dt.Type_ID = dm.Type_ID
            WHERE dm.Model_ID = $Model_ID
              AND dm.item_scope = 'consumable'
              AND dt.item_scope = 'consumable'";
    if ($Type_ID > 0) {
        $sql .= " AND dm.Type_ID = $Type_ID";
    }
    if ($activeOnly) {
        $sql .= " AND dm.is_active = 1 AND dt.is_active = 1";
    }
    $sql .= " LIMIT 1";

    $result = mysql_query($sql);
    return ($result && mysql_num_rows($result) > 0);
}

function selectConsumedModelView($Type_ID = 0, $selectedId = 0, $Brand_ID = 0, $activeOnly = true, $valueMode = "id", $onChange = "Select_SerialNo()", $onlyRegisteredInStore = false) {
    $Type_ID = intval($Type_ID);
    $selectedId = intval($selectedId);
    $Brand_ID = intval($Brand_ID);

    $sql = "SELECT DISTINCT dm.Model_ID, dm.Model_NM
            FROM device_model dm
            INNER JOIN device_type dt ON dt.Type_ID = dm.Type_ID";
    if ($onlyRegisteredInStore) {
        $sql .= " INNER JOIN consumed_store cs ON cs.Model_ID = dm.Model_ID AND cs.Type_ID = dm.Type_ID";
        if ($activeOnly) {
            $sql .= " AND cs.is_active = 1";
        }
    }
    $sql .= " WHERE dm.item_scope = 'consumable' AND dt.item_scope = 'consumable'";
    if ($activeOnly) {
        $sql .= " AND dm.is_active = 1 AND dt.is_active = 1";
    }
    if ($Type_ID > 0) {
        $sql .= " AND dm.Type_ID = $Type_ID";
    }
    if ($Brand_ID > 0) {
        $sql .= " AND dm.Brand_ID = $Brand_ID";
    }

    $sql .= " ORDER BY dm.Model_NM ASC";

    $result = mysql_query($sql);
    if (!$result) {
        die(mysql_error());
    }

    $nameAttr = $valueMode === "name" ? "Model_NM" : "Model_ID";
    $onChangeAttr = $onChange !== "" ? " onchange='" . htmlspecialchars($onChange, ENT_QUOTES, 'UTF-8') . "'" : "";
    echo "<select name='$nameAttr' id='$nameAttr'$onChangeAttr>";
    echo "<option value=''>اختر موديل المستهلك</option>";

    while ($row = mysql_fetch_assoc($result)) {
        $id = (int) $row['Model_ID'];
        $name = htmlspecialchars($row['Model_NM'], ENT_QUOTES, 'UTF-8');
        $optVal = $valueMode === "name" ? $name : $id;
        $selected = ($selectedId > 0 && $id === $selectedId) ? " selected" : "";
        echo "<option value='$optVal'$selected>$name</option>";
    }

    echo "</select>";
}

