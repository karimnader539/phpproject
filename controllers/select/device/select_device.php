<!DOCTYPE html>

<?php
$report_title = "جدول الاجهزة";
if (!empty($_POST['report_title'])) {
    $report_title = $_POST['report_title'];
}
session_start();
$userState = $_SESSION['3ohda_userstate'];
?>
<html>
    <head>
        <title><?php echo $report_title; ?></title>
        <link href="../../../config/_css/select_consumed.css?v=20261201_v5" rel="stylesheet" media="screen">
        <style type = "text/css">
            table{
                border-collapse: collapse;
                border-bottom: #000;
            }
            tr{
                border: 2px solid #000;
            }   
            th{
                background-color: #ddd;
            }
            td{
                text-align: center;
            }


        </style>
    </head>

    <body   dir="rtl">
        <header id="mainHeader">
            <img src="../../../config/_images/لوجو ألوان جديد.png" alt="شعار الأمن المركزي" class="main-logo">
            <p style=" font-size : 25pt; color : #2c56ba "><b>قطاع الأمن المركزى</b></p>
            <p style=" font-size : 15pt; padding-right: 20px">الادارة العامة للأمانة القطاع </p>
            <p style=" font-size : 15pt; padding-right: 20px"> ادارة تكنولوجيا المعلومات</p>
            <?php
            if ($_SERVER['REQUEST_METHOD'] != "POST") {
                echo '</header>';
                echo "<h1 align='center'>لا يمكن الدخول الى هذه الصفحة مباشرة</h1>";
                echo "<p align='center'>you can't access this page directly</p>";
            } else {
                ?>
                <nav class="main-nav">
                    <ul>
                        <li><a href="../../../index.php" >الصفحة الرئيسية</a></li>
                        <li><a href="device.php" class="current">الاستعلامات</a></li>
                        <li><a href="../../../views/logout.php" style="position: absolute;left: 25px;" >تسجيل الخروج</a></li>
                    </ul>
                </nav>
            </header>
            <!--=======================================================================================================-->
            <?php
            require_once "../../../config/connect.php";
            require_once "../../../config/used_functions.php";

            $j = "0";
            $Condition = "";

            function compDate($Date_BF, $Date_AF, $dateAttr) {
                if (!empty($Date_BF) && empty($Date_AF)) {
                    addCond($dateAttr, $Date_BF, '<=');
                } elseif (!empty($Date_AF) && empty($Date_BF)) {
                    addCond($dateAttr, $Date_AF, '>=');
                } elseif (!empty($Date_AF) && !empty($Date_BF)) {
                    addCond($dateAttr, $Date_BF, '<=');
                    addCond($dateAttr, $Date_AF, '>=');
                }
            }

            function addCond($keyAttr, $Keyvalue, $op = '=') {
                if ($GLOBALS['j'] == 0) {
                    $GLOBALS['Condition'] = "$keyAttr $op '$Keyvalue' ";
                } else {
                    $GLOBALS['Condition'] = $GLOBALS['Condition'] . " and $keyAttr $op '$Keyvalue' ";
                }
                $GLOBALS['j'] ++;
            }

// ===============================================================================================
            if (isset($_POST['Submit_All'])) {
                $GLOBALS['Condition'] = '1';

                if (!empty($_POST['Serial_NO'])) {
                    $Serial_NO = "%" . filter_var($_POST['Serial_NO'], FILTER_SANITIZE_STRING) . "%";
                    addCond('Serial_NO', $Serial_NO, "like");
                }
                if (!empty($_POST['NO_1_Store'])) {
                    $NO_1_Store = filter_var($_POST['NO_1_Store'], FILTER_SANITIZE_STRING);
                    addCond('NO_1_Store', $NO_1_Store);
                }if (!empty($_POST['NO_2_Store'])) {
                    $NO_2_Store = filter_var($_POST['NO_2_Store'], FILTER_SANITIZE_STRING);
                    addCond('NO_2_Store', $NO_2_Store);
                }
                if (!empty($_POST['Practice_NO'])) {
                    $Practice_NO = filter_var($_POST['Practice_NO'], FILTER_SANITIZE_STRING);
                    addCond('Practice_NO', $Practice_NO, "like");
                }
                if (!empty($_POST['Screen_NO'])) {
                    $Screen_NO = filter_var($_POST['Screen_NO'], FILTER_SANITIZE_STRING);
                    addCond('Screen_NO', $Screen_NO, "like");
                }
                if (!empty($_POST['Notes']) && is_string($_POST['Notes'])) {
                    $Notes = mysql_real_escape_string(trim($_POST['Notes']));
                    $NotesLike = "'%" . $Notes . "%'";
                    $NotesCondition = "(device.Notes LIKE $NotesLike"
                        . " OR EXISTS (SELECT 1 FROM output AS note_output WHERE note_output.Device_ID=device.Device_ID AND note_output.Notes LIKE $NotesLike)"
                        . " OR EXISTS (SELECT 1 FROM output_2 AS note_output2 WHERE note_output2.Device_ID=device.Device_ID AND note_output2.Notes LIKE $NotesLike)"
                        . " OR EXISTS (SELECT 1 FROM back_process AS note_back WHERE note_back.Device_ID=device.Device_ID AND note_back.Notes LIKE $NotesLike)"
                        . " OR EXISTS (SELECT 1 FROM past_out_dir AS note_past WHERE note_past.Device_ID=device.Device_ID AND note_past.Past_Notes LIKE $NotesLike))";
                    addCond($NotesCondition, "1");
                }
                if (!empty($_POST['Dir_NM'])) {
                    $Dir_ID = getID("input_dir", "Dir_ID", "Dir_NM", $_POST['Dir_NM']);
                    addCond('device.Dir_ID', $Dir_ID);
                }if (!empty($_POST['Maintainance_CO_NM'])) {
                    $Maintainance_CO_ID = getID("maintainance_co", "Maintainance_CO_ID", "Maintainance_CO_NM", $_POST['Maintainance_CO_NM']);
                    addCond('device.Maintainance_CO_ID', $Maintainance_CO_ID);
                }
                if (!empty($_POST['Type_ID'])) {
                    $Type_ID = intval($_POST['Type_ID']);
                    if (!isAllowedDeviceType($Type_ID, false)) {
                        http_response_code(400);
                        die("الفئة المختارة غير تابعة لمنظومة الأجهزة.");
                    }
                    addCond('device.Type_ID', $Type_ID);
                }
                if (!empty($_POST['Model_NM'])) {
                    $Model_NM = $_POST['Model_NM'];
                    $Model_ID = return_Device_Model_ID($Model_NM, $Type_ID);
                    addCond('device.Model_ID', $Model_ID);
                }
                $needsOutputJoin = (isset($_POST["search_for"]) && $_POST["search_for"] == 2);
                if (isset($_POST['select_date'])) {
                    if ($_POST['select_date'] == "date_equal") {
                        $Input_Date = isset($_POST['Input_Date']) ? trim(filter_var($_POST['Input_Date'], FILTER_SANITIZE_STRING)) : '';
                        if ($Input_Date !== '') {
                            addCond('device.Input_Date', $Input_Date);
                        }
                    } elseif ($_POST['select_date'] == "date_ between") {
                        $Input_Date_BF = isset($_POST['Input_Date_BF']) ? trim(filter_var($_POST['Input_Date_BF'], FILTER_SANITIZE_STRING)) : '';
                        $Input_Date_AF = isset($_POST['Input_Date_AF']) ? trim(filter_var($_POST['Input_Date_AF'], FILTER_SANITIZE_STRING)) : '';
                        compDate($Input_Date_BF, $Input_Date_AF, 'device.Input_Date');
                    }
                }
//======================================================================
                if (!empty($_POST['OUT_NO_1_Store'])) {
                    $OUT_NO_1_Store = trim(filter_var($_POST['OUT_NO_1_Store'], FILTER_SANITIZE_STRING));
                    if ($OUT_NO_1_Store !== '') {
                        addCond('output.OUT_NO_1_Store', $OUT_NO_1_Store);
                        $needsOutputJoin = true;
                    }
                }
                if (!empty($_POST['OUT_NO_2_Store'])) {
                    $OUT_NO_2_Store = trim(filter_var($_POST['OUT_NO_2_Store'], FILTER_SANITIZE_STRING));
                    if ($OUT_NO_2_Store !== '') {
                        addCond('output.OUT_NO_2_Store', $OUT_NO_2_Store);
                        $needsOutputJoin = true;
                    }
                }
                if (!empty($_POST['Dir1_ID'])) {
                    $Dir1_ID = $_POST['Dir1_ID'];
                    addCond('device.Dir1_ID', $Dir1_ID);

                    if (!empty($_POST['Dir2_NM'])) {
                        $Dir2_NM = $_POST['Dir2_NM'];
                        $Dir2_ID = return_dir2_ID($Dir2_NM, $Dir1_ID);
                        addCond('device.Dir2_ID', $Dir2_ID);
                    }
                }
                if (isset($_POST['select_date2'])) {
                    if ($_POST['select_date2'] == "date_equal") {
                        $Output_Date = isset($_POST['Output_Date']) ? trim(filter_var($_POST['Output_Date'], FILTER_SANITIZE_STRING)) : '';
                        if ($Output_Date !== '') {
                            addCond('output.Output_Date', $Output_Date);
                            $needsOutputJoin = true;
                        }
                    } elseif ($_POST['select_date2'] == "date_ between") {
                        $Output_Date_BF = isset($_POST['Output_Date_BF']) ? trim(filter_var($_POST['Output_Date_BF'], FILTER_SANITIZE_STRING)) : '';
                        $Output_Date_AF = isset($_POST['Output_Date_AF']) ? trim(filter_var($_POST['Output_Date_AF'], FILTER_SANITIZE_STRING)) : '';
                        if ($Output_Date_BF !== '' || $Output_Date_AF !== '') {
                            compDate($Output_Date_BF, $Output_Date_AF, 'output.Output_Date');
                            $needsOutputJoin = true;
                        }
                    }
                }
// =======================================================================================================
                $table_header = "";
                $attributes[] = "device.Device_ID";
                $table_header = $table_header . "<th>م</th>";
                if (isset($_POST["C_Dir_ID"])) {
                    $attributes[] = "Dir_NM";
                    $table_header = $table_header . "<th>جهة التوريد</th>";
                }if (isset($_POST["C_Type_ID"])) {
                    $attributes[] = "Type_NM";
                    $table_header = $table_header . "<th>الفئة</th>";
                }if (isset($_POST["C_Model_ID"])) {
                    $attributes[] = "Model_NM";
                    $table_header = $table_header . "<th>الماركة والموديل</th>";
                }if (isset($_POST["C_Serial_NO"])) {
                    $attributes[] = "Serial_NO";
                    $table_header = $table_header . "<th>المسلسل</th>";
                }if (isset($_POST["C_Screen_NO"])) {
                    $attributes[] = "Screen_NO";
                    $table_header = $table_header . "<th>رقم الشاشة</th>";
                }if (isset($_POST["C_Practice_NO"])) {
                    $attributes[] = "Practice_NO";
                    $table_header = $table_header . "<th>رقم الممارسة</th>";
                }if (isset($_POST["C_Input_Date"])) {
                    $attributes[] = "Input_Date";
                    $table_header = $table_header . "<th>تاريخ التوريد</th>";
                }if (isset($_POST["C_NO_1_Store"])) {
                    $attributes[] = "NO_1_Store";
                    $table_header = $table_header . "<th>رقم 1 مخازن</th>";
                }if (isset($_POST["C_NO_2_Store"])) {
                    $attributes[] = "NO_2_Store";
                    $table_header = $table_header . "<th>رقم2 مخازن</th>";
                }if (isset($_POST["C_Input_PDF"])) {
                    $attributes[] = "Input_PDF";
                    $table_header = $table_header . "<th>تفصيلي</th>";
                }if (isset($_POST["C_Maintainance_CO_ID"])) {
                    $attributes[] = "COALESCE(Maintainance_CO_NM, 'غير محدد') AS Maintainance_CO_NM";
                    $table_header = $table_header . "<th>شركة الصيانة</th>";
                }
                if (isset($_POST["C_Dir1_ID"])) {
                    $attributes[] = "device.Dir1_ID AS Dir1_ID";
                    $table_header = $table_header . "<th>الجهة الرئيسية</th>";
                }if (isset($_POST["C_Dir2_ID"])) {
                    $attributes[] = "device.Dir2_ID AS Dir2_ID";
                    $table_header = $table_header . "<th>الجهة الفرعية</th>";
                }
                if (isset($_POST["C_Notes"])) {
                    $attributes[] = deviceNotesSummarySql() . " AS Device_Notes";
                    $table_header = $table_header . "<th>ملاحظات</th>";
                }
                if (isset($_POST["C_Output_Date"])) {
                    $attributes[] = "output.Output_Date";
                    $table_header = $table_header . "<th>تاريخ الصرف</th>";
                    $needsOutputJoin = true;
                }
                if (isset($_POST["C_OUT_NO_1_Store"])) {
                    $attributes[] = "output.OUT_NO_1_Store";
                    $table_header = $table_header . "<th>رقم 1 مخازن مصروف</th>";
                    $needsOutputJoin = true;
                }if (isset($_POST["C_OUT_NO_2_Store"])) {
                    $attributes[] = "output.OUT_NO_2_Store";
                    $table_header = $table_header . "<th>رقم2 مخازن مصروف</th>";
                    $needsOutputJoin = true;
                }if (isset($_POST["C_Output_PDF"])) {
                    $attributes[] = "Output_PDF";
                    $table_header = $table_header . "<th>تفصيلي(سند الصرف)</th>";
                    $needsOutputJoin = true;
                }
                if (isset($_POST["C_Edit"])) {
                    $attributes[] = "Dir_ID";
                    $table_header = $table_header . "<th>تعديل</th>";
                }
//                echo '<pre>';
//                print_r($_POST);
//                echo '<pre>';
// =======================================================================================================
// =======================================================================================================
                $table_displayed = $_POST["display_table"];
                $deviceScopeClause = " AND device_type.item_scope = 'device' AND device_model.item_scope = 'device'";
                $deviceTypeScopeClause = " AND device_type.item_scope = 'device'";
                if ($table_displayed == "1") {  //عهدة الجهات الفرعية (تفصيلي)                  
                    if (isset($Dir1_ID) && isset($Dir2_ID)) {
                        echo '<table  border="3" align="CENTER" width=50%><tr><td><b>' . 'الجهة الرئيسية' . '</td><td>' . getName("dir1_output", "Dir1_NM", "Dir1_ID", $Dir1_ID) . '</t>';
                        echo '<td><b>' . 'الجهة الفرعية ' . '</td><td>' . getName("dir2_output", "Dir2_NM", "Dir2_ID", $Dir2_ID) . '</td></tr></table><br>';

                        $sql = " SELECT device.Device_ID,Output_Date,Type_NM,Model_NM,Serial_NO FROM device  NATURAL JOIN output NATURAL JOIN device_type join device_model on device.Model_ID=device_model.Model_ID WHERE  state= 1 AND $Condition $deviceScopeClause order by Output_Date ASC";
                        echo '<p align="center"> <FONT FACE="arial" SIZE="6" ><B>' . $report_title . '</B></FONT></p>';
                        display_dir2_3ohda_detail_able($sql);
                        $sql = " SELECT Type_NM,count(Type_NM) FROM device NATURAL JOIN output NATURAL JOIN device_type WHERE state= 1 AND $Condition $deviceTypeScopeClause GROUP by Type_NM  order by Output_Date ASC";
                        displayTotalTable($sql);
                    } else {
                        die('برجاء تحديد الجهة المراد البحث عنها');
                    }
                } elseif ($table_displayed == "2") {  //يومية مخزن تفصيلي للأجهزة فقط
                    $sql = "select Device_ID,Dir_NM,Type_NM,Model_NM,Serial_NO,Practice_NO,Input_Date,NO_1_Store,NO_2_Store,Input_PDF," . deviceNotesSummarySql() . " AS Device_Notes from device NATURAL JOIN input_dir NATURAL JOIN device_type join device_model on device.Model_ID=device_model.Model_ID WHERE state=0 AND $Condition $deviceScopeClause ORDER BY (SELECT report_dir2.Dir2_NM FROM dir2_output AS report_dir2 WHERE report_dir2.Dir2_ID=device.Dir2_ID AND report_dir2.Dir1_ID=device.Dir1_ID LIMIT 1) ASC, device.Input_Date ASC ";
                    echo '<p align="center"> <FONT FACE="arial" SIZE="6" ><B>' . $report_title . '</B></FONT></p>';
                    displayDeviceTable($sql);
                    $sql = "select Type_NM,COUNT(Type_NM) from device NATURAL JOIN input_dir NATURAL JOIN device_type WHERE state=0 AND $Condition $deviceTypeScopeClause GROUP by Type_NM";
                    displayTotalTable($sql);
                } elseif ($table_displayed == "3" || $table_displayed == "10") {  //تقرير تفصيليى برصيد صنف  
                    if (isset($Dir_ID) && isset($Type_ID) && isset($Model_ID)) {
                        echo '<table  border="3" ALIGN="center"><tr><td COLSPAN="2" ><b>' . "جهة التوريد" . '</td><td COLSPAN="2">' . getName("input_dir", "Dir_NM", "Dir_ID", $Dir_ID) . '</td></tr>';
                        echo '<tr><td><b>' . "الفئة" . '</td><td>' . getName("device_type", "Type_NM", "Type_ID", $Type_ID) . '</td>';
                        echo '<td ><b>' . "الموديل" . '</td><td>' . getName("device_model", "Model_NM", "Model_ID", $Model_ID) . '</td></tr></table><br>';
                        echo '<p align="center"> <FONT FACE="arial" SIZE="6" ><B>' . $report_title . '</B></FONT></p>';
                        if ($table_displayed == "3") {

                            $col3 = '';
                            $attr3 = '';
                            if ($Type_ID == 5) {
                                $col3 = "<th>رقم الشاشة</th>";
                                $attr3 = "Screen_NO,";
                            }
                            $sql = "select Device_ID,Serial_NO," . $attr3 . "Dir1_NM,Dir2_NM from device NATURAL JOIN dir1_output join dir2_output on device.Dir2_ID=dir2_output.Dir2_ID join device_type on device.Type_ID=device_type.Type_ID WHERE state!=3 AND $Condition $deviceTypeScopeClause ";
                            echo '<form><table border="3" width=100%><thead><tr><th>مسلسل</th><th>رقم الجهاز</th>' . $col3 . '<th>الجهة الرئيسية</th><th>الجهة الفرعية</th></tr></thead>';
                            display_dir_3ohda_Table($sql);
                        } else {      //تتبع صنف
                            $sql = "SELECT Input_Date FROM device WHERE state!=3 AND $Condition GROUP BY Input_Date";
                            display_follow_model($sql, $Condition);
                        }
                    } else {
                        die('برجاء تحديد جهة التوريد والفئة والموديل');
                    }
                } elseif ($table_displayed == "4") { //يومية مخزن عددية للأجهزة فقط
                    $baseCondition = "state=0 AND $Condition";
                    $sql = "SELECT device.Type_ID,Type_NM,COUNT(Model_ID) FROM device NATURAL JOIN device_type WHERE $baseCondition AND device_type.item_scope = 'device' GROUP BY Type_ID ORDER BY Input_Date ASC";
                    display_num_store($sql, "$baseCondition AND device_model.item_scope = 'device'");
                } elseif ($table_displayed == "5" || $table_displayed == "6") {   //استعلام شامل للأجهزة فقط
                    $order_attr="device.Input_Date";
                    $attr_displayed = $attributes[0];
                    for ($i = 1; $i < count($attributes); $i++) {
                        $attr_displayed = $attr_displayed . "," . $attributes[$i];
                    }
                    if ($needsOutputJoin) {
                        // search for output devices only (or when output filters/columns are used)
                        $table = "device JOIN output USING (Device_ID) NATURAL JOIN input_dir NATURAL JOIN device_type LEFT JOIN maintainance_co ON device.Maintainance_CO_ID=maintainance_co.Maintainance_CO_ID JOIN device_model on device.Model_ID=device_model.Model_ID ";
                         $order_attr="output.Output_Date";
                    } else {
                        $table = "device NATURAL JOIN input_dir NATURAL JOIN device_type LEFT JOIN maintainance_co ON device.Maintainance_CO_ID=maintainance_co.Maintainance_CO_ID JOIN device_model on device.Model_ID=device_model.Model_ID";
                    }
                    $Condition = $Condition . " AND state!=3 AND device_type.item_scope = 'device' AND device_model.item_scope = 'device'";
                    $sql = "select $attr_displayed from $table WHERE $Condition order by (SELECT report_dir2.Dir2_NM FROM dir2_output AS report_dir2 WHERE report_dir2.Dir2_ID=device.Dir2_ID AND report_dir2.Dir1_ID=device.Dir1_ID LIMIT 1) ASC, $order_attr "; //display all results in device table   (all_input_devices)  
                    echo '<p align="center"> <FONT FACE="arial" SIZE="6" ><B>' . $report_title . '</B></FONT></p>';

                    if ($table_displayed == "5") {  //استعلام شامل تفصيلى
                        displayALL($sql, $table_header, $attributes);
                        $sql = "select Type_NM,COUNT(Type_NM) from $table WHERE $Condition  GROUP by Type_NM order by $order_attr ";
                        displayTotalTable($sql);
                    } else { //استعلام شامل عددي
                        displayTotalTable2($table, $Condition);
                    }
                } elseif ($table_displayed == "7") {  //عهدة الادارات العامة  (عددى)
                    if (isset($Dir1_ID)) {
                        $sql = "SELECT device.Dir2_ID,Dir2_NM,COUNT(Device_ID) FROM device INNER JOIN dir2_output ON dir2_output.Dir2_ID = device.Dir2_ID INNER JOIN device_type ON device.Type_ID = device_type.Type_ID WHERE device.Dir1_ID =$Dir1_ID and state=1 AND device_type.item_scope = 'device' GROUP by device.Dir2_ID";
                        display_Device_num_3ohda_Table($sql, $Dir1_ID);
                    } else {
                        die('برجاء تحديد الجهة المراد البحث عنها');
                    }
                } elseif ($table_displayed == "8") {  //عهدة الادارات العامة  (تفصيلى)                  
                    if (isset($Dir1_ID)) {
                        $sql = " SELECT device.Dir2_ID,Dir2_NM FROM device INNER JOIN dir2_output ON device.Dir2_ID = dir2_output.Dir2_ID INNER JOIN device_type ON device.Type_ID = device_type.Type_ID WHERE device.Dir1_ID =$Dir1_ID and state=1 AND device_type.item_scope = 'device' GROUP by device.Dir2_ID";
                        display_Device_details_3ohda_Table($sql, $Dir1_ID);
                    } else {
                        die('برجاء تحديد الجهة المراد البحث عنها');
                    }
                } elseif ($table_displayed == "9") { //استعلام حصري للفئات (أجهزة فقط)
                    $Condition = $Condition . " AND state!=3 AND device_model.item_scope = 'device' AND device_type.item_scope = 'device'";

                    if ($needsOutputJoin) {
                        // search for output devices only
                        $table = "device JOIN output USING (Device_ID) join device_type on device.Type_ID=device_type.Type_ID join device_model on device.Model_ID=device_model.Model_ID ";
                    } else {
                        $table = "device join device_type on device.Type_ID=device_type.Type_ID join device_model on device.Model_ID=device_model.Model_ID";
                    }

                    $sql = "select device.Model_ID,Model_NM,COUNT(Model_NM) from $table WHERE $Condition  GROUP by Model_NM order by Device_ID ";
                    display_count_of_models($sql);
                }
            }
//  =================================================================================
            ?>

            <br>
            <p style="position : relative;left : 0px;font-family:arial;font-size: 18px;"> <?php echo date("Y-m-d"); ?> </p>  

            <br>
            <h2 style="position : relative;left : -500px">   عميد / </h2>   
            <h2 style="position : relative;left : -600px">   أحمد بهاء الدين   </h2>   
            <h2 style="position : relative;left : -610px"> مدير ادارة تكنولوجيا المعلومات</h2>
            <br>

        <?php }
        ?>
        <footer id="pageFooter">
            <p align = "center" >جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى 2025 &copy;
            </p>
        </footer>
    <script src="../../../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>
</html>                