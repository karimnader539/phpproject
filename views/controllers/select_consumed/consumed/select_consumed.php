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
        <link href="../../../config/_css/select_consumed.css" rel="stylesheet" media="screen">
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
                if (isset($_POST['select_date'])) {
                    if ($_POST['select_date'] == "date_equal") {
                        $Input_Date = filter_var($_POST['Input_Date'], FILTER_SANITIZE_STRING);
                        addCond('Input_Date', "'" . $Input_Date . "'");
                    } elseif ($_POST['select_date'] == "date_ between") {
                        $Input_Date_BF = filter_var($_POST['Input_Date_BF'], FILTER_SANITIZE_STRING);
                        $Input_Date_AF = filter_var($_POST['Input_Date_AF'], FILTER_SANITIZE_STRING);
                        compDate($Input_Date_BF, $Input_Date_AF, 'Input_Date');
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

                if (isset($_POST['select_date2'])) {
                    if ($_POST['select_date2'] == "date_equal") {
                        $Output_Date = filter_var($_POST['Output_Date'], FILTER_SANITIZE_STRING);
                        addCond('Output_Date', "'" . $Output_Date . "'");
                    } elseif ($_POST['select_date2'] == "date_ between") {
                        $Output_Date_BF = filter_var($_POST['Output_Date_BF'], FILTER_SANITIZE_STRING);
                        $Output_Date_AF = filter_var($_POST['Output_Date_AF'], FILTER_SANITIZE_STRING);
                        compDate($Output_Date_BF, $Output_Date_AF, 'Output_Date');
                    }
                }

                echo '<p align="center"> <FONT FACE="arial" SIZE="6" ><B>' . $report_title . '</B></FONT></p>';

                if ($_POST["display_type"] == 1) { // توريد
                    if (!empty($_POST['Type_ID'])) {
                    $Type_ID = $_POST['Type_ID'];
                    addCond('consumed_device.Type_ID', $Type_ID);

                    if (!empty($_POST['Model_NM'])) {
                        $Model_NM = $_POST['Model_NM'];
                        $Model_ID = return_Model_ID($Model_NM, $Type_ID);
                        addCond('consumed_device.Model_ID', $Model_ID);
                    }
                }
                    $JOIN = "NATURAL JOIN input_dir NATURAL JOIN device_type join device_model on consumed_device.Model_ID=device_model.Model_ID";
                    $sql = "select Device_ID,Dir_NM,Type_NM,Model_NM,Quantity,Practice_NO,Input_Date,NO_1_Store,NO_2_Store,Input_PDF from consumed_device $JOIN WHERE $Condition order by Input_Date";
                    display_CONSUMED_DEVICE_Table($sql);

                    $sql = "select Type_NM,SUM(Quantity) from consumed_device NATURAL JOIN device_type WHERE $Condition GROUP by Type_NM";
                    displayTotalTable($sql);
                } elseif ($_POST["display_type"] == 2) 
                { // منصرف
                    if (!empty($_POST['Type_ID'])) {
                        $Type_ID = $_POST['Type_ID'];
                        addCond('consumed_output.Type_ID', $Type_ID);

                        if (!empty($_POST['Model_NM'])) {
                            $Model_NM = $_POST['Model_NM'];
                            $Model_ID = return_Model_ID($Model_NM, $Type_ID);
                            addCond('consumed_output.Model_ID', $Model_ID);
                        }
                    }
                    $JOIN = "NATURAL JOIN dir1_output join dir2_output on consumed_output.Dir2_ID=dir2_output.Dir2_ID NATURAL JOIN device_type join device_model on consumed_output.Model_ID=device_model.Model_ID";
                    $sql = "select Output_ID,Dir1_NM,Dir2_NM,Type_NM,Model_NM,Quantity_Output,Output_Date,OUT_NO_1_Store,OUT_NO_2_Store,Output_PDF from consumed_output $JOIN WHERE $Condition order by Output_Date,OUT_NO_2_Store";
                    display_CONSUMED_output_Table($sql);

                    $sql = "select Type_NM,SUM(Quantity_Output) from consumed_output NATURAL JOIN device_type WHERE $Condition GROUP by Type_NM";
                    displayTotalTable($sql);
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
    </body>
</html>