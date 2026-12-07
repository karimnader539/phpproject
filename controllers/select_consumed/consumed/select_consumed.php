<!DOCTYPE html>

<?php
$report_title = "جدول المستهلك";
if (!empty($_POST['report_title'])) {
    $report_title = $_POST['report_title'];
}

header("Cache-control: no cashe");
session_cache_limiter('private_no_expire');
session_start();
$userState = $_SESSION['3ohda_userstate'];
?>

<html>
    <head>
        <title><?php echo $report_title; ?></title>
        <link href="../../../config/_css/select_consumed.css?v=20261201_v5" rel="stylesheet" media="screen">
        <style type = "text/css">
            td,th{
                font-family:"Roboto",sans-serif;                 
                margin: 0 0 5px;               
                padding: 4px;
                box-sizing: border-box;
                font-size: 14px;
                text-align: center;
            }
            table{
                border-collapse: collapse;
                border-bottom: #000;
            }
            tr{
                border: 3px solid #000;
            }     
        </style>
    </head>

    <body  dir="rtl">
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
                <nav  class="main-nav">
                    <ul>
                        <li><a href="../../../index.php" >الصفحة الرئيسية</a></li>
                        <li><a href="consumed.php" class="current">الاستعلامات</a></li>
                        <li><a href="../../../views/logout.php" style="position: absolute;left: 25px;" >تسجيل الخروج</a></li>
                    </ul>
                </nav>
            </header>
            <!--=======================================================================================================-->

            <?php
            require_once "../../../config/connect.php";
            require_once "../../../config/used_functions.php";
            $debugConsumedQueries = isset($_POST['debug'])
                && $_POST['debug'] === '1'
                && isset($_SERVER['REMOTE_ADDR'])
                && in_array($_SERVER['REMOTE_ADDR'], array('127.0.0.1', '::1'), true);

            $j = "0";
            $Condition = "";

            function compDate($Date_BF, $Date_AF, $dateAttr) {
                if (!empty($Date_BF) && empty($Date_AF)) {
                    $Date_BF = "'" . $Date_BF . "'";
                    addCond($dateAttr, $Date_BF, '<=');
                } elseif (!empty($Date_AF) && empty($Date_BF)) {
                    $Date_AF = "'" . $Date_AF . "'";
                    addCond($dateAttr, $Date_AF, '>=');
                } elseif (!empty($Date_AF) && !empty($Date_BF)) {
                    $Date_BF = "'" . $Date_BF . "'";
                    $Date_AF = "'" . $Date_AF . "'";
                    addCond($dateAttr, $Date_BF, '<=');
                    addCond($dateAttr, $Date_AF, '>=');
                }
            }

            function addCond($keyAttr, $Keyvalue, $op = '=') {
                if ($GLOBALS['j'] == 0) {
                    $GLOBALS['Condition'] = "$keyAttr $op $Keyvalue ";
                } else {
                    $GLOBALS['Condition'] = $GLOBALS['Condition'] . " and $keyAttr $op $Keyvalue ";
                }
                $GLOBALS['j'] ++;
            }

