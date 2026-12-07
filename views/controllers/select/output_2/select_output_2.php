<!DOCTYPE html>
<html>

<head>
    <title></title>
    <link href="../../../config/_css/select_consumed.css" rel="stylesheet" media="screen">
    <style type="text/css">
    td,
    th {
        font-family: "Roboto", sans-serif;
        margin: 0 0 5px;
        padding: 4px;
        box-sizing: border-box;
        text-align: center;
    }

    table {
        border-collapse: collapse;
        border-bottom: #000;
    }

    tr {
        border: 3px solid #000;
        text-align: center;
    }

    select {
        width: 300px
    }

    td,
    th,
    body {
        font-size: 1.1em;
    }
    </style>
</head>

<body dir="rtl">
    <header id="mainHeader">
        <img src="../../../config/_images/لوجو ألوان جديد.png" alt="شعار الأمن المركزي" class="main-logo">

        <p style=" font-size : 25pt; color : #2c56ba "><b>قطاع الأمن المركزى</b></p>
        <p style=" font-size : 15pt; padding-right: 20px">الادارة العامة لأمانة القطاع</p>
        <p style=" font-size : 15pt; padding-right: 20px"> ادارة تكنولوجيا المعلومات</p>
        <?php 
            header("Cache-control: no cashe");
            session_cache_limiter('private_no_expire');
            session_start();
            $userState = $_SESSION['3ohda_userstate'];

            if ($_SERVER['REQUEST_METHOD'] != "POST") {
                echo '</header>';
                echo "<h1 align='center'>لا يمكن الدخول الى هذه الصفحة مباشرة</h1>";
                echo "<p align='center'>you can't access this page directly</p>";
            } else {
                ?>
        <nav class="main-nav">
        </nav>
    </header>
    <!--=======================================================================================================-->

    <?php 
            require_once "../../../config/connect.php";
            require_once "../../../config/used_functions.php";

            if (isset($_POST['query_type']) && $_POST['query_type'] == 'by_serial') {
                $Serial_NO = isset($_POST['Serial_NO']) && is_string($_POST['Serial_NO'])
                    ? trim($_POST['Serial_NO'])
                    : "";
                if ($Serial_NO === "") {
                    die('ادخل الرقم التسلسلي للجهاز');
                }

                $Serial_NO_SQL = mysql_real_escape_string($Serial_NO);
                $sql = "SELECT
                    device.Device_ID,
                    device_type.Type_NM,
                    device_model.Model_NM,
                    device.Serial_NO,
                    output_2.OUT_2_DT,
                    output_2.OUT_2_PDF,
                    out2_receiver.out2_receiver_NM
                FROM device
                JOIN output_2 ON device.Device_ID = output_2.Device_ID
                JOIN out2_receiver ON output_2.out2_receiver_ID = out2_receiver.out2_receiver_ID
                JOIN device_model ON device.Model_ID = device_model.Model_ID
                JOIN device_type ON device_model.Type_ID = device_type.Type_ID
                WHERE device.state = 1
                    AND device.Serial_NO LIKE '%$Serial_NO_SQL%'
                ORDER BY output_2.OUT_2_DT";
                echo '<h1>نتائج البحث بالرقم التسلسلي:</h1>';
                $issuedDevicesResult = mysql_query($sql);
                if (!$issuedDevicesResult) {
                    die("Database access failed: " . mysql_error());
                }

                if (mysql_num_rows($issuedDevicesResult) > 0) {
                    display_officer_3ohda_table_with_name_of_receiver($sql);
                } else {
                    $availableDevicesSql = "SELECT
                        device.Device_ID,
                        device.Serial_NO,
                        device_type.Type_NM,
                        device_model.Model_NM,
                        dir1_output.Dir1_NM,
                        dir2_output.Dir2_NM
                    FROM device
                    JOIN device_model ON device.Model_ID = device_model.Model_ID
                    JOIN device_type ON device_model.Type_ID = device_type.Type_ID
                    JOIN dir1_output ON device.Dir1_ID = dir1_output.Dir1_ID
                    JOIN dir2_output ON device.Dir2_ID = dir2_output.Dir2_ID
                    WHERE device.state = 1
                        AND device.Serial_NO LIKE '%$Serial_NO_SQL%'
                        AND NOT EXISTS (
                            SELECT 1
                            FROM output_2
                            WHERE output_2.Device_ID = device.Device_ID
                        )
                    ORDER BY device.Serial_NO";
                    $availableDevicesResult = mysql_query($availableDevicesSql);
                    if (!$availableDevicesResult) {
                        die("Database access failed: " . mysql_error());
                    }

                    $availableDeviceCount = mysql_num_rows($availableDevicesResult);
                    if ($availableDeviceCount > 0) {
                        echo '<p align="center">الجهاز غير مسجل على عهدة ضابط، وموجود حاليًا في الجهة الموضحة أدناه. يمكنك صرفه:</p>';
                        echo '<table border="3" width="100%"><thead><tr><th>نوع الجهاز</th><th>الماركة والموديل</th><th>رقم الجهاز</th><th>الجهة الرئيسية</th><th>الجهة الفرعية</th><th>الإجراء</th></tr></thead><tbody>';
                        while ($availableDevice = mysql_fetch_assoc($availableDevicesResult)) {
                            echo '<tr>';
                            echo '<td>' . htmlspecialchars($availableDevice['Type_NM'], ENT_QUOTES, 'UTF-8') . '</td>';
                            echo '<td>' . htmlspecialchars($availableDevice['Model_NM'], ENT_QUOTES, 'UTF-8') . '</td>';
                            echo '<td>' . htmlspecialchars($availableDevice['Serial_NO'], ENT_QUOTES, 'UTF-8') . '</td>';
                            echo '<td>' . htmlspecialchars($availableDevice['Dir1_NM'], ENT_QUOTES, 'UTF-8') . '</td>';
                            echo '<td>' . htmlspecialchars($availableDevice['Dir2_NM'], ENT_QUOTES, 'UTF-8') . '</td>';
                            echo '<td><form action="../../insert/output_2/insert_out2.php" method="get" style="margin:0;padding:0;box-shadow:none;max-width:none;background:transparent">';
                            echo '<input type="hidden" name="Device_ID" value="' . (int) $availableDevice['Device_ID'] . '">';
                            echo '<button type="submit">صرف الجهاز</button></form></td>';
                            echo '</tr>';
                        }
                        echo '</tbody></table>';
                    } else {
                        echo '<p align="center">لم يتم العثور على جهاز بهذا الرقم التسلسلي متاح للصرف.</p>';
                    }
                }
            } else {
            if (isset($_POST['query_type']) && $_POST['query_type'] == 'by_receiver') {
                if (!empty($_POST['out2_receiver_NM'])) {
                    $out2_receiver_NM = $_POST['out2_receiver_NM'];
                    $out2_receiver_ID = getID("out2_receiver", "out2_receiver_ID", "out2_receiver_NM", $out2_receiver_NM);
                    // طباعة قيمة $out2_receiver_ID علشان ا اعرف لو صح
                    //echo '<p>out2_receiver_ID (by_receiver): ' . htmlspecialchars($out2_receiver_ID) . '</p>';
                } else {
                    die('ادخل اسم المستلم');
                }

                $Rank_NM = getName("out2_receiver", "Rank_NM", "out2_receiver_ID", $out2_receiver_ID);
                $Oldest_NUM = getName("out2_receiver", "Oldest_NUM", "out2_receiver_ID", $out2_receiver_ID);
                $Dir1_ID = getName("out2_receiver", "Dir1_ID", "out2_receiver_ID", $out2_receiver_ID);
                $Dir1_NM = getName("dir1_output", "Dir1_NM", "Dir1_ID", $Dir1_ID);
                $Dir2_ID = getName("out2_receiver", "Dir2_ID", "out2_receiver_ID", $out2_receiver_ID);
                $Dir2_NM = getName("dir2_output", "Dir2_NM", "Dir2_ID", $Dir2_ID);

                $report_title = "كشف بيان عهدة";
                if (!empty($_POST['report_title'])) {
                    $report_title = $_POST['report_title'];
                }
                echo '<p align="center"> <FONT FACE="arial" SIZE="6" ><B>' . $report_title . '</B></FONT></p>';

                echo '<table border="1" ALIGN="CENTER">
                    <tbody>
                        <tr><th>الرتبة</th><th>الاسم</th><th>رقم الاقدمية</th><th>الجهة الرئيسية</th><th>الجهة الفرعية</th></tr>
                        <tr><td>' . $Rank_NM . '</td><td>' . $out2_receiver_NM . '</td><td>' . $Oldest_NUM . '</td><td>' . $Dir1_NM . '</td><td>' . $Dir2_NM . '</td></tr>
                    </tbody>
                </table>';
                echo '<br>';

                $Condition = "out2_receiver.Dir1_ID = " . $Dir1_ID . " AND out2_receiver.Dir2_ID = " . $Dir2_ID . " AND out2_receiver.out2_receiver_ID = " . $out2_receiver_ID;
            } else {
                if (!empty($_POST['Dir1_ID']) && !empty($_POST['Dir2_ID'])) {
                    $Dir1_ID = filter_var($_POST['Dir1_ID'], FILTER_SANITIZE_NUMBER_INT);
                    $Dir2_ID = filter_var($_POST['Dir2_ID'], FILTER_SANITIZE_NUMBER_INT);
                    $out2_receiver_ID = getID("out2_receiver", "out2_receiver_ID", "Dir1_ID", $Dir1_ID, "Dir2_ID", $Dir2_ID);
                    // طباعة قيمة $out2_receiver_ID علشان اعرف لو صح
                   // echo '<p>out2_receiver_ID (by_dir): ' . htmlspecialchars($out2_receiver_ID) . '</p>';
                } else {
                    die('ادخل كافة البيانات');
                }

                $Dir1_NM = getName("dir1_output", "Dir1_NM", "Dir1_ID", $Dir1_ID);
                $Dir2_NM = getName("dir2_output", "Dir2_NM", "Dir2_ID", $Dir2_ID);

                $report_title = "كشف بيان عهدة";
                if (!empty($_POST['report_title'])) {
                    $report_title = $_POST['report_title'];
                }
                echo '<p align="center"> <FONT FACE="arial" SIZE="6" ><B>' . $report_title . '</B></FONT></p>';

                echo '<table border="1" ALIGN="CENTER">
                    <tbody>
                        <tr><th>الجهة الرئيسية</th><th>الجهة الفرعية</th></tr>
                        <tr><td>' . $Dir1_NM . '</td><td>' . $Dir2_NM . '</td></tr>
                    </tbody>
                </table>';
                echo '<br>';

                $Condition = "out2_receiver.Dir1_ID = " . $Dir1_ID . " AND out2_receiver.Dir2_ID = " . $Dir2_ID;
            }
            if (isset($out2_receiver_ID) && !empty($out2_receiver_ID) && isset($_POST['query_type']) && $_POST['query_type'] == 'by_receiver')
             {
            $sql = "SELECT 
        device.Device_ID,
        device_type.Type_NM,
        device_model.Model_NM,
        device.Serial_NO,
        output_2.OUT_2_DT,
        output_2.OUT_2_PDF
    FROM 
        device
    JOIN output_2 ON device.Device_ID = output_2.Device_ID
    JOIN device_model ON device.Model_ID = device_model.Model_ID
    JOIN device_type ON device_model.Type_ID = device_type.Type_ID
    JOIN out2_receiver ON output_2.out2_receiver_ID = out2_receiver.out2_receiver_ID
    WHERE device.state = 1 AND $Condition
    ORDER BY output_2.OUT_2_DT";
            echo' <h1>بيان بالاجهزه المستلمة:</h1>';
            display_officer_3ohda_table($sql);
            }
            else
            {
                $sql = "SELECT 
        device.Device_ID,
        device_type.Type_NM,
        device_model.Model_NM,
        device.Serial_NO,
        output_2.OUT_2_DT,
        output_2.OUT_2_PDF,
        out2_receiver.out2_receiver_NM
    FROM 
        device
    JOIN 
        output_2 ON device.Device_ID = output_2.Device_ID
    JOIN 
        out2_receiver ON output_2.out2_receiver_ID = out2_receiver.out2_receiver_ID
    JOIN 
        device_model ON device.Model_ID = device_model.Model_ID
    JOIN 
        device_type ON device_model.Type_ID = device_type.Type_ID
    WHERE 
        device.state = 1 AND out2_receiver.Dir1_ID = $Dir1_ID AND out2_receiver.Dir2_ID = $Dir2_ID
    ORDER BY 
        output_2.OUT_2_DT";
            echo '<h1>بيان بالاجهزه المستلمة:</h1>';
            display_officer_3ohda_table_with_name_of_receiver($sql);
            }

            $sql = "SELECT 
    device_type.Type_NM,
    COUNT(device_type.Type_NM) 
FROM 
    device
JOIN output_2 ON device.Device_ID = output_2.Device_ID
JOIN device_model ON device.Model_ID = device_model.Model_ID
JOIN device_type ON device_model.Type_ID = device_type.Type_ID
JOIN out2_receiver ON output_2.out2_receiver_ID = out2_receiver.out2_receiver_ID
WHERE device.state=1 AND $Condition 
GROUP BY device_type.Type_NM";
            echo' <h1 >بيان بالعدد التفصيلي للأجهزة المستلمة:</h1>';
            displayTotalTable($sql);
            ?>
    <form action='upadteOut2.php' method='POST'>
        <input type="hidden" name="out2_receiver_ID" value="<?php echo $out2_receiver_ID; ?>">
        <?php
                if ($userState == "admin") {
                    echo '<input type="submit" name="upadteOut2_device" value="نقل العهدة كاملة" style=" width: 150px; text-align: center; alignment-adjust: central; position: relative;left: -480px">';
                }
                ?>
    </form>
    <br>

    <?php
            if (isset($out2_receiver_ID) && !empty($out2_receiver_ID) && isset($_POST['query_type']) && $_POST['query_type'] == 'by_receiver') {
                // طباعة قيمة $out2_receiver_ID للتحقق منها
               // echo '<p>out2_receiver_ID (consumed): ' . htmlspecialchars($out2_receiver_ID) . '</p>';

                $sql = "select 
                output_2_ID, 
                Type_NM, 
                Model_NM,
                Quantity,
                OUT_2_DT, 
                OUT_2_PDF 
                from consumed_output2 NATURAL 
                JOIN device_Type join device_model on consumed_output2.Model_ID = device_model.Model_ID 
                WHERE out2_receiver_ID = $out2_receiver_ID ";
                echo' <h1 >بيان بالعهدة المستهلكة من الشخص:</h1>';
                display_consumed_3ohda_table($sql);
            } elseif (isset($out2_receiver_ID) && empty($out2_receiver_ID)){
                echo '<p align="center"> <FONT FACE="arial" SIZE="6" ><B>لا توجد بيانات لعرضها</B></FONT></p>';
            }
            ?>

    <?php
            $unreceivedDir1_ID = (int) $Dir1_ID;
            $unreceivedDir2_ID = (int) $Dir2_ID;
            $unreceivedDevicesSql = "SELECT
                device.Device_ID,
                device_type.Type_NM,
                device_model.Model_NM,
                device.Serial_NO
            FROM device
            JOIN device_model ON device.Model_ID = device_model.Model_ID
            JOIN device_type ON device_model.Type_ID = device_type.Type_ID
            WHERE device.state = 1
                AND device.Dir1_ID = $unreceivedDir1_ID
                AND device.Dir2_ID = $unreceivedDir2_ID
                AND NOT EXISTS (
                    SELECT 1
                    FROM output_2
                    WHERE output_2.Device_ID = device.Device_ID
                )
            ORDER BY device_type.Type_NM, device_model.Model_NM, device.Serial_NO";
            $unreceivedDevicesResult = mysql_query($unreceivedDevicesSql);
            if (!$unreceivedDevicesResult) {
                die("Database access failed: " . mysql_error());
            }

            echo '<h1>بيان بالأجهزة غير المستلمة للضباط (غير المدرجة على عهدتهم):</h1>';
            echo '<table border="3" width="100%"><thead><tr><th>مسلسل</th><th>نوع الجهاز</th><th>الماركة والموديل</th><th>رقم الجهاز</th><th>الإجراء</th></tr></thead><tbody>';
            $unreceivedDeviceCount = mysql_num_rows($unreceivedDevicesResult);
            for ($i = 0; $i < $unreceivedDeviceCount; $i++) {
                $unreceivedDevice = mysql_fetch_assoc($unreceivedDevicesResult);
                echo '<tr>';
                echo '<td>' . ($i + 1) . '</td>';
                echo '<td>' . htmlspecialchars($unreceivedDevice['Type_NM'], ENT_QUOTES, 'UTF-8') . '</td>';
                echo '<td>' . htmlspecialchars($unreceivedDevice['Model_NM'], ENT_QUOTES, 'UTF-8') . '</td>';
                echo '<td>' . htmlspecialchars($unreceivedDevice['Serial_NO'], ENT_QUOTES, 'UTF-8') . '</td>';
                echo '<td><form action="../../insert/output_2/insert_out2.php" method="get" style="margin:0;padding:0;box-shadow:none;max-width:none;background:transparent">';
                echo '<input type="hidden" name="Device_ID" value="' . (int) $unreceivedDevice['Device_ID'] . '">';
                echo '<button type="submit">صرف</button></form></td>';
                echo '</tr>';
            }
            if ($unreceivedDeviceCount == 0) {
                echo '<tr><td colspan="5">لا توجد أجهزة غير مستلمة للضباط في هذه الجهة</td></tr>';
            }
            echo '</tbody></table>';

            $unreceivedTotalsSql = "SELECT
                device_type.Type_NM,
                COUNT(device.Device_ID)
            FROM device
            JOIN device_model ON device.Model_ID = device_model.Model_ID
            JOIN device_type ON device_model.Type_ID = device_type.Type_ID
            WHERE device.state = 1
                AND device.Dir1_ID = $unreceivedDir1_ID
                AND device.Dir2_ID = $unreceivedDir2_ID
                AND NOT EXISTS (
                    SELECT 1
                    FROM output_2
                    WHERE output_2.Device_ID = device.Device_ID
                )
            GROUP BY device_type.Type_NM
            ORDER BY device_type.Type_NM";
            echo '<h1>العدد التفصيلي للأجهزة غير المستلمة:</h1>';
            displayTotalTable($unreceivedTotalsSql);
          ?>

    <?php 
            // تأكد من أن $Dir1_ID و $Dir2_ID معرفين ولهما قيمة
            if (isset($Dir1_ID) && !empty($Dir1_ID) && isset($Dir2_ID) && !empty($Dir2_ID)) {
                // طباعة قيمة $Dir1_ID و $Dir2_ID للتحقق منها
                //echo '<p>Dir1_ID: ' . htmlspecialchars($Dir1_ID) . '</p>';
               // echo '<p>Dir2_ID: ' . htmlspecialchars($Dir2_ID) . '</p>';

                $sql = "SELECT 
                            out2_receiver.out2_receiver_NM,
                            device_type.Type_NM,
                            device_model.Model_NM,
                            consumed_output2.Quantity,
                            consumed_output2.OUT_2_DT,
                            consumed_output2.OUT_2_PDF
                        FROM 
                            consumed_output2
                        JOIN 
                            out2_receiver ON consumed_output2.out2_receiver_ID = out2_receiver.out2_receiver_ID
                        JOIN 
                            device_model ON consumed_output2.Model_ID = device_model.Model_ID
                        JOIN 
                            device_type ON device_model.Type_ID = device_type.Type_ID
                        WHERE 
                            out2_receiver.Dir1_ID = $Dir1_ID AND out2_receiver.Dir2_ID = $Dir2_ID";
                echo' <h1 >بيان ب اجمالي العهدة المستهلكة من الاداره:</h1>';
                display_consumed_3ohda_table($sql);
            } else {
                echo '<p align="center"> <FONT FACE="arial" SIZE="6" ><B>لا توجد بيانات لعرضها</B></FONT></p>';
            }
            }
          ?>

    <p style="position : relative ; left : 0px; font-family:'Roboto',sans-serif; font-size: 14px;">
        <?php echo date("Y-m-d"); ?> </p>

    <br>
    <h2 style="position : relative;left : -500px"> عميد / </h2>
    <h2 style="position : relative;left : -600px"> أحمد بهاء الدين </h2>
    <h2 style="position : relative;left : -610px"> مدير ادارة تكنولوجيا المعلومات</h2>
    <br>

    <?php
        }
        ?>
    <footer id="pageFooter">
        <p align="center">جميع الحقوق محفوظة لادارة تكنولوجيا المعلومات بقطاع الامن المركزى 2025 &copy;</p>
    </footer>
</body>

</html>