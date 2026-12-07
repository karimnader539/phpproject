<!DOCTYPE html>
<html>
    <head>
        <title></title>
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

    <body dir="rtl">
        <header id="mainHeader">
            <img src="../../../config/_images/لوجو ألوان جديد.png" alt="شعار الأمن المركزي" class="main-logo">
            <p style=" font-size : 25pt; color : #2c56ba "><b>قطاع الأمن المركزى</b></p>
            <p style=" font-size : 15pt; padding-right: 20px">الادارة العامة للأمانة القطاع </p>
            <p style=" font-size : 15pt; padding-right: 20px"> ادارة تكنولوجيا المعلومات</p>
            <?php
            session_start();
            $userState = $_SESSION['3ohda_userstate'];

            if ($_SERVER['REQUEST_METHOD'] != "POST") {
                echo '</header>';
                echo "<h1 align='center'>لا يمكن الدخول الى هذه الصفحة مباشرة</h1>";
                echo "<p align='center'>you can't access this page directly</p>";
            } else {
                ?>
                <nav class="main-nav">
                    <ul>
                        <li><a href="../../../index.php" >الصفحة الرئيسية</a></li>
                        <li><a href="back_device.php" class="current">الاستعلامات</a></li>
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

                if (!empty($_POST['Serial_NO'])) {
                    $Serial_NO = "'%" . filter_var($_POST['Serial_NO'], FILTER_SANITIZE_STRING) . "%'";
                    addCond('Serial_NO', $Serial_NO, "like");
                }
                if (!empty($_POST['NO_8_Store'])) {
                    $NO_8_Store = "'%" . filter_var($_POST['NO_8_Store'], FILTER_SANITIZE_STRING) . "%'";
                    addCond('NO_8_Store', $NO_8_Store, "like");
                }
                if (!empty($_POST['Type_ID'])) {
                    $Type_ID = intval($_POST['Type_ID']);
                    if (!isAllowedDeviceType($Type_ID, false)) {
                        http_response_code(400);
                        die("الفئة المختارة غير تابعة لمنظومة الأجهزة.");
                    }
                    addCond('device.Type_ID', $Type_ID);
                }
                if (!empty($_POST['Dir1_ID'])) {
                    $Back_Dir1_ID = $_POST['Dir1_ID'];
                    addCond('Back_Dir1_ID', $Back_Dir1_ID);
                    if (!empty($_POST['Dir2_NM'])) {
                        $Back_Dir2_NM = $_POST['Dir2_NM'];
                        $Back_Dir2_ID = return_dir2_ID($Back_Dir2_NM, $Back_Dir1_ID);
                        addCond('Back_Dir2_ID', $Back_Dir2_ID);
                    }
                }
                if (!empty($_POST['Model_NM'])) {
                    $Model_NM = $_POST['Model_NM'];
                    $Model_ID = return_Device_Model_ID($Model_NM, $Type_ID);
                    addCond('device.Model_ID', $Model_ID);
                }
                $selectDate = isset($_POST['select_date']) ? $_POST['select_date'] : '';
                if ($selectDate == "date_equal") {
                    $Back_DT = filter_var(isset($_POST['Input_Date']) ? $_POST['Input_Date'] : '', FILTER_SANITIZE_STRING);
                    addCond('Back_DT', "'" . $Back_DT . "'");
                } elseif ($selectDate == "date_ between") {
                    $Back_DT_BF = filter_var($_POST['Input_Date_BF'], FILTER_SANITIZE_STRING);
                    $Back_DT_AF = filter_var($_POST['Input_Date_AF'], FILTER_SANITIZE_STRING);
                    compDate($Back_DT_BF, $Back_DT_AF, 'Back_DT');
                }

//                echo '<pre>';
//                print_r($_POST);
//                echo '<pre>';

                $attr = "back_process.Back_Process_ID,back_process.NO_8_Store,back_process.Back_DT,device_type.Type_NM,device_model.Model_NM,device.Serial_NO,dir1_output.Dir1_NM,dir2_output.Dir2_NM,back_process.Back_PDF,back_process.Notes";
                $table = "back_process
                    JOIN device ON back_process.Device_ID=device.Device_ID
                    JOIN device_type ON device.Type_ID=device_type.Type_ID
                    JOIN dir1_output ON back_process.Back_Dir1_ID=dir1_output.Dir1_ID
                    JOIN dir2_output ON back_process.Back_Dir2_ID=dir2_output.Dir2_ID
                    JOIN device_model ON device.Model_ID=device_model.Model_ID";
                $sql = "select $attr from $table WHERE device_type.item_scope = 'device' AND device_model.item_scope = 'device' AND $Condition";
               
                $report_title = "جدول المرتجع";
                if (!empty($_POST['report_title'])) {
                    $report_title = $_POST['report_title'];
                }
                

                echo '<p align="center"> <FONT FACE="arial" SIZE="6" ><B>' . $report_title . '</B></FONT></p>';
                display_back_process_table($sql);
            }
            ?>

            <p style="position : relative ; left : 0px; font-family:'Roboto',sans-serif; font-size: 14px;"> <?php echo date("Y-m-d"); ?> </p>  

            <br>
            <h2 style="position : relative ; left : -890px">   عميد / </h2>   
            <h2 style="position : relative ; left : -950px"> أحمد بهاء الدين</h2>   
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