// ===============================================================================================

            if (isset($_POST['Submit_All'])) {
                $GLOBALS['Condition'] = '1';


                if (!empty($_POST['Dir_NM'])) {
                    $Dir_ID = getID("input_dir", "Dir_ID", "Dir_NM", $_POST['Dir_NM']);
                    addCond('consumed_device.Dir_ID', $Dir_ID);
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
                    addCond('Practice_NO', $Practice_NO);
                }
                if (isset($_POST['select_date']) && isset($_POST['display_type']) && $_POST['display_type'] == 1) {
                    if ($_POST['select_date'] == "date_equal") {
                        $Input_Date = isset($_POST['Input_Date']) ? trim(filter_var($_POST['Input_Date'], FILTER_SANITIZE_STRING)) : '';
                        if ($Input_Date !== '') {
                            addCond('consumed_device.Input_Date', "'" . $Input_Date . "'");
                        }
                    } elseif ($_POST['select_date'] == "date_ between") {
                        $Input_Date_BF = isset($_POST['Input_Date_BF']) ? trim(filter_var($_POST['Input_Date_BF'], FILTER_SANITIZE_STRING)) : '';
                        $Input_Date_AF = isset($_POST['Input_Date_AF']) ? trim(filter_var($_POST['Input_Date_AF'], FILTER_SANITIZE_STRING)) : '';
                        compDate($Input_Date_BF, $Input_Date_AF, 'consumed_device.Input_Date');
                    }
                }
//================================================================================

                if (!empty($_POST['OUT_NO_1_Store'])) {
                    $OUT_NO_1_Store = filter_var($_POST['OUT_NO_1_Store'], FILTER_SANITIZE_STRING);
                    addCond('OUT_NO_1_Store', $OUT_NO_1_Store);
                }
                if (!empty($_POST['OUT_NO_2_Store'])) {
                    $OUT_NO_2_Store = filter_var($_POST['OUT_NO_2_Store'], FILTER_SANITIZE_STRING);
                    addCond('OUT_NO_2_Store', $OUT_NO_2_Store);
                }

                if (!empty($_POST['Dir1_ID'])) {
                    $Dir1_ID = $_POST['Dir1_ID'];
                    addCond('consumed_output.Dir1_ID', $Dir1_ID);

                    if (!empty($_POST['Dir2_NM'])) {
                        $Dir2_NM = $_POST['Dir2_NM'];
                        $Dir2_ID = return_dir2_ID($Dir2_NM, $Dir1_ID);
                        addCond('consumed_output.Dir2_ID', $Dir2_ID);
                    }
                }

                if (isset($_POST['select_date2']) && isset($_POST['display_type']) && $_POST['display_type'] == 2) {
                    if ($_POST['select_date2'] == "date_equal") {
                        $Output_Date = isset($_POST['Output_Date']) ? trim(filter_var($_POST['Output_Date'], FILTER_SANITIZE_STRING)) : '';
                        if ($Output_Date !== '') {
                            addCond('consumed_output.Output_Date', "'" . $Output_Date . "'");
                        }
                    } elseif ($_POST['select_date2'] == "date_ between") {
                        $Output_Date_BF = isset($_POST['Output_Date_BF']) ? trim(filter_var($_POST['Output_Date_BF'], FILTER_SANITIZE_STRING)) : '';
                        $Output_Date_AF = isset($_POST['Output_Date_AF']) ? trim(filter_var($_POST['Output_Date_AF'], FILTER_SANITIZE_STRING)) : '';
                        compDate($Output_Date_BF, $Output_Date_AF, 'consumed_output.Output_Date');
                    }
                }

                echo '<p align="center"> <FONT FACE="arial" SIZE="6" ><B>' . $report_title . '</B></FONT></p>';

                if ($_POST["display_type"] == 1) { // توريد
                    if (!empty($_POST['Type_ID'])) {
                        $Type_ID = intval($_POST['Type_ID']);
                        if (!isAllowedConsumedDeviceType($Type_ID, false)) {
                            http_response_code(400);
                            die("الفئة المختارة غير متاحة للمستهلك.");
                        }
                        addCond('consumed_device.Type_ID', $Type_ID);

                        if (!empty($_POST['Model_NM'])) {
                            $Model_NM = $_POST['Model_NM'];
                            $Model_ID = return_Consumed_Model_ID($Model_NM, $Type_ID);
                            addCond('consumed_device.Model_ID', $Model_ID);
                        }
                    }
                    $sql = "SELECT consumed_device.Device_ID, input_dir.Dir_NM, device_type.Type_NM,
                        device_model.Model_NM, consumed_device.Quantity, consumed_device.Practice_NO,
                        consumed_device.Input_Date, consumed_device.NO_1_Store,
                        consumed_device.NO_2_Store, consumed_device.Input_PDF
                        FROM consumed_device
                        JOIN input_dir ON consumed_device.Dir_ID = input_dir.Dir_ID
                        JOIN device_type ON consumed_device.Type_ID = device_type.Type_ID
                        JOIN device_model ON consumed_device.Model_ID = device_model.Model_ID
                        WHERE $Condition
                        ORDER BY consumed_device.Input_Date";
                    display_CONSUMED_DEVICE_Table($sql);

                    $sql = "SELECT device_type.Type_NM, SUM(consumed_device.Quantity)
                        FROM consumed_device
                        JOIN device_type ON consumed_device.Type_ID = device_type.Type_ID
                        WHERE $Condition
                        GROUP BY device_type.Type_NM";
                    displayTotalTable($sql);
                } elseif ($_POST["display_type"] == 2) { // منصرف
                    if (!empty($_POST['Type_ID'])) {
                        $Type_ID = intval($_POST['Type_ID']);
                        if (!isAllowedConsumedDeviceType($Type_ID, false)) {
                            http_response_code(400);
                            die("الفئة المختارة غير متاحة للمستهلك.");
                        }
                        addCond('consumed_output.Type_ID', $Type_ID);

                        if (!empty($_POST['Model_NM'])) {
                            $Model_NM = $_POST['Model_NM'];
                            $Model_ID = return_Consumed_Model_ID($Model_NM, $Type_ID);
                            addCond('consumed_output.Model_ID', $Model_ID);
                        }
                    }
                    $sql = "SELECT consumed_output.Output_ID, dir1_output.Dir1_NM, dir2_output.Dir2_NM,
                        device_type.Type_NM, device_model.Model_NM, consumed_output.Quantity_Output,
                        consumed_output.Output_Date, consumed_output.OUT_NO_1_Store,
                        consumed_output.OUT_NO_2_Store, consumed_output.Output_PDF
                        FROM consumed_output
                        JOIN dir1_output ON consumed_output.Dir1_ID = dir1_output.Dir1_ID
                        JOIN dir2_output ON consumed_output.Dir2_ID = dir2_output.Dir2_ID
                        JOIN device_type ON consumed_output.Type_ID = device_type.Type_ID
                        JOIN device_model ON consumed_output.Model_ID = device_model.Model_ID
                        WHERE $Condition
                        ORDER BY consumed_output.Output_Date, consumed_output.OUT_NO_2_Store";
                    display_CONSUMED_output_Table($sql);

                    $sql = "SELECT device_type.Type_NM, SUM(consumed_output.Quantity_Output)
                        FROM consumed_output
                        JOIN device_type ON consumed_output.Type_ID = device_type.Type_ID
                        WHERE $Condition
                        GROUP BY device_type.Type_NM";
                    displayTotalTable($sql);
                } elseif ($_POST["display_type"] == 3) { // رصيد مخزن المستهلكات
                    $storeWhere = array("1=1");
                    $includeZero = isset($_POST["include_zero"]) && $_POST["include_zero"] == "1";
                    if (!$includeZero) {
                        $storeWhere[] = "consumed_store.Quantity != 0";
                    }
                    if (!empty($_POST['Type_ID'])) {
                        $Type_ID = intval($_POST['Type_ID']);
                        if (!isAllowedConsumedDeviceType($Type_ID, false)) {
                            http_response_code(400);
                            die("الفئة المختارة غير متاحة للمستهلك.");
                        }
                        $storeWhere[] = "consumed_store.Type_ID = $Type_ID";
                        if (!empty($_POST['Model_NM'])) {
                            $Model_ID = return_Consumed_Model_ID($_POST['Model_NM'], $Type_ID);
                            $storeWhere[] = "consumed_store.Model_ID = " . intval($Model_ID);
                        }
                    }
                    $storeWhereSql = implode(" AND ", $storeWhere);
                    $sql = "SELECT consumed_store.Consumed_Device_ID, device_type.Type_NM, device_model.Model_NM, consumed_store.Quantity, consumed_store.Unit
                            FROM consumed_store
                            JOIN device_type ON consumed_store.Type_ID = device_type.Type_ID
                            JOIN device_model ON consumed_store.Model_ID = device_model.Model_ID
                            WHERE $storeWhereSql
                            ORDER BY device_type.Type_NM ASC, device_model.Model_NM ASC";
                    echo '<p align="center"><FONT FACE="arial" SIZE="6"><B>مخزن المستهلكات</B></FONT></p>';
                    display_consumed_store_Table($sql);

                    $sql = "SELECT device_type.Type_NM, SUM(consumed_store.Quantity)
                            FROM consumed_store
                            JOIN device_type ON consumed_store.Type_ID = device_type.Type_ID
                            WHERE $storeWhereSql
                            GROUP BY device_type.Type_NM";
                    displayTotalTable($sql);
                } elseif ($_POST["display_type"] == 4) { // عهدة المستهلكات للضباط والجهات
                    $out2Where = array("1=1");
                    $dir3ohdaWhere = array("consumed_dir_3ohda.Quantity > 0");
                    if (!empty($_POST['Type_ID'])) {
                        $Type_ID = intval($_POST['Type_ID']);
                        if (!isAllowedConsumedDeviceType($Type_ID, false)) {
                            http_response_code(400);
                            die("الفئة المختارة غير متاحة للمستهلك.");
                        }
                        $out2Where[] = "consumed_output2.Type_ID = $Type_ID";
                        $dir3ohdaWhere[] = "consumed_dir_3ohda.Type_ID = $Type_ID";
                        if (!empty($_POST['Model_NM'])) {
                            $Model_ID = intval(return_Consumed_Model_ID($_POST['Model_NM'], $Type_ID));
                            $out2Where[] = "consumed_output2.Model_ID = $Model_ID";
                            $dir3ohdaWhere[] = "consumed_dir_3ohda.Model_ID = $Model_ID";
                        }
                    }
                    if (!empty($_POST['Dir1_ID'])) {
                        $cDir1 = intval($_POST['Dir1_ID']);
                        $out2Where[] = "out2_receiver.Dir1_ID = $cDir1";
                        $dir3ohdaWhere[] = "consumed_dir_3ohda.Dir1_ID = $cDir1";
                        if (!empty($_POST['Dir2_NM'])) {
                            $cDir2 = intval(return_dir2_ID($_POST['Dir2_NM'], $cDir1));
                            $out2Where[] = "out2_receiver.Dir2_ID = $cDir2";
                            $dir3ohdaWhere[] = "consumed_dir_3ohda.Dir2_ID = $cDir2";
                        }
                    }

                    $sqlOut2 = "SELECT consumed_output2.output_2_ID, device_type.Type_NM, device_model.Model_NM, consumed_output2.Quantity, consumed_output2.OUT_2_DT, consumed_output2.OUT_2_PDF
                                FROM consumed_output2
                                JOIN out2_receiver ON consumed_output2.out2_receiver_ID = out2_receiver.out2_receiver_ID
                                JOIN device_type ON consumed_output2.Type_ID = device_type.Type_ID
                                JOIN device_model ON consumed_output2.Model_ID = device_model.Model_ID
                                WHERE " . implode(" AND ", $out2Where) . "
                                ORDER BY consumed_output2.OUT_2_DT DESC";
                    echo '<h2 align="center">بيان عهدة المستهلكات المسلمة للضباط (صرف ثاني)</h2>';
                    display_consumed_3ohda_table($sqlOut2);

                    $sqlDir3 = "SELECT consumed_dir_3ohda.consumed_dir_3ohda_ID, dir1_output.Dir1_NM, dir2_output.Dir2_NM, device_type.Type_NM, device_model.Model_NM, consumed_dir_3ohda.Quantity
                                FROM consumed_dir_3ohda
                                JOIN dir1_output ON consumed_dir_3ohda.Dir1_ID = dir1_output.Dir1_ID
                                JOIN dir2_output ON consumed_dir_3ohda.Dir2_ID = dir2_output.Dir2_ID
                                JOIN device_type ON consumed_dir_3ohda.Type_ID = device_type.Type_ID
                                JOIN device_model ON consumed_dir_3ohda.Model_ID = device_model.Model_ID
                                WHERE " . implode(" AND ", $dir3ohdaWhere) . "
                                ORDER BY dir1_output.Dir1_NM ASC, dir2_output.Dir2_NM ASC";
                    $dir3Res = mysql_query($sqlDir3);
                    if (!$dir3Res) {
                        die("Database access failed: " . mysql_error());
                    }
                    echo '<h2 align="center">رصيد عهدة المستهلكات بالجهات</h2>';
                    echo '<table border="3" width="100%"><thead><tr><th>مسلسل</th><th>الجهة الرئيسية</th><th>الجهة الفرعية</th><th>الفئة</th><th>الموديل</th><th>الكمية</th></tr></thead><tbody>';
                    $idx = 1;
                    while ($d3 = mysql_fetch_row($dir3Res)) {
                        echo '<tr><td>' . $idx . '</td><td>' . htmlspecialchars($d3[1], ENT_QUOTES, 'UTF-8') . '</td><td>' . htmlspecialchars($d3[2], ENT_QUOTES, 'UTF-8') . '</td><td>' . htmlspecialchars($d3[3], ENT_QUOTES, 'UTF-8') . '</td><td>' . htmlspecialchars($d3[4], ENT_QUOTES, 'UTF-8') . '</td><td>' . (int) $d3[5] . '</td></tr>';
                        $idx++;
                    }
                    echo '</tbody></table>';
                }
            }
            ?>

            <p style="position : relative ; left : 0px; font-family:'Roboto',sans-serif; font-size: 14px;"> <?php echo date("Y-m-d"); ?> </p>  

            <br>
            <h2 style="position : relative ; left : -890px">   عميد / </h2>   
            <h2 style="position : relative ; left : -950px"> أحمد بهاء الدين </h2>   
            <h2 style="position : relative ; left : -860px"> مدير ادارة تكنولوجيا المعلومات</h2>
            <br>
        <?php }
        ?>
        <footer id="pageFooter">

            <p class="topLink"><a href="#mainHeader">أعلى الصفحة</a></p>         
            <p  align="center" >جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى  2025 &copy;</p> 

        </footer>
    <script src="../../../config/enterprise_shell.js?v=20261201_v5" defer></script>
</body>
</html